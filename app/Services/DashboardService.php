<?php

namespace App\Services;

use App\Models\Area;
use App\Models\Person;
use App\Models\Project;
use App\Models\School;
use App\Models\Student;
use App\Models\Employee;
use App\Repositories\Contracts\PersonRepositoryInterface;
use Illuminate\Support\Facades\Auth;

/**
 * Service for Dashboard statistics and analytics
 *
 * Centralizes all dashboard-related data retrieval
 */
class DashboardService
{
    public function __construct(
        private PersonRepositoryInterface $personRepo
    ) {}

    /**
     * Get main dashboard statistics
     *
     * @param int|null $areaId Filter by area (null for all areas)
     * @return array
     */
    public function getMainStatistics(?int $areaId = null): array
    {
        if ($areaId === null) {
            // Admin view - all areas
            return [
                'total_persons' => $this->personRepo->all()->count(),
                'approved_persons' => $this->personRepo->getByStatus('approved')->count(),
                'patients' => $this->getPatientCount(),
                'incomplete_data' => $this->getIncompleteDataCount(),
                'total_areas' => Area::count(),
                'total_projects' => Project::count(),
            ];
        }

        // Area-specific view
        return [
            'total_persons' => $this->personRepo->getByArea($areaId)->count(),
            'approved_persons' => $this->personRepo->getByStatus('approved', $areaId)->count(),
            'patients' => $this->getPatientCount($areaId),
            'incomplete_data' => $this->getIncompleteDataCount($areaId),
            'total_areas' => 1,
            'total_projects' => Project::count(),
        ];
    }

    /**
     * Get education section statistics
     *
     * @param int|null $areaId Filter by area
     * @param int|null $userId User ID for school managers
     * @return array
     */
    public function getEduStatistics(?int $areaId = null, ?int $userId = null): array
    {
        // If user is a school manager, filter by their schools
        if ($userId !== null && $areaId === null) {
            $schoolIds = School::where('user_id', $userId)->pluck('id');

            return [
                'total_schools' => School::where('user_id', $userId)->count(),
                'total_students' => Student::whereIn('school_id', $schoolIds)->count(),
                'total_employees' => Employee::whereIn('school_id', $schoolIds)->count(),
            ];
        }

        // Admin or area view
        $query = School::query();
        if ($areaId !== null) {
            $userIds = \App\Models\User::where('area_id', $areaId)
                ->pluck('id');
            $query->whereIn('user_id', $userIds);
        }

        $schoolIds = $query->pluck('id');

        return [
            'total_schools' => $query->count(),
            'total_students' => Student::whereIn('school_id', $schoolIds)->count(),
            'total_employees' => Employee::whereIn('school_id', $schoolIds)->count(),
        ];
    }

    /**
     * Get complete dashboard data for view
     *
     * @return array
     */
    public function getDashboardData(): array
    {
        $user = Auth::user();
        $isAdmin = $user->hasRole('مدير النظام');
        $areaId = $isAdmin ? null : $user->area_id;
        $userId = $isAdmin ? null : $user->id;

        $mainStats = $this->getMainStatistics($areaId);
        $eduStats  = $this->getEduStatistics($areaId, $userId);

        return array_merge($mainStats, $eduStats);
    }

    /**
     * Get breakdown of incomplete data (missing wife ID, phone, social status).
     *
     * @param int|null $areaId
     * @return array{missing_wife_id: int, missing_phone: int, missing_social_status: int}
     */
    public function getIncompleteDataBreakdown(?int $areaId = null): array
    {
        $base = Person::query();
        if ($areaId !== null) {
            $base->where('area_id', $areaId);
        }

        return [
            'missing_wife_id'       => (clone $base)->where('social_status', 'married')->whereNull('wife_id_number')->count(),
            'missing_phone'         => (clone $base)->whereNull('phone')->count(),
            'missing_social_status' => (clone $base)->whereNull('social_status')->count(),
        ];
    }

    /**
     * Get the most recently added beneficiaries.
     *
     * @param int|null $areaId
     * @param int      $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRecentPersons(?int $areaId = null, int $limit = 6)
    {
        return Person::with('area:id,name')
            ->when($areaId !== null, fn($q) => $q->where('area_id', $areaId))
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get(['id', 'f_name', 's_name', 'g_name', 'l_name', 'area_id', 'status', 'damage_type', 'created_at']);
    }

    /**
     * Get patient count (persons with non-'good' health status)
     *
     * @param int|null $areaId
     * @return int
     */
    private function getPatientCount(?int $areaId = null): int
    {
        return Person::query()
            ->when($areaId !== null, fn($q) => $q->where('area_id', $areaId))
            ->where('health_status', '!=', 'good')
            ->whereNotNull('health_status')
            ->count();
    }

    /**
     * Get count of persons with incomplete data
     *
     * @param int|null $areaId
     * @return int
     */
    private function getIncompleteDataCount(?int $areaId = null): int
    {
        if ($areaId !== null) {
            return $this->personRepo->getIncompleteData($areaId)->count();
        }

        return $this->personRepo->getIncompleteData()->count();
    }

    /**
     * Get persons statistics grouped by area
     *
     * @return \Illuminate\Support\Collection
     */
    public function getPersonsByArea()
    {
        return Area::withCount('persons')
            ->orderBy('persons_count', 'desc')
            ->get()
            ->map(fn($area) => [
                'id' => $area->id,
                'name' => $area->name,
                'count' => $area->persons_count,
            ]);
    }

    /**
     * Get projects statistics
     *
     * @return array
     */
    public function getProjectStatistics(): array
    {
        $totalProjects = Project::count();
        $totalBeneficiaries = \DB::table('projects_persons')->count();

        return [
            'total_projects' => $totalProjects,
            'total_beneficiaries' => $totalBeneficiaries,
            'avg_beneficiaries_per_project' => $totalProjects > 0
                ? round($totalBeneficiaries / $totalProjects, 2)
                : 0,
        ];
    }
}
