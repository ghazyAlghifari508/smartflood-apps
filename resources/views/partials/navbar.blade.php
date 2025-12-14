<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav">
                <a class="nav-link @if(Route::current()->getName() == 'dashboard') active @endif" href="{{ route('dashboard') }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>

                @if(auth()->check() && auth()->user()->isAdmin())
                    <a class="nav-link @if(Route::current()->getName() == 'lokasi.index') active @endif" href="{{ route('lokasi.index') }}">
                        <i class="fas fa-map-marker-alt"></i> Lokasi Sensor
                    </a>
                @endif

                <a class="nav-link @if(Route::current()->getName() == 'laporan.index') active @endif" href="{{ route('laporan.index') }}">
                    <i class="fas fa-file-alt"></i> Laporan
                </a>
            </div>

            <div class="navbar-nav ms-auto">
                @if(auth()->check())
                    <span class="navbar-text me-3">
                        <i class="fas fa-user-circle"></i> {{ auth()->user()->name }}
                        @if(auth()->user()->isAdmin())
                            <span class="badge bg-danger">Admin</span>
                        @endif
                    </span>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="nav-link">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                @endif
            </div>
        </div>
    </div>
</nav>
