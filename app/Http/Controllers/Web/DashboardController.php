<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AidHistory;
use App\Models\ActivityLog;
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
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $canViewActivityLogs = auth()->user()?->can('view-activity-logs') ?? false;

        return view('dashboard.index', [
            'stats' => [
                'people' => Person::count(),
                'families' => Family::count(),
                'projects' => Project::count(),
                'aid' => AidHistory::count(),
                'assigned_people' => Person::has('projects')->count(),
                'unassigned_people' => Person::doesntHave('projects')->count(),
            ],
            'educationStats' => [
                'students' => Student::count(),
                'rooms' => Room::count(),
                'attendance_today' => StudentAttendance::query()->whereDate('attendance_date', now()->toDateString())->count(),
                'present_today' => StudentAttendance::query()->whereDate('attendance_date', now()->toDateString())->where('status', 'present')->count(),
                'transfers_month' => StudentTransfer::query()->whereBetween('transferred_at', [now()->startOfMonth(), now()->endOfMonth()])->count(),
            ],
            'kitchenStats' => [
                'kitchens' => Kitchen::count(),
                'inventory_in_month' => (float) InventoryLog::query()
                    ->where('type', 'in')
                    ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                    ->sum('quantity'),
                'inventory_out_month' => (float) InventoryLog::query()
                    ->where('type', 'out')
                    ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                    ->sum('quantity'),
                'orders_pending' => KitchenOrder::query()->where('status', 'pending')->count(),
                'orders_delivered_month' => KitchenOrder::query()
                    ->where('status', 'delivered')
                    ->whereBetween('delivered_at', [now()->startOfMonth(), now()->endOfMonth()])
                    ->count(),
                'low_stock_items' => DB::table('kitchen_resources')
                    ->where('minimum_quantity', '>', 0)
                    ->whereColumn('quantity', '<=', 'minimum_quantity')
                    ->count(),
            ],
            'activityLogStats' => $canViewActivityLogs ? [
                'today' => ActivityLog::query()->whereDate('created_at', now()->toDateString())->count(),
                'last_7_days' => ActivityLog::query()->where('created_at', '>=', now()->subDays(7))->count(),
                'total' => ActivityLog::query()->count(),
            ] : null,
            'recentActivityLogs' => $canViewActivityLogs
                ? ActivityLog::query()->with('user:id,name')->latest()->limit(10)->get()
                : collect(),
        ]);
    }
}
