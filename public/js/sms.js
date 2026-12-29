document.addEventListener('DOMContentLoaded', function () {
    // Initialize AOS gently
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 450,
            once: true,
            offset: 20,
            easing: 'ease-out'
        });
    }

    // Sidebar toggle (responsive)
    const toggleBtn = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            if (window.innerWidth < 992) {
                document.body.classList.toggle('sidebar-open');
                if (backdrop) backdrop.classList.toggle('show');
            } else {
                document.body.classList.toggle('sidebar-collapsed');
            }
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function () {
            document.body.classList.remove('sidebar-open');
            backdrop.classList.remove('show');
        });
    }

    // Reusable Delete Confirmation Modal
    const deleteModal = document.getElementById('deleteConfirmModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            const action = button.getAttribute('data-action');
            const name = button.getAttribute('data-name') || 'this record';

            const form = deleteModal.querySelector('#deleteConfirmForm');
            const targetName = deleteModal.querySelector('#deleteTargetName');

            if (form) form.setAttribute('action', action);
            if (targetName) targetName.textContent = name;
        });
    }

    // Auto-dismiss alerts after 5 seconds
    document.querySelectorAll('.alert-auto-dismiss').forEach(function (alertEl) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alertEl);
            bsAlert.close();
        }, 5000);
    });
});
