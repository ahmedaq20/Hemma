@props([
    'label' => '',
    'key'   => '',
    'c'     => [],
    'type'  => 'input',
])

<div class="row g-3 mb-4">
  <div class="col-12">
    <h6 class="text-muted fw-semibold mb-0" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.04em;">
      {{ $label }}
    </h6>
  </div>
  <div class="col-md-6">
    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'بالعربية' : 'Arabic' }}</label>
    @if($type === 'textarea')
      <textarea class="form-control" name="{{ $key }}_ar" rows="3">{{ $c[$key . '_ar'] ?? '' }}</textarea>
    @else
      <input type="text" class="form-control" name="{{ $key }}_ar" value="{{ $c[$key . '_ar'] ?? '' }}">
    @endif
  </div>
  <div class="col-md-6">
    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'بالإنجليزية' : 'English' }}</label>
    @if($type === 'textarea')
      <textarea class="form-control" name="{{ $key }}_en" rows="3" dir="ltr">{{ $c[$key . '_en'] ?? '' }}</textarea>
    @else
      <input type="text" class="form-control" name="{{ $key }}_en" value="{{ $c[$key . '_en'] ?? '' }}" dir="ltr">
    @endif
  </div>
</div>
