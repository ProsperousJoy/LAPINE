@php
    $isAdmin = auth()->user()?->isAdmin() ?? false;
@endphp

<x-layouts.app title="{{ $cat->name }}">
    <a href="{{ route('cats.index') }}" class="btn btn-link px-0 mb-3">&larr; Balik ke Koleksi</a>

    <div class="row g-4">
        <div class="col-md-5">
            <img src="{{ $cat->imageUrl() }}" alt="{{ $cat->name }}, {{ $cat->breed }}" class="img-fluid rounded shadow-sm">
        </div>
        <div class="col-md-7">
            <h1 class="h2">{{ $cat->name }}</h1>
            <table class="table table-sm w-auto">
                <tr><th class="pe-4">Ras</th><td>{{ $cat->breed }}</td></tr>
                <tr><th class="pe-4">Umur</th><td>{{ $cat->age }}</td></tr>
                <tr><th class="pe-4">Jenis Kelamin</th><td>{{ $cat->gender }}</td></tr>
            </table>

            <h2 class="h5">Catatan</h2>
            <p>{{ $cat->description }}</p>

            @if ($isAdmin)
                <a href="{{ route('admin.cats.edit', $cat) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit Profil</a>
                <button type="button" class="btn btn-outline-danger"
                    data-delete-trigger
                    data-delete-url="{{ route('admin.cats.destroy', $cat) }}"
                    data-cat-name="{{ $cat->name }}"
                    data-return-to="gallery">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            @endif
        </div>
    </div>
</x-layouts.app>
