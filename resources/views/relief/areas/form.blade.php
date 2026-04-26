@extends('layouts.app')

@php
  $initialBoundary = old('boundary_coordinates', $area->boundary_coordinates ?? []);
  $initialCenterLat = old('center_lat', $area->center_lat);
  $initialCenterLng = old('center_lng', $area->center_lng);
@endphp

@section('content')
<div class="card">
  <div class="card-header">
    <h5 class="mb-0">{{ $pageTitle }}</h5>
  </div>
  <div class="card-body">
    <form action="{{ $formAction }}" method="POST" id="area-form">
      @csrf
      @if ($method !== 'POST')
        @method($method)
      @endif

      <div class="row g-4">
        <div class="col-md-5">
          <label class="form-label">اسم المنطقة</label>
          <input class="form-control" name="name" value="{{ old('name', $area->name) }}" required />
        </div>
        <div class="col-md-3">
          <label class="form-label">مركز المنطقة (Lat)</label>
          <input class="form-control" id="center_lat" name="center_lat" value="{{ $initialCenterLat }}" readonly />
        </div>
        <div class="col-md-4">
          <label class="form-label">مركز المنطقة (Lng)</label>
          <input class="form-control" id="center_lng" name="center_lng" value="{{ $initialCenterLng }}" readonly />
        </div>
      </div>

      <input type="hidden" name="boundary_coordinates" id="boundary_coordinates" value="{{ is_array($initialBoundary) ? e(json_encode($initialBoundary, JSON_UNESCAPED_UNICODE)) : e((string) $initialBoundary) }}">

      <div class="mt-4">
        <label class="form-label d-block">حدود المنطقة على الخريطة</label>
        <div class="d-flex gap-2 flex-wrap mb-3">
          <button type="button" class="btn btn-outline-primary btn-sm" id="undo-point">حذف آخر نقطة</button>
          <button type="button" class="btn btn-outline-danger btn-sm" id="clear-polygon">مسح الحدود</button>
          <span class="badge bg-label-primary" id="points-count">عدد النقاط: 0</span>
        </div>
        <div id="area-map" style="height: 460px; border: 1px solid #d9d9d9; border-radius: 8px;"></div>
        <small class="text-muted d-block mt-2">اضغط على الخريطة لإضافة نقاط حدود المنطقة بالترتيب، ثم احفظ.</small>
      </div>

      <div class="d-flex gap-2 mt-5">
        <button class="btn btn-primary" type="submit">حفظ</button>
        <a href="{{ route('relief.areas.index') }}" class="btn btn-label-secondary">إلغاء</a>
      </div>
    </form>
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
      const defaultCenter = [31.43, 34.38];
      const map = L.map('area-map').setView(defaultCenter, 10);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap'
      }).addTo(map);

      const boundaryInput = document.getElementById('boundary_coordinates');
      const centerLatInput = document.getElementById('center_lat');
      const centerLngInput = document.getElementById('center_lng');
      const pointsCountEl = document.getElementById('points-count');
      const undoBtn = document.getElementById('undo-point');
      const clearBtn = document.getElementById('clear-polygon');

      let points = [];
      let markers = [];
      let polygon = null;

      try {
        const parsed = JSON.parse(boundaryInput.value || '[]');
        if (Array.isArray(parsed)) {
          points = parsed
            .filter(point => Array.isArray(point) && point.length === 2)
            .map(point => [Number(point[0]), Number(point[1])])
            .filter(point => Number.isFinite(point[0]) && Number.isFinite(point[1]));
        }
      } catch (e) {
        points = [];
      }

      function render() {
        markers.forEach(marker => map.removeLayer(marker));
        markers = [];
        if (polygon) {
          map.removeLayer(polygon);
          polygon = null;
        }

        points.forEach((point, index) => {
          const marker = L.circleMarker(point, {
            radius: 5,
            color: '#0d6efd',
            fillColor: '#0d6efd',
            fillOpacity: 1
          }).bindTooltip(`#${index + 1}`, { permanent: true, direction: 'top', offset: [0, -8] });

          marker.addTo(map);
          markers.push(marker);
        });

        if (points.length >= 3) {
          polygon = L.polygon(points, {
            color: '#0d6efd',
            weight: 2,
            fillOpacity: 0.2
          }).addTo(map);
        }

        boundaryInput.value = JSON.stringify(points);
        pointsCountEl.textContent = `عدد النقاط: ${points.length}`;

        if (points.length) {
          const centerLat = points.reduce((sum, point) => sum + point[0], 0) / points.length;
          const centerLng = points.reduce((sum, point) => sum + point[1], 0) / points.length;
          centerLatInput.value = centerLat.toFixed(7);
          centerLngInput.value = centerLng.toFixed(7);
        } else {
          centerLatInput.value = '';
          centerLngInput.value = '';
        }
      }

      map.on('click', function (event) {
        points.push([event.latlng.lat, event.latlng.lng]);
        render();
      });

      undoBtn.addEventListener('click', function () {
        points.pop();
        render();
      });

      clearBtn.addEventListener('click', function () {
        points = [];
        render();
      });

      render();

      if (points.length >= 3) {
        map.fitBounds(L.polygon(points).getBounds(), { padding: [20, 20] });
      } else if (points.length) {
        map.setView(points[0], 12);
      }
    });
  </script>
@endpush
