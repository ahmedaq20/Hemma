@extends('layouts.app')

@php($pageTitle = __('sidebar.areas'))

@section('content')

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">{{ __('sidebar.areas') }}</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">
      {{ app()->getLocale() === 'ar' ? 'إدارة النطاقات الجغرافية والمناطق الخاصة بالعمليات الإغاثية.' : 'Manage geographical regions, operational zones and relief field scopes.' }}
    </p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('relief.areas.create') }}" class="btn d-flex align-items-center justify-content-center gap-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.2rem;">
      <i class="ti ti-plus fs-5"></i>{{ __('relief.add_area') }}
    </a>
  </div>
</div>

<div class="card mb-4" style="border-radius: 16px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03); border: 1px solid rgba(226, 232, 240, 0.9);">
  <div class="card-header border-bottom-0 pb-3 pt-4 px-4">
    <h5 class="mb-0 d-flex align-items-center gap-2 fw-bold text-dark">
      <div class="avatar avatar-sm d-flex align-items-center justify-content-center rounded-2" style="background-color: rgba(68, 126, 242, 0.1);">
        <i class="ti ti-map text-primary fs-5"></i>
      </div>
      {{ app()->getLocale() === 'ar' ? 'خريطة حدود المناطق' : 'Areas Boundary Map' }}
    </h5>
    <small class="text-muted mt-2 d-block" style="margin-inline-start: 3rem;">
      {{ app()->getLocale() === 'ar' ? 'تعرض حدود كل منطقة بناءً على الإحداثيات المخزنة في قاعدة البيانات.' : 'Displays geographical boundaries for all registered relief areas.' }}
    </small>
  </div>
  <div class="card-body px-4 pb-4 pt-0">
    <div id="areas-map" style="height: 460px; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);"></div>
  </div>
</div>

<div class="premium-table-container">
  <div class="table-responsive">
    <table class="table massar-premium-table massar-datatable" data-page-length="10" data-exportable="true" data-search-placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن منطقة' : 'Search areas' }}">
      <thead>
        <tr>
          <th class="text-start"><span class="th-content">#</span></th>
          <th><span class="th-content">{{ __('relief.area_name') }}</span></th>
          <th><span class="th-content">{{ __('relief.zones') }}</span></th>
          <th><span class="th-content">{{ __('sidebar.users') }}</span></th>
          <th><span class="th-content">{{ app()->getLocale() === 'ar' ? 'الحدود على الخريطة' : 'Map Boundary' }}</span></th>
          <th class="no-sort text-center"><span class="th-content justify-content-center">{{ __('common.actions') }}</span></th>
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
                <span class="badge bg-label-success" style="border-radius: 6px !important; padding: 0.4em 0.8em;">{{ app()->getLocale() === 'ar' ? 'محددة' : 'Configured' }}</span>
              @else
                <span class="badge bg-label-warning" style="border-radius: 6px !important; padding: 0.4em 0.8em;">{{ app()->getLocale() === 'ar' ? 'غير محددة' : 'Not Set' }}</span>
              @endif
            </td>
            <td>
              <div class="massar-actions d-flex align-items-center justify-content-center">
                <a href="{{ route('relief.areas.edit', $area) }}" 
                   class="btn btn-sm btn-icon rounded-2 me-1" 
                   style="color: #447ef2; background-color: rgba(68, 126, 242, 0.1);" 
                   data-bs-toggle="tooltip" title="{{ __('common.edit') }}">
                  <i class="ti ti-edit"></i>
                </a>
                <x-delete-form :action="route('relief.areas.destroy', $area)" />
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center py-6">
              <div class="d-flex flex-column align-items-center gap-2 text-muted">
                <i class="ti ti-map-off ti-2xl"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'لا توجد مناطق تشغيلية مسجلة.' : 'No relief areas registered.' }}</span>
                <a href="{{ route('relief.areas.create') }}" class="btn d-flex align-items-center justify-content-center gap-2 mt-2" style="background-color: #447ef2; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); padding: 0.6rem 1.2rem;">
                  <i class="ti ti-plus fs-5"></i>{{ __('relief.add_area') }}
                </a>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
  <style>
    .premium-table-container table tbody td:first-child {
        text-align: start !important;
        padding-inline-start: 1.2rem !important;
    }
    .massar-actions form button {
        border-radius: 6px !important;
        background-color: rgba(234, 84, 85, 0.1) !important;
        color: #ea5455 !important;
        transition: all 0.2s ease;
    }
    .massar-actions form button i {
        color: #ea5455 !important;
    }
    .massar-actions form button:hover {
        background-color: #ea5455 !important;
        color: #ffffff !important;
    }
    .massar-actions form button:hover i {
        color: #ffffff !important;
    }
  </style>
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
