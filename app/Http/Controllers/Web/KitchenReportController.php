<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Kitchen;
use App\Models\KitchenResource;
use App\Services\KitchenReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KitchenReportController extends Controller
{
    public function __construct(private readonly KitchenReportService $kitchenReportService) {}

    public function index(Request $request): View
    {
        $filters = $this->validateFilters($request);

        return view('reports.kitchens.index', [
            'pageTitle' => 'تقارير المطابخ',
            'filters' => $filters,
            'kitchens' => Kitchen::query()->orderBy('name')->get(),
            'resources' => KitchenResource::query()->orderBy('name')->get(),
            'inventoryTypeLabels' => config('massar.inventory_log_type_labels'),
            'orderStatusLabels' => config('massar.order_status_labels'),
            ...$this->kitchenReportService->build($filters),
        ]);
    }

    public function print(Request $request): View
    {
        $filters = $this->validateFilters($request);

        return view('reports.kitchens.print', [
            'pageTitle' => 'طباعة تقارير المطابخ',
            'filters' => $filters,
            'inventoryTypeLabels' => config('massar.inventory_log_type_labels'),
            'orderStatusLabels' => config('massar.order_status_labels'),
            ...$this->kitchenReportService->build($filters),
        ]);
    }

    public function exportInventory(Request $request): StreamedResponse
    {
        $filters = $this->validateFilters($request);
        $report = $this->kitchenReportService->build($filters);

        return response()->streamDownload(function () use ($report) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['التاريخ', 'المطبخ', 'المادة', 'النوع', 'الكمية', 'الملاحظة']);

            foreach ($report['recent_inventory_logs'] as $log) {
                fputcsv($handle, [
                    $log->created_at?->format('Y-m-d H:i'),
                    $log->kitchen?->name,
                    $log->resource?->name,
                    $log->type,
                    $log->quantity,
                    $log->notes,
                ]);
            }

            fclose($handle);
        }, 'kitchens-inventory-report.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportOrders(Request $request): StreamedResponse
    {
        $filters = $this->validateFilters($request);
        $report = $this->kitchenReportService->build($filters);

        return response()->streamDownload(function () use ($report) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['رقم الطلب', 'المطبخ', 'الحالة', 'عدد المواد', 'تاريخ الإنشاء', 'تاريخ التسليم']);

            foreach ($report['recent_orders'] as $order) {
                fputcsv($handle, [
                    $order->id,
                    $order->kitchen?->name,
                    $order->status,
                    $order->items->count(),
                    $order->created_at?->format('Y-m-d H:i'),
                    $order->delivered_at?->format('Y-m-d H:i'),
                ]);
            }

            fclose($handle);
        }, 'kitchens-orders-report.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportConsumption(Request $request): StreamedResponse
    {
        $filters = $this->validateFilters($request);
        $report = $this->kitchenReportService->build($filters);

        return response()->streamDownload(function () use ($report) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['المادة', 'الوحدة', 'الاستهلاك']);

            foreach ($report['consumption_by_resource'] as $row) {
                fputcsv($handle, [
                    $row->resource_name,
                    $row->resource_unit,
                    $row->consumed,
                ]);
            }

            fclose($handle);
        }, 'kitchens-consumption-report.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function validateFilters(Request $request): array
    {
        return $request->validate([
            'kitchen_id' => ['nullable', 'exists:kitchens,id'],
            'resource_id' => ['nullable', 'exists:resources,id'],
            'type' => ['nullable', 'in:in,out'],
            'order_status' => ['nullable', 'in:pending,approved,delivered'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);
    }
}

