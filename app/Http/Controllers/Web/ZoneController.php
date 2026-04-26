<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Relief\StoreZoneRequest;
use App\Models\Area;
use App\Models\Zone;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ZoneController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLog) {}

    public function index(): View
    {
        return view('relief.zones.index', [
            'zones' => Zone::with('area')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('relief.zones.form', [
            'zone' => new Zone(),
            'areas' => Area::orderBy('name')->get(),
            'pageTitle' => 'إضافة حي',
            'formAction' => route('relief.zones.store'),
            'method' => 'POST',
        ]);
    }

    public function store(StoreZoneRequest $request): RedirectResponse
    {
        $zone = Zone::create($request->validated());
        $this->activityLog->log('zone.created.web', $zone, null, $zone->toArray());

        return redirect()->route('relief.zones.index')->with('status', 'تم إنشاء الحي.');
    }

    public function edit(Zone $zone): View
    {
        return view('relief.zones.form', [
            'zone' => $zone,
            'areas' => Area::orderBy('name')->get(),
            'pageTitle' => 'تعديل الحي',
            'formAction' => route('relief.zones.update', $zone),
            'method' => 'PUT',
        ]);
    }

    public function update(StoreZoneRequest $request, Zone $zone): RedirectResponse
    {
        $old = $zone->toArray();
        $zone->update($request->validated());
        $this->activityLog->log('zone.updated.web', $zone, $old, $zone->toArray());

        return redirect()->route('relief.zones.index')->with('status', 'تم تحديث الحي.');
    }

    public function destroy(Zone $zone): RedirectResponse
    {
        $old = $zone->toArray();
        $zone->delete();
        $this->activityLog->log('zone.deleted.web', null, $old, null);

        return redirect()->route('relief.zones.index')->with('status', 'تم حذف الحي.');
    }
}
