'use strict';

document.addEventListener('DOMContentLoaded', function () {
  const emailApp = document.querySelector('.app-email');
  const appSidebar = document.querySelector('.app-email-sidebar');
  const appEmailView = document.querySelector('#app-email-view');
  const appOverlay = document.querySelector('.app-overlay');
  const emailList = document.querySelector('.email-list');
  const emailFilters = document.querySelector('.email-filters');
  const emailSearch = document.querySelector('.email-search-input');
  const selectAllCheckbox = document.querySelector('#email-select-all');
  const listCheckboxes = document.querySelectorAll('.email-list-item-input');
  const toggleSidebarButtons = document.querySelectorAll('[data-email-sidebar-toggle]');
  const recipientsSelect = $('#emailContacts');
  const composeForms = document.querySelectorAll('[data-message-compose-form]');

  if (emailList && typeof PerfectScrollbar !== 'undefined') {
    new PerfectScrollbar(emailList, {
      wheelPropagation: false,
      suppressScrollX: true
    });
  }

  if (emailFilters && typeof PerfectScrollbar !== 'undefined') {
    new PerfectScrollbar(emailFilters, {
      wheelPropagation: false,
      suppressScrollX: true
    });
  }

  function closeSidebar() {
    appSidebar?.classList.remove('show');
    appOverlay?.classList.remove('show');
  }

  function openSidebar() {
    appSidebar?.classList.add('show');
    appOverlay?.classList.add('show');
  }

  function openMessageView() {
    if (!appEmailView) return;
    appEmailView.classList.add('show');
  }

  function closeMessageView() {
    if (!appEmailView) return;
    appEmailView.classList.remove('show');
  }

  if (emailApp) {
    toggleSidebarButtons.forEach(button => {
      button.addEventListener('click', function () {
        const target = button.getAttribute('data-target') || '';
        if (target.includes('app-email-view')) {
          closeMessageView();
          return;
        }

        if (appSidebar?.classList.contains('show')) {
          closeSidebar();
        } else {
          openSidebar();
        }
      });
    });

    appOverlay?.addEventListener('click', function () {
      closeSidebar();
      closeMessageView();
    });

    document.querySelectorAll('[data-open-message-view]').forEach(item => {
      item.addEventListener('click', function () {
        if (window.innerWidth < 1200) {
          openMessageView();
        }
      });
    });
  }

  if (selectAllCheckbox && listCheckboxes.length) {
    selectAllCheckbox.addEventListener('change', function (event) {
      const checked = event.currentTarget.checked;
      listCheckboxes.forEach(checkbox => {
        checkbox.checked = checked;
      });
    });

    listCheckboxes.forEach(checkbox => {
      checkbox.addEventListener('change', function () {
        selectAllCheckbox.checked = Array.from(listCheckboxes).every(item => item.checked);
      });
    });
  }

  if (emailSearch) {
    emailSearch.addEventListener('keyup', function (event) {
      const value = event.currentTarget.value.toLowerCase().trim();

      document.querySelectorAll('.email-list-item').forEach(item => {
        const haystack = item.textContent.toLowerCase();
        item.classList.toggle('d-none', value !== '' && !haystack.includes(value));
      });
    });
  }

  if (recipientsSelect.length && $.fn.select2) {
    recipientsSelect.wrap('<div class="position-relative"></div>').select2({
      placeholder: 'اختر المستلمين',
      dropdownParent: recipientsSelect.parent(),
      closeOnSelect: false,
      dir: 'rtl'
    });
  }

  if (typeof Quill !== 'undefined' && composeForms.length) {
    composeForms.forEach(function (form) {
      const editor = form.querySelector('.email-editor');
      const toolbar = form.querySelector('.email-editor-toolbar');
      const hiddenContentInput = form.querySelector('input[name="content"]');

      if (!editor || !toolbar || !hiddenContentInput) return;

      const quill = new Quill(editor, {
        modules: {
          toolbar: toolbar
        },
        placeholder: 'اكتب محتوى الرسالة هنا...',
        theme: 'snow'
      });

      const initialHtml = hiddenContentInput.value || '';
      if (initialHtml) {
        quill.root.innerHTML = initialHtml;
      }

      form.addEventListener('submit', function () {
        hiddenContentInput.value = quill.root.innerHTML;
      });
    });
  }
});
