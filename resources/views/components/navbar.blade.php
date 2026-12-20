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
            <a href="{{ url('/') }}" class="navbar-link active">
                Beranda
            </a>

            <a href="{{ url('/reports') }}" class="navbar-link">
                Laporan
            </a>

            <a href="{{ url('/maps') }}" class="navbar-link">
                Peta
            </a>
        </div>

        {{-- Action Buttons --}}
        <div class="navbar-actions">

            <a href="{{ url('/reports/create') }}" class="navbar-button navbar-button-accent">
                <span class="navbar-button-icon">
                    <i class="icon-report"></i>
                </span>
                <span>Buat Laporan</span>
            </a>

            <a href="{{ url('/login') }}" class="navbar-button navbar-button-primary">
                <span>Masuk</span>
            </a>

        </div>

    </div>
</nav>