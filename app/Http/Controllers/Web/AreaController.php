<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Relief\StoreAreaRequest;
use App\Models\Area;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AreaController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLog) {}

    public function index(): View
    {
        $areas = Area::withCount(['zones', 'users'])->orderBy('name')->get();
        $areasMapData = $areas->map(fn (Area $area) => [
            'id' => $area->id,
            'name' => $area->name,
            'boundary_coordinates' => $area->boundary_coordinates,
        ])->values()->all();

        return view('relief.areas.index', compact('areas', 'areasMapData'));
    }

    public function create(): View
    {
        return view('relief.areas.form', [
            'area' => new Area(),
            'pageTitle' => 'إضافة منطقة',
            'formAction' => route('relief.areas.store'),
            'method' => 'POST',
        ]);
    }

    public function store(StoreAreaRequest $request): RedirectResponse
    {
        $area = Area::create($this->normalizeAreaPayload($request->validated()));
        $this->activityLog->log('area.created.web', $area, null, $area->toArray());

        return redirect()->route('relief.areas.index')->with('status', 'تم إنشاء المنطقة.');
    }

    public function edit(Area $area): View
    {
        return view('relief.areas.form', [
            'area' => $area,
            'pageTitle' => 'تعديل المنطقة',
            'formAction' => route('relief.areas.update', $area),
            'method' => 'PUT',
        ]);
    }

    public function update(StoreAreaRequest $request, Area $area): RedirectResponse
    {
        $old = $area->toArray();
        $area->update($this->normalizeAreaPayload($request->validated()));
        $this->activityLog->log('area.updated.web', $area, $old, $area->toArray());

        return redirect()->route('relief.areas.index')->with('status', 'تم تحديث المنطقة.');
    }

    public function destroy(Area $area): RedirectResponse
    {
        $old = $area->toArray();
        $area->delete();
        $this->activityLog->log('area.deleted.web', null, $old, null);

        return redirect()->route('relief.areas.index')->with('status', 'تم حذف المنطقة.');
    }

    private function normalizeAreaPayload(array $payload): array
    {
        $coordinates = collect($payload['boundary_coordinates'] ?? [])
            ->map(function ($point) {
                $lat = isset($point[0]) ? (float) $point[0] : null;
                $lng = isset($point[1]) ? (float) $point[1] : null;

                return [$lat, $lng];
            })
            ->filter(fn ($point) => isset($point[0], $point[1]))
            ->values()
            ->all();

        $payload['boundary_coordinates'] = $coordinates ?: null;

        if (! empty($coordinates)) {
            $latAvg = collect($coordinates)->avg(fn ($point) => $point[0]);
            $lngAvg = collect($coordinates)->avg(fn ($point) => $point[1]);

            $payload['center_lat'] = isset($payload['center_lat'])
                ? (float) $payload['center_lat']
                : round((float) $latAvg, 7);

            $payload['center_lng'] = isset($payload['center_lng'])
                ? (float) $payload['center_lng']
                : round((float) $lngAvg, 7);
        } else {
            $payload['center_lat'] = null;
            $payload['center_lng'] = null;
        }

        return $payload;
    }
}
