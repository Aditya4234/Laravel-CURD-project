import 'bootstrap/dist/js/bootstrap.bundle.min.js';

/*
|--------------------------------------------------------------------------
| ProManage – shared UI behaviour
|--------------------------------------------------------------------------
*/

// Mobile sidebar toggle
document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-pm-toggle="sidebar"]');
    if (toggle) {
        event.preventDefault();
        document.querySelector('.pm-sidebar')?.classList.toggle('show');
        document.querySelector('.pm-sidebar-backdrop')?.classList.toggle('d-none');
        return;
    }

    if (event.target.closest('.pm-sidebar-backdrop')) {
        document.querySelector('.pm-sidebar')?.classList.remove('show');
        document.querySelector('.pm-sidebar-backdrop')?.classList.add('d-none');
    }
});

// Confirmation modal before destructive actions
const confirmModalElement = document.querySelector('#confirmModal');
if (confirmModalElement) {
    const confirmModal = new bootstrap.Modal(confirmModalElement);
    const confirmForm = document.querySelector('#confirmForm');
    const confirmMessage = document.querySelector('#confirmMessage');
    const confirmSubmit = document.querySelector('#confirmSubmit');

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-confirm]');
        if (!trigger) {
            return;
        }

        event.preventDefault();

        confirmMessage.textContent = trigger.dataset.confirm;
        confirmForm.action = trigger.dataset.url;
        confirmSubmit.textContent = trigger.dataset.confirmLabel || 'Delete';
        confirmModal.show();
    });
}

// Auto-hide Bootstrap toasts
document.querySelectorAll('.toast').forEach((toastElement) => {
    bootstrap.Toast.getOrCreateInstance(toastElement, { delay: 4000 }).show();
});
