@extends('layouts.app')

@section('content')
<div class="row g-6">
  <div class="col-12">
    <div class="card massar-table-card">
      <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
          <h5 class="mb-1">{{ __('relief.import_people') }}</h5>
          <p class="mb-0 text-muted">
            {{ app()->getLocale() === 'ar' ? 'ارفع الملف، اربط أعمدة Excel مع حقول النظام، راجع المعاينة، ثم نفذ الاستيراد.' : 'Upload file, map Excel columns with system fields, inspect preview, then run import.' }}
          </p>
        </div>
        <a href="{{ route('relief.people.index') }}" class="btn btn-label-secondary">
          <i class="ti {{ app()->getLocale() === 'ar' ? 'ti-arrow-right' : 'ti-arrow-left' }} me-1"></i>{{ __('common.back') }}
        </a>
      </div>
      <div class="card-body">
        @if ($errors->any())
          <div class="alert alert-danger">
            <strong>{{ app()->getLocale() === 'ar' ? 'تعذر تنفيذ العملية.' : 'Unable to complete operation.' }}</strong>
            <ul class="mb-0 mt-2">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="row g-4">
          <div class="col-lg-4">
            <div class="border rounded-3 p-4 h-100">
              <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge bg-label-primary rounded-pill">1</span>
                <h6 class="mb-0">{{ __('relief.upload_file') }}</h6>
              </div>
              <form action="{{ route('relief.people.import.upload') }}" method="POST" enctype="multipart/form-data" class="d-grid gap-3">
                @csrf
                <div>
                  <label class="form-label">{{ __('relief.areas') }}</label>
                  <select name="area_id" class="form-select" id="import-area-id" required>
                    <option value="">{{ app()->getLocale() === 'ar' ? 'اختر المنطقة' : 'Select Area' }}</option>
                    @foreach ($areas as $area)
                      <option value="{{ $area->id }}" @selected((string) old('area_id', $selectedAreaId) === (string) $area->id)>{{ $area->name }}</option>
                    @endforeach
                  </select>
                </div>
                <div>
                  <label class="form-label">{{ __('relief.zones') }}</label>
                  <select name="zone_id" class="form-select" id="import-zone-id" required>
                    <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الحي' : 'Select Zone' }}</option>
                    @foreach ($zones as $zone)
                      <option value="{{ $zone->id }}" data-area-id="{{ $zone->area_id }}" @selected((string) old('zone_id', $selectedZoneId) === (string) $zone->id)>{{ $zone->name }} - {{ $zone->area?->name }}</option>
                    @endforeach
                  </select>
                  <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'سيتم تطبيق هذه المنطقة والحي على كل صفوف الملف.' : 'Selected area and zone will apply to all imported rows.' }}</small>
                </div>
                <div>
                  <label class="form-label">{{ app()->getLocale() === 'ar' ? 'ملف Excel' : 'Excel File' }}</label>
                  <input type="file" name="file" class="form-control" accept=".xlsx" required>
                  <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'الصيغة المدعومة حالياً: xlsx. الحد الأقصى 10MB.' : 'Supported format: .xlsx (Max 10MB)' }}</small>
                </div>
                <button type="submit" class="btn btn-primary">
                  <i class="ti ti-upload me-1"></i>{{ app()->getLocale() === 'ar' ? 'رفع وقراءة الأعمدة' : 'Upload & Read Columns' }}
                </button>
              </form>
            </div>
          </div>

          <div class="col-lg-8">
            <div class="border rounded-3 p-4 h-100">
              <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge bg-label-info rounded-pill">2</span>
                <h6 class="mb-0">{{ app()->getLocale() === 'ar' ? 'ملاحظات مهمة' : 'Important Instructions' }}</h6>
              </div>
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="alert alert-info mb-0">
                    {{ app()->getLocale() === 'ar' ? 'الحقول المطلوبة للاستيراد: رقم الهوية، الاسم الأول أو الاسم الكامل، اسم العائلة، المنطقة الحالية، الحي الحالي.' : 'Required columns: National ID, First Name/Full Name, Last Name, Area, Zone.' }}
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="alert alert-warning mb-0">
                    {{ app()->getLocale() === 'ar' ? 'النظام يمنع تكرار المستفيدين بناءً على رقم الهوية، وأي سجل موجود مسبقاً سيتم تخطيه.' : 'System prevents duplicates by National ID. Existing records will be automatically skipped.' }}
                  </div>
                </div>
              </div>
              @if ($fileName)
                <div class="mt-4">
                  <span class="badge bg-label-success">{{ app()->getLocale() === 'ar' ? 'الملف الحالي' : 'Current File' }}</span>
                  <strong class="ms-2">{{ $fileName }}</strong>
                  <span class="text-muted ms-2">({{ count($headers) }} {{ app()->getLocale() === 'ar' ? 'عمود' : 'columns' }}, {{ count($rows) }} {{ app()->getLocale() === 'ar' ? 'صف بيانات' : 'rows' }})</span>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  @if ($token)
    <div class="col-12">
      <div class="card massar-table-card">
        <div class="card-header">
          <h5 class="mb-1">{{ app()->getLocale() === 'ar' ? 'ربط أعمدة Excel مع حقول النظام' : 'Map Excel Columns to Database Fields' }}</h5>
          <p class="mb-0 text-muted">{{ app()->getLocale() === 'ar' ? 'يمكنك اختيار أي عمود من الملف مقابل كل حقل. الحقول غير المختارة سيتم تجاهلها.' : 'Map corresponding Excel column to each field. Unselected fields will be skipped.' }}</p>
        </div>
        <div class="card-body">
          <form action="{{ route('relief.people.import.preview') }}" method="POST" class="row g-4">
            @csrf
            <input type="hidden" name="import_token" value="{{ $token }}">
            <input type="hidden" name="area_id" value="{{ $selectedAreaId }}">
            <input type="hidden" name="zone_id" value="{{ $selectedZoneId }}">

            <div class="col-12">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="create_missing_locations" value="1" id="create-missing-locations" @checked($createMissingLocations)>
                <label class="form-check-label" for="create-missing-locations">{{ app()->getLocale() === 'ar' ? 'إنشاء المنطقة أو الحي تلقائياً عند عدم وجوده أثناء الاستيراد' : 'Auto-create missing areas or zones if not found' }}</label>
              </div>
            </div>

            <div class="col-12">
              <div class="alert alert-info mb-0">
                {{ app()->getLocale() === 'ar' ? 'سيتم استخدام المنطقة والحي المحددين عند رفع الملف لكافة السجلات.' : 'Selected area and zone from upload step will be assigned to all records.' }}
              </div>
            </div>

            @foreach ($fields as $field => $label)
              <div class="col-md-4">
                <label class="form-label">{{ $label }}</label>
                <select class="form-select" name="mapping[{{ $field }}]">
                  <option value="">{{ app()->getLocale() === 'ar' ? 'تجاهل هذا الحقل' : 'Ignore Field' }}</option>
                  @foreach ($headers as $index => $header)
                    <option value="{{ $index }}" @selected((string) ($mapping[$field] ?? '') === (string) $index)>
                      {{ $header ?: (app()->getLocale() === 'ar' ? 'عمود '.($index + 1) : 'Column '.($index + 1)) }}
                    </option>
                  @endforeach
                </select>
              </div>
            @endforeach

            <div class="col-12 d-flex flex-column flex-md-row gap-2">
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-eye me-1"></i>{{ app()->getLocale() === 'ar' ? 'معاينة قبل الاستيراد' : 'Preview Import' }}
              </button>
              <a href="{{ route('relief.people.import.create') }}" class="btn btn-label-secondary">
                <i class="ti ti-refresh me-1"></i>{{ app()->getLocale() === 'ar' ? 'رفع ملف آخر' : 'Upload Another File' }}
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="mb-1">{{ app()->getLocale() === 'ar' ? 'عينة من ملف Excel' : 'Excel File Sample' }}</h5>
          <p class="mb-0 text-muted">{{ app()->getLocale() === 'ar' ? 'أول 5 صفوف للتاكد من قراءة الأعمدة بشكل صحيح.' : 'First 5 rows to verify column parsing.' }}</p>
        </div>
        <div class="table-responsive">
          <table class="table border-top">
            <thead>
              <tr>
                @foreach ($headers as $header)
                  <th>{{ $header }}</th>
                @endforeach
              </tr>
            </thead>
            <tbody>
              @forelse (array_slice($rows, 0, 5) as $row)
                <tr>
                  @foreach ($headers as $index => $header)
                    <td>{{ $row[$index] ?? '' }}</td>
                  @endforeach
                </tr>
              @empty
                <tr>
                  <td colspan="{{ max(count($headers), 1) }}" class="text-center py-4">{{ app()->getLocale() === 'ar' ? 'الملف يحتوي على رؤوس أعمدة فقط ولا توجد صفوف بيانات للمعاينة.' : 'File contains headers only with no data rows.' }}</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  @endif

  @if ($preview)
    <div class="col-12">
      <div class="card massar-table-card">
        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
          <div>
            <h5 class="mb-1">{{ app()->getLocale() === 'ar' ? 'نتيجة المعاينة' : 'Preview Results' }}</h5>
            <p class="mb-0 text-muted">{{ app()->getLocale() === 'ar' ? 'يتم عرض أول 50 صف فقط، لكن التنفيذ سيطبق على كامل الملف.' : 'Showing first 50 rows. Execution will process the entire file.' }}</p>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <span class="badge bg-label-success">{{ app()->getLocale() === 'ar' ? 'صالح:' : 'Valid:' }} {{ number_format($preview['valid_count']) }}</span>
            <span class="badge bg-label-danger">{{ app()->getLocale() === 'ar' ? 'أخطاء:' : 'Errors:' }} {{ number_format($preview['invalid_count']) }}</span>
            <span class="badge bg-label-warning">{{ app()->getLocale() === 'ar' ? 'مكرر:' : 'Duplicates:' }} {{ number_format($preview['duplicate_count']) }}</span>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-hover border-top massar-datatable" data-page-length="25" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث في المعاينة' : 'Search preview' }}">
            <thead>
              <tr>
                <th>{{ app()->getLocale() === 'ar' ? 'السطر' : 'Row #' }}</th>
                <th>{{ __('relief.id_number') }}</th>
                <th>{{ __('relief.full_name') }}</th>
                <th>{{ __('relief.areas') }}</th>
                <th>{{ __('relief.zones') }}</th>
                <th>{{ app()->getLocale() === 'ar' ? 'الزوجات' : 'Wives' }}</th>
                <th>{{ __('common.status') }}</th>
                <th>{{ app()->getLocale() === 'ar' ? 'الملاحظات' : 'Notes / Errors' }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($preview['rows'] as $row)
                <tr>
                  <td>{{ $row['row_number'] }}</td>
                  <td>{{ $row['data']['id_number'] ?? '-' }}</td>
                  <td>{{ $row['display_name'] ?: '-' }}</td>
                  <td>{{ $row['data']['area_id'] ?? '-' }}</td>
                  <td>{{ $row['data']['zone_id'] ?? '-' }}</td>
                  <td>
                    @php($wives = collect($row['data']['family_members'] ?? [])->where('relationship', 'wife')->values())
                    @if ($wives->isNotEmpty())
                      <span class="badge bg-label-info">{{ $wives->count() }}</span>
                      <div class="small text-muted mt-1">
                        {{ $wives->map(fn ($wife) => trim(implode(' ', array_filter([$wife['first_name'] ?? null, $wife['second_name'] ?? null, $wife['third_name'] ?? null, $wife['last_name'] ?? null]))) ?: ($wife['id_number'] ?? null))->filter()->implode('، ') }}
                      </div>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                  <td>
                    <span class="badge {{ $row['is_valid'] ? 'bg-label-success' : 'bg-label-danger' }}">
                      {{ $row['is_valid'] ? (app()->getLocale() === 'ar' ? 'جاهز' : 'Valid') : (app()->getLocale() === 'ar' ? 'غير صالح' : 'Invalid') }}
                    </span>
                  </td>
                  <td>
                    @if ($row['errors'])
                      <ul class="mb-0 ps-3">
                        @foreach ($row['errors'] as $error)
                          <li>{{ $error }}</li>
                        @endforeach
                      </ul>
                    @else
                      <span class="text-muted">{{ app()->getLocale() === 'ar' ? 'لا توجد أخطاء' : 'No errors' }}</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center py-4">{{ app()->getLocale() === 'ar' ? 'لا توجد صفوف للمعاينة.' : 'No preview rows.' }}</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="card-body">
          <form action="{{ route('relief.people.import.store') }}" method="POST" class="d-flex flex-column flex-md-row align-items-md-center gap-3">
            @csrf
            <input type="hidden" name="import_token" value="{{ $token }}">
            <input type="hidden" name="area_id" value="{{ $selectedAreaId }}">
            <input type="hidden" name="zone_id" value="{{ $selectedZoneId }}">
            @foreach ($mapping as $field => $index)
              @if ($index !== null && $index !== '')
                <input type="hidden" name="mapping[{{ $field }}]" value="{{ $index }}">
              @endif
            @endforeach
            @if ($createMissingLocations)
              <input type="hidden" name="create_missing_locations" value="1">
            @endif
            <button type="submit" class="btn btn-success" @disabled($preview['valid_count'] === 0)>
              <i class="ti ti-database-import me-1"></i>{{ app()->getLocale() === 'ar' ? 'تأكيد الاستيراد' : 'Confirm Import' }}
            </button>
            <span class="text-muted">{{ app()->getLocale() === 'ar' ? 'سيتم استيراد الصفوف الصالحة فقط، وتخطي المكررات أو الصفوف التي تحتوي أخطاء.' : 'Only valid rows will be imported. Duplicates and error rows will be skipped.' }}</span>
          </form>
        </div>
      </div>
    </div>
  @endif
</div>
<script>
const importAreaSelect = document.getElementById('import-area-id');
const importZoneSelect = document.getElementById('import-zone-id');

function filterImportZones() {
  if (!importAreaSelect || !importZoneSelect) return;
  const areaId = importAreaSelect.value;
  let selectedStillVisible = false;

  importZoneSelect.querySelectorAll('option[data-area-id]').forEach((option) => {
    const visible = !areaId || option.dataset.areaId === areaId;
    option.hidden = !visible;
    if (visible && option.selected) {
      selectedStillVisible = true;
    }
  });

  if (!selectedStillVisible) {
    importZoneSelect.value = '';
  }
}

importAreaSelect?.addEventListener('change', filterImportZones);
filterImportZones();
</script>
@endsection
