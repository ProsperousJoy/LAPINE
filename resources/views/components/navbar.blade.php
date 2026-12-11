<nav class="nav">
    <div class="container">
        <a class="brand" href="{{ route('bunnies.index') }}">
            <img src="{{ asset('images/lapine.svg') }}" alt="">
            LAPINE
        </a>

        <div class="nav-right">
            <span class="small muted">Hai, {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn ghost">Keluar</button>
            </form>
        </div>
    </div>
</nav>
