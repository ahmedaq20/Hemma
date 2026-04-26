<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Relief\UpdateCycleRequest;
use App\Models\Cycle;
use App\Models\Person;
use App\Services\ActivityLogService;
use App\Services\ProjectService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CycleController extends Controller
{
    public function __construct(
        private readonly ProjectService $projectService,
        private readonly ActivityLogService $activityLog
    ) {}

    public function index(): View
    {
        return view('relief.cycles.index', [
            'cycles' => Cycle::withCount(['people', 'projects'])->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('relief.cycles.form', [
            'cycle' => new Cycle(),
            'people' => Person::orderBy('first_name')->get(),
            'pageTitle' => 'إضافة دورة',
            'formAction' => route('relief.cycles.store'),
            'method' => 'POST',
        ]);
    }

    public function store(UpdateCycleRequest $request): RedirectResponse
    {
        $cycle = Cycle::create($request->validated());
        $this->activityLog->log('cycle.created.web', $cycle, null, $cycle->toArray());

        return redirect()->route('relief.cycles.index')->with('status', 'تم إنشاء الدورة.');
    }

    public function edit(Cycle $cycle): View
    {
        return view('relief.cycles.form', [
            'cycle' => $cycle->load('people'),
            'people' => Person::orderBy('first_name')->get(),
            'pageTitle' => 'تعديل الدورة',
            'formAction' => route('relief.cycles.update', $cycle),
            'method' => 'PUT',
        ]);
    }

    public function update(UpdateCycleRequest $request, Cycle $cycle): RedirectResponse
    {
        $old = $cycle->toArray();
        $cycle->update($request->validated());
        $this->activityLog->log('cycle.updated.web', $cycle, $old, $cycle->toArray());

        return redirect()->route('relief.cycles.index')->with('status', 'تم تحديث الدورة.');
    }

    public function assignPerson(Cycle $cycle): RedirectResponse
    {
        $data = request()->validate(['person_id' => ['required', 'exists:people,id']]);
        $person = Person::findOrFail($data['person_id']);
        $this->projectService->assignPersonToCycle($cycle, $person);

        return redirect()->route('relief.cycles.edit', $cycle)->with('status', 'تم إلحاق المستفيد بالدورة.');
    }

    public function destroy(Cycle $cycle): RedirectResponse
    {
        $old = $cycle->toArray();
        $cycle->delete();
        $this->activityLog->log('cycle.deleted.web', null, $old, null);

        return redirect()->route('relief.cycles.index')->with('status', 'تم حذف الدورة.');
    }
}
