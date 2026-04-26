<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard) {}

    public function __invoke(): View
    {
        $user               = auth()->user();
        $canViewActivityLogs = $user?->can('view-activity-logs') ?? false;

        return view('dashboard.index', [
            'stats'            => $this->dashboard->getReliefStats(),
            'educationStats'   => $user?->can('view-education') ? $this->dashboard->getEducationStats() : [],
            'kitchenStats'     => $user?->can('view-kitchens') ? $this->dashboard->getKitchenStats() : [],
            'activityLogStats' => $canViewActivityLogs ? $this->dashboard->getActivityLogStats() : null,
            'recentActivityLogs' => $canViewActivityLogs
                ? ActivityLog::with('user:id,name')->latest()->limit(10)->get()
                : collect(),
        ]);
    }
}
