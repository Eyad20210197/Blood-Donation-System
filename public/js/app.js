/**
 * Reusable client-side confirmation helper for destructive/state-changing forms.
 * Attach `data-confirm="Are you sure?"` to any <form> element.
 * Note: All authorization and state rules are strictly enforced server-side.
 */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var message = form.getAttribute('data-confirm') || 'Are you sure you want to proceed?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
});
