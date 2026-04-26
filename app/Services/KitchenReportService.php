<?php

namespace App\Services;

use App\Models\InventoryLog;
use App\Models\Kitchen;
use App\Models\KitchenOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class KitchenReportService
{
    public function build(array $filters): array
    {
        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;

        $inventoryLogs = InventoryLog::query()
            ->with(['kitchen', 'resource'])
            ->when($filters['kitchen_id'] ?? null, fn ($query, $kitchenId) => $query->where('kitchen_id', $kitchenId))
            ->when($filters['resource_id'] ?? null, fn ($query, $resourceId) => $query->where('resource_id', $resourceId))
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->when($dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('created_at', '<=', $dateTo));

        $orders = KitchenOrder::query()
            ->with(['kitchen', 'items.resource', 'creator', 'deliverer'])
            ->when($filters['kitchen_id'] ?? null, fn ($query, $kitchenId) => $query->where('kitchen_id', $kitchenId))
            ->when($filters['order_status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('created_at', '<=', $dateTo));

        $stocks = Kitchen::query()
            ->with(['resources' => fn ($query) => $query->orderBy('name')])
            ->when($filters['kitchen_id'] ?? null, fn ($query, $kitchenId) => $query->where('id', $kitchenId))
            ->orderBy('name')
            ->get();

        $summary = [
            'kitchens' => Kitchen::count(),
            'inventory_in' => (clone $inventoryLogs)->where('type', 'in')->sum('quantity'),
            'inventory_out' => (clone $inventoryLogs)->where('type', 'out')->sum('quantity'),
            'orders_total' => (clone $orders)->count(),
            'orders_pending' => (clone $orders)->where('status', 'pending')->count(),
            'orders_approved' => (clone $orders)->where('status', 'approved')->count(),
            'orders_delivered' => (clone $orders)->where('status', 'delivered')->count(),
        ];

        $lowStockAlerts = DB::table('kitchen_resources')
            ->join('kitchens', 'kitchens.id', '=', 'kitchen_resources.kitchen_id')
            ->join('resources', 'resources.id', '=', 'kitchen_resources.resource_id')
            ->selectRaw('kitchens.id as kitchen_id, kitchens.name as kitchen_name, resources.id as resource_id, resources.name as resource_name, resources.unit as resource_unit, kitchen_resources.quantity, kitchen_resources.minimum_quantity')
            ->where('kitchen_resources.minimum_quantity', '>', 0)
            ->whereColumn('kitchen_resources.quantity', '<=', 'kitchen_resources.minimum_quantity')
            ->when($filters['kitchen_id'] ?? null, fn ($query, $kitchenId) => $query->where('kitchens.id', $kitchenId))
            ->when($filters['resource_id'] ?? null, fn ($query, $resourceId) => $query->where('resources.id', $resourceId))
            ->orderBy('kitchens.name')
            ->orderBy('resources.name')
            ->get();

        $summary['low_stock_items'] = $lowStockAlerts->count();

        $ordersByKitchen = (clone $orders)
            ->select('kitchen_id', DB::raw('COUNT(*) as total'))
            ->groupBy('kitchen_id')
            ->with('kitchen:id,name')
            ->get();

        $consumptionByResource = InventoryLog::query()
            ->join('resources', 'resources.id', '=', 'inventory_logs.resource_id')
            ->selectRaw('resources.name as resource_name, resources.unit as resource_unit, SUM(CASE WHEN inventory_logs.type = "out" THEN inventory_logs.quantity ELSE 0 END) as consumed')
            ->when($filters['kitchen_id'] ?? null, fn ($query, $kitchenId) => $query->where('inventory_logs.kitchen_id', $kitchenId))
            ->when($dateFrom, fn ($query) => $query->whereDate('inventory_logs.created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('inventory_logs.created_at', '<=', $dateTo))
            ->groupBy('resources.name', 'resources.unit')
            ->orderByDesc('consumed')
            ->limit(15)
            ->get();

        $inventoryTimeline = InventoryLog::query()
            ->selectRaw('DATE(created_at) as date')
            ->selectRaw('SUM(CASE WHEN type = "in" THEN quantity ELSE 0 END) as total_in')
            ->selectRaw('SUM(CASE WHEN type = "out" THEN quantity ELSE 0 END) as total_out')
            ->when($filters['kitchen_id'] ?? null, fn ($query, $kitchenId) => $query->where('kitchen_id', $kitchenId))
            ->when($dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('created_at', '<=', $dateTo))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $periodStart = $dateFrom ? Carbon::parse($dateFrom) : now()->copy()->subDays(29)->startOfDay();
        $periodEnd = $dateTo ? Carbon::parse($dateTo) : now()->copy()->endOfDay();
        $periodDays = max(1, $periodStart->startOfDay()->diffInDays($periodEnd->startOfDay()) + 1);

        $avgDailyConsumption = InventoryLog::query()
            ->join('resources', 'resources.id', '=', 'inventory_logs.resource_id')
            ->selectRaw('resources.id as resource_id, resources.name as resource_name, resources.unit as resource_unit, SUM(inventory_logs.quantity) as total_out, COUNT(DISTINCT DATE(inventory_logs.created_at)) as active_days')
            ->where('inventory_logs.type', 'out')
            ->when($filters['kitchen_id'] ?? null, fn ($query, $kitchenId) => $query->where('inventory_logs.kitchen_id', $kitchenId))
            ->when($filters['resource_id'] ?? null, fn ($query, $resourceId) => $query->where('inventory_logs.resource_id', $resourceId))
            ->when($dateFrom, fn ($query) => $query->whereDate('inventory_logs.created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('inventory_logs.created_at', '<=', $dateTo))
            ->groupBy('resources.id', 'resources.name', 'resources.unit')
            ->orderByDesc('total_out')
            ->limit(20)
            ->get()
            ->map(function ($row) use ($periodDays) {
                $totalOut = (float) $row->total_out;
                $row->avg_daily = $totalOut / $periodDays;

                return $row;
            });

        return [
            'summary' => $summary,
            'stocks' => $stocks,
            'recent_orders' => (clone $orders)->latest()->limit(25)->get(),
            'recent_inventory_logs' => (clone $inventoryLogs)->latest()->limit(50)->get(),
            'orders_by_kitchen' => $ordersByKitchen,
            'consumption_by_resource' => $consumptionByResource,
            'avg_daily_consumption' => $avgDailyConsumption,
            'low_stock_alerts' => $lowStockAlerts,
            'consumption_period_days' => $periodDays,
            'inventory_timeline' => $inventoryTimeline,
            'charts' => [
                'orders' => [
                    'labels' => $ordersByKitchen->map(fn ($row) => $row->kitchen?->name ?? '-')->values()->all(),
                    'totals' => $ordersByKitchen->pluck('total')->map(fn ($value) => (int) $value)->values()->all(),
                ],
                'consumption' => [
                    'labels' => $consumptionByResource->pluck('resource_name')->values()->all(),
                    'values' => $consumptionByResource->pluck('consumed')->map(fn ($value) => (float) $value)->values()->all(),
                ],
                'inventory' => [
                    'labels' => $inventoryTimeline->pluck('date')->values()->all(),
                    'in' => $inventoryTimeline->pluck('total_in')->map(fn ($value) => (float) $value)->values()->all(),
                    'out' => $inventoryTimeline->pluck('total_out')->map(fn ($value) => (float) $value)->values()->all(),
                ],
            ],
        ];
    }
}
