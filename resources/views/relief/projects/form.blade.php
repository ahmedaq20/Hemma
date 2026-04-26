@extends('layouts.app')

@php($existingLimits = old('area_limits', $project->exists ? $project->areaLimits->map(fn($limit) => ['area_id' => $limit->area_id, 'max_people' => $limit->max_people])->values()->all() : [['area_id' => '', 'max_people' => '']]))

@section('content')
<div class="row g-6">
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header"><h5 class="mb-0">{{ $pageTitle }}</h5></div>
      <div class="card-body">
        <form action="{{ $formAction }}" method="POST">
          @csrf
          @if ($method !== 'POST')
            @method($method)
          @endif
          <div class="row g-4">
            <div class="col-md-6"><label class="form-label">اسم المشروع</label><input class="form-control" name="name" value="{{ old('name', $project->name) }}" required /></div>
            <div class="col-md-6">
              <label class="form-label">الدورة</label>
              <select class="form-select" name="cycle_id" required>
                @foreach ($cycles as $cycle)
                  <option value="{{ $cycle->id }}" @selected(old('cycle_id', $project->cycle_id) == $cycle->id)>{{ $cycle->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6"><label class="form-label">عدد المستفيدين المستهدف</label><input type="number" class="form-control" name="beneficiaries_number" value="{{ old('beneficiaries_number', $project->beneficiaries_number) }}" required /></div>
          </div>
          <hr class="my-4">
          <h6>حدود المناطق</h6>
          <div id="project-limits-wrapper">
            @foreach ($existingLimits as $index => $limit)
              <div class="row g-3 align-items-end mb-3 limit-row">
                <div class="col-md-6">
                  <label class="form-label">المنطقة</label>
                  <select class="form-select" name="area_limits[{{ $index }}][area_id]">
                    <option value="">اختر</option>
                    @foreach ($areas as $area)
                      <option value="{{ $area->id }}" @selected(($limit['area_id'] ?? null) == $area->id)>{{ $area->name }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label">الحد الأقصى</label>
                  <input type="number" class="form-control" name="area_limits[{{ $index }}][max_people]" value="{{ $limit['max_people'] ?? '' }}">
                </div>
                <div class="col-md-2"><button class="btn btn-outline-danger w-100" type="button" onclick="this.closest('.limit-row').remove()">حذف</button></div>
              </div>
            @endforeach
          </div>
          <button class="btn btn-outline-primary my-3" type="button" onclick="addProjectLimitRow()">إضافة حد</button>
          <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">حفظ</button>
            <a href="{{ route('relief.projects.index') }}" class="btn btn-label-secondary">إلغاء</a>
          </div>
        </form>
      </div>
    </div>
  </div>
  @if ($project->exists)
    <div class="col-lg-5">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">تنسيب المستفيدين</h5>
          @if ($project->status !== 'closed')
            <a href="{{ route('relief.projects.assignments.index', ['project_id' => $project->id, 'assignment_method' => 'location']) }}" class="btn btn-sm btn-outline-primary">التنسيب الجماعي</a>
          @endif
        </div>
        <div class="card-body">
          @if ($project->status === 'closed')
            <div class="alert alert-danger">
              هذا المشروع مغلق حاليًا، ولا يمكن تنفيذ تنسيب أو تسليم جديد عليه.
            </div>
          @endif
          <div class="alert alert-info">
            التنسيب الجماعي هو المسار الأساسي لإسناد أعداد كبيرة مع معاينة وفلاتر وحدود مناطق.
          </div>
          <form action="{{ route('relief.projects.assign-person', $project) }}" method="POST">
            @csrf
            <div class="mb-4">
              <select class="form-select" name="person_id" required @disabled($project->status === 'closed')>
                @foreach ($people as $person)
                  <option value="{{ $person->id }}">{{ $person->first_name }} {{ $person->last_name }}</option>
                @endforeach
              </select>
            </div>
            <button class="btn btn-outline-primary" type="submit" @disabled($project->status === 'closed')>إسناد</button>
          </form>
          <hr>
          <ul class="list-group">
            @forelse ($project->people as $person)
              <li class="list-group-item">{{ $person->first_name }} {{ $person->last_name }}</li>
            @empty
              <li class="list-group-item">لا يوجد مستفيدون مرتبطون.</li>
            @endforelse
          </ul>
        </div>
      </div>
    </div>
  @endif
</div>
<script>
let projectLimitIndex = {{ count($existingLimits) }};
function addProjectLimitRow() {
  const wrapper = document.getElementById('project-limits-wrapper');
  const html = `
  <div class="row g-3 align-items-end mb-3 limit-row">
    <div class="col-md-6">
      <label class="form-label">المنطقة</label>
      <select class="form-select" name="area_limits[${projectLimitIndex}][area_id]">
        <option value="">اختر</option>
        @foreach ($areas as $area)
          <option value="{{ $area->id }}">{{ $area->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">الحد الأقصى</label>
      <input type="number" class="form-control" name="area_limits[${projectLimitIndex}][max_people]">
    </div>
    <div class="col-md-2"><button class="btn btn-outline-danger w-100" type="button" onclick="this.closest('.limit-row').remove()">حذف</button></div>
  </div>`;
  wrapper.insertAdjacentHTML('beforeend', html);
  projectLimitIndex++;
}
</script>
@endsection
