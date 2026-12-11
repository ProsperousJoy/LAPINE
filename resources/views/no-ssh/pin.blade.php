<x-layouts.guest title="PIN">
    <div class="narrow pixel-box hero">
        <h1>PIN</h1>
        @if ($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('no-ssh.unlock') }}">
            @csrf
            <div class="field">
                <label for="pin">PIN</label>
                <input id="pin" name="pin" type="password" inputmode="numeric" autocomplete="off" autofocus required>
            </div>
            <div class="field">
                <button type="submit" class="btn block">Buka</button>
            </div>
        </form>
    </div>
</x-layouts.guest>
