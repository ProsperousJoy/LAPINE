@props(['isAdmin' => false])

<div class="card text-center py-5">
    <div class="card-body">
        <i class="bi bi-moon-stars display-4 text-muted"></i>
        <h2 class="h5 mt-3">Galerinya masih sepi nih</h2>
        <p class="text-muted">
            @if ($isAdmin)
                Yuk mulai isi koleksinya dengan tambah foto dan profil kucing pertamamu.
            @else
                Belum ada foto kucing yang dipajang saat ini. Cek lagi nanti ya!
            @endif
        </p>
        @if ($isAdmin)
            <a href="{{ route('admin.cats.create') }}" class="btn btn-feline">Tambah Kucing</a>
        @endif
    </div>
</div>
