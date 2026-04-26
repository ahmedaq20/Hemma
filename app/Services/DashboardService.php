<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\AidHistory;
use App\Models\Family;
use App\Models\InventoryLog;
use App\Models\Kitchen;
use App\Models\KitchenOrder;
use App\Models\Person;
use App\Models\Project;
use App\Models\Room;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentTransfer;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    private const CACHE_TTL = 300; // 5 minutes

    public function getStats(User $user): array
    {
        $stats = ['relief' => $this->getReliefStats()];

        if ($user->can('view-education')) {
            $stats['education'] = $this->getEducationStats();
        }

        if ($user->can('view-kitchens')) {
            $stats['kitchens'] = $this->getKitchenStats();
        }

        if ($user->can('view-activity-logs')) {
            $stats['activity_logs'] = $this->getActivityLogStats();
        }

        return $stats;
    }

    public function getReliefStats(): array
    {
        return Cache::remember('dashboard.relief', self::CACHE_TTL, function () {
            return [
                'people'            => Person::count(),
                'families'          => Family::count(),
                'projects'          => Project::count(),
                'aid'               => AidHistory::count(),
                'assigned_people'   => Person::has('projects')->count(),
                'unassigned_people' => Person::doesntHave('projects')->count(),
            ];
        });
    }

    public function getEducationStats(): array
    {
        return Cache::remember('dashboard.education', self::CACHE_TTL, function () {
            $today = today()->toDateString();

            return [
                'students'         => Student::count(),
                'rooms'            => Room::count(),
                'attendance_today' => StudentAttendance::whereDate('attendance_date', $today)->count(),
                'present_today'    => StudentAttendance::whereDate('attendance_date', $today)->where('status', 'present')->count(),
                'transfers_month'  => StudentTransfer::whereBetween('transferred_at', [now()->startOfMonth(), now()->endOfMonth()])->count(),
            ];
        });
    }

    public function getKitchenStats(): array
    {
        return Cache::remember('dashboard.kitchens', self::CACHE_TTL, function () {
            $monthRange = [now()->startOfMonth(), now()->endOfMonth()];

            return [
                'kitchens'               => Kitchen::count(),
                'inventory_in_month'     => (float) InventoryLog::where('type', 'in')->whereBetween('created_at', $monthRange)->sum('quantity'),
                'inventory_out_month'    => (float) InventoryLog::where('type', 'out')->whereBetween('created_at', $monthRange)->sum('quantity'),
                'orders_pending'         => KitchenOrder::where('status', 'pending')->count(),
                'orders_delivered_month' => KitchenOrder::where('status', 'delivered')->whereBetween('delivered_at', $monthRange)->count(),
                'low_stock_items'        => DB::table('kitchen_resources')
                    ->where('minimum_quantity', '>', 0)
                    ->whereColumn('quantity', '<=', 'minimum_quantity')
                    ->count(),
            ];
        });
    }

    public function getActivityLogStats(): array
    {
        return Cache::remember('dashboard.activity', self::CACHE_TTL, function () {
            return [
                'today'       => ActivityLog::whereDate('created_at', today())->count(),
                'last_7_days' => ActivityLog::where('created_at', '>=', now()->subDays(7))->count(),
                'total'       => ActivityLog::count(),
            ];
        });
    }

    public function invalidateCache(): void
    {
        Cache::forget('dashboard.relief');
        Cache::forget('dashboard.education');
        Cache::forget('dashboard.kitchens');
        Cache::forget('dashboard.activity');
    }
}
