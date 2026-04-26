<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Relief\DeliverProjectAidRequest;
use App\Models\AidHistory;
use App\Models\Person;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AssignmentCheckController extends Controller
{
    public function __construct(private readonly ProjectService $projectService) {}

    public function __invoke(Request $request): View
    {
        $assignmentLookup = null;
        $assignmentLookupMessage = null;
        $idNumber = preg_replace('/\D+/', '', (string) $request->query('id_number', ''));

        if ($idNumber !== '') {
            $assignmentLookup = Person::with([
                'area',
                'zone',
                'projects' => fn ($query) => $query
                    ->with('cycle')
                    ->withPivot('created_at')
                    ->orderByDesc('project_person.created_at'),
            ])
                ->withCount('projects')
                ->where('id_number', $idNumber)
                ->first();

            if (! $assignmentLookup) {
                $assignmentLookupMessage = 'لم يتم العثور على مستفيد بهذا الرقم.';
            } else {
                $deliveries = AidHistory::query()
                    ->where('person_id', $assignmentLookup->id)
                    ->whereIn('project_id', $assignmentLookup->projects->pluck('id'))
                    ->get()
                    ->keyBy('project_id');

                $assignmentLookup->setRelation('deliveries', $deliveries);
            }
        }

        return view('relief.assignment-check.index', [
            'pageTitle' => 'فحص التنسيب والتسليم',
            'assignmentLookup' => $assignmentLookup,
            'assignmentLookupMessage' => $assignmentLookupMessage,
            'assignmentLookupIdNumber' => $idNumber,
            'personStatusLabels' => config('massar.person_status_labels'),
            'projectStatusLabels' => config('massar.project_status_labels'),
        ]);
    }

    public function deliver(DeliverProjectAidRequest $request): RedirectResponse
    {
        abort_unless($request->user()?->can('deliver-project-aid'), 403);

        $person = Person::findOrFail($request->integer('person_id'));
        $project = Project::findOrFail($request->integer('project_id'));

        $this->projectService->deliverAssignedProjectAid($project, $person, [
            'quantity' => $request->input('quantity', 1),
        ]);

        return redirect()
            ->route('relief.assignment-check', ['id_number' => $person->id_number])
            ->with('status', 'تم تسجيل تسليم المشروع للمستفيد.');
    }
}
