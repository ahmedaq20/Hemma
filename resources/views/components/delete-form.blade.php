<form action="{{ $action }}" method="POST" class="d-inline">
  @csrf
  @method('DELETE')
  <button class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill btn-text-danger" type="submit" data-confirm="{{ __('common.confirm_delete_msg') }}" data-confirm-title="{{ __('common.confirm_delete_title') }}" data-confirm-type="danger" data-confirm-btn="{{ __('common.delete') }}" data-bs-toggle="tooltip" title="{{ __('common.delete') }}">
    <i class="ti ti-trash"></i>
  </button>
</form>
