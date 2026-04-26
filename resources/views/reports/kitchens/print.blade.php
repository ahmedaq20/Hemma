<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>تقرير المطابخ</title>
  <style>
    body { font-family: Tahoma, sans-serif; margin: 24px; }
    h1, h2 { margin: 0 0 12px; }
    .meta { margin-bottom: 16px; color: #555; }
    table { width: 100%; border-collapse: collapse; margin-top: 16px; }
    th, td { border: 1px solid #ddd; padding: 8px; font-size: 13px; text-align: right; }
    th { background: #f7f7f7; }
    .cards { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 16px; }
    .card { border: 1px solid #ddd; padding: 10px 12px; min-width: 180px; }
  </style>
</head>
<body onload="window.print()">
  <h1>تقرير المطابخ</h1>
  <p class="meta">تاريخ الطباعة: {{ now()->format('Y-m-d H:i') }}</p>

  <div class="cards">
    <div class="card">عدد المطابخ: {{ number_format($summary['kitchens']) }}</div>
    <div class="card">الإدخال: {{ number_format((float) $summary['inventory_in'], 2, '.', '') }}</div>
    <div class="card">الصرف: {{ number_format((float) $summary['inventory_out'], 2, '.', '') }}</div>
    <div class="card">إجمالي الطلبات: {{ number_format($summary['orders_total']) }}</div>
    <div class="card">طلبات مسلّمة: {{ number_format($summary['orders_delivered']) }}</div>
    <div class="card">تنبيهات نقص المخزون: {{ number_format($summary['low_stock_items']) }}</div>
  </div>

  <h2>أحدث الطلبات</h2>
  <table>
    <thead>
      <tr><th>#</th><th>المطبخ</th><th>الحالة</th><th>الإنشاء</th><th>التسليم</th></tr>
    </thead>
    <tbody>
      @foreach ($recent_orders as $order)
        <tr>
          <td>{{ $order->id }}</td>
          <td>{{ $order->kitchen?->name ?? '-' }}</td>
          <td>{{ $orderStatusLabels[$order->status] ?? $order->status }}</td>
          <td>{{ $order->created_at?->format('Y-m-d H:i') }}</td>
          <td>{{ $order->delivered_at?->format('Y-m-d H:i') ?? '-' }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <h2>الرصيد الحالي</h2>
  <table>
    <thead>
      <tr><th>المطبخ</th><th>المادة</th><th>الرصيد</th><th>الوحدة</th></tr>
    </thead>
    <tbody>
      @foreach ($stocks as $kitchen)
        @foreach ($kitchen->resources as $resource)
          <tr>
            <td>{{ $kitchen->name }}</td>
            <td>{{ $resource->name }}</td>
            <td>{{ number_format((float) $resource->pivot->quantity, 2, '.', '') }}</td>
            <td>{{ $resource->unit }}</td>
          </tr>
        @endforeach
      @endforeach
    </tbody>
  </table>

  <h2>تنبيهات نقص المخزون</h2>
  <table>
    <thead>
      <tr><th>المطبخ</th><th>المادة</th><th>الرصيد</th><th>حد التنبيه</th><th>الوحدة</th></tr>
    </thead>
    <tbody>
      @foreach ($low_stock_alerts as $alert)
        <tr>
          <td>{{ $alert->kitchen_name }}</td>
          <td>{{ $alert->resource_name }}</td>
          <td>{{ number_format((float) $alert->quantity, 2, '.', '') }}</td>
          <td>{{ number_format((float) $alert->minimum_quantity, 2, '.', '') }}</td>
          <td>{{ $alert->resource_unit }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <h2>معدل الاستهلاك اليومي ({{ $consumption_period_days }} يوم)</h2>
  <table>
    <thead>
      <tr><th>المادة</th><th>الوحدة</th><th>إجمالي الصرف</th><th>المعدل اليومي</th></tr>
    </thead>
    <tbody>
      @foreach ($avg_daily_consumption as $row)
        <tr>
          <td>{{ $row->resource_name }}</td>
          <td>{{ $row->resource_unit }}</td>
          <td>{{ number_format((float) $row->total_out, 2, '.', '') }}</td>
          <td>{{ number_format((float) $row->avg_daily, 2, '.', '') }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
