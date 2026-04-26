@extends('layouts.app')

@php($pageTitle = 'سجل العمليات')
@section('content')
<div class="card mb-4">
  <div class="card-header">
    <h5 class="mb-0">فلترة سجل العمليات</h5>
  </div>
  <div class="card-body">
    <form method="GET" action="{{ route('access.activity-logs.index') }}" class="row g-3">
      <div class="col-md-3">
        <label class="form-label">المستخدم</label>
        <select name="user_id" class="form-select">
          <option value="">الكل</option>
          @foreach ($users as $user)
            <option value="{{ $user->id }}" @selected(($filters['user_id'] ?? null) == $user->id)>{{ $user->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">الإجراء</label>
        <input type="text" name="action" class="form-control" value="{{ $filters['action'] ?? '' }}" placeholder="مثال: kitchen.order.delivered">
      </div>
      <div class="col-md-2">
        <label class="form-label">من تاريخ</label>
        <input type="date" name="date_from" class="form-control" value="{{ $filters['date_from'] ?? '' }}">
      </div>
      <div class="col-md-2">
        <label class="form-label">إلى تاريخ</label>
        <input type="date" name="date_to" class="form-control" value="{{ $filters['date_to'] ?? '' }}">
      </div>
      <div class="col-md-2 d-grid">
        <label class="form-label">&nbsp;</label>
        <button class="btn btn-primary" type="submit">تطبيق</button>
      </div>
    </form>
  </div>
</div>

<div class="card massar-table-card">
  <div class="card-header">
    <div>
      <h5 class="card-title mb-0">تفاصيل السجل</h5>
      <small class="text-muted">الصفوف تحتوي زر "تفاصيل" لعرض القيم قبل/بعد وبيانات الطلب.</small>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="25" data-search-placeholder="ابحث في سجل العمليات" data-head-label="سجل العمليات" data-ajax-url="{{ route('access.activity-logs.data', request()->query()) }}">
      <thead>
        <tr>
          <th data-column="id">#</th>
          <th data-column="created_at">الوقت</th>
          <th data-column="user">المستخدم</th>
          <th data-column="action">الإجراء</th>
          <th data-column="model_type">النموذج</th>
          <th data-column="model_id">المعرف</th>
          <th data-column="ip">IP</th>
          <th data-column="details" class="no-sort">التفاصيل</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="log-details-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">تفاصيل العملية</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6">
            <h6 class="mb-2">القيم السابقة</h6>
            <pre id="log-old-values" class="mb-0 p-2 bg-white border rounded small"></pre>
          </div>
          <div class="col-md-6">
            <h6 class="mb-2">القيم الجديدة</h6>
            <pre id="log-new-values" class="mb-0 p-2 bg-white border rounded small"></pre>
          </div>
          <div class="col-md-12">
            <h6 class="mb-2">User Agent</h6>
            <code id="log-user-agent" class="d-block p-2 bg-white border rounded"></code>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const modalElement = document.getElementById('log-details-modal');
      const oldValuesElement = document.getElementById('log-old-values');
      const newValuesElement = document.getElementById('log-new-values');
      const userAgentElement = document.getElementById('log-user-agent');
      const modal = new bootstrap.Modal(modalElement);

      function stringify(value) {
        return JSON.stringify(value ?? {}, null, 2);
      }

      document.addEventListener('click', function (event) {
        const button = event.target.closest('[data-log-details-btn]');
        if (!button) {
          return;
        }

          const payload = {
            old_values: JSON.parse(button.getAttribute('data-old-values') || '{}'),
            new_values: JSON.parse(button.getAttribute('data-new-values') || '{}'),
            user_agent: button.getAttribute('data-user-agent') || '-',
          };

          oldValuesElement.textContent = stringify(payload.old_values);
          newValuesElement.textContent = stringify(payload.new_values);
          userAgentElement.textContent = payload.user_agent || '-';

          modal.show();
      });
    });
  </script>
@endpush
