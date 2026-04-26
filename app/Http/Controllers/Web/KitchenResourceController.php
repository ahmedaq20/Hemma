<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Kitchens\StoreCatalogResourceRequest;
use App\Http\Requests\Kitchens\UpdateCatalogResourceRequest;
use App\Models\KitchenResource;
use App\Services\KitchenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KitchenResourceController extends Controller
{
    public function __construct(private readonly KitchenService $kitchenService) {}

    public function index(): View
    {
        return view('kitchens.resources.index', [
            'resources' => KitchenResource::query()
                ->withCount(['kitchens', 'orderItems'])
                ->orderBy('name')
                ->get(),
            'resourceTypeLabels' => config('massar.kitchen_resource_type_labels'),
        ]);
    }

    public function create(): View
    {
        return view('kitchens.resources.form', $this->formPayload(
            new KitchenResource(),
            'إضافة مادة',
            route('kitchens.resources.store'),
            'POST'
        ));
    }

    public function store(StoreCatalogResourceRequest $request): RedirectResponse
    {
        $this->kitchenService->storeCatalogResource($request->validated());

        return redirect()->route('kitchens.resources.index')->with('status', 'تم إنشاء المادة.');
    }

    public function edit(KitchenResource $resource): View
    {
        return view('kitchens.resources.form', $this->formPayload(
            $resource,
            'تعديل المادة',
            route('kitchens.resources.update', $resource),
            'PUT'
        ));
    }

    public function update(UpdateCatalogResourceRequest $request, KitchenResource $resource): RedirectResponse
    {
        $this->kitchenService->updateCatalogResource($resource, $request->validated());

        return redirect()->route('kitchens.resources.index')->with('status', 'تم تحديث المادة.');
    }

    public function destroy(KitchenResource $resource): RedirectResponse
    {
        $this->kitchenService->deleteCatalogResource($resource);

        return redirect()->route('kitchens.resources.index')->with('status', 'تم حذف المادة.');
    }

    private function formPayload(KitchenResource $resource, string $pageTitle, string $formAction, string $method): array
    {
        return [
            'resource' => $resource,
            'resourceTypes' => config('massar.kitchen_resource_types', ['food', 'tools', 'fuel', 'other']),
            'resourceTypeLabels' => config('massar.kitchen_resource_type_labels'),
            'pageTitle' => $pageTitle,
            'formAction' => $formAction,
            'method' => $method,
        ];
    }
}

