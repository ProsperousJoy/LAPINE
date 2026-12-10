// Modal hapus kucing
document.querySelectorAll('[data-delete-trigger]').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var modalEl = document.getElementById('deleteModal');
        if (!modalEl) return;
        modalEl.querySelector('[data-modal-form]').action = btn.dataset.deleteUrl;
        modalEl.querySelector('[data-modal-cat-name]').textContent = btn.dataset.catName;
        modalEl.querySelector('[data-modal-return-to]').value = btn.dataset.returnTo || 'gallery';
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    });
});

// Preview foto sebelum upload
var imageInput = document.getElementById('cat-image');
if (imageInput) {
    imageInput.addEventListener('change', function () {
        var preview = document.getElementById('cat-image-preview');
        if (this.files && this.files[0]) {
            preview.src = URL.createObjectURL(this.files[0]);
            preview.classList.remove('d-none');
        }
    });
}
