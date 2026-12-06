<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <img src="@img('images/logo/logo-kck.png')" alt="Logo Klinik Cahaya Kemang">
            <span class="visually-hidden">Klinik Cahaya Kemang</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu"
            aria-controls="mainMenu" aria-expanded="false" aria-label="Buka menu navigasi">
            <i class="bi bi-list fs-1 text-navy"></i>
        </button>

        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}"
                        href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tentang') ? 'is-active' : '' }}"
                        href="{{ route('tentang') }}">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pelayanan') ? 'is-active' : '' }}"
                        href="{{ route('pelayanan') }}">Pelayanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kegiatan.*') ? 'is-active' : '' }}"
                        href="{{ route('kegiatan.index') }}">Kegiatan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.*') ? 'is-active' : '' }}"
                        href="{{ route('admin.home') }}">Admin</a>
                </li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a class="btn btn-ck-primary" href="#hubungi">Hubungi Kami</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
