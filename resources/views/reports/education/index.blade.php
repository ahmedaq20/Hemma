@extends('layouts.app')

@php($pageTitle = 'تقارير التعليم')

@section('content')
<div class="row g-6">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
          <h5 class="mb-1">تقارير التعليم التشغيلية</h5>
          <p class="mb-0 text-muted">متابعة الحضور، النقل بين الصفوف، وكثافة الصفوف/الشُعب مع فلاتر مرنة.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('education.reports.export-attendance', request()->query()) }}" class="btn btn-label-secondary">تصدير الحضور CSV</a>
          <a href="{{ route('education.reports.export-transfers', request()->query()) }}" class="btn btn-label-secondary">تصدير النقلات CSV</a>
          <a href="{{ route('education.reports.export-density', request()->query()) }}" class="btn btn-label-secondary">تصدير الكثافة CSV</a>
          <a href="{{ route('education.reports.print', request()->query()) }}" class="btn btn-primary" target="_blank">نسخة طباعة / PDF</a>
        </div>
      </div>
      <div class="card-body">
        <form method="GET" action="{{ route('education.reports.index') }}" class="row g-4">
          <div class="col-md-3">
            <label class="form-label">المدرسة</label>
            <select class="form-select" name="school_id" id="filter-school">
              <option value="">الكل</option>
              @foreach ($schools as $school)
                <option value="{{ $school->id }}" @selected(($filters['school_id'] ?? null) == $school->id)>{{ $school->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">الصف</label>
            <select class="form-select" name="room_id" id="filter-room">
              <option value="">الكل</option>
              @foreach ($rooms as $room)
                <option value="{{ $room->id }}" data-school-id="{{ $room->school_id }}" @selected(($filters['room_id'] ?? null) == $room->id)>{{ $room->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">الشعبة</label>
            <select class="form-select" name="section_id" id="filter-section">
              <option value="">الكل</option>
              @foreach ($sections as $section)
                <option value="{{ $section->id }}" data-room-id="{{ $section->room_id }}" @selected(($filters['section_id'] ?? null) == $section->id)>{{ $section->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-1">
            <label class="form-label">من</label>
            <input type="date" class="form-control" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
          </div>
          <div class="col-md-1">
            <label class="form-label">إلى</label>
            <input type="date" class="form-control" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
          </div>
          <div class="col-md-1 d-grid">
            <label class="form-label">&nbsp;</label>
            <button class="btn btn-primary" type="submit">تطبيق</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  @foreach ([
    ['label' => 'الطلاب', 'value' => $summary['students'], 'icon' => 'ti ti-users'],
    ['label' => 'سجلات الحضور', 'value' => $summary['attendance_records'], 'icon' => 'ti ti-calendar-check'],
    ['label' => 'الحاضرون', 'value' => $summary['present_count'], 'icon' => 'ti ti-user-check'],
    ['label' => 'الغياب', 'value' => $summary['absent_count'], 'icon' => 'ti ti-user-x'],
    ['label' => 'غياب بعذر', 'value' => $summary['excused_count'], 'icon' => 'ti ti-clipboard-text'],
    ['label' => 'النقلات', 'value' => $summary['transfers'], 'icon' => 'ti ti-switch-2'],
  ] as $card)
    <div class="col-md-6 col-xl-4">
      <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <span class="text-muted d-block">{{ $card['label'] }}</span>
            <h3 class="mb-0">{{ number_format($card['value']) }}</h3>
          </div>
          <i class="{{ $card['icon'] }} ti-lg text-primary"></i>
        </div>
      </div>
    </div>
  @endforeach

  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h5 class="mb-1">نسبة الحضور الإجمالية</h5>
            <p class="mb-0 text-muted">ضمن الفلاتر المحددة للفترة الحالية.</p>
          </div>
          <h2 class="mb-0">{{ $summary['present_rate'] }}%</h2>
        </div>
        <div class="progress mt-4" style="height: 10px;">
          <div class="progress-bar" role="progressbar" style="width: {{ min($summary['present_rate'], 100) }}%"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-8">
    <div class="card">
      <div class="card-header"><h5 class="mb-0">منحنى الحضور اليومي</h5></div>
      <div class="card-body"><div id="education-attendance-chart" style="min-height: 340px;"></div></div>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card">
      <div class="card-header"><h5 class="mb-0">إشغال الصفوف</h5></div>
      <div class="card-body"><div id="education-density-chart" style="min-height: 340px;"></div></div>
    </div>
  </div>

  <div class="col-xl-6">
    <div class="card massar-table-card">
      <div class="card-header"><h5 class="card-title mb-0">كثافة الصفوف</h5></div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-head-label="تقرير كثافة الصفوف" data-search-placeholder="ابحث عن صف">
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
      </div>
    </div>
  </div>
  <div class="col-xl-6">
    <div class="card massar-table-card">
      <div class="card-header"><h5 class="card-title mb-0">كثافة الشُعب</h5></div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-head-label="تقرير كثافة الشُعب" data-search-placeholder="ابحث عن شعبة">
          <thead>
            <tr>
              <th>المدرسة</th><th>الصف</th><th>الشعبة</th><th>السعة</th><th>الطلاب</th><th>الإشغال</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($section_density as $section)
              <tr>
                <td>{{ $section->room?->school?->name ?? '-' }}</td>
                <td>{{ $section->room?->name ?? '-' }}</td>
                <td>{{ $section->name }}</td>
                <td>{{ $section->effective_capacity }}</td>
                <td>{{ $section->students_count }}</td>
                <td>{{ $section->occupancy_rate }}%</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card massar-table-card">
      <div class="card-header"><h5 class="card-title mb-0">آخر النقلات</h5></div>
      <div class="table-responsive">
        <table class="table border-top massar-datatable" data-page-length="10" data-head-label="سجل النقلات" data-search-placeholder="ابحث في النقلات">
          <thead>
            <tr>
              <th>الطالب</th><th>من صف</th><th>إلى صف</th><th>التاريخ</th><th>السبب</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($recent_transfers as $transfer)
              <tr>
                <td>{{ $transfer->student?->name_ar ?: $transfer->student?->name }}</td>
                <td>{{ $transfer->fromRoom?->name ?? '-' }}</td>
                <td>{{ $transfer->toRoom?->name ?? '-' }}</td>
                <td>{{ optional($transfer->transferred_at)->format('Y-m-d H:i') }}</td>
                <td>{{ \Illuminate\Support\Str::limit($transfer->reason ?? '-', 40) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const school = document.getElementById('filter-school');
      const room = document.getElementById('filter-room');
      const section = document.getElementById('filter-section');

      const syncRooms = () => {
        const schoolId = school.value;
        let keep = false;
        [...room.options].forEach(opt => {
          const sid = opt.dataset.schoolId;
          if (!sid) return opt.hidden = false;
          const visible = !schoolId || sid === schoolId;
          opt.hidden = !visible;
          if (visible && opt.value === room.value) keep = true;
        });
        if (!keep) room.value = '';
        syncSections();
      };
      const syncSections = () => {
        const roomId = room.value;
        let keep = false;
        [...section.options].forEach(opt => {
          const rid = opt.dataset.roomId;
          if (!rid) return opt.hidden = false;
          const visible = !roomId || rid === roomId;
          opt.hidden = !visible;
          if (visible && opt.value === section.value) keep = true;
        });
        if (!keep) section.value = '';
      };
      school?.addEventListener('change', syncRooms);
      room?.addEventListener('change', syncSections);
      syncRooms();

      const attendanceEl = document.querySelector('#education-attendance-chart');
      const densityEl = document.querySelector('#education-density-chart');
      const aLabels = @json($charts['attendance']['labels']);
      const present = @json($charts['attendance']['present']);
      const absent = @json($charts['attendance']['absent']);
      const excused = @json($charts['attendance']['excused']);
      const dLabels = @json($charts['density']['labels']);
      const dRates = @json($charts['density']['rates']);

      if (attendanceEl && aLabels.length) {
        new ApexCharts(attendanceEl, {
          chart: { type: 'line', height: 340, toolbar: { show: false } },
          series: [
            { name: 'حاضر', data: present },
            { name: 'غائب', data: absent },
            { name: 'غياب بعذر', data: excused }
          ],
          colors: ['#28c76f', '#ea5455', '#ff9f43'],
          stroke: { width: 3, curve: 'smooth' },
          xaxis: { categories: aLabels }
        }).render();
      }

      if (densityEl && dLabels.length) {
        new ApexCharts(densityEl, {
          chart: { type: 'bar', height: 340, toolbar: { show: false } },
          series: [{ name: 'نسبة الإشغال', data: dRates }],
          plotOptions: { bar: { borderRadius: 6, columnWidth: '45%' } },
          colors: ['#7367f0'],
          xaxis: { categories: dLabels },
          yaxis: { max: 100 }
        }).render();
      }
    });
  </script>
@endpush

