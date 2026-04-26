<?php

namespace App\Services;

use App\Models\AidHistory;
use App\Models\InventoryLog;
use App\Models\KitchenOrder;
use App\Models\Message;
use App\Models\StudentAttendance;
use Illuminate\Support\Collection;

class ReportCenterService
{
    public function build(array $filters): array
    {
        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;

        $reliefCount = AidHistory::query()
            ->when($dateFrom, fn ($query) => $query->whereDate('delivered_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('delivered_at', '<=', $dateTo))
            ->count();

        $educationCount = StudentAttendance::query()
            ->when($dateFrom, fn ($query) => $query->whereDate('attendance_date', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('attendance_date', '<=', $dateTo))
            ->count();

        $kitchensDeliveredCount = KitchenOrder::query()
            ->where('status', 'delivered')
            ->when($dateFrom, fn ($query) => $query->whereDate('delivered_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('delivered_at', '<=', $dateTo))
            ->count();

        $inventoryMovementsCount = InventoryLog::query()
            ->when($dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('created_at', '<=', $dateTo))
            ->count();

        $messagesCount = Message::query()
            ->when($dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('created_at', '<=', $dateTo))
            ->count();

        $recentActivities = $this->recentActivities($dateFrom, $dateTo);
        $timeline = $this->timeline($dateFrom, $dateTo);

        return [
            'summary' => [
                'relief_deliveries' => $reliefCount,
                'education_attendance' => $educationCount,
                'kitchens_delivered_orders' => $kitchensDeliveredCount,
                'kitchens_inventory_movements' => $inventoryMovementsCount,
                'messages' => $messagesCount,
                'total_operations' => $reliefCount + $educationCount + $kitchensDeliveredCount + $inventoryMovementsCount + $messagesCount,
            ],
            'recent_activities' => $recentActivities,
            'timeline' => $timeline,
            'charts' => [
                'domains' => [
                    'labels' => ['الإغاثة', 'التعليم', 'المطابخ (طلبات)', 'المطابخ (مخزون)', 'المراسلات'],
                    'values' => [$reliefCount, $educationCount, $kitchensDeliveredCount, $inventoryMovementsCount, $messagesCount],
                ],
                'timeline' => [
                    'labels' => $timeline->pluck('date')->values()->all(),
                    'relief' => $timeline->pluck('relief')->values()->all(),
                    'education' => $timeline->pluck('education')->values()->all(),
                    'kitchens_orders' => $timeline->pluck('kitchens_orders')->values()->all(),
                    'kitchens_inventory' => $timeline->pluck('kitchens_inventory')->values()->all(),
                    'messages' => $timeline->pluck('messages')->values()->all(),
                ],
            ],
        ];
    }

    private function recentActivities(?string $dateFrom, ?string $dateTo): Collection
    {
        $relief = AidHistory::query()
            ->with(['person', 'project'])
            ->when($dateFrom, fn ($query) => $query->whereDate('delivered_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('delivered_at', '<=', $dateTo))
            ->latest('delivered_at')
            ->limit(20)
            ->get()
            ->map(fn (AidHistory $item) => [
                'domain' => 'الإغاثة',
                'action' => 'تسليم مساعدة',
                'details' => ($item->person?->full_name ?? 'مستفيد').' - '.($item->project?->name ?? 'مشروع'),
                'occurred_at' => $item->delivered_at ?? $item->created_at,
            ]);

        $education = StudentAttendance::query()
            ->with(['student', 'school'])
            ->when($dateFrom, fn ($query) => $query->whereDate('attendance_date', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('attendance_date', '<=', $dateTo))
            ->latest('updated_at')
            ->limit(20)
            ->get()
            ->map(fn (StudentAttendance $item) => [
                'domain' => 'التعليم',
                'action' => 'تسجيل حضور',
                'details' => ($item->student?->name_ar ?: $item->student?->name).' - '.($item->school?->name ?? 'مدرسة'),
                'occurred_at' => $item->updated_at ?? $item->created_at,
            ]);

        $kitchenOrders = KitchenOrder::query()
            ->with('kitchen')
            ->where('status', 'delivered')
            ->when($dateFrom, fn ($query) => $query->whereDate('delivered_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('delivered_at', '<=', $dateTo))
            ->latest('delivered_at')
            ->limit(20)
            ->get()
            ->map(fn (KitchenOrder $item) => [
                'domain' => 'المطابخ',
                'action' => 'تسليم طلب',
                'details' => ($item->kitchen?->name ?? 'مطبخ').' - طلب #'.$item->id,
                'occurred_at' => $item->delivered_at ?? $item->updated_at,
            ]);

        $inventory = InventoryLog::query()
            ->with(['kitchen', 'resource'])
            ->when($dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('created_at', '<=', $dateTo))
            ->latest('created_at')
            ->limit(20)
            ->get()
            ->map(fn (InventoryLog $item) => [
                'domain' => 'المطابخ',
                'action' => $item->type === 'in' ? 'إدخال مخزون' : 'صرف مخزون',
                'details' => ($item->kitchen?->name ?? 'مطبخ').' - '.($item->resource?->name ?? 'مادة'),
                'occurred_at' => $item->created_at,
            ]);

        $messages = Message::query()
            ->with('sender')
            ->when($dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('created_at', '<=', $dateTo))
            ->latest('created_at')
            ->limit(20)
            ->get()
            ->map(fn (Message $item) => [
                'domain' => 'المراسلات',
                'action' => 'إرسال رسالة',
                'details' => ($item->sender?->name ?? 'مستخدم').' - '.$item->subject,
                'occurred_at' => $item->created_at,
            ]);

        return collect()
            ->merge($relief)
            ->merge($education)
            ->merge($kitchenOrders)
            ->merge($inventory)
            ->merge($messages)
            ->sortByDesc('occurred_at')
            ->take(50)
            ->values();
    }

    private function timeline(?string $dateFrom, ?string $dateTo): Collection
    {
        $relief = AidHistory::query()
            ->selectRaw('DATE(delivered_at) as date, COUNT(*) as total')
            ->when($dateFrom, fn ($query) => $query->whereDate('delivered_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('delivered_at', '<=', $dateTo))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $education = StudentAttendance::query()
            ->selectRaw('DATE(attendance_date) as date, COUNT(*) as total')
            ->when($dateFrom, fn ($query) => $query->whereDate('attendance_date', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('attendance_date', '<=', $dateTo))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $kitchenOrders = KitchenOrder::query()
            ->where('status', 'delivered')
            ->selectRaw('DATE(delivered_at) as date, COUNT(*) as total')
            ->when($dateFrom, fn ($query) => $query->whereDate('delivered_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('delivered_at', '<=', $dateTo))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $kitchenInventory = InventoryLog::query()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->when($dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('created_at', '<=', $dateTo))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $messages = Message::query()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->when($dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('created_at', '<=', $dateTo))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $dates = collect()
            ->merge($relief->keys())
            ->merge($education->keys())
            ->merge($kitchenOrders->keys())
            ->merge($kitchenInventory->keys())
            ->merge($messages->keys())
            ->unique()
            ->sort()
            ->values();

        return $dates->map(fn ($date) => [
            'date' => $date,
            'relief' => (int) ($relief[$date] ?? 0),
            'education' => (int) ($education[$date] ?? 0),
            'kitchens_orders' => (int) ($kitchenOrders[$date] ?? 0),
            'kitchens_inventory' => (int) ($kitchenInventory[$date] ?? 0),
            'messages' => (int) ($messages[$date] ?? 0),
        ]);
    }
}

