<form action="{{ $action }}" method="POST" class="d-inline">
  @csrf
  @method('DELETE')
  <button class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill btn-text-danger" type="submit" data-confirm="هل أنت متأكد من رغبتك في حذف هذا السجل؟ لا يمكن التراجع عن هذه العملية." data-confirm-title="تأكيد الحذف" data-confirm-type="danger" data-confirm-btn="نعم، حذف" data-bs-toggle="tooltip" title="حذف">
    <i class="ti ti-trash"></i>
  </button>
</form>
