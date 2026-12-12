(function () {
    'use strict';

    // Delete confirmation modal
    var modalElement = document.getElementById('deleteModal');

    if (modalElement) {
        var deleteModal = new bootstrap.Modal(modalElement);
        var nameTarget = modalElement.querySelector('[data-delete-name]');
        var confirmButton = modalElement.querySelector('[data-delete-confirm]');
        var pendingForm = null;

        document.querySelectorAll('form[data-confirm-delete]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                pendingForm = form;
                if (nameTarget) {
                    nameTarget.textContent = form.dataset.name || 'data ini';
                }
                deleteModal.show();
            });
        });

        if (confirmButton) {
            confirmButton.addEventListener('click', function () {
                if (pendingForm) {
                    pendingForm.submit();
                }
            });
        }
    }

    // Image preview before upload
    var imageInput = document.querySelector('[data-image-input]');
    var imagePreview = document.querySelector('[data-image-preview]');

    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function () {
            var file = imageInput.files && imageInput.files[0];
            if (file) {
                imagePreview.src = URL.createObjectURL(file);
            }
        });
    }

    // Copy text to clipboard
    document.querySelectorAll('[data-copy-target]').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.querySelector(button.dataset.copyTarget);
            if (!input) {
                return;
            }

            var done = function () {
                var original = button.innerHTML;
                button.innerHTML = '<i class="bi bi-check2"></i> Tersalin';
                setTimeout(function () {
                    button.innerHTML = original;
                }, 1800);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(input.value).then(done);
            } else {
                input.select();
                document.execCommand('copy');
                done();
            }
        });
    });
})();
