<x-layouts.guest title="Masuk">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <i class="bi bi-balloon-heart display-5 text-feline"></i>
                        <h1 class="h4 mt-2">Masuk ke Galeri</h1>
                        <p class="text-muted small">Masuk pakai akun kamu buat lanjut.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger small">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus required placeholder="kamu@contoh.com" class="form-control @error('email') is-invalid @enderror">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="Masukkan password kamu" class="form-control @error('password') is-invalid @enderror">
                        </div>
                        <button type="submit" class="btn btn-feline w-100">Masuk</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.guest>
