<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Kitchens\StoreOrderRequest;
use App\Http\Requests\Kitchens\UpdateOrderRequest;
use App\Http\Requests\Kitchens\UpdateOrderStatusRequest;
use App\Models\Kitchen;
use App\Models\KitchenOrder;
use App\Models\KitchenResource;
use App\Services\KitchenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KitchenOrderController extends Controller
{
    public function __construct(private readonly KitchenService $kitchenService) {}

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'kitchen_id' => ['nullable', 'exists:kitchens,id'],
            'status' => ['nullable', 'in:pending,approved,delivered'],
        ]);

        return view('kitchens.orders.index', [
            'orders' => KitchenOrder::query()
                ->with(['kitchen', 'creator', 'deliverer', 'items.resource'])
                ->when($filters['kitchen_id'] ?? null, fn ($query, $kitchenId) => $query->where('kitchen_id', $kitchenId))
                ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
                ->latest()
                ->get(),
            'kitchens' => Kitchen::query()->orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
            'orderStatusLabels' => config('massar.order_status_labels'),
        ]);
    }

    public function create(): View
    {
        return view('kitchens.orders.form', $this->formPayload(
            new KitchenOrder(),
            'إضافة طلب مطبخ',
            route('kitchens.orders.store'),
            'POST'
        ));
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $this->kitchenService->storeOrder($request->validated(), $request->user());

        return redirect()->route('kitchens.orders.index')->with('status', 'تم إنشاء الطلب.');
    }

    public function edit(KitchenOrder $order): View
    {
        return view('kitchens.orders.form', $this->formPayload(
            $order->load('items'),
            'تعديل الطلب',
            route('kitchens.orders.update', $order),
            'PUT'
        ));
    }

    public function update(UpdateOrderRequest $request, KitchenOrder $order): RedirectResponse
    {
        $this->kitchenService->updateOrder($order, $request->validated());

        return redirect()->route('kitchens.orders.index')->with('status', 'تم تحديث الطلب.');
    }

    public function updateStatus(UpdateOrderStatusRequest $request, KitchenOrder $order): RedirectResponse
    {
        if ($request->input('status') === 'delivered') {
            $this->kitchenService->deliverOrder($order, $request->user());

            return redirect()->route('kitchens.orders.index')->with('status', 'تم تسليم الطلب وخصم المواد من المخزون.');
        }

        $this->kitchenService->updateOrder($order, [
            'kitchen_id' => $order->kitchen_id,
            'status' => $request->input('status'),
            'items' => $order->items()->get(['resource_id', 'quantity'])->toArray(),
            'notes' => $order->notes,
        ]);

        return redirect()->route('kitchens.orders.index')->with('status', 'تم تحديث حالة الطلب.');
    }

    public function destroy(KitchenOrder $order): RedirectResponse
    {
        $this->kitchenService->deleteOrder($order);

        return redirect()->route('kitchens.orders.index')->with('status', 'تم حذف الطلب.');
    }

    private function formPayload(KitchenOrder $order, string $pageTitle, string $formAction, string $method): array
    {
        return [
            'order' => $order,
            'kitchens' => Kitchen::query()->orderBy('name')->get(['id', 'name']),
            'resources' => KitchenResource::query()->orderBy('name')->get(['id', 'name', 'unit']),
            'orderStatuses' => ['pending', 'approved'],
            'orderStatusLabels' => config('massar.order_status_labels'),
            'pageTitle' => $pageTitle,
            'formAction' => $formAction,
            'method' => $method,
        ];
    }
}
