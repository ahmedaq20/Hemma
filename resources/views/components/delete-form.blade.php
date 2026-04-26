<form action="{{ $action }}" method="POST" class="d-inline">
  @csrf
  @method('DELETE')
  <button class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill btn-text-danger" type="submit" onclick="return confirm('هل أنت متأكد؟')" data-bs-toggle="tooltip" title="حذف">
    <i class="ti ti-trash"></i>
  </button>
</form>
