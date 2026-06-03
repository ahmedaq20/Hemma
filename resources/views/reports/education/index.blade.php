@extends('layouts.app')

@php($pageTitle = 'تقارير التعليم')

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">تقارير التعليم التشغيلية</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">متابعة الحضور، النقل بين الصفوف، وكثافة الصفوف/الشُعب مع فلاتر مرنة.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('education.reports.export-attendance', request()->query()) }}" class="btn btn-outline-success d-flex align-items-center gap-2" style="border-radius: 8px; font-weight: 600;">
      <i class="ti ti-file-export fs-5"></i> الحضور CSV
    </a>
    <a href="{{ route('education.reports.export-transfers', request()->query()) }}" class="btn btn-outline-warning d-flex align-items-center gap-2" style="border-radius: 8px; font-weight: 600;">
      <i class="ti ti-file-export fs-5"></i> النقلات CSV
    </a>
    <a href="{{ route('education.reports.export-density', request()->query()) }}" class="btn btn-outline-info d-flex align-items-center gap-2" style="border-radius: 8px; font-weight: 600;">
      <i class="ti ti-file-export fs-5"></i> الكثافة CSV
    </a>
    <a href="{{ route('education.reports.print', request()->query()) }}" class="btn d-flex align-items-center gap-2" target="_blank" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25);">
      <i class="ti ti-printer fs-5"></i> طباعة / PDF
    </a>
  </div>
</div>

