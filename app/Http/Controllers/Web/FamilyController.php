<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Relief\StoreFamilyRequest;
use App\Http\Requests\Relief\UpdateFamilyRequest;
use App\Models\Family;
use App\Models\Person;
use App\Models\FamilyMember;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FamilyController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLog) {}

    public function index(): View
    {
        return view('relief.families.index', [
            'families' => Family::with(['headPerson', 'members'])->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('relief.families.form', $this->formPayload(new Family(), 'إضافة أسرة', route('relief.families.store'), 'POST'));
    }

    public function store(StoreFamilyRequest $request): RedirectResponse
    {
        $this->persistFamily(new Family(), $request->validated(), 'family.created.web');

        return redirect()->route('relief.families.index')->with('status', 'تم إنشاء الأسرة.');
    }

    public function edit(Family $family): View
    {
        return view('relief.families.form', $this->formPayload($family->load('members'), 'تعديل الأسرة', route('relief.families.update', $family), 'PUT'));
    }

    public function update(UpdateFamilyRequest $request, Family $family): RedirectResponse
    {
        $this->persistFamily($family, $request->validated(), 'family.updated.web');

        return redirect()->route('relief.families.index')->with('status', 'تم تحديث الأسرة.');
    }

    public function destroy(Family $family): RedirectResponse
    {
        $old = $family->load('members')->toArray();
        $family->delete();
        $this->activityLog->log('family.deleted.web', null, $old, null);

        return redirect()->route('relief.families.index')->with('status', 'تم حذف الأسرة.');
    }

    private function formPayload(Family $family, string $pageTitle, string $formAction, string $method): array
    {
        return [
            'family' => $family,
            'people' => Person::orderBy('first_name')->get(),
            'pageTitle' => $pageTitle,
            'formAction' => $formAction,
            'method' => $method,
        ];
    }

    private function persistFamily(Family $family, array $data, string $action): void
    {
        DB::transaction(function () use ($family, $data, $action) {
            $old = $family->exists ? $family->load('members')->toArray() : null;

            $family->fill([
                'family_number' => $data['family_number'],
                'head_person_id' => $data['head_person_id'],
            ])->save();

            $family->members()->delete();

            foreach ($data['members'] ?? [] as $member) {
                if (! filled($member['first_name'] ?? null) && ! filled($member['id_number'] ?? null)) {
                    continue;
                }

                $family->members()->create([
                    'beneficiary_id' => $data['head_person_id'],
                    'id_number' => $member['id_number'] ?? null,
                    'first_name' => $member['first_name'] ?? null,
                    'second_name' => $member['second_name'] ?? null,
                    'third_name' => $member['third_name'] ?? null,
                    'last_name' => $member['last_name'] ?? null,
                    'relation' => $member['relation'],
                ]);
            }

            $this->activityLog->log($action, $family, $old, $family->load('members')->toArray());
        });
    }
}
