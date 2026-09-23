<!-- Confirm Modal Markup -->
<div class="modal fade confirm-modal-backdrop" id="globalConfirmModal" tabindex="-1" aria-hidden="true" style="backdrop-filter: blur(8px); background-color: rgba(6, 16, 29, 0.45); z-index: 9999;">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden; background: var(--ds-surface);">
      <div class="modal-body p-5 text-center">
        <!-- Icon Wrapper with dynamic class -->
        <div id="confirmModalIconWrapper" class="mb-4 d-inline-flex align-items-center justify-content-center animate__animated animate__zoomIn" style="width: 72px; height: 72px; border-radius: 50%; transition: all 0.3s ease;">
          <i id="confirmModalIcon" class="ti fs-1" style="font-size: 2.25rem !important;"></i>
        </div>
        
        <!-- Content -->
        <h5 id="confirmModalTitle" class="fw-bolder mb-2" style="font-size: 1.15rem; color: var(--ds-text);"></h5>
        <p id="confirmModalText" class="text-muted mb-5" style="font-size: 0.9rem; line-height: 1.6; color: var(--ds-text-muted);"></p>
        
        <!-- Action Buttons -->
        <div class="d-flex align-items-center justify-content-center gap-3">
          <button type="button" class="btn btn-label-secondary px-4 py-2 border-0" id="confirmModalCancelBtn" data-bs-dismiss="modal" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; min-width: 100px;">{{ __('common.cancel') }}</button>
          <button type="button" class="btn px-4 py-2" id="confirmModalSubmitBtn" style="border-radius: 10px; font-weight: 700; font-size: 0.9rem; min-width: 100px; transition: all 0.2s;">{{ __('common.confirm') }}</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modalEl = document.getElementById('globalConfirmModal');
    if (!modalEl) return;
    
    const bsModal = new bootstrap.Modal(modalEl, {
        backdrop: 'static',
        keyboard: true
    });
    
    const iconWrapper = document.getElementById('confirmModalIconWrapper');
    const icon = document.getElementById('confirmModalIcon');
    const titleEl = document.getElementById('confirmModalTitle');
    const textEl = document.getElementById('confirmModalText');
    const cancelBtn = document.getElementById('confirmModalCancelBtn');
    const submitBtn = document.getElementById('confirmModalSubmitBtn');
    
    let currentResolve = null;
    
    window.confirmAction = function(options) {
        return new Promise((resolve) => {
            currentResolve = resolve;
            
            // Set defaults
            const title = options.title || '{{ __('common.confirm') }}';
            const text = options.text || '{{ __('common.confirm_delete_msg') }}';
            const type = options.type || 'danger'; // danger, warning, success, info
            const confirmText = options.confirmText || '{{ __('common.confirm') }}';
            const cancelText = options.cancelText || '{{ __('common.cancel') }}';
            
            titleEl.textContent = title;
            textEl.textContent = text;
            submitBtn.textContent = confirmText;
            cancelBtn.textContent = cancelText;
            
            // Clear previous classes
            iconWrapper.className = 'mb-4 d-inline-flex align-items-center justify-content-center';
            icon.className = 'ti fs-1';
            submitBtn.className = 'btn px-4 py-2';
            
            // Apply theme classes
            if (type === 'danger') {
                iconWrapper.style.backgroundColor = 'rgba(234, 84, 85, 0.1)';
                iconWrapper.style.color = '#ea5455';
                icon.classList.add('ti-trash');
                submitBtn.classList.add('btn-danger');
                submitBtn.style.background = '#ea5455';
                submitBtn.style.borderColor = '#ea5455';
            } else if (type === 'warning') {
                iconWrapper.style.backgroundColor = 'rgba(255, 159, 67, 0.1)';
                iconWrapper.style.color = '#ff9f43';
                icon.classList.add('ti-alert-triangle');
                submitBtn.classList.add('btn-warning');
                submitBtn.style.background = '#ff9f43';
                submitBtn.style.borderColor = '#ff9f43';
            } else if (type === 'success') {
                iconWrapper.style.backgroundColor = 'rgba(40, 199, 111, 0.1)';
                iconWrapper.style.color = '#28c76f';
                icon.classList.add('ti-circle-check');
                submitBtn.classList.add('btn-success');
                submitBtn.style.background = '#28c76f';
                submitBtn.style.borderColor = '#28c76f';
            } else { // info
                iconWrapper.style.backgroundColor = 'rgba(0, 207, 232, 0.1)';
                iconWrapper.style.color = '#00cfe8';
                icon.classList.add('ti-info-circle');
                submitBtn.classList.add('btn-info');
                submitBtn.style.background = '#00cfe8';
                submitBtn.style.borderColor = '#00cfe8';
            }
            
            bsModal.show();
        });
    };
    
    submitBtn.addEventListener('click', function() {
        if (currentResolve) {
            currentResolve(true);
            currentResolve = null;
        }
        bsModal.hide();
    });
    
    modalEl.addEventListener('hidden.bs.modal', function() {
        if (currentResolve) {
            currentResolve(false);
            currentResolve = null;
        }
    });
    
    // Auto-intercept click on elements with data-confirm
    $(document).on('click', '[data-confirm]', function(e) {
        const element = this;
        if (element.dataset.confirmed === 'true') {
            element.dataset.confirmed = 'false';
            return;
        }
        
        e.preventDefault();
        e.stopImmediatePropagation();
        
        const text = element.getAttribute('data-confirm');
        const title = element.getAttribute('data-confirm-title') || '{{ __('common.confirm') }}';
        const type = element.getAttribute('data-confirm-type') || 'warning';
        const confirmText = element.getAttribute('data-confirm-btn') || '{{ __('common.confirm') }}';
        
        window.confirmAction({
            title: title,
            text: text,
            type: type,
            confirmText: confirmText,
            cancelText: '{{ __('common.cancel') }}'
        }).then((confirmed) => {
            if (confirmed) {
                element.dataset.confirmed = 'true';
                
                // If it is inside a form or is a submit button, submit the form directly
                const form = element.closest('form');
                if (form && (element.type === 'submit' || element.tagName === 'BUTTON')) {
                    // Let the loading state fire correctly
                    form.submit();
                } else if (element.tagName === 'A' && element.href && !element.href.startsWith('javascript:')) {
                    window.location.href = element.href;
                } else {
                    element.click();
                }
            }
        });
    });
});
</script>
