<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Kitchens\StoreInventoryLogRequest;
use App\Http\Requests\Kitchens\UpdateStockThresholdRequest;
use App\Models\InventoryLog;
use App\Models\Kitchen;
use App\Models\KitchenResource;
use App\Services\KitchenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryLogController extends Controller
{
    public function __construct(private readonly KitchenService $kitchenService) {}

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'kitchen_id' => ['nullable', 'exists:kitchens,id'],
            'resource_id' => ['nullable', 'exists:resources,id'],
            'type' => ['nullable', 'in:in,out'],
        ]);

        return view('kitchens.inventory-logs.index', [
            'logs' => InventoryLog::query()
                ->with(['kitchen', 'resource', 'creator'])
                ->when($filters['kitchen_id'] ?? null, fn ($query, $kitchenId) => $query->where('kitchen_id', $kitchenId))
                ->when($filters['resource_id'] ?? null, fn ($query, $resourceId) => $query->where('resource_id', $resourceId))
                ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
                ->latest()
                ->get(),
            'kitchens' => Kitchen::query()->orderBy('name')->get(['id', 'name']),
            'resources' => KitchenResource::query()->orderBy('name')->get(['id', 'name']),
            'inventoryTypeLabels' => config('massar.inventory_log_type_labels'),
            'filters' => $filters,
            'stocks' => $this->stockSnapshot(),
        ]);
    }

    public function create(): View
    {
        return view('kitchens.inventory-logs.form', [
            'pageTitle' => 'إضافة حركة مخزون',
            'formAction' => route('kitchens.inventory-logs.store'),
            'kitchens' => Kitchen::query()->orderBy('name')->get(['id', 'name']),
            'resources' => KitchenResource::query()->orderBy('name')->get(['id', 'name', 'unit']),
            'types' => config('massar.inventory_log_types', ['in', 'out']),
            'typeLabels' => config('massar.inventory_log_type_labels'),
        ]);
    }

    public function store(StoreInventoryLogRequest $request): RedirectResponse
    {
        $this->kitchenService->storeInventoryLog($request->validated(), $request->user());

        return redirect()->route('kitchens.inventory-logs.index')->with('status', 'تم حفظ حركة المخزون.');
    }

    public function updateThreshold(UpdateStockThresholdRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->kitchenService->updateStockThreshold(
            (int) $data['kitchen_id'],
            (int) $data['resource_id'],
            (float) $data['minimum_quantity'],
            $request->user()
        );

        return redirect()->route('kitchens.inventory-logs.index', $request->query())
            ->with('status', 'تم تحديث حد التنبيه للمخزون.');
    }

    private function stockSnapshot()
    {
        return Kitchen::query()
            ->with(['resources' => fn ($query) => $query->orderBy('name')])
            ->orderBy('name')
            ->get();
    }
}
