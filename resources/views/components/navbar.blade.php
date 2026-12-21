<nav class="navbar">
    <div class="navbar-container">

        {{-- Logo --}}
        <a href="{{ url('/') }}" class="navbar-logo">
            <img
                src="{{ asset('images/logo-original.svg') }}"
                alt="LaporHutan"
            >
        </a>

        {{-- Navigation --}}
        <div class="navbar-links">
            <a href="{{ url('/') }}" @class(['navbar-link', 'active' => request()->is('/')])>
                Beranda
            </a>

            <a href="{{ route('laporan.index') }}" @class(['navbar-link', 'active' => request()->is('laporan*')])>
                Laporan
            </a>

            <a href="{{ route('peta') }}" @class(['navbar-link', 'active' => request()->is('peta*')])>
                Peta
            </a>

            @if (auth()->user()?->isAdmin())
                <a href="{{ route('admin.index') }}" @class(['navbar-link', 'active' => request()->is('admin*')])>
                    Admin
                </a>
            @endif
        </div>

        {{-- Action Buttons --}}
        <div class="navbar-actions">

            <a href="{{ url('/laporan/buat') }}" class="navbar-button navbar-button-accent">
                <span class="navbar-button-icon">
                    <i class="ph ph-plus"></i>
                </span>
                <span>Buat Laporan</span>
            </a>

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="navbar-button navbar-button-primary">
                        <span>Keluar</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="navbar-button navbar-button-primary">
                    <span>Masuk</span>
                </a>
            @endauth

        </div>

    </div>
</nav>
