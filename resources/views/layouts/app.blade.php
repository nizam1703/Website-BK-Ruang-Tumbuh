<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ruang Tumbuh — Media Layanan BK')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/ruang-tumbuh-logo.svg') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        :root {
            --rt-primary: #136f43;
            --rt-primary-dark: #0d5432;
            --rt-primary-soft: #eaf5ee;
            --rt-leaf: #7ac142;
            --rt-leaf-soft: #f2f9ec;
            --rt-gold: #f4b41a;
            --rt-gold-soft: #fff8e6;
            --rt-bg: #f8fbf8;
            --rt-surface: #ffffff;
            --rt-border: #dce8df;
            --rt-text: #1b2a22;
            --rt-muted: #5c6f65;
        }

        body {
            font-size: 1rem;
            line-height: 1.65;
            background-color: var(--rt-bg);
            color: var(--rt-text);
        }

        /* Penyesuaian Komponen agar Selaras dengan Logo */
        .navbar.bg-primary {
            background: linear-gradient(90deg, var(--rt-primary-dark) 0%, var(--rt-primary) 100%) !important;
            border-bottom: 3px solid var(--rt-leaf);
        }

        .brand-logo-badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: #ffffff;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
            flex-shrink: 0;
        }

        .brand-logo-badge img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .btn-primary {
            background-color: var(--rt-primary) !important;
            border-color: var(--rt-primary) !important;
            color: #ffffff !important;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--rt-primary-dark) !important;
            border-color: var(--rt-primary-dark) !important;
        }

        .btn-outline-primary {
            color: var(--rt-primary) !important;
            border-color: var(--rt-primary) !important;
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus {
            background-color: var(--rt-primary) !important;
            border-color: var(--rt-primary) !important;
            color: #ffffff !important;
        }

        .text-primary {
            color: var(--rt-primary) !important;
        }

        .bg-terracotta-soft,
        .bg-botanical-soft {
            background-color: var(--rt-leaf-soft) !important;
            border: 1px solid #d5ebc4;
            color: var(--rt-text);
        }

        .card,
        .card-accessible {
            background-color: var(--rt-surface);
            border: 1px solid var(--rt-border) !important;
            border-radius: 14px;
        }

        .card-header {
            border-bottom: 1px solid var(--rt-border) !important;
            border-top-left-radius: 14px !important;
            border-top-right-radius: 14px !important;
        }

        .sidebar-wrapper {
            width: 270px;
            flex-shrink: 0;
            border-color: var(--rt-border) !important;
        }

        .sidebar-nav .nav-link {
            color: var(--rt-text);
            border-radius: 10px;
            padding: 0.65rem 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar-nav .nav-link:hover {
            background-color: var(--rt-primary-soft);
            color: var(--rt-primary-dark);
        }

        .sidebar-nav .nav-link.active {
            background-color: var(--rt-primary);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 3px 10px rgba(19, 111, 67, 0.2);
        }

        .char-counter {
            font-size: 0.78rem;
            color: var(--rt-muted);
        }

        .char-counter.near-limit {
            color: #b45309;
            font-weight: 600;
        }

        /* Kontrol Sidebar Mobile (Geser dari Kanan) & Desktop (Kolom Kiri) */
        #sidebarBackdrop {
            display: none;
        }

        @media (max-width: 991.98px) {
            #appSidebar {
                position: fixed !important;
                top: 0 !important;
                right: 0 !important;
                left: auto !important;
                bottom: 0 !important;
                width: 285px !important;
                max-width: 85vw !important;
                height: 100dvh !important;
                z-index: 1055 !important;
                background-color: #ffffff !important;
                transform: translateX(100%) !important;
                visibility: hidden !important;
                transition: transform 0.25s ease-in-out, visibility 0.25s ease-in-out !important;
                display: flex !important;
                flex-direction: column !important;
                box-shadow: -8px 0 24px rgba(0, 0, 0, 0.2) !important;
                border-left: 1px solid var(--rt-border) !important;
            }

            #appSidebar.is-open {
                transform: translateX(0) !important;
                visibility: visible !important;
            }

            #appSidebar .offcanvas-header {
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                padding: 1rem 1.25rem !important;
            }

            #appSidebar .offcanvas-body {
                display: flex !important;
                flex-direction: column !important;
                justify-content: space-between !important;
                flex-grow: 1 !important;
                overflow-y: auto !important;
                padding: 1rem !important;
            }

            #sidebarBackdrop.is-open {
                display: block !important;
                position: fixed !important;
                inset: 0 !important;
                background-color: rgba(0, 0, 0, 0.45) !important;
                z-index: 1050 !important;
            }
        }

        @media print {
            .no-print { display: none !important; }
            body { background-color: #ffffff !important; }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    @php
        $authUser = auth()->check() ? auth()->user() : null;
        $isKonseli = isset($currentStudent);
        $isKonselor = !$isKonseli && $authUser && $authUser->role === 'konselor';
        $isAdminSekolah = !$isKonseli && $authUser && $authUser->role === 'admin_sekolah';
        $isSuperAdmin = !$isKonseli && $authUser && $authUser->role === 'super_admin';
        $isAdmin = !$isKonseli && $authUser && $authUser->role === 'admin';
        $hasSidebar = $isKonseli || $isKonselor || $isAdminSekolah || $isSuperAdmin;
    @endphp

    {{-- Top Navbar --}}
    <nav class="navbar navbar-dark bg-primary shadow-sm sticky-top no-print">
        <div class="{{ $hasSidebar ? 'container-fluid px-3 px-lg-4' : 'container' }}">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2 mb-0" href="{{ url('/') }}">
                <span class="brand-logo-badge">
                    <img src="{{ asset('images/ruang-tumbuh-logo.svg') }}" alt="Logo Ruang Tumbuh">
                </span>
                <span>Ruang Tumbuh</span>
            </a>

            <div class="ms-auto d-flex align-items-center gap-2">
                @if($isKonseli)
                    <span class="badge bg-white text-primary fw-semibold d-none d-md-inline">
                        <i class="bi bi-person-badge me-1"></i>{{ $currentStudent->nama_panggilan }} ({{ $currentStudent->classRoom->kode_kelas }})
                    </span>
                    <form action="{{ route('konseli.exit') }}" method="POST" class="d-none d-lg-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm fw-semibold">
                            <i class="bi bi-box-arrow-right me-1"></i>Keluar
                        </button>
                    </form>
                @elseif($isKonselor)
                    <span class="text-white small d-none d-md-inline me-2">
                        {{ $authUser->name }} (Guru BK)
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-none d-lg-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm fw-semibold">
                            <i class="bi bi-box-arrow-right me-1"></i>Keluar
                        </button>
                    </form>
                @elseif($isAdminSekolah)
                    <span class="text-white small d-none d-md-inline me-2">
                        {{ $authUser->name }} (Admin Sekolah)
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-none d-lg-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm fw-semibold">
                            <i class="bi bi-box-arrow-right me-1"></i>Keluar
                        </button>
                    </form>
                @elseif($isSuperAdmin)
                    <span class="text-white small d-none d-md-inline me-2">
                        {{ $authUser->name }} (Super Admin)
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-none d-lg-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm fw-semibold">
                            <i class="bi bi-box-arrow-right me-1"></i>Keluar
                        </button>
                    </form>
                @elseif($isAdmin)
                    <span class="text-white small d-none d-md-inline me-2">
                        {{ $authUser->name }} (Admin Teknis)
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm fw-semibold">
                            <i class="bi bi-box-arrow-right me-1"></i>Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-shield-lock me-1"></i>Masuk Akun
                    </a>
                @endif

                @if($hasSidebar)
                    <button id="btnOpenSidebar"
                            class="btn btn-outline-light d-lg-none px-2 py-1 ms-1"
                            type="button"
                            aria-controls="appSidebar"
                            aria-expanded="false"
                            aria-label="Buka Menu Navigasi">
                        <i class="bi bi-list fs-3"></i>
                    </button>
                @endif
            </div>
        </div>
    </nav>

    {{-- Wrapper Utama --}}
    <div class="{{ $hasSidebar ? 'd-lg-flex flex-grow-1' : 'flex-grow-1 d-flex flex-column' }}">

        @if($hasSidebar)
            <div id="sidebarBackdrop" class="no-print"></div>

            <aside class="offcanvas-lg offcanvas-end bg-white border-end sidebar-wrapper no-print"
                   tabindex="-1"
                   id="appSidebar"
                   aria-labelledby="appSidebarLabel">
                <div class="offcanvas-header border-bottom">
                    <h2 class="offcanvas-title h5 fw-bold text-primary mb-0 d-flex align-items-center gap-2" id="appSidebarLabel">
                        <img src="{{ asset('images/ruang-tumbuh-logo.svg') }}" alt="" style="width: 24px; height: 24px; object-fit: contain;">
                        <span>Menu Ruang Tumbuh</span>
                    </h2>
                    <button type="button" id="btnCloseSidebar" class="btn-close" aria-label="Tutup Menu"></button>
                </div>

                <div class="offcanvas-body d-flex flex-column justify-content-between p-3 h-100">
                    <div>
                        {{-- Kartu Identitas Singkat User di Sidebar --}}
                        <div class="p-3 rounded-3 bg-botanical-soft mb-3">
                            @if($isKonseli)
                                <div class="small fw-semibold text-primary">Konseli (Siswa)</div>
                                <div class="fw-bold text-dark">{{ $currentStudent->nama_panggilan }}</div>
                                <div class="small">Kelas: <strong>{{ $currentStudent->classRoom->kode_kelas }}</strong></div>
                            @elseif($isKonselor)
                                <div class="small fw-semibold text-primary">Guru BK (Konselor)</div>
                                <div class="fw-bold text-dark text-truncate">{{ $authUser->name }}</div>
                            @elseif($isAdminSekolah)
                                <div class="small fw-semibold text-primary">Admin Sekolah</div>
                                <div class="fw-bold text-dark text-truncate">{{ $authUser->name }}</div>
                            @elseif($isSuperAdmin)
                                <div class="small fw-semibold text-primary">Super Admin</div>
                                <div class="fw-bold text-dark text-truncate">{{ $authUser->name }}</div>
                            @endif
                        </div>

                        {{-- Navigasi Menu Sesuai Peran --}}
                        <nav class="nav flex-column gap-1 sidebar-nav">
                            @if($isKonseli)
                                <a class="nav-link {{ request()->routeIs('konseli.beranda') ? 'active' : '' }}"
                                   href="{{ route('konseli.beranda') }}">
                                    <i class="bi bi-map"></i>
                                    <span>1. Peta Belajar & Materi</span>
                                </a>
                                <a class="nav-link {{ request()->routeIs('konseli.aktivitas') ? 'active' : '' }}"
                                   href="{{ route('konseli.aktivitas') }}">
                                    <i class="bi bi-controller"></i>
                                    <span>2. Aktivitas & Polling Kelas</span>
                                </a>
                                <a class="nav-link {{ request()->routeIs('konseli.jurnal') ? 'active' : '' }}"
                                   href="{{ route('konseli.jurnal') }}">
                                    <i class="bi bi-journal-text"></i>
                                    <span>3. Jurnal Refleksi</span>
                                </a>
                                <a class="nav-link {{ request()->routeIs('konseli.konsultasi') ? 'active' : '' }}"
                                   href="{{ route('konseli.konsultasi') }}">
                                    <i class="bi bi-chat-heart"></i>
                                    <span>4. Ruang Konsultasi</span>
                                </a>
                                <hr class="my-2">
                                <a class="nav-link {{ request()->routeIs('konseli.cetak') ? 'active' : '' }}"
                                   href="{{ route('konseli.cetak') }}"
                                   target="_blank">
                                    <i class="bi bi-printer"></i>
                                    <span>Versi Cetak (Luring)</span>
                                </a>
                            @elseif($isKonselor)
                                <a class="nav-link {{ request()->routeIs('konselor.dashboard') ? 'active' : '' }}"
                                   href="{{ route('konselor.dashboard') }}">
                                    <i class="bi bi-bar-chart-line"></i>
                                    <span>Ringkasan Kelas (Anonim)</span>
                                </a>
                                <a class="nav-link {{ request()->routeIs('konselor.kelola') ? 'active' : '' }}"
                                   href="{{ route('konselor.kelola') }}">
                                    <i class="bi bi-sliders"></i>
                                    <span>Kelola Kelas & Konten</span>
                                </a>
                                <a class="nav-link {{ request()->routeIs('konselor.panduan') ? 'active' : '' }}"
                                   href="{{ route('konselor.panduan') }}">
                                    <i class="bi bi-journal-bookmark"></i>
                                    <span>Panduan Fasilitasi</span>
                                </a>
                                <a class="nav-link {{ request()->routeIs('konselor.konsultasi') ? 'active' : '' }}"
                                   href="{{ route('konselor.konsultasi') }}">
                                    <i class="bi bi-chat-heart"></i>
                                    <span>Kotak Konsultasi</span>
                                </a>
                            @elseif($isAdminSekolah)
                                <a class="nav-link {{ request()->routeIs('admin-sekolah.*') ? 'active' : '' }}"
                                   href="{{ route('admin-sekolah.index') }}">
                                    <i class="bi bi-person-lines-fill"></i>
                                    <span>Kelola Guru BK</span>
                                </a>
                            @elseif($isSuperAdmin)
                                <a class="nav-link {{ request()->routeIs('super-admin.*') ? 'active' : '' }}"
                                   href="{{ route('super-admin.index') }}">
                                    <i class="bi bi-buildings"></i>
                                    <span>Kelola Sekolah & Admin</span>
                                </a>
                            @endif
                        </nav>
                    </div>

                    {{-- Tombol Aksi Sesi di Bagian Bawah Sidebar --}}
                    <div class="pt-3 mt-4 border-top d-grid gap-2">
                        @if($isKonseli)
                            <form action="{{ route('konseli.data.delete') }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus seluruh data sesimu (aktivitas, polling, jurnal, dan konsultasi) secara permanen? Tindakan ini tidak dapat dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100 fw-semibold">
                                    <i class="bi bi-trash3 me-1"></i>Hapus Seluruh Data Sesi
                                </button>
                            </form>

                            <form action="{{ route('konseli.exit') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger w-100 fw-semibold">
                                    <i class="bi bi-box-arrow-right me-1"></i>Keluar dari Sesi
                                </button>
                            </form>
                        @else
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger w-100 fw-semibold">
                                    <i class="bi bi-box-arrow-right me-1"></i>Keluar
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </aside>
        @endif

        {{-- Area Konten Utama --}}
        <main class="{{ $hasSidebar ? 'flex-grow-1 p-3 p-md-4' : 'container my-4 flex-grow-1' }}">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show no-print" role="alert">
                    <i class="bi bi-info-circle me-2"></i>{{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Global Pop-up Editor Teks Penuh --}}
    <div class="modal fade no-print" id="globalTextPopupModal" tabindex="-1" aria-labelledby="globalTextPopupLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold" id="globalTextPopupLabel">Edit Teks Lengkap</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-2" id="globalTextPopupHint">
                        Ketik atau tinjau seluruh isi teks agar tidak terpotong.
                    </p>
                    <textarea id="globalTextPopupTextarea" class="form-control" rows="5"></textarea>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span class="small text-muted">Tekan <strong>Terapkan Teks</strong> setelah selesai.</span>
                        <span id="globalTextPopupCounter" class="char-counter">0 / 250 karakter</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary fw-semibold" id="globalTextPopupApply">
                        <i class="bi bi-check2-circle me-1"></i>Terapkan Teks
                    </button>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white border-top py-3 mt-auto no-print">
        <div class="container d-flex flex-column flex-sm-row justify-content-center align-items-center gap-2 text-muted small">
            <img src="{{ asset('images/ruang-tumbuh-logo.svg') }}" alt="" style="width: 20px; height: 20px; object-fit: contain;">
            <span>Media Interaktif Layanan Bimbingan dan Konseling SMA &bull; Pelengkap Layanan Tatap Muka</span>
        </div>
    </footer>

    <script>
        // 1. Kontrol Sidebar Mobile (Geser dari Kanan)
        (function () {
            const sidebarEl = document.getElementById('appSidebar');
            const backdropEl = document.getElementById('sidebarBackdrop');
            const btnOpen = document.getElementById('btnOpenSidebar');
            const btnClose = document.getElementById('btnCloseSidebar');

            function openSidebar() {
                if (!sidebarEl) return;
                sidebarEl.classList.add('is-open');
                if (backdropEl) backdropEl.classList.add('is-open');
                if (btnOpen) btnOpen.setAttribute('aria-expanded', 'true');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                if (!sidebarEl) return;
                sidebarEl.classList.remove('is-open');
                if (backdropEl) backdropEl.classList.remove('is-open');
                if (btnOpen) btnOpen.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }

            if (btnOpen) btnOpen.addEventListener('click', openSidebar);
            if (btnClose) btnClose.addEventListener('click', closeSidebar);
            if (backdropEl) backdropEl.addEventListener('click', closeSidebar);
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeSidebar();
            });
        })();

        // 2. Pop-up Editor Teks Penuh (Hanya dipicu lewat tombol [data-open-popup])
        (function () {
            const popupModalEl = document.getElementById('globalTextPopupModal');
            if (!popupModalEl) return;

            const popupTitle = document.getElementById('globalTextPopupLabel');
            const popupTextarea = document.getElementById('globalTextPopupTextarea');
            const popupCounter = document.getElementById('globalTextPopupCounter');
            const popupApplyBtn = document.getElementById('globalTextPopupApply');
            let activeTargetInput = null;

            function refreshPopupCounter() {
                const max = popupTextarea.getAttribute('maxlength');
                const len = popupTextarea.value.length;
                if (max) {
                    popupCounter.textContent = len + ' / ' + max + ' karakter';
                    popupCounter.classList.toggle('near-limit', len >= Math.floor(max * 0.85));
                } else {
                    popupCounter.textContent = len + ' karakter';
                }
            }

            function showPopupModal() {
                popupModalEl.style.display = 'block';
                popupModalEl.style.backgroundColor = 'rgba(0, 0, 0, 0.55)';
                popupModalEl.style.zIndex = '2050';
                popupModalEl.classList.add('show');
                popupModalEl.removeAttribute('aria-hidden');
                document.body.style.overflow = 'hidden';

                setTimeout(function () {
                    popupTextarea.focus();
                    popupTextarea.setSelectionRange(popupTextarea.value.length, popupTextarea.value.length);
                }, 120);
            }

            function hidePopupModal() {
                popupModalEl.classList.remove('show');
                popupModalEl.style.display = 'none';
                popupModalEl.style.backgroundColor = '';
                popupModalEl.setAttribute('aria-hidden', 'true');
                if (document.querySelectorAll('.modal.show').length === 0) {
                    document.body.style.overflow = '';
                }
            }

            window.openTextPopup = function (targetInput) {
                if (!targetInput) return;
                targetInput.blur();
                activeTargetInput = targetInput;

                const labelText = targetInput.getAttribute('data-popup-title') || 'Edit Isi Kolom';
                const maxLen = targetInput.getAttribute('maxlength');

                popupTitle.textContent = labelText;
                popupTextarea.value = targetInput.value;
                popupTextarea.placeholder = targetInput.placeholder || '';

                if (maxLen) {
                    popupTextarea.setAttribute('maxlength', maxLen);
                } else {
                    popupTextarea.removeAttribute('maxlength');
                }

                refreshPopupCounter();
                showPopupModal();
            };

            popupTextarea.addEventListener('input', refreshPopupCounter);

            popupApplyBtn.addEventListener('click', function () {
                if (activeTargetInput) {
                    const cleanedValue = activeTargetInput.tagName === 'INPUT'
                        ? popupTextarea.value.replace(/\r?\n|\r/g, ' ')
                        : popupTextarea.value;
                    activeTargetInput.value = cleanedValue;
                    activeTargetInput.dispatchEvent(new Event('input', { bubbles: true }));
                }
                hidePopupModal();
            });

            popupModalEl.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function (btn) {
                btn.addEventListener('click', hidePopupModal);
            });

            popupModalEl.addEventListener('click', function (e) {
                if (e.target === popupModalEl) hidePopupModal();
            });

            document.addEventListener('click', function (e) {
                const popupBtn = e.target.closest('[data-open-popup]');
                if (!popupBtn) return;

                e.preventDefault();
                e.stopPropagation();
                const group = popupBtn.closest('.input-group');
                const target = group ? group.querySelector('input, textarea') : null;
                if (target) window.openTextPopup(target);
            });
        })();

        // 3. Penghitung Batas Karakter & Auto-Save Draf Form
        (function () {
            function updateCounter(el) {
                const max = el.getAttribute('maxlength');
                if (!max) return;
                let counter = el.parentElement ? el.parentElement.querySelector('.char-counter[data-for="' + el.name + '"]') : null;
                if (!counter && el.closest('.input-group')) {
                    counter = el.closest('.input-group').parentElement.querySelector('.char-counter[data-for="' + el.name + '"]');
                }
                if (counter) {
                    const len = el.value.length;
                    counter.textContent = len + ' / ' + max + ' karakter';
                    counter.classList.toggle('near-limit', len >= Math.floor(max * 0.85));
                }
            }

            document.querySelectorAll('input[maxlength], textarea[maxlength]').forEach(function (el) {
                updateCounter(el);
                el.addEventListener('input', function () {
                    updateCounter(el);
                });
            });

            document.querySelectorAll('form[data-autosave-key]').forEach(function (form) {
                const storageKey = 'ruang_tumbuh_draft_' + form.getAttribute('data-autosave-key');
                const savedRaw = localStorage.getItem(storageKey);

                if (savedRaw) {
                    try {
                        const savedData = JSON.parse(savedRaw);
                        Object.keys(savedData).forEach(function (fieldName) {
                            const field = form.querySelector('[name="' + fieldName + '"]');
                            if (field && field.type !== 'hidden' && field.type !== 'file') {
                                field.value = savedData[fieldName];
                                updateCounter(field);
                            }
                        });
                    } catch (e) {
                        localStorage.removeItem(storageKey);
                    }
                }

                form.addEventListener('input', function () {
                    const data = {};
                    form.querySelectorAll('input[name], textarea[name], select[name]').forEach(function (el) {
                        if (el.type !== 'hidden' && el.type !== 'file' && el.name !== '_token' && el.name !== '_method') {
                            data[el.name] = el.value;
                        }
                    });
                    localStorage.setItem(storageKey, JSON.stringify(data));
                });

                form.addEventListener('submit', function () {
                    localStorage.removeItem(storageKey);
                });
            });
        })();

        // 4. Fallback Universal Modal & Alert
        (function () {
            function openFallbackModal(modalEl) {
                if (!modalEl) return;
                modalEl.style.display = 'block';
                modalEl.style.backgroundColor = 'rgba(0, 0, 0, 0.55)';
                modalEl.classList.add('show');
                modalEl.removeAttribute('aria-hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeFallbackModal(modalEl) {
                if (!modalEl || modalEl.id === 'globalTextPopupModal') return;
                modalEl.classList.remove('show');
                modalEl.style.display = 'none';
                modalEl.style.backgroundColor = '';
                modalEl.setAttribute('aria-hidden', 'true');
                if (document.querySelectorAll('.modal.show').length === 0) {
                    document.body.style.overflow = '';
                }
            }

            document.addEventListener('click', function (e) {
                if (window.bootstrap && window.bootstrap.Modal) return;

                const toggleBtn = e.target.closest('[data-bs-toggle="modal"]');
                if (toggleBtn) {
                    const selector = toggleBtn.getAttribute('data-bs-target') || toggleBtn.getAttribute('href');
                    if (selector && selector.startsWith('#')) {
                        const targetModal = document.querySelector(selector);
                        if (targetModal) {
                            e.preventDefault();
                            openFallbackModal(targetModal);
                        }
                    }
                    return;
                }

                const dismissModalBtn = e.target.closest('[data-bs-dismiss="modal"]');
                if (dismissModalBtn) {
                    const parentModal = dismissModalBtn.closest('.modal');
                    if (parentModal && parentModal.id !== 'globalTextPopupModal') {
                        e.preventDefault();
                        closeFallbackModal(parentModal);
                    }
                    return;
                }

                if (e.target.classList && e.target.classList.contains('modal') && e.target.classList.contains('show')) {
                    closeFallbackModal(e.target);
                    return;
                }

                const dismissAlertBtn = e.target.closest('[data-bs-dismiss="alert"]');
                if (dismissAlertBtn) {
                    const parentAlert = dismissAlertBtn.closest('.alert');
                    if (parentAlert) {
                        e.preventDefault();
                        parentAlert.remove();
                    }
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !(window.bootstrap && window.bootstrap.Modal)) {
                    document.querySelectorAll('.modal.show').forEach(function (m) {
                        closeFallbackModal(m);
                    });
                }
            });
        })();
    </script>
</body>
</html>