// Shared browser interactions: dismissible alerts and confirmation modal.
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.alert-dismissible').forEach((element) => {
        window.setTimeout(() => {
            if (window.bootstrap?.Alert) {
                window.bootstrap.Alert.getOrCreateInstance(element).close();
            }
        }, 5000);
    });

    let pendingForm = null;
    const modalElement = document.getElementById('actionConfirmModal');
    const messageElement = document.getElementById('actionConfirmMessage');
    const continueButton = document.getElementById('actionConfirmSubmit');
    const modal = modalElement && window.bootstrap?.Modal
        ? window.bootstrap.Modal.getOrCreateInstance(modalElement)
        : null;

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.dataset.confirm) return;
        event.preventDefault();
        if (!modal) {
            if (window.confirm(form.dataset.confirm)) {
                HTMLFormElement.prototype.submit.call(form);
            }
            return;
        }
        pendingForm = form;
        messageElement.textContent = form.dataset.confirm;
        modal.show();
    });

    continueButton?.addEventListener('click', () => {
        if (!pendingForm) return;
        const form = pendingForm;
        pendingForm = null;
        modal?.hide();
        HTMLFormElement.prototype.submit.call(form);
    });

    modalElement?.addEventListener('hidden.bs.modal', () => {
        pendingForm = null;
    });
});
