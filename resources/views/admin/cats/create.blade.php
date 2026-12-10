<x-layouts.app title="Tambah Kucing">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-link px-0">&larr; Balik ke Beranda</a>
    <h1 class="h3">Tambah Kucing Baru</h1>
    <p class="text-muted">Upload foto terbaiknya lalu isi profil lengkap si anabul buat dipajang di galeri.</p>

    <x-cat-form
        :genders="$genders"
        :action="route('admin.cats.store')"
        method="POST"
        submit-label="Simpan Kucing"
        :cancel-url="route('admin.dashboard')"
    />
</x-layouts.app>
