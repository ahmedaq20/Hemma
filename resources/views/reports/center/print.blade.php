<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>مركز التقارير الموحد</title>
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
  <h1>مركز التقارير الموحد</h1>
  <p class="meta">تاريخ الطباعة: {{ now()->format('Y-m-d H:i') }}</p>

  <div class="cards">
    <div class="card">عمليات الإغاثة: {{ number_format($summary['relief_deliveries']) }}</div>
    <div class="card">عمليات التعليم: {{ number_format($summary['education_attendance']) }}</div>
    <div class="card">طلبات المطابخ المسلمة: {{ number_format($summary['kitchens_delivered_orders']) }}</div>
    <div class="card">حركات مخزون المطابخ: {{ number_format($summary['kitchens_inventory_movements']) }}</div>
    <div class="card">المراسلات: {{ number_format($summary['messages']) }}</div>
    <div class="card">إجمالي العمليات: {{ number_format($summary['total_operations']) }}</div>
  </div>

  <h2>آخر الأنشطة</h2>
  <table>
    <thead>
      <tr>
        <th>النطاق</th>
        <th>النشاط</th>
        <th>التفاصيل</th>
        <th>وقت التنفيذ</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($recent_activities as $activity)
        <tr>
          <td>{{ $activity['domain'] }}</td>
          <td>{{ $activity['action'] }}</td>
          <td>{{ $activity['details'] }}</td>
          <td>{{ optional($activity['occurred_at'])->format('Y-m-d H:i') }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
