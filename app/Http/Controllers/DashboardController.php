<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController
{
    public function __construct(
        private DashboardService $dashboardService
    ) {}

    /**
     * Display the dashboard with statistics
     */
    public function index()
    {
        $user    = auth()->user();
        $isAdmin = $user->hasRole('مدير النظام');
        $areaId  = $isAdmin ? null : $user->area_id;

        $stats     = $this->dashboardService->getDashboardData();
        $breakdown = $this->dashboardService->getIncompleteDataBreakdown($areaId);
        $recent    = $this->dashboardService->getRecentPersons($areaId, 6);

        // Area distribution for chart — admin sees all areas, others see one
        $areaStats = $isAdmin
            ? $this->dashboardService->getPersonsByArea()
            : collect();

        // Approval rate (avoid division by zero)
        $total    = max($stats['total_persons'], 1);
        $approved = $stats['approved_persons'];
        $approvedPct = round(($approved / $total) * 100);
        $waitingPct  = 100 - $approvedPct;

        return view('dashboard.index', [
            // Core stats
            'numberOfPersons'      => $stats['total_persons'],
            'numberOfAcceptPersons'=> $stats['approved_persons'],
            'numberOfPatients'     => $stats['patients'],
            'numberOfAreas'        => $stats['total_areas'],
            'numberOfProjects'     => $stats['total_projects'],
            'notComplete'          => $stats['incomplete_data'],
            // Education stats
            'numberOfSchools'      => $stats['total_schools'],
            'numberOfStudents'     => $stats['total_students'],
            'numberOfEmployees'    => $stats['total_employees'],
            // Enriched data
            'incompleteBreakdown'  => $breakdown,
            'recentPersons'        => $recent,
            'areaStats'            => $areaStats,
            'approvedPct'          => $approvedPct,
            'waitingPct'           => $waitingPct,
            'isAdmin'              => $isAdmin,
        ]);
    }
}
