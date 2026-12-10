@props([
    'cat' => null,
    'genders' => ['Jantan', 'Betina'],
    'action',
    'method' => 'POST',
    'submitLabel' => 'Simpan Kucing',
    'cancelUrl' => null,
])

@php
    $isEditing = $cat !== null;
    $cancelHref = $cancelUrl ?? ($isEditing ? route('cats.show', $cat) : route('admin.dashboard'));
    $selectedGender = old('gender', $cat?->gender ?? $genders[0]);
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="card card-body">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">Cek lagi ya, masih ada isian yang belum beres sebelum disimpan.</div>
    @endif

    <div class="row g-4">
        <div class="col-md-4">
            <label for="cat-image" class="form-label">Foto kucing {{ $isEditing ? '(opsional kalau mau ganti)' : '' }}</label>
            <img src="{{ $isEditing ? $cat->imageUrl() : '' }}" alt="Preview foto" id="cat-image-preview" class="img-fluid rounded mb-2 {{ $isEditing ? '' : 'd-none' }}">
            <input id="cat-image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-control @error('image') is-invalid @enderror" {{ $isEditing ? '' : 'required' }}>
            <div class="form-text">JPEG, PNG, atau WebP &middot; Maks 2 MB &middot; Min 200&times;200px</div>
            @error('image')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-8">
            <div class="mb-3">
                <label for="cat-name" class="form-label">Nama Kucing</label>
                <input id="cat-name" name="name" type="text" value="{{ old('name', $cat?->name) }}" placeholder="contoh: Miso" maxlength="100" required class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="cat-breed" class="form-label">Ras</label>
                <input id="cat-breed" name="breed" type="text" value="{{ old('breed', $cat?->breed) }}" placeholder="contoh: Tabby Oren" maxlength="100" required class="form-control @error('breed') is-invalid @enderror">
                @error('breed') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-sm-6 mb-3">
                    <label for="cat-age" class="form-label">Umur</label>
                    <input id="cat-age" name="age" type="text" value="{{ old('age', $cat?->age) }}" placeholder="contoh: 2 tahun" maxlength="50" required class="form-control @error('age') is-invalid @enderror">
                    @error('age') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-sm-6 mb-3">
                    <span class="form-label d-block">Jenis Kelamin</span>
                    @foreach ($genders as $genderOption)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="gender-{{ $loop->index }}" value="{{ $genderOption }}" {{ $selectedGender === $genderOption ? 'checked' : '' }}>
                            <label class="form-check-label" for="gender-{{ $loop->index }}">{{ $genderOption }}</label>
                        </div>
                    @endforeach
                    @error('gender') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="cat-description" class="form-label">Cerita / Catatan</label>
                <textarea id="cat-description" name="description" rows="5" maxlength="2000" required placeholder="Ceritain sifat lucunya..." class="form-control @error('description') is-invalid @enderror">{{ old('description', $cat?->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-feline">{{ $submitLabel }}</button>
            <a href="{{ $cancelHref }}" class="btn btn-secondary">Batal</a>
        </div>
    </div>
</form>
