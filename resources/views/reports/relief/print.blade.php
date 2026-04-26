<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>طباعة تقرير الإغاثة</title>
  <style>
    body { font-family: Arial, sans-serif; direction: rtl; margin: 24px; color: #222; }
    h1,h2,h3 { margin: 0 0 12px; }
    .meta { color: #666; margin-bottom: 20px; }
    .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 24px; }
    .card { border: 1px solid #ddd; border-radius: 8px; padding: 16px; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: right; }
    th { background: #f4f4f4; }
    .section { margin-top: 24px; }
    @media print {
      .no-print { display: none; }
      body { margin: 0; }
    }
  </style>
</head>
<body>
  <div class="no-print" style="margin-bottom: 16px;">
    <button onclick="window.print()">طباعة</button>
  </div>

  <h1>تقرير الإغاثة</h1>
  <div class="meta">تاريخ الطباعة: {{ now()->format('Y-m-d H:i') }}</div>

  <div class="grid">
    <div class="card"><strong>المستفيدون</strong><div>{{ number_format($summary['beneficiaries']) }}</div></div>
    <div class="card"><strong>المنسبون</strong><div>{{ number_format($summary['assigned_beneficiaries']) }}</div></div>
    <div class="card"><strong>المسلَّم لهم</strong><div>{{ number_format($summary['delivered_beneficiaries']) }}</div></div>
    <div class="card"><strong>سجلات التسليم</strong><div>{{ number_format($summary['delivery_records']) }}</div></div>
    <div class="card"><strong>المشاريع المفتوحة</strong><div>{{ number_format($summary['open_projects']) }}</div></div>
    <div class="card"><strong>المشاريع المغلقة</strong><div>{{ number_format($summary['closed_projects']) }}</div></div>
  </div>

  <div class="section">
    <h2>أداء المشاريع</h2>
    <table>
      <thead>
        <tr>
          <th>المشروع</th>
          <th>الدورة</th>
          <th>الحالة</th>
          <th>المنسبون</th>
          <th>المسلَّم لهم</th>
          <th>المتبقي</th>
          <th>نسبة الإنجاز</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($project_performance as $project)
          <tr>
            <td>{{ $project->name }}</td>
            <td>{{ $project->cycle?->name ?? '-' }}</td>
            <td>{{ $projectStatusLabels[$project->status] ?? $project->status }}</td>
            <td>{{ $project->assigned_count }}</td>
            <td>{{ $project->delivered_count }}</td>
            <td>{{ $project->remaining_count }}</td>
            <td>{{ $project->delivery_rate }}%</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="section">
    <h2>التسليم حسب الموظف</h2>
    <table>
      <thead>
        <tr>
          <th>الموظف</th>
          <th>عدد المستفيدين</th>
          <th>عدد عمليات التسليم</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($delivery_by_user as $row)
          <tr>
            <td>{{ $row->user_name }}</td>
            <td>{{ $row->beneficiaries_count }}</td>
            <td>{{ $row->deliveries_count }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</body>
</html>
