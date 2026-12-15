<style>
    /* PERBAIKAN JARAK & TAMPILAN SIDEBAR */

    /* [BARU - Minggu 14] menu bertambah, sidebar bisa di-scroll */
    .sidebar { overflow-y: auto; }
    
    .sidebar-menu li {
        margin-bottom: 4px;
    }

    /* Menu Utama: Tetep 1 baris */
    .sidebar-menu > li > a {
        display: flex;
        align-items: center;
        padding: 10px 15px;
        white-space: nowrap; 
        font-size: 13px; 
    }

    .sidebar-menu > li > a .bi-chevron-down {
        font-size: 12px;
        margin-left: auto; 
    }

    /* Submenu: Dikasih jarak & Boleh Turun Baris (Wrap) */
    .sidebar-submenu {
        margin-top: 5px;
        margin-bottom: 10px;
        padding-left: 0;
        list-style: none;
    }

    .sidebar-submenu li {
        margin-bottom: 2px;
    }

    /* PERBAIKAN DI SINI: Padding dikurangi, white-space jadi normal */
    .sidebar-submenu li a {
        display: flex;
        align-items: flex-start; /* Ikon tetep di atas kalau teksnya turun */
        padding: 8px 15px 8px 35px; /* Padding kiri dikurangi jadi 35px */
        font-size: 13px;
        color: #a0aec0; 
        border-radius: 8px; 
        margin: 0 10px; 
        text-decoration: none;
        transition: all 0.2s ease;
        
        /* KUNCI BIAR TEKS BISA TURUN BARIS */
        white-space: normal; 
        line-height: 1.4;
    }

    .sidebar-submenu li a:hover,
    .sidebar-submenu li a.active {
        background-color: #0d6efd; 
        color: #ffffff !important;
    }

    .sidebar-submenu li a i {
        margin-right: 10px;
        margin-top: 2px; /* Ratain sama teks baris pertama */
        font-size: 14px;
        flex-shrink: 0;
    }
</style>

<aside class="sidebar">

    {{-- LOGO --}}
    <div class="sidebar-brand">
        <img src="{{ asset('images/tobsis.png') }}"
             alt="Logo TOBSIS"
             class="sidebar-logo">
    </div>

    @php
        // [BARU - Minggu 14] Menu SPK tampil untuk admin atau pelanggan dengan langganan aktif.
        $penggunaSidebar = auth()->user();
        $bolehSpk = $penggunaSidebar && ($penggunaSidebar->isAdmin() || $langgananNav);
    @endphp

    @if($bolehSpk)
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
               aria-expanded="{{ request()->routeIs('penilaian.*', 'pendukung-kecamatan.*', 'admin.impor.*') ? 'true' : 'false' }}"
               class="{{ request()->routeIs('penilaian.*', 'pendukung-kecamatan.*', 'admin.impor.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-data-fill"></i>
                <span>Pengelolaan Penilaian</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>

            <ul class="collapse sidebar-submenu {{ request()->routeIs('penilaian.*', 'pendukung-kecamatan.*', 'admin.impor.*') ? 'show' : '' }}"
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

                @admin
                <li>
                    <a href="{{ route('admin.impor.index') }}"
                       class="{{ request()->routeIs('admin.impor.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-arrow-up"></i>
                        <span>Impor Data (Excel)</span>
                    </a>
                </li>
                @endadmin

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
            <a href="{{ route('hasil-prioritas.index') }}"
               class="{{ request()->routeIs('hasil-prioritas.*') ? 'active' : '' }}">
                <i class="bi bi-trophy"></i>
                <span>Hasil Prioritas</span>
            </a>
        </li>

    </ul>

    @endif

    @if($penggunaSidebar && $penggunaSidebar->isAdmin())
    {{-- [BARU - Minggu 14] USAHA: khusus tim TOBSIS --}}
    <div class="sidebar-heading">USAHA</div>

    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('admin.pesanan.index') }}"
               class="{{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Pesanan & Transaksi</span>
                @if($jumlahMenungguVerifikasi > 0)
                    <span class="badge rounded-pill bg-danger ms-auto">{{ $jumlahMenungguVerifikasi }}</span>
                @endif
            </a>
        </li>
        <li>
            <a href="{{ route('admin.pelanggan.index') }}"
               class="{{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span>Pelanggan</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.laporan.penjualan') }}"
               class="{{ request()->routeIs('admin.laporan.penjualan') ? 'active' : '' }}">
                <i class="bi bi-graph-up-arrow"></i>
                <span>Laporan Penjualan</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.laporan.keuangan') }}"
               class="{{ request()->routeIs('admin.laporan.keuangan', 'admin.pengeluaran.*') ? 'active' : '' }}">
                <i class="bi bi-wallet2"></i>
                <span>Keuangan</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.feedback.index') }}"
               class="{{ request()->routeIs('admin.feedback.*') ? 'active' : '' }}">
                <i class="bi bi-chat-square-heart"></i>
                <span>Feedback Pelanggan</span>
            </a>
        </li>
    </ul>
    @endif

    {{-- LAINNYA --}}
    <div class="sidebar-heading">LAINNYA</div>

    <ul class="sidebar-menu">

        @if($penggunaSidebar && !$penggunaSidebar->isAdmin())
        {{-- [BARU - Minggu 14] Langganan pelanggan --}}
        <li>
            <a href="{{ route('langganan.index') }}"
               class="{{ request()->routeIs('langganan.*', 'feedback.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card-2-front"></i>
                <span>Langganan Saya</span>
                @if(!$langgananNav)
                    <span class="badge rounded-pill bg-warning text-dark ms-auto">!</span>
                @endif
            </a>
        </li>
        @endif

        {{-- Pengaturan --}}
        <li>
            <a href="{{ route('pengaturan.index') }}"
               class="{{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
                <i class="bi bi-gear-fill"></i>
                <span>Pengaturan</span>
            </a>
        </li>

    </ul>

</aside>