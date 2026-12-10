<x-layouts.app title="Edit {{ $cat->name }}">
    <a href="{{ route('cats.show', $cat) }}" class="btn btn-link px-0">&larr; Balik ke {{ $cat->name }}</a>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3">Edit {{ $cat->name }}</h1>
            <p class="text-muted">Ubah info profilnya atau ganti foto kucing yang sekarang tampil.</p>
        </div>
        <button type="button" class="btn btn-outline-danger"
            data-delete-trigger
            data-delete-url="{{ route('admin.cats.destroy', $cat) }}"
            data-cat-name="{{ $cat->name }}"
            data-return-to="gallery">
            <i class="bi bi-trash"></i> Hapus Kucing
        </button>
    </div>

    <x-cat-form
        :cat="$cat"
        :genders="$genders"
        :action="route('admin.cats.update', $cat)"
        method="PUT"
        submit-label="Simpan Perubahan"
        :cancel-url="route('cats.show', $cat)"
    />
</x-layouts.app>
