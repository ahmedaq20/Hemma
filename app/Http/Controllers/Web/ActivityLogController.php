<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'action' => ['nullable', 'string', 'max:255'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        return view('access.activity-logs.index', [
            'pageTitle' => 'سجل العمليات',
            'filters' => $filters,
            'users' => User::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'action' => ['nullable', 'string', 'max:255'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'draw' => ['nullable', 'integer'],
            'start' => ['nullable', 'integer', 'min:0'],
            'length' => ['nullable', 'integer', 'min:1', 'max:100'],
            'search.value' => ['nullable', 'string', 'max:255'],
        ]);

        $baseQuery = $this->filteredQuery($filters);
        $recordsTotal = ActivityLog::query()->count();
        $recordsFiltered = (clone $baseQuery)->count();
        $length = (int) ($filters['length'] ?? 25);
        $start = (int) ($filters['start'] ?? 0);

        $logs = $baseQuery
            ->latest()
            ->skip($start)
            ->take($length)
            ->get();

        return response()->json([
            'draw' => (int) ($filters['draw'] ?? 0),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $logs->map(fn (ActivityLog $log) => $this->row($log))->all(),
        ]);
    }

    private function filteredQuery(array $filters): Builder
    {
        return ActivityLog::query()
            ->with('user:id,name')
            ->when($filters['user_id'] ?? null, fn (Builder $query, $userId) => $query->where('user_id', $userId))
            ->when($filters['action'] ?? null, fn (Builder $query, $action) => $query->where('action', 'like', '%'.$action.'%'))
            ->when($filters['date_from'] ?? null, fn (Builder $query, $dateFrom) => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($filters['date_to'] ?? null, fn (Builder $query, $dateTo) => $query->whereDate('created_at', '<=', $dateTo))
            ->when(data_get($filters, 'search.value'), function (Builder $query, string $search) {
                $query->where(function (Builder $nested) use ($search) {
                    $nested
                        ->where('action', 'like', '%'.$search.'%')
                        ->orWhere('model_type', 'like', '%'.$search.'%')
                        ->orWhere('model_id', 'like', '%'.$search.'%')
                        ->orWhere('ip', 'like', '%'.$search.'%')
                        ->orWhereHas('user', fn (Builder $userQuery) => $userQuery->where('name', 'like', '%'.$search.'%'));
                });
            });
    }

    private function row(ActivityLog $log): array
    {
        $oldValues = e(json_encode($log->old_values ?? [], JSON_UNESCAPED_UNICODE));
        $newValues = e(json_encode($log->new_values ?? [], JSON_UNESCAPED_UNICODE));
        $userAgent = e($log->user_agent ?? '-');
        $systemText = e(__('dashboard.activity_logs.system'));
        $detailsText = e(__('common.details'));

        return [
            'id' => $log->id,
            'created_at' => e($log->created_at?->format('Y-m-d H:i:s')),
            'user' => e($log->user?->name ?? $systemText),
            'action' => '<code>'.e($log->action).'</code>',
            'model_type' => e(class_basename($log->model_type)),
            'model_id' => e($log->model_id ?? '-'),
            'ip' => e($log->ip ?? '-'),
            'details' => <<<HTML
                <button type="button" class="btn btn-sm rounded-2 d-flex align-items-center justify-content-center gap-1 px-3 mx-auto" style="background-color: rgba(68, 126, 242, 0.1); color: #447ef2; border: none; font-weight: 600;" data-log-details-btn data-log-id="{$log->id}" data-old-values="{$oldValues}" data-new-values="{$newValues}" data-user-agent="{$userAgent}">
                  <i class="ti ti-eye fs-6"></i> <span>{$detailsText}</span>
                </button>
            HTML,
        ];
    }
}
