<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="deleteModalTitle">Konfirmasi Hapus</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body">
                Yakin mau hapus <strong data-modal-cat-name>kucing ini</strong>?
                Profil kucing ini beserta file fotonya bakal dihapus permanen dari galeri FELINE.
            </div>
            <form method="POST" action="" data-modal-form class="modal-footer">
                @csrf
                @method('DELETE')
                <input type="hidden" name="return_to" value="gallery" data-modal-return-to>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>
