@extends('layouts.app')

@php($pageTitle = 'المناطق')

@section('content')
<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="mb-0">خريطة حدود المناطق</h5>
      <small class="text-muted">تعرض حدود كل منطقة بناءً على الإحداثيات المخزنة في قاعدة البيانات.</small>
    </div>
    <a href="{{ route('relief.areas.create') }}" class="btn btn-primary">إضافة منطقة</a>
  </div>
  <div class="card-body">
    <div id="areas-map" style="height: 460px; border: 1px solid #d9d9d9; border-radius: 8px;"></div>
  </div>
</div>

<div class="card massar-table-card">
  <div class="card-header">
    <div>
      <h5 class="card-title mb-0">المناطق</h5>
      <small class="text-muted">إدارة المناطق وربطها بالأحياء والمستخدمين.</small>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table border-top massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="ابحث عن منطقة" data-head-label="قائمة المناطق">
      <thead>
        <tr>
          <th>#</th>
          <th>الاسم</th>
          <th>الأحياء</th>
          <th>المستخدمون</th>
          <th>الحدود على الخريطة</th>
          <th class="no-sort">الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($areas as $area)
          <tr>
            <td>{{ $area->id }}</td>
            <td>{{ $area->name }}</td>
            <td>{{ $area->zones_count }}</td>
            <td>{{ $area->users_count }}</td>
            <td>
              @if (!empty($area->boundary_coordinates) && count($area->boundary_coordinates) >= 3)
                <span class="badge bg-label-success">محددة</span>
              @else
                <span class="badge bg-label-warning">غير محددة</span>
              @endif
            </td>
            <td>
              <div class="massar-actions">
                <a href="{{ route('relief.areas.edit', $area) }}" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-toggle="tooltip" title="تعديل">
                  <i class="ti ti-edit"></i>
                </a>
                <x-delete-form :action="route('relief.areas.destroy', $area)" />
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center py-4">لا توجد بيانات.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
@endpush

@push('scripts')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const map = L.map('areas-map').setView([31.43, 34.38], 10);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap'
      }).addTo(map);

      const areas = @json($areasMapData ?? []);

      const palette = ['#0d6efd', '#20c997', '#fd7e14', '#6f42c1', '#198754', '#dc3545', '#0dcaf0', '#ffc107'];
      const allPoints = [];

      areas.forEach((area, index) => {
        if (!Array.isArray(area.boundary_coordinates) || area.boundary_coordinates.length < 3) {
          return;
        }

        const points = area.boundary_coordinates
          .filter(point => Array.isArray(point) && point.length === 2)
          .map(point => [Number(point[0]), Number(point[1])])
          .filter(point => Number.isFinite(point[0]) && Number.isFinite(point[1]));

        if (points.length < 3) {
          return;
        }

        const color = palette[index % palette.length];
        const polygon = L.polygon(points, {
          color: color,
          weight: 2,
          fillColor: color,
          fillOpacity: 0.2
        }).addTo(map);

        polygon.bindPopup(`<strong>${area.name}</strong>`);
        points.forEach(point => allPoints.push(point));
      });

      if (allPoints.length > 0) {
        map.fitBounds(L.latLngBounds(allPoints), { padding: [20, 20] });
      }
    });
  </script>
@endpush
