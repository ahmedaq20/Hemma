@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12 col-lg-11 col-xl-10 mx-auto">
    <div class="card" style="border-radius: 6px !important; border: none !important; box-shadow: var(--ds-shadow-card, 0 14px 38px rgba(15,23,42,0.07)); overflow: hidden !important; background: var(--ds-surface, #ffffff);">
      <div class="card-header p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--ds-border, #e5eaf1) !important;">
        <div>
          <h5 class="card-title fw-bolder mb-1" style="font-family: 'Cairo', sans-serif; font-size: 1.15rem; color: var(--ds-text, #0f172a);">
            <i class="ti ti-clipboard-list text-primary me-2"></i>{{ $pageTitle }}
          </h5>
          <p class="mb-0 small text-muted" style="font-size: 0.85rem; font-family: 'Cairo', sans-serif;">إنشاء وتعديل طلبات المواد وتحديد الكميات المطلوبة لكل مادة</p>
        </div>
        <a href="{{ route('kitchens.orders.index') }}" class="btn btn-sm btn-label-secondary" style="font-family: 'Cairo', sans-serif; font-weight: 600;">
          <i class="ti ti-arrow-right me-1"></i>العودة للطلبات
        </a>
      </div>
      <div class="card-body p-4 pt-3">
        <form action="{{ $formAction }}" method="POST" id="kitchen-order-form">
          @csrf
          @if ($method !== 'POST') @method($method) @endif

          <div class="col-12 mt-3 mb-1">
            <div class="d-flex align-items-center gap-2 pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <span class="p-1 bg-label-primary rounded-2 text-primary" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;"><i class="ti ti-settings fs-5"></i></span>
              <div>
                <h6 class="fw-bold mb-0" style="font-family: 'Cairo', sans-serif; font-size: 0.95rem; color: var(--ds-text, #0f172a);">بيانات الطلب الأساسية</h6>
                <p class="mb-0 text-muted small" style="font-family: 'Cairo', sans-serif; font-size: 0.8rem;">حدد المطبخ المعني وحالة الطلب وأي ملاحظات إضافية</p>
              </div>
            </div>
          </div>

          <div class="row g-4 mt-1">
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">المطبخ <span class="text-danger">*</span></label>
              <select class="form-select" name="kitchen_id" required style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
                <option value="">-- اختر مطبخ --</option>
                @foreach ($kitchens as $kitchen)
                  <option value="{{ $kitchen->id }}" @selected(old('kitchen_id', $order->kitchen_id) == $kitchen->id)>{{ $kitchen->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">حالة الطلب</label>
              <select class="form-select" name="status" style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
                @foreach ($orderStatuses as $status)
                  <option value="{{ $status }}" @selected(old('status', $order->status ?: 'pending') === $status)>{{ $orderStatusLabels[$status] ?? $status }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; color: var(--ds-text-soft, #334155); font-size: 0.9rem;">ملاحظات</label>
              <input class="form-control" type="text" name="notes" value="{{ old('notes', $order->notes) }}" placeholder="ملاحظات اختيارية..." style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
            </div>
          </div>

          <div class="col-12 mt-5 pt-3 mb-2">
            <div class="d-flex align-items-center justify-content-between pb-2 border-bottom" style="border-color: var(--ds-border, #e5eaf1) !important;">
              <div class="d-flex align-items-center gap-2">
                <span class="p-1 bg-label-info rounded-2 text-info" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;"><i class="ti ti-package fs-5"></i></span>
                <div>
                  <h6 class="fw-bold mb-0" style="font-family: 'Cairo', sans-serif; font-size: 0.95rem; color: var(--ds-text, #0f172a);">مواد الطلب والكميات</h6>
                  <p class="mb-0 text-muted small" style="font-family: 'Cairo', sans-serif; font-size: 0.8rem;">حدد المواد المطلوبة وكمياتها</p>
                </div>
              </div>
              <button type="button" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1 px-3" id="add-order-item" style="border-radius: 8px; font-family: 'Cairo', sans-serif; font-weight: 600;">
                <i class="ti ti-plus fs-6"></i> إضافة مادة
              </button>
            </div>
          </div>

          <div id="order-items" class="mt-3">
            @php($oldItems = old('items', $order->items->map(fn ($item) => ['resource_id' => $item->resource_id, 'quantity' => $item->quantity])->values()->all()))
            @forelse ($oldItems as $index => $item)
              <div class="row g-3 align-items-end mb-3 order-item-row p-3 rounded-3 bg-light border" style="border-color: var(--ds-border, #e5eaf1) !important;">
                <div class="col-md-7">
                  <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">المادة <span class="text-danger">*</span></label>
                  <select class="form-select" name="items[{{ $index }}][resource_id]" required style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
                    <option value="">-- اختر مادة --</option>
                    @foreach ($resources as $resource)
                      <option value="{{ $resource->id }}" @selected(($item['resource_id'] ?? null) == $resource->id)>{{ $resource->name }} ({{ $resource->unit }})</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-3">
                  <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">الكمية <span class="text-danger">*</span></label>
                  <input type="number" min="0.01" step="0.01" class="form-control" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] ?? '' }}" required style="font-family: monospace; border-radius: 8px;">
                </div>
                <div class="col-md-2">
                  <button type="button" class="btn btn-label-danger w-100 d-flex align-items-center justify-content-center remove-order-item" style="border-radius: 8px; height: 38px;"><i class="ti ti-trash fs-5"></i></button>
                </div>
              </div>
            @empty
              <div class="row g-3 align-items-end mb-3 order-item-row p-3 rounded-3 bg-light border" style="border-color: var(--ds-border, #e5eaf1) !important;">
                <div class="col-md-7">
                  <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">المادة <span class="text-danger">*</span></label>
                  <select class="form-select" name="items[0][resource_id]" required style="font-family: 'Cairo', sans-serif; border-radius: 8px;">
                    <option value="">-- اختر مادة --</option>
                    @foreach ($resources as $resource)
                      <option value="{{ $resource->id }}">{{ $resource->name }} ({{ $resource->unit }})</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-3">
                  <label class="form-label fw-semibold" style="font-family: 'Cairo', sans-serif; font-size: 0.85rem; color: var(--ds-text-soft, #334155);">الكمية <span class="text-danger">*</span></label>
                  <input type="number" min="0.01" step="0.01" class="form-control" name="items[0][quantity]" required style="font-family: monospace; border-radius: 8px;">
                </div>
                <div class="col-md-2">
                  <button type="button" class="btn btn-label-danger w-100 d-flex align-items-center justify-content-center remove-order-item" style="border-radius: 8px; height: 38px;"><i class="ti ti-trash fs-5"></i></button>
                </div>
              </div>
            @endforelse
          </div>

          <div class="col-12 d-flex justify-content-between align-items-center mt-5 pt-3" style="border-top: 1px solid var(--ds-border, #e5eaf1) !important;">
            <a href="{{ route('kitchens.orders.index') }}" class="btn btn-label-secondary px-4 py-2 border-0" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px; font-family: 'Cairo', sans-serif;"><i class="ti ti-x me-1"></i>إلغاء</a>
            <button class="btn px-4 py-2 border-0" type="submit" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 120px; font-family: 'Cairo', sans-serif; background: var(--ds-blue-600, #2563eb); color: #ffffff; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);"><i class="ti ti-device-floppy me-1"></i>حفظ الطلب</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  const container = document.getElementById('order-items');
  const addBtn = document.getElementById('add-order-item');
  if (!container || !addBtn) return;
  const resourceOptions = @json($resources->map(fn($r) => ['id' => $r->id, 'label' => $r->name . ' (' . $r->unit . ')'])->values());
  const rebuildIndices = () => {
    [...container.querySelectorAll('.order-item-row')].forEach((row, i) => {
      row.querySelectorAll('[name]').forEach((f) => { f.name = f.name.replace(/items\[\d+\]/, `items[${i}]`); });
    });
  };
  container.addEventListener('click', (e) => {
    if (e.target.closest('.remove-order-item')) {
      if (container.querySelectorAll('.order-item-row').length <= 1) return;
      e.target.closest('.order-item-row')?.remove();
      rebuildIndices();
    }
  });
  addBtn.addEventListener('click', () => {
    const idx = container.querySelectorAll('.order-item-row').length;
    const opts = ['<option value="">-- اختر مادة --</option>'].concat(resourceOptions.map(r => `<option value="${r.id}">${r.label}</option>`)).join('');
    const w = document.createElement('div');
    w.className = 'row g-3 align-items-end mb-3 order-item-row p-3 rounded-3 bg-light border animate__animated animate__fadeIn';
    w.style.cssText = 'border-color: var(--ds-border, #e5eaf1) !important;';
    w.innerHTML = `<div class="col-md-7"><label class="form-label fw-semibold" style="font-family:'Cairo',sans-serif;font-size:0.85rem;color:var(--ds-text-soft,#334155);">المادة <span class="text-danger">*</span></label><select class="form-select" name="items[${idx}][resource_id]" required style="font-family:'Cairo',sans-serif;border-radius:8px;">${opts}</select></div><div class="col-md-3"><label class="form-label fw-semibold" style="font-family:'Cairo',sans-serif;font-size:0.85rem;color:var(--ds-text-soft,#334155);">الكمية <span class="text-danger">*</span></label><input type="number" min="0.01" step="0.01" class="form-control" name="items[${idx}][quantity]" required style="font-family:monospace;border-radius:8px;"></div><div class="col-md-2"><button type="button" class="btn btn-label-danger w-100 d-flex align-items-center justify-content-center remove-order-item" style="border-radius:8px;height:38px;"><i class="ti ti-trash fs-5"></i></button></div>`;
    container.appendChild(w);
  });
})();
</script>
@endpush
