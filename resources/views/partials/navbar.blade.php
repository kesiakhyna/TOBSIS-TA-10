@php $penggunaNav = auth()->user(); @endphp

<nav class="top-navbar">

    <div>
        <h6 class="mb-0 fw-semibold">
            Sistem Pendukung Keputusan
        </h6>

        <small class="text-secondary">
            Prioritas Pengembangan Destinasi Wisata Kabupaten Toba
        </small>
    </div>

    <div class="d-flex align-items-center gap-3">

        {{-- [BARU - Minggu 14] Notifikasi: admin = pembayaran menunggu verifikasi,
             pelanggan = sisa masa langganan. --}}
        @if($penggunaNav?->isAdmin())
            <a href="{{ route('admin.pesanan.index', ['status' => 'menunggu_verifikasi']) }}"
               class="btn btn-light rounded-circle position-relative"
               title="{{ $jumlahMenungguVerifikasi }} pembayaran menunggu verifikasi">
                <i class="bi bi-bell"></i>
                @if($jumlahMenungguVerifikasi > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $jumlahMenungguVerifikasi }}
                    </span>
                @endif
            </a>
        @elseif($penggunaNav)
            @php
                $sisaHariNav = $langgananNav
                    ? (int) now()->startOfDay()->diffInDays($penggunaNav->berakhirTerakhir(), false) + 1
                    : null;
            @endphp
            <a href="{{ route('langganan.index') }}"
               class="btn btn-sm {{ !$langgananNav ? 'btn-warning' : ($sisaHariNav <= 7 ? 'btn-outline-warning' : 'btn-outline-success') }}">
                <i class="bi bi-calendar-check me-1"></i>
                @if(!$langgananNav)
                    Belum aktif
                @else
                    Aktif {{ $sisaHariNav }} hari lagi
                @endif
            </a>
        @endif

        @if($penggunaNav)
            <div class="dropdown">
                <button class="btn p-0 border-0 d-flex align-items-center gap-2 text-start"
                        data-bs-toggle="dropdown" aria-expanded="false">

                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:38px;height:38px;background:#D0F0F4;color:#07558A;">
                        <i class="bi bi-person-fill fs-5"></i>
                    </div>

                    <div>
                        <div class="fw-semibold small">{{ $penggunaNav->nama }}</div>
                        <small class="text-secondary">
                            {{ $penggunaNav->isAdmin() ? 'Admin TOBSIS' : ($penggunaNav->kode_pelanggan . ' · ' . \Illuminate\Support\Str::limit($penggunaNav->instansi, 22)) }}
                        </small>
                    </div>

                    <i class="bi bi-chevron-down small text-secondary"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    @unless($penggunaNav->isAdmin())
                        <li>
                            <a class="dropdown-item" href="{{ route('langganan.index') }}">
                                <i class="bi bi-credit-card-2-front me-2"></i>Langganan Saya
                            </a>
                        </li>
                    @endunless
                    <li>
                        <a class="dropdown-item" href="{{ route('pengaturan.index') }}">
                            <i class="bi bi-gear me-2"></i>Pengaturan Akun
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        @endif

    </div>

</nav>