<div class="row g-4">
  <div class="col-12">
    <!-- Filter Card -->
    <div class="card massar-table-card mb-2" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
      <div class="card-body p-4">
        <div class="d-flex align-items-center gap-2 mb-3">
          <i class="ti ti-filter text-primary fs-4"></i>
          <h6 class="fw-bold text-dark mb-0">تخصيص بيانات التقرير</h6>
        </div>
        <form method="GET" action="{{ route('education.reports.index') }}">
          <div class="row g-3 align-items-end">
            <div class="col-md-2">
              <label class="form-label fw-bold text-dark mb-2">المدرسة</label>
              <select class="form-select" name="school_id" id="filter-school" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
                <option value="">الكل</option>
                @foreach ($schools as $school)
                  <option value="{{ $school->id }}" @selected(($filters['school_id'] ?? null) == $school->id)>{{ $school->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-2">
              <label class="form-label fw-bold text-dark mb-2">الصف</label>
              <select class="form-select" name="room_id" id="filter-room" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
                <option value="">الكل</option>
                @foreach ($rooms as $room)
                  <option value="{{ $room->id }}" data-school-id="{{ $room->school_id }}" @selected(($filters['room_id'] ?? null) == $room->id)>{{ $room->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-2">
              <label class="form-label fw-bold text-dark mb-2">الشعبة</label>
              <select class="form-select" name="section_id" id="filter-section" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 1rem;">
                <option value="">الكل</option>
                @foreach ($sections as $section)
                  <option value="{{ $section->id }}" data-room-id="{{ $section->room_id }}" @selected(($filters['section_id'] ?? null) == $section->id)>{{ $section->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-2">
              <label class="form-label fw-bold text-dark mb-2">من تاريخ</label>
              <input type="date" class="form-control" name="date_from" value="{{ $filters['date_from'] ?? '' }}" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 0.5rem;">
            </div>
            <div class="col-md-2">
              <label class="form-label fw-bold text-dark mb-2">إلى تاريخ</label>
              <input type="date" class="form-control" name="date_to" value="{{ $filters['date_to'] ?? '' }}" style="border-radius: 8px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 0.6rem 0.5rem;">
            </div>
            <div class="col-md-2 d-grid">
              <button class="btn d-flex align-items-center justify-content-center gap-2" type="submit" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; padding: 0.6rem 1rem; transition: all 0.2s ease;">
                <i class="ti ti-filter fs-5"></i>تطبيق
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  @foreach ([
    ['label' => 'إجمالي الطلاب', 'sub' => 'المسجلين في النظام', 'value' => $summary['students'], 'icon' => 'ti ti-users', 'color' => 'primary'],
    ['label' => 'سجلات الحضور', 'value' => $summary['attendance_records'], 'sub' => 'المرصودة حتى الآن', 'icon' => 'ti ti-calendar-check', 'color' => 'info'],
    ['label' => 'إجمالي الحاضرين', 'value' => $summary['present_count'], 'sub' => 'اليوم للدوام', 'icon' => 'ti ti-user-check', 'color' => 'success'],
    ['label' => 'حالات الغياب', 'value' => $summary['absent_count'], 'sub' => 'بدون عذر مبرر', 'icon' => 'ti ti-user-x', 'color' => 'danger'],
    ['label' => 'الغياب بعذر', 'value' => $summary['excused_count'], 'sub' => 'مرض أو إذن', 'icon' => 'ti ti-clipboard-text', 'color' => 'warning'],
    ['label' => 'حركات النقل', 'value' => $summary['transfers'], 'sub' => 'بين الفصول والشعب', 'icon' => 'ti ti-switch-2', 'color' => 'secondary'],
  ] as $card)
    <div class="col-md-6 col-xl-4">
      <div class="card card-premium-stats">
        <div class="card-body d-flex justify-content-between align-items-center p-4">
          <div class="d-flex align-items-center gap-3">
            <div class="bg-label-{{ $card['color'] }} rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
              <i class="{{ $card['icon'] }} text-{{ $card['color'] }}" style="font-size: 1.5rem;"></i>
            </div>
            <div>
              <h6 class="mb-0 fw-bold text-dark">{{ $card['label'] }}</h6>
              <small class="text-muted" style="font-size: 0.8rem;">{{ $card['sub'] }}</small>
            </div>
          </div>
          <h3 class="mb-0 fw-bolder text-dark" style="font-size: 1.8rem; letter-spacing: -0.5px;">{{ number_format($card['value']) }}</h3>
        </div>
      </div>
    </div>
  @endforeach

  <div class="col-12">
    <div class="card" style="border-radius: 16px; border: 1px solid rgba(226, 232, 240, 0.8); box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);">
      <div class="card-body p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
          <div class="d-flex align-items-center gap-3">
            <div class="bg-label-success rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 50px; height: 50px;">
              <i class="ti ti-activity text-success" style="font-size: 1.6rem;"></i>
            </div>
            <div>
              <h5 class="mb-0 fw-bolder text-dark">نسبة الحضور الإجمالية</h5>
              <small class="text-muted">مؤشر أداء حضور وتفاعل الطلاب ضمن الفترة المحددة</small>
            </div>
          </div>
          <h2 class="mb-0 fw-bolder text-success" style="font-size: 2.2rem; letter-spacing: -1px;">{{ $summary['present_rate'] }}%</h2>
        </div>
        <div class="progress" style="height: 12px; border-radius: 10px; background-color: #e8fadf;">
          <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: {{ min($summary['present_rate'], 100) }}%; border-radius: 10px;"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-8">
    <div class="card h-100" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
      <div class="card-header d-flex justify-content-between align-items-center pb-2 pt-4 px-4 border-0">
        <div class="d-flex align-items-center gap-2">
          <div class="bg-label-primary rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 40px; height: 40px;">
            <i class="ti ti-chart-line text-primary fs-5"></i>
          </div>
          <div>
            <h5 class="mb-0 fw-bold text-dark">منحنى الحضور اليومي</h5>
            <small class="text-muted">نظرة عامة على حضور الطلاب خلال الفترة المحددة</small>
          </div>
        </div>
      </div>
      <div class="card-body px-4 pb-4 pt-2">
        <div id="education-attendance-chart" style="min-height: 340px;"></div>
      </div>
    </div>
  </div>
  
  <div class="col-xl-4">
    <div class="card h-100" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
      <div class="card-header d-flex justify-content-between align-items-center pb-2 pt-4 px-4 border-0">
        <div class="d-flex align-items-center gap-2">
          <div class="bg-label-warning rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 40px; height: 40px;">
            <i class="ti ti-chart-bar text-warning fs-5"></i>
          </div>
          <div>
            <h5 class="mb-0 fw-bold text-dark">إشغال الصفوف</h5>
            <small class="text-muted">نسبة الكثافة وسعة الفصول</small>
          </div>
        </div>
      </div>
      <div class="card-body px-4 pb-4 pt-2">
        <div id="education-density-chart" style="min-height: 340px;"></div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="premium-table-container mb-4 mt-2">
      <div class="px-4 py-3 border-bottom d-flex align-items-center gap-3">
        <div class="bg-label-info rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
          <i class="ti ti-door fs-4 text-info"></i>
        </div>
        <div>
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">كثافة الصفوف</h5>
          <small class="text-muted">الاستيعاب الحالي للصفوف الدراسية</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table massar-datatable" data-page-length="10" data-search-placeholder="ابحث عن صف">
          <thead>
            <tr>
              <th><span class="th-content">المدرسة</span></th>
              <th><span class="th-content">الصف</span></th>
              <th><span class="th-content">السعة</span></th>
              <th><span class="th-content">الطلاب</span></th>
              <th><span class="th-content">المتاح</span></th>
              <th><span class="th-content">الإشغال</span></th>
            </tr>
          </thead>
          <tbody>
            @foreach ($room_density as $room)
              <tr>
                <td><span class="text-secondary fw-bold">{{ $room->school?->name ?? '-' }}</span></td>
                <td><span class="text-dark fw-bold">{{ $room->name }}</span></td>
                <td><span class="badge bg-label-secondary">{{ $room->capacity }}</span></td>
                <td><span class="text-primary fw-bold">{{ $room->students_count }}</span></td>
                <td><span class="text-success fw-bold">{{ $room->available_slots }}</span></td>
                <td>
                  <span class="badge bg-label-{{ $room->occupancy_rate >= 100 ? 'danger' : ($room->occupancy_rate >= 80 ? 'warning' : 'success') }}">
                    {{ $room->occupancy_rate }}%
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-12">
    <div class="premium-table-container mb-4 mt-2">
      <div class="px-4 py-3 border-bottom d-flex align-items-center gap-3">
        <div class="bg-label-primary rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
          <i class="ti ti-users-group fs-4 text-primary"></i>
        </div>
        <div>
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">كثافة الشُعب</h5>
          <small class="text-muted">توزيع الطلاب التفصيلي على الشُعب</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table massar-datatable" data-page-length="10" data-search-placeholder="ابحث عن شعبة">
          <thead>
            <tr>
              <th><span class="th-content">المدرسة</span></th>
              <th><span class="th-content">الصف</span></th>
              <th><span class="th-content">الشعبة</span></th>
              <th><span class="th-content">السعة</span></th>
              <th><span class="th-content">الطلاب</span></th>
              <th><span class="th-content">الإشغال</span></th>
            </tr>
          </thead>
          <tbody>
            @foreach ($section_density as $section)
              <tr>
                <td><span class="text-secondary fw-bold">{{ $section->room?->school?->name ?? '-' }}</span></td>
                <td><span class="text-secondary">{{ $section->room?->name ?? '-' }}</span></td>
                <td><span class="text-dark fw-bold">{{ $section->name }}</span></td>
                <td><span class="badge bg-label-secondary">{{ $section->effective_capacity }}</span></td>
                <td><span class="text-primary fw-bold">{{ $section->students_count }}</span></td>
                <td>
                  <span class="badge bg-label-{{ $section->occupancy_rate >= 100 ? 'danger' : ($section->occupancy_rate >= 80 ? 'warning' : 'success') }}">
                    {{ $section->occupancy_rate }}%
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="premium-table-container mb-4 mt-2">
      <div class="px-4 py-3 border-bottom d-flex align-items-center gap-3">
        <div class="bg-label-secondary rounded-3 d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
          <i class="ti ti-history fs-4 text-secondary"></i>
        </div>
        <div>
          <h5 class="fw-bold text-dark mb-1" style="font-size: 1.1rem;">آخر النقلات</h5>
          <small class="text-muted">سجل أحدث حركات نقل الطلاب بين الصفوف والشعب</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table massar-premium-table massar-datatable" data-page-length="10" data-search-placeholder="ابحث في النقلات">
          <thead>
            <tr>
              <th><span class="th-content">الطالب</span></th>
              <th><span class="th-content">من صف</span></th>
              <th><span class="th-content">إلى صف</span></th>
              <th><span class="th-content">التاريخ</span></th>
              <th><span class="th-content">السبب</span></th>
            </tr>
          </thead>
          <tbody>
            @foreach ($recent_transfers as $transfer)
              <tr>
                <td><span class="fw-bold text-dark">{{ $transfer->student?->name_ar ?: $transfer->student?->name }}</span></td>
                <td><span class="text-secondary">{{ $transfer->fromRoom?->name ?? '-' }}</span></td>
                <td><span class="text-primary fw-bold">{{ $transfer->toRoom?->name ?? '-' }}</span></td>
                <td><span class="badge bg-label-secondary">{{ optional($transfer->transferred_at)->format('Y-m-d H:i') }}</span></td>
                <td><span class="text-muted" style="font-size: 0.9rem;">{{ \Illuminate\Support\Str::limit($transfer->reason ?? '-', 40) }}</span></td>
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

