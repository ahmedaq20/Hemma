<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Relief\ApprovePersonRequest;
use App\Http\Requests\Relief\StorePersonRequest;
use App\Http\Requests\Relief\UpdatePersonRequest;
use App\Models\Area;
use App\Models\Family;
use App\Models\Person;
use App\Models\Zone;
use App\Services\ActivityLogService;
use App\Services\PersonService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PersonController extends Controller
{
    public function __construct(
        private readonly PersonService $personService,
        private readonly ActivityLogService $activityLog
    ) {}

    public function index(): View
    {
        return view('relief.people.index');
    }

    public function data(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'draw' => ['nullable', 'integer'],
            'start' => ['nullable', 'integer', 'min:0'],
            'length' => ['nullable', 'integer', 'min:1', 'max:100'],
            'status' => ['nullable', 'in:approved,not-approved'],
            'search.value' => ['nullable', 'string', 'max:255'],
        ]);

        $baseQuery = Person::query()
            ->with(['area:id,name', 'zone:id,name'])
            ->withCount('projects')
            ->when($payload['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when(data_get($payload, 'search.value'), function (Builder $query, string $search) {
                $query->where(function (Builder $nested) use ($search) {
                    $nested
                        ->where('id_number', 'like', '%'.$search.'%')
                        ->orWhere('first_name', 'like', '%'.$search.'%')
                        ->orWhere('second_name', 'like', '%'.$search.'%')
                        ->orWhere('third_name', 'like', '%'.$search.'%')
                        ->orWhere('last_name', 'like', '%'.$search.'%')
                        ->orWhereHas('area', fn (Builder $areaQuery) => $areaQuery->where('name', 'like', '%'.$search.'%'))
                        ->orWhereHas('zone', fn (Builder $zoneQuery) => $zoneQuery->where('name', 'like', '%'.$search.'%'));
                });
            });

        $recordsTotal = Person::query()->count();
        $recordsFiltered = (clone $baseQuery)->count();
        $length = (int) ($payload['length'] ?? 10);
        $start = (int) ($payload['start'] ?? 0);

        $people = $baseQuery
            ->latest()
            ->skip($start)
            ->take($length)
            ->get();

        return response()->json([
            'draw' => (int) ($payload['draw'] ?? 0),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $people->map(fn (Person $person) => $this->row($person, $request))->all(),
        ]);
    }

    public function create(): View
    {
        return view('relief.people.form', $this->formPayload(new Person(), 'إضافة مستفيد', route('relief.people.store'), 'POST'));
    }

    public function store(StorePersonRequest $request): RedirectResponse
    {
        $this->personService->store($request->validated());

        return redirect()->route('relief.people.index')->with('status', 'تم إنشاء المستفيد.');
    }

    public function edit(Person $person): View
    {
        return view('relief.people.form', $this->formPayload($person->load(['health', 'families.members']), 'تعديل المستفيد', route('relief.people.update', $person), 'PUT'));
    }

    public function update(UpdatePersonRequest $request, Person $person): RedirectResponse
    {
        $this->personService->update($person, $request->validated());

        return redirect()->route('relief.people.index')->with('status', 'تم تحديث المستفيد.');
    }

    public function destroy(Person $person): RedirectResponse
    {
        $old = $person->toArray();
        $person->delete();
        $this->activityLog->log('person.deleted.web', null, $old, null);

        return redirect()->route('relief.people.index')->with('status', 'تم حذف المستفيد.');
    }

    public function approve(ApprovePersonRequest $request, Person $person): RedirectResponse
    {
        $this->personService->approve($person, $request->boolean('approved'));

        return redirect()->route('relief.people.index')->with('status', 'تم تحديث حالة الاعتماد.');
    }

    private function formPayload(Person $person, string $pageTitle, string $formAction, string $method): array
    {
        $family = $person->exists ? Family::with('members')->where('head_person_id', $person->id)->first() : null;

        return [
            'person' => $person,
            'areas' => Area::orderBy('name')->get(),
            'zones' => Zone::orderBy('name')->get(),
            'healthStatuses' => config('massar.health_statuses'),
            'healthStatusLabels' => config('massar.health_status_labels'),
            'damageTypes' => config('massar.damage_types'),
            'damageTypeLabels' => config('massar.damage_type_labels'),
            'maritalStatuses' => config('massar.marital_statuses'),
            'maritalStatusLabels' => config('massar.marital_status_labels'),
            'familyRelationships' => config('massar.family_relationships'),
            'familyRelationshipLabels' => config('massar.family_relationship_labels'),
            'personStatusLabels' => config('massar.person_status_labels'),
            'family' => $family,
            'pageTitle' => $pageTitle,
            'formAction' => $formAction,
            'method' => $method,
        ];
    }

    private function row(Person $person, Request $request): array
    {
        $status = $person->status->value ?? $person->status;
        $statusLabel = __('relief.statuses.'.$status, [], null);
        if ($statusLabel === 'relief.statuses.'.$status) {
            $statusLabel = config("massar.person_status_labels.{$status}", $status);
        }
        $statusClass = $status === 'approved' ? 'bg-label-success' : 'bg-label-warning';
        $assignment = $person->projects_count > 0
            ? '<span class="badge bg-label-success">'.__('relief.assigned').' ('.$person->projects_count.')</span>'
            : '<span class="badge bg-label-secondary">'.__('relief.unassigned').'</span>';

        $actions = '<div class="d-flex align-items-center justify-content-center gap-1">';
        $actions .= '<a href="'.e(route('relief.assignment-check', ['id_number' => $person->id_number])).'" class="btn btn-sm btn-icon btn-label-info rounded-pill waves-effect" data-bs-toggle="tooltip" title="'.__('relief.check_assignment').'" aria-label="'.__('relief.check_assignment').'"><i class="ti ti-search fs-5"></i></a>';

        if ($request->user()?->can('manage-relief')) {
            $toggleApproval = $status !== 'approved' ? 1 : 0;
            $approveTitle = $status !== 'approved' ? __('relief.approve_person') : __('relief.revoke_approval');
            $approveBtnClass = $status !== 'approved' ? 'btn-label-success' : 'btn-label-warning';
            $approveIcon = $status !== 'approved' ? 'ti-circle-check' : 'ti-circle-x';

            $actions .= '<a href="'.e(route('relief.people.edit', $person)).'" class="btn btn-sm btn-icon btn-label-primary rounded-pill waves-effect" data-bs-toggle="tooltip" title="'.__('common.edit').'" aria-label="'.__('common.edit').'"><i class="ti ti-edit fs-5"></i></a>';
            $actions .= '<form action="'.e(route('relief.people.approve', $person)).'" method="POST" class="d-inline">'
                .csrf_field()
                .'<input type="hidden" name="approved" value="'.$toggleApproval.'">'
                .'<button class="btn btn-sm btn-icon '.$approveBtnClass.' rounded-pill waves-effect" type="submit" data-bs-toggle="tooltip" title="'.$approveTitle.'" aria-label="'.$approveTitle.'"><i class="ti '.$approveIcon.' fs-5"></i></button>'
                .'</form>';
            $actions .= '<form action="'.e(route('relief.people.destroy', $person)).'" method="POST" class="d-inline">'
                .csrf_field()
                .method_field('DELETE')
                .'<button class="btn btn-sm btn-icon btn-label-danger rounded-pill waves-effect" type="submit" data-confirm="'.__('common.confirm_delete_msg').'" data-confirm-title="'.__('common.confirm_delete').'" data-confirm-type="danger" data-confirm-btn="'.__('common.delete').'" data-bs-toggle="tooltip" title="'.__('common.delete').'" aria-label="'.__('common.delete').'"><i class="ti ti-trash fs-5"></i></button>'
                .'</form>';
        }

        $actions .= '</div>';

        return [
            'id' => $person->id,
            'id_number' => e($person->id_number),
            'full_name' => e($person->full_name).($person->phone ? '<div class="text-muted small">'.e($person->phone).'</div>' : ''),
            'status' => '<span class="badge '.$statusClass.'">'.e($statusLabel).'</span>',
            'assignment' => $assignment,
            'area' => e($person->area?->name ?? '-'),
            'zone' => e($person->zone?->name ?? '-'),
            'actions' => $actions,
        ];
    }
}
