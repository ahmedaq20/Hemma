<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>تقرير التعليم</title>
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
  <h1>تقرير التعليم</h1>
  <p class="meta">تاريخ الطباعة: {{ now()->format('Y-m-d H:i') }}</p>

  <div class="cards">
    <div class="card">الطلاب: {{ number_format($summary['students']) }}</div>
    <div class="card">سجلات الحضور: {{ number_format($summary['attendance_records']) }}</div>
    <div class="card">الحاضرون: {{ number_format($summary['present_count']) }}</div>
    <div class="card">الغياب: {{ number_format($summary['absent_count']) }}</div>
    <div class="card">غياب بعذر: {{ number_format($summary['excused_count']) }}</div>
    <div class="card">النقلات: {{ number_format($summary['transfers']) }}</div>
  </div>

  <h2>كثافة الصفوف</h2>
  <table>
    <thead>
      <tr>
        <th>المدرسة</th><th>الصف</th><th>السعة</th><th>الطلاب</th><th>المتاح</th><th>الإشغال</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($room_density as $room)
        <tr>
          <td>{{ $room->school?->name ?? '-' }}</td>
          <td>{{ $room->name }}</td>
          <td>{{ $room->capacity }}</td>
          <td>{{ $room->students_count }}</td>
          <td>{{ $room->available_slots }}</td>
          <td>{{ $room->occupancy_rate }}%</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <h2>آخر النقلات</h2>
  <table>
    <thead>
      <tr>
        <th>الطالب</th><th>من صف</th><th>إلى صف</th><th>التاريخ</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($recent_transfers as $transfer)
        <tr>
          <td>{{ $transfer->student?->name_ar ?: $transfer->student?->name }}</td>
          <td>{{ $transfer->fromRoom?->name ?? '-' }}</td>
          <td>{{ $transfer->toRoom?->name ?? '-' }}</td>
          <td>{{ optional($transfer->transferred_at)->format('Y-m-d H:i') }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>

