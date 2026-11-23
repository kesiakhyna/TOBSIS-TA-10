
<aside class="sidebar">

    {{-- LOGO --}}
    <div class="sidebar-brand">
        <img src="{{ asset('images/tobsis.png') }}"
             alt="Logo TOBSIS"
             class="sidebar-logo">
    </div>

    {{-- MENU UTAMA --}}
    <div class="sidebar-heading">MENU UTAMA</div>

    <ul class="sidebar-menu">

        {{-- Dashboard --}}
        <li>
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>

        {{-- Data Wilayah --}}
        <li>
            <a href="#menuWilayah"
               data-bs-toggle="collapse"
               aria-expanded="{{ request()->routeIs('kecamatan.*', 'destinasi.*') ? 'true' : 'false' }}"
               class="{{ request()->routeIs('kecamatan.*', 'destinasi.*') ? 'active' : '' }}">
                <i class="bi bi-globe-asia-australia"></i>
                <span>Data Wilayah</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>

            <ul class="collapse sidebar-submenu {{ request()->routeIs('kecamatan.*', 'destinasi.*') ? 'show' : '' }}"
                id="menuWilayah">

                <li>
                    <a href="{{ route('kecamatan.index') }}"
                       class="{{ request()->routeIs('kecamatan.*') ? 'active' : '' }}">
                        <i class="bi bi-geo-alt"></i>
                        <span>Data Kecamatan</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('destinasi.index') }}"
                       class="{{ request()->routeIs('destinasi.*') ? 'active' : '' }}">
                        <i class="bi bi-map"></i>
                        <span>Destinasi Wisata</span>
                    </a>
                </li>

            </ul>
        </li>

        {{-- Data Kriteria --}}
        <li>
            <a href="{{ route('kriteria.index') }}"
               class="{{ request()->routeIs('kriteria.*') ? 'active' : '' }}">
                <i class="bi bi-sliders"></i>
                <span>Data Kriteria</span>
            </a>
        </li>

        {{-- Pengelolaan Data Penilaian --}}
        <li>
            <a href="#menuPenilaian"
               data-bs-toggle="collapse"
               aria-expanded="{{ request()->routeIs('penilaian.*', 'pendukung-kecamatan.*') ? 'true' : 'false' }}"
               class="{{ request()->routeIs('penilaian.*', 'pendukung-kecamatan.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-data-fill"></i>
                <span>Pengelolaan Penilaian</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>

            <ul class="collapse sidebar-submenu {{ request()->routeIs('penilaian.*', 'pendukung-kecamatan.*') ? 'show' : '' }}"
                id="menuPenilaian">

                <li>
                    <a href="{{ route('penilaian.index') }}"
                       class="{{ request()->routeIs('penilaian.*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard-check"></i>
                        <span>Penilaian Destinasi</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('pendukung-kecamatan.index') }}"
                       class="{{ request()->routeIs('pendukung-kecamatan.*') ? 'active' : '' }}">
                        <i class="bi bi-building"></i>
                        <span>Data Pendukung Kecamatan</span>
                    </a>
                </li>

            </ul>
        </li>

    </ul>

    {{-- ANALISIS SPK --}}
    <div class="sidebar-heading">ANALISIS SPK</div>

    <ul class="sidebar-menu">

        {{-- Manajemen Sesi --}}
        <li>
            <a href="{{ route('sesi-perhitungan.index') }}"
               class="{{ request()->routeIs('sesi-perhitungan.index', 'sesi-perhitungan.create', 'sesi-perhitungan.store', 'sesi-perhitungan.show') ? 'active' : '' }}">
                <i class="bi bi-folder2-open"></i>
                <span>Manajemen Sesi</span>
            </a>
        </li>

        {{-- Perhitungan AHP --}}
        <li>
            <a href="{{ route('perhitungan-ahp.index') }}"
            class="{{ request()->routeIs('perhitungan-ahp.*', 'sesi-perhitungan.ahp*') ? 'active' : '' }}">
                <i class="bi bi-calculator"></i>
                <span>Perhitungan AHP</span>
            </a>
        </li>

        {{-- Perhitungan TOPSIS --}}
        <li>
            <a href="{{ route('perhitungan-topsis.index') }}"
            class="{{ request()->routeIs('perhitungan-topsis.*', 'sesi-perhitungan.topsis*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i>
                <span>Perhitungan TOPSIS</span>
            </a>
        </li>

        {{-- Hasil Prioritas --}}
        <li>
            <a href="#">
                <i class="bi bi-trophy"></i>
                <span>Hasil Prioritas</span>
            </a>
        </li>

    </ul>

    {{-- LAINNYA --}}
    <div class="sidebar-heading">LAINNYA</div>

    <ul class="sidebar-menu">

        {{-- Pengaturan --}}
        <li>
            <a href="#">
                <i class="bi bi-gear-fill"></i>
                <span>Pengaturan</span>
            </a>
        </li>

    </ul>

</aside>
