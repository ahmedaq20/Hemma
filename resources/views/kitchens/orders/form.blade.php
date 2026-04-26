@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header"><h5 class="mb-0">{{ $pageTitle }}</h5></div>
  <div class="card-body">
    <form action="{{ $formAction }}" method="POST" id="kitchen-order-form">
      @csrf
      @if ($method !== 'POST')
        @method($method)
      @endif

      <div class="row g-4 mb-4">
        <div class="col-md-4">
          <label class="form-label">المطبخ</label>
          <select class="form-select" name="kitchen_id" required>
            <option value="">-- اختر مطبخ --</option>
            @foreach ($kitchens as $kitchen)
              <option value="{{ $kitchen->id }}" @selected(old('kitchen_id', $order->kitchen_id) == $kitchen->id)>{{ $kitchen->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">الحالة</label>
          <select class="form-select" name="status">
            @foreach ($orderStatuses as $status)
              <option value="{{ $status }}" @selected(old('status', $order->status ?: 'pending') === $status)>{{ $orderStatusLabels[$status] ?? $status }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">ملاحظات</label>
          <input class="form-control" type="text" name="notes" value="{{ old('notes', $order->notes) }}">
        </div>
      </div>

      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">مواد الطلب</h6>
        <button type="button" class="btn btn-sm btn-outline-primary" id="add-order-item">إضافة مادة</button>
      </div>

      <div id="order-items">
        @php($oldItems = old('items', $order->items->map(fn ($item) => ['resource_id' => $item->resource_id, 'quantity' => $item->quantity])->values()->all()))
        @forelse ($oldItems as $index => $item)
          <div class="row g-3 align-items-end mb-2 order-item-row">
            <div class="col-md-7">
              <label class="form-label">المادة</label>
              <select class="form-select" name="items[{{ $index }}][resource_id]" required>
                <option value="">-- اختر مادة --</option>
                @foreach ($resources as $resource)
                  <option value="{{ $resource->id }}" @selected(($item['resource_id'] ?? null) == $resource->id)>{{ $resource->name }} ({{ $resource->unit }})</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">الكمية</label>
              <input type="number" min="0.01" step="0.01" class="form-control" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] ?? '' }}" required>
            </div>
            <div class="col-md-1 d-grid">
              <button type="button" class="btn btn-label-danger remove-order-item">×</button>
            </div>
          </div>
        @empty
          <div class="row g-3 align-items-end mb-2 order-item-row">
            <div class="col-md-7">
              <label class="form-label">المادة</label>
              <select class="form-select" name="items[0][resource_id]" required>
                <option value="">-- اختر مادة --</option>
                @foreach ($resources as $resource)
                  <option value="{{ $resource->id }}">{{ $resource->name }} ({{ $resource->unit }})</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">الكمية</label>
              <input type="number" min="0.01" step="0.01" class="form-control" name="items[0][quantity]" required>
            </div>
            <div class="col-md-1 d-grid">
              <button type="button" class="btn btn-label-danger remove-order-item">×</button>
            </div>
          </div>
        @endforelse
      </div>

      <div class="d-flex gap-2 mt-5">
        <button class="btn btn-primary" type="submit">حفظ</button>
        <a href="{{ route('kitchens.orders.index') }}" class="btn btn-label-secondary">إلغاء</a>
      </div>
    </form>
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
        [...container.querySelectorAll('.order-item-row')].forEach((row, index) => {
          row.querySelectorAll('[name]').forEach((field) => {
            field.name = field.name.replace(/items\[\d+\]/, `items[${index}]`);
          });
        });
      };

      const removeHandler = (event) => {
        const rows = container.querySelectorAll('.order-item-row');
        if (rows.length <= 1) return;
        event.target.closest('.order-item-row')?.remove();
        rebuildIndices();
      };

      container.addEventListener('click', (event) => {
        if (event.target.classList.contains('remove-order-item')) {
          removeHandler(event);
        }
      });

      addBtn.addEventListener('click', () => {
        const index = container.querySelectorAll('.order-item-row').length;
        const options = ['<option value="">-- اختر مادة --</option>']
          .concat(resourceOptions.map((resource) => `<option value="${resource.id}">${resource.label}</option>`))
          .join('');

        const wrapper = document.createElement('div');
        wrapper.className = 'row g-3 align-items-end mb-2 order-item-row';
        wrapper.innerHTML = `
          <div class="col-md-7">
            <label class="form-label">المادة</label>
            <select class="form-select" name="items[${index}][resource_id]" required>${options}</select>
          </div>
          <div class="col-md-4">
            <label class="form-label">الكمية</label>
            <input type="number" min="0.01" step="0.01" class="form-control" name="items[${index}][quantity]" required>
          </div>
          <div class="col-md-1 d-grid">
            <button type="button" class="btn btn-label-danger remove-order-item">×</button>
          </div>
        `;

        container.appendChild(wrapper);
      });
    })();
  </script>
@endpush

