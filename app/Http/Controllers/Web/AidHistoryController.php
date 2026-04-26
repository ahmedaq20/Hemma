<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Relief\StoreAidHistoryRequest;
use App\Models\AidHistory;
use App\Models\Person;
use App\Models\Project;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AidHistoryController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLog) {}

    public function index(): View
    {
        return view('relief.aid-history.index', [
            'records' => AidHistory::with(['person', 'project'])->latest('delivered_at')->get(),
        ]);
    }

    public function create(): View
    {
        return view('relief.aid-history.form', $this->formPayload(new AidHistory(), 'تسجيل مساعدة', route('relief.aid-history.store'), 'POST'));
    }

    public function store(StoreAidHistoryRequest $request): RedirectResponse
    {
        $record = AidHistory::create($request->validated());
        $this->activityLog->log('aid.created.web', $record, null, $record->toArray());

        return redirect()->route('relief.aid-history.index')->with('status', 'تم تسجيل المساعدة.');
    }

    public function edit(AidHistory $aidHistory): View
    {
        return view('relief.aid-history.form', $this->formPayload($aidHistory, 'تعديل سجل المساعدة', route('relief.aid-history.update', $aidHistory), 'PUT'));
    }

    public function update(StoreAidHistoryRequest $request, AidHistory $aidHistory): RedirectResponse
    {
        $old = $aidHistory->toArray();
        $aidHistory->update($request->validated());
        $this->activityLog->log('aid.updated.web', $aidHistory, $old, $aidHistory->toArray());

        return redirect()->route('relief.aid-history.index')->with('status', 'تم تحديث سجل المساعدة.');
    }

    public function destroy(AidHistory $aidHistory): RedirectResponse
    {
        $old = $aidHistory->toArray();
        $aidHistory->delete();
        $this->activityLog->log('aid.deleted.web', null, $old, null);

        return redirect()->route('relief.aid-history.index')->with('status', 'تم حذف السجل.');
    }

    private function formPayload(AidHistory $record, string $pageTitle, string $formAction, string $method): array
    {
        return [
            'record' => $record,
            'people' => Person::orderBy('first_name')->get(),
            'projects' => Project::orderBy('name')->get(),
            'pageTitle' => $pageTitle,
            'formAction' => $formAction,
            'method' => $method,
        ];
    }
}
