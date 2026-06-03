@extends('layouts.app')

@php
  $initialBoundary = old('boundary_coordinates', $area->boundary_coordinates ?? []);
  $initialCenterLat = old('center_lat', $area->center_lat);
  $initialCenterLng = old('center_lng', $area->center_lng);
@endphp

@section('content')
<div class="row">
  <div class="col-12 col-lg-11 col-xl-10 mx-auto">
    
    <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      
      {{-- ── Header ── --}}
      <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="card-title fw-bolder mb-1" style="font-family: 'Cairo', sans-serif; font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-map-2 text-primary me-2"></i>{{ $pageTitle }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem; font-family: 'Cairo', sans-serif;">تسجيل وتعريف الحدود الجغرافية للمنطقة ورسم نطاقها التوزيعي على الخريطة</p>
        </div>
        <a href="{{ route('relief.areas.index') }}" class="btn btn-sm btn-label-secondary" style="font-family: 'Cairo', sans-serif; font-weight: 600;">
          <i class="ti ti-arrow-right me-1"></i>العودة للمناطق
        </a>
      </div>

      <div class="card-body p-4 pt-3">
        <form action="{{ $formAction }}" method="POST" id="area-form">
          @csrf
          @if ($method !== 'POST')
            @method($method)
          @endif

          {{-- ── القسم 1: بيانات المنطقة ── --}}
          <div class="col-12 mt-3 mb-1">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-primary rounded-2 text-primary" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;">
                <i class="ti ti-world-latitude fs-5"></i>
              </span>
              <div>
                <h6 class="fw-bold mb-0" style="font-family: 'Cairo', sans-serif; font-size: 0.95rem; color: var(--ds-text, #0f172a);">بيانات المنطقة الجغرافية</h6>
                <p class="mb-0 text-muted small" style="font-family: 'Cairo', sans-serif; font-size: 0.8rem;">أدخل اسم المنطقة وسيتم تحديد خطوط الطول والعرض للرسم تلقائياً</p>
              </div>
            </div>
          </div>

          <div class="row g-4 mt-1">
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">اسم المنطقة <span class="text-danger">*</span></label>
              <input class="form-control" name="name" value="{{ old('name', $area->name) }}" required placeholder="مثال: المنطقة الشمالية" style="font-family: 'Cairo', sans-serif; border-radius: 8px;" />
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">مركز المنطقة (Lat)</label>
              <input class="form-control" id="center_lat" name="center_lat" value="{{ $initialCenterLat }}" readonly placeholder="يحدد تلقائياً" style="font-family: monospace; border-radius: 8px; background-color: var(--ds-surface-muted, #f8fafc);" />
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">مركز المنطقة (Lng)</label>
              <input class="form-control" id="center_lng" name="center_lng" value="{{ $initialCenterLng }}" readonly placeholder="يحدد تلقائياً" style="font-family: monospace; border-radius: 8px; background-color: var(--ds-surface-muted, #f8fafc);" />
            </div>
          </div>

          <input type="hidden" name="boundary_coordinates" id="boundary_coordinates" value="{{ is_array($initialBoundary) ? e(json_encode($initialBoundary, JSON_UNESCAPED_UNICODE)) : e((string) $initialBoundary) }}">

          {{-- ── القسم 2: حدود المنطقة على الخريطة (متباعد ومرتب) ── --}}
          <div class="col-12 mt-5 pt-3 mb-2">
            <div class="d-flex align-items-center justify-content-between pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <div class="d-flex align-items-center gap-2">
                <span class="p-1 bg-label-info rounded-2 text-info" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;">
                  <i class="ti ti-polygon fs-5"></i>
                </span>
                <div>
                  <h6 class="fw-bold mb-0" style="font-family: 'Cairo', sans-serif; font-size: 0.95rem; color: var(--ds-text, #0f172a);">تحديد حدود المنطقة على الخريطة</h6>
                  <p class="mb-0 text-muted small" style="font-family: 'Cairo', sans-serif; font-size: 0.8rem;">اضغط متتالياً لتشكيل مضلع يغطي نطاق المنطقة الجغرافية</p>
                </div>
              </div>
              <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-warning d-flex align-items-center gap-1" id="undo-point" style="border-radius: 8px; font-family: 'Cairo', sans-serif; font-weight: 600;">
                  <i class="ti ti-arrow-back-up fs-5"></i>حذف آخر نقطة
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1" id="clear-polygon" style="border-radius: 8px; font-family: 'Cairo', sans-serif; font-weight: 600;">
                  <i class="ti ti-circle-x fs-5"></i>مسح الحدود
                </button>
                <span class="badge bg-label-primary px-3 py-2" id="points-count" style="border-radius: 8px; font-family: 'Cairo', sans-serif; font-size: 0.8rem; font-weight: 600;">عدد النقاط: 0</span>
              </div>
            </div>
          </div>

          {{-- خريطة الحدود التفاعلية --}}
          <div class="mt-3">
            <div id="area-map" style="height: 460px; border: 1px solid var(--ds-border, #e5eaf1); border-radius: 12px; box-shadow: 0 4px 18px rgba(15,23,42,0.02); overflow: hidden; z-index: 1;"></div>
            <small class="text-muted d-block mt-2" style="font-family: 'Cairo', sans-serif; font-size: 0.8rem;"><i class="ti ti-info-circle me-1 text-primary"></i>اضغط متتالياً على نقاط الخريطة لتشكيل الحدود التوزيعية بالترتيب، ثم اضغط حفظ.</small>
          </div>

          {{-- أزرار الإجراءات في الأسفل (متباعدة بالكامل) ── --}}
          <div class="col-12 d-flex justify-content-between align-items-center mt-5 pt-3" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
            <a href="{{ route('relief.areas.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px; font-family: 'Cairo', sans-serif;">
              <i class="ti ti-x me-1"></i>إلغاء
            </a>
            <button class="btn px-4 py-2 border-0" type="submit" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 120px; transition: all 0.2s; font-family: 'Cairo', sans-serif; background: var(--ds-blue-600, #2563eb); color: #ffffff; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);">
              <i class="ti ti-device-floppy me-1"></i>حفظ المنطقة والحدود
            </button>
          </div>
        </form>
      </div>

    </div>

  </div>
</div>
@endsection

@push('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
  <style>
    /* تصحيحات خاصة بالخريطة لتتماشى مع التموضع والحدود المدوّرة */
    #area-map {
      background-color: #f8fafc;
    }
  </style>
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
            color: '#2563eb',
            fillColor: '#2563eb',
            fillOpacity: 1
          }).bindTooltip(`#${index + 1}`, { permanent: true, direction: 'top', offset: [0, -8] });

          marker.addTo(map);
          markers.push(marker);
        });

        if (points.length >= 3) {
          polygon = L.polygon(points, {
            color: '#2563eb',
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
