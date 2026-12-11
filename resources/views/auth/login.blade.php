<x-layouts.guest title="Masuk">
    <div class="narrow pixel-box hero">
        <div style="text-align:center">
            <img src="{{ asset('images/lapine.svg') }}" alt="" width="64" height="64" style="image-rendering:pixelated">
            <h1 style="margin-top:.8rem">LAPINE</h1>
            <p class="muted small">Masuk pakai akunmu untuk lihat galeri kelinci.</p>
        </div>

        @if ($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus required placeholder="kamu@contoh.com">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <div class="field">
                <button type="submit" class="btn block">Masuk</button>
            </div>
        </form>
    </div>
    <x-pixel-row :items="['abu', 'carrot', 'mochi', 'heart', 'sakura']" />
</x-layouts.guest>
