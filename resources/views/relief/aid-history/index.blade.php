@extends('layouts.app')

@php($pageTitle = 'سجل المساعدات')

@section('content')
<div class="card massar-table-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title mb-0">سجل المساعدات</h5>
      <small class="text-muted">كل عمليات التسليم المسجلة على المشاريع والمستفيدين.</small>
    </div>
    <a href="{{ route('relief.aid-history.create') }}" class="btn btn-primary">إضافة سجل</a>
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث في سجل المساعدات" data-head-label="سجل التسليم">
      <thead><tr><th>#</th><th>المستفيد</th><th>المشروع</th><th>نوع المساعدة</th><th>الكمية</th><th>تاريخ التسليم</th><th class="no-sort">الإجراءات</th></tr></thead>
      <tbody>
        @forelse ($records as $record)
          <tr>
            <td>{{ $record->id }}</td>
            <td>{{ $record->person?->first_name }} {{ $record->person?->last_name }}</td>
            <td>{{ $record->project?->name }}</td>
            <td>{{ $record->aid_type }}</td>
            <td>{{ $record->quantity }}</td>
            <td>{{ $record->delivered_at?->format('Y-m-d H:i') }}</td>
            <td>
              <div class="massar-actions">
                <a href="{{ route('relief.aid-history.edit', $record) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تعديل">
                  <i class="ti ti-edit"></i>
                </a>
                <x-delete-form :action="route('relief.aid-history.destroy', $record)" />
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center py-4">لا توجد بيانات.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
