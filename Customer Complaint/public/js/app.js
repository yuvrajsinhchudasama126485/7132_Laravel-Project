document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile sidebar drawer toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            document.body.classList.toggle('sidebar-open');
        });
    }

    if (sidebarBackdrop) {
        sidebarBackdrop.addEventListener('click', () => {
            document.body.classList.remove('sidebar-open');
        });
    }

    // 2. Reusable Bootstrap 5 delete confirmation modal
    const deleteModalEl = document.getElementById('deleteConfirmModal');
    const deleteForm = document.getElementById('deleteConfirmForm');
    const deleteTitle = document.getElementById('deleteConfirmTitle');
    const deleteMessage = document.getElementById('deleteConfirmMessage');

    if (deleteModalEl && deleteForm) {
        const bsModal = new bootstrap.Modal(deleteModalEl);

        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-delete-url]');
            if (!trigger) {
                return;
            }

            event.preventDefault();
            deleteForm.action = trigger.dataset.deleteUrl;
            deleteTitle.textContent = trigger.dataset.deleteTitle || 'Confirm Deletion';
            deleteMessage.textContent =
                trigger.dataset.deleteMessage ||
                'Are you sure you want to delete this record? This action cannot be undone.';
            bsModal.show();
        });
    }

    // 3. Auto-dismiss success flash alerts after 5.5 seconds
    document.querySelectorAll('.alert-auto-dismiss').forEach((alertEl) => {
        setTimeout(() => {
            const alert = bootstrap.Alert.getOrCreateInstance(alertEl);
            alert.close();
        }, 5500);
    });

    // 4. Initialize Bootstrap tooltips
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
        new bootstrap.Tooltip(el);
    });

    // 5. Sync complaint_type helper when category changes on complaint forms
    const categorySelect = document.getElementById('category_id');
    const complaintTypeInput = document.getElementById('complaint_type');

    if (categorySelect && complaintTypeInput) {
        categorySelect.addEventListener('change', () => {
            const selectedOption = categorySelect.options[categorySelect.selectedIndex];
            if (selectedOption && selectedOption.value && !complaintTypeInput.dataset.userEdited) {
                complaintTypeInput.placeholder = selectedOption.text.trim() + ' (default)';
            }
        });

        complaintTypeInput.addEventListener('input', () => {
            complaintTypeInput.dataset.userEdited = complaintTypeInput.value.trim() ? '1' : '';
        });
    }

    // 6. Auto-suggest today's resolution date when status switches to Resolved
    const statusSelect = document.getElementById('status');
    const resolutionDateInput = document.getElementById('resolution_date');

    if (statusSelect && resolutionDateInput) {
        statusSelect.addEventListener('change', () => {
            if (statusSelect.value === 'Resolved' && !resolutionDateInput.value) {
                const today = new Date();
                const yyyy = today.getFullYear();
                const mm = String(today.getMonth() + 1).padStart(2, '0');
                const dd = String(today.getDate()).padStart(2, '0');
                resolutionDateInput.value = `${yyyy}-${mm}-${dd}`;
            }
        });
    }

    // 7. Reset button clears validation states smoothly
    document.querySelectorAll('form button[type="reset"]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const form = btn.closest('form');
            if (!form) {
                return;
            }
            setTimeout(() => {
                form.querySelectorAll('.is-invalid').forEach((field) => {
                    field.classList.remove('is-invalid');
                });
            }, 0);
        });
    });
});
