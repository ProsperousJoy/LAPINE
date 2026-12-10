@php
    $isAdmin = auth()->user()?->isAdmin() ?? false;
@endphp

<x-layouts.app title="Koleksi Kucing">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Koleksi Kucing</h1>
            <p class="text-muted mb-0">
                @if ($cats->total() > 0)
                    {{ $cats->total() }} kucing yang lagi tampil di galeri.
                @else
                    Belum ada kucing yang dipajang saat ini.
                @endif
            </p>
        </div>
        @if ($isAdmin)
            <a href="{{ route('admin.cats.create') }}" class="btn btn-feline"><i class="bi bi-plus-lg"></i> Tambah Kucing</a>
        @endif
    </div>

    @if ($cats->isEmpty())
        <x-empty-state :is-admin="$isAdmin" />
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            @foreach ($cats as $cat)
                <div class="col">
                    <x-cat-card :cat="$cat" :is-admin="$isAdmin" return-to="gallery" />
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $cats->links() }}
        </div>
    @endif
</x-layouts.app>
