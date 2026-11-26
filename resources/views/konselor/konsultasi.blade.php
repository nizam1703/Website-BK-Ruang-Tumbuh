@extends('layouts.app')

@section('title', 'Kotak Konsultasi Sukarela — Ruang Tumbuh')

@section('content')
@php
    $menungguList = $consultations->where('status', 'menunggu')->values();
    $dijadwalkanList = $consultations->where('status', 'dijadwalkan')->values();
    $selesaiList = $consultations->whereIn('status', ['dibalas', 'selesai'])->values();
@endphp

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Header & Filter Kelas --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Kotak Konsultasi Sukarela</h1>
        <p class="text-muted mb-0">Kelola permintaan bimbingan berdasarkan status agar tidak ada pesan konseli yang terlewat.</p>
    </div>

    @if($classRooms->count() > 1)
        <form action="{{ route('konselor.konsultasi') }}" method="GET" class="d-flex align-items-center gap-2">
            <label for="filter_kelas_id" class="fw-semibold text-nowrap small">Filter Kelas:</label>
            <select name="kelas_id" id="filter_kelas_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Kelas ({{ $classRooms->count() }})</option>
                @foreach($classRooms as $cls)
                    <option value="{{ $cls->id }}" {{ ($selectedClassId ?? null) === $cls->id ? 'selected' : '' }}>
                        {{ $cls->nama_kelas }} ({{ $cls->kode_kelas }})
                    </option>
                @endforeach
            </select>
        </form>
    @endif
</div>

{{-- Navigasi Tab Per Status --}}
<div class="card card-accessible shadow-sm">
    <div class="card-header bg-white pt-3 pb-0 border-bottom">
        <ul class="nav nav-tabs card-header-tabs flex-nowrap overflow-x-auto" id="konsultasiStatusTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-semibold text-nowrap d-flex align-items-center gap-2"
                        type="button"
                        data-status-tab="pane-menunggu"
                        role="tab"
                        aria-selected="true">
                    <i class="bi bi-hourglass-split text-warning"></i>
                    <span>Menunggu Balasan</span>
                    <span class="badge rounded-pill {{ $menungguList->count() > 0 ? 'bg-danger' : 'bg-secondary' }}">
                        {{ $menungguList->count() }}
                    </span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold text-nowrap d-flex align-items-center gap-2"
                        type="button"
                        data-status-tab="pane-dijadwalkan"
                        role="tab"
                        aria-selected="false">
                    <i class="bi bi-calendar-check text-primary"></i>
                    <span>Dijadwalkan Tatap Muka</span>
                    <span class="badge rounded-pill bg-terracotta-soft">
                        {{ $dijadwalkanList->count() }}
                    </span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold text-nowrap d-flex align-items-center gap-2"
                        type="button"
                        data-status-tab="pane-selesai"
                        role="tab"
                        aria-selected="false">
                    <i class="bi bi-check2-circle text-success"></i>
                    <span>Sudah Dibalas / Selesai</span>
                    <span class="badge rounded-pill bg-success-subtle text-success">
                        {{ $selesaiList->count() }}
                    </span>
                </button>
            </li>
        </ul>
    </div>

    <div class="card-body p-3 p-md-4">
        @php
            $tabGroups = [
                'pane-menunggu' => [
                    'items' => $menungguList,
                    'empty_icon' => 'bi-inbox',
                    'empty_text' => 'Tidak ada permintaan konsultasi yang menunggu balasan saat ini.',
                    'active' => true,
                ],
                'pane-dijadwalkan' => [
                    'items' => $dijadwalkanList,
                    'empty_icon' => 'bi-calendar2-x',
                    'empty_text' => 'Belum ada konsultasi dengan jadwal tatap muka aktif.',
                    'active' => false,
                ],
                'pane-selesai' => [
                    'items' => $selesaiList,
                    'empty_icon' => 'bi-archive',
                    'empty_text' => 'Belum ada riwayat konsultasi yang selesai ditangani.',
                    'active' => false,
                ],
            ];
        @endphp

        @foreach($tabGroups as $paneId => $group)
            <div id="{{ $paneId }}" class="status-tab-pane {{ $group['active'] ? '' : 'd-none' }}">
                @if($group['items']->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi {{ $group['empty_icon'] }} fs-1 d-block mb-2 opacity-50"></i>
                        <p class="mb-0">{{ $group['empty_text'] }}</p>
                    </div>
                @else
                    <div class="d-flex flex-column gap-2">
                        @foreach($group['items'] as $item)
                            @php
                                $session = $item->studentSession;
                                $kelas = $session?->classRoom;
                                $refList = ($sharedReflections ?? collect())->get($item->student_session_id, collect());
                                $ringkasanPesan = $item->pesan_konseli ?? $item->keluhan ?? $item->topik ?? 'Permintaan konsultasi konseli';
                            @endphp

                            <div class="border rounded-3 bg-white overflow-hidden consultation-row">
                                {{-- Baris Ringkas (Klik untuk Buka/Tutup Detail) --}}
                                <button type="button"
                                        class="w-100 text-start btn btn-link text-decoration-none p-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 consultation-toggle"
                                        data-target="detailConsult{{ $item->id }}"
                                        aria-expanded="false">
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                            <span class="fw-bold text-dark">
                                                <i class="bi bi-person-circle text-primary me-1"></i>{{ $session->nama_panggilan ?? 'Konseli' }}
                                            </span>
                                            @if($kelas)
                                                <span class="badge bg-terracotta-soft">{{ $kelas->nama_kelas }} ({{ $kelas->kode_kelas }})</span>
                                            @endif
                                            @if(!empty($item->preferensi_layanan))
                                                <span class="badge bg-light text-dark border">{{ $item->preferensi_layanan }}</span>
                                            @endif
                                            @if($refList->isNotEmpty())
                                                <span class="badge bg-info-subtle text-info-emphasis">
                                                    <i class="bi bi-journal-text me-1"></i>Melampirkan Jurnal
                                                </span>
                                            @endif
                                        </div>
                                        <div class="small text-muted text-truncate">
                                            "{{ Str::limit($ringkasanPesan, 110) }}"
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between justify-content-md-end gap-3 text-nowrap">
                                        <span class="small text-muted">
                                            <i class="bi bi-clock me-1"></i>{{ $item->created_at?->diffForHumans() }}
                                        </span>
                                        <span class="btn btn-sm btn-outline-primary fw-semibold toggle-label">
                                            Buka <i class="bi bi-chevron-down ms-1"></i>
                                        </span>
                                    </div>
                                </button>

                                {{-- Panel Detail & Form Balasan (Tersembunyi hingga diklik) --}}
                                <div id="detailConsult{{ $item->id }}" class="d-none border-top bg-light p-3 p-md-4">
                                    <div class="row g-4">
                                        {{-- Kolom Kiri: Pesan Lengkap & Jurnal Opt-in --}}
                                        <div class="col-lg-6">
                                            <div class="bg-white p-3 rounded border mb-3">
                                                <div class="small fw-bold text-muted text-uppercase mb-1">Pesan Lengkap Konseli</div>
                                                <p class="mb-2 text-dark" style="white-space: pre-line;">{{ $ringkasanPesan }}</p>
                                                <div class="small text-muted">
                                                    Dikirim pada {{ $item->created_at?->format('d M Y, H:i') }} WIB
                                                </div>
                                            </div>

                                            @if($refList->isNotEmpty())
                                                <div class="bg-white p-3 rounded border border-info-subtle">
                                                    <div class="small fw-bold text-info-emphasis mb-2">
                                                        <i class="bi bi-journal-heart me-1"></i>Jurnal Refleksi yang Dibagikan Konseli (Opt-In)
                                                    </div>
                                                    @foreach($refList as $ref)
                                                        <div class="p-2 bg-light rounded small mb-2">
                                                            @if(!empty($ref->suasana_hati))
                                                                <div class="fw-semibold mb-1">Suasana Hati: {{ $ref->suasana_hati }}</div>
                                                            @endif
                                                            <div class="text-dark" style="white-space: pre-line;">
                                                                {{ $ref->isi_refleksi ?? $ref->catatan ?? $ref->jawaban ?? '-' }}
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Kolom Kanan: Form Tanggapan & Penjadwalan Guru BK --}}
                                        <div class="col-lg-6">
                                            <form action="{{ route('konselor.konsultasi.reply', $item) }}" method="POST" class="bg-white p-3 rounded border">
                                                @csrf
                                                <div class="fw-bold text-dark mb-3">
                                                    <i class="bi bi-reply-fill text-primary me-1"></i>Tanggapan & Tindak Lanjut Guru BK
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label small fw-semibold">Pesan Balasan untuk Konseli</label>
                                                    <textarea name="balasan_konselor"
                                                              class="form-control"
                                                              rows="4"
                                                              maxlength="2000"
                                                              placeholder="Tuliskan tanggapan yang empatik, suportif, dan jelas..."
                                                              required>{{ $item->balasan_konselor }}</textarea>
                                                    <div class="char-counter text-end mt-1" data-for="balasan_konselor"></div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label small fw-semibold">Jadwal Konseling Tatap Muka (Opsional)</label>
                                                    <div class="input-group">
                                                        <input type="text"
                                                               name="jadwal_tatap_muka"
                                                               class="form-control"
                                                               value="{{ $item->jadwal_tatap_muka }}"
                                                               maxlength="255"
                                                               data-popup-input="true"
                                                               data-popup-title="Jadwal Konseling Tatap Muka"
                                                               placeholder="Contoh: Kamis, 10.00 WIB di Ruang BK">
                                                        <button type="button" class="btn btn-outline-secondary" data-open-popup title="Perbesar kotak">
                                                            <i class="bi bi-arrows-angle-expand"></i>
                                                        </button>
                                                    </div>
                                                    <div class="char-counter text-end mt-1" data-for="jadwal_tatap_muka"></div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label small fw-semibold">Status Penanganan</label>
                                                    <select name="status" class="form-select">
                                                        <option value="dibalas" {{ $item->status === 'dibalas' ? 'selected' : '' }}>Sudah Dibalas (Tanggapan Daring)</option>
                                                        <option value="dijadwalkan" {{ $item->status === 'dijadwalkan' ? 'selected' : '' }}>Dijadwalkan Tatap Muka di Ruang BK</option>
                                                        <option value="selesai" {{ $item->status === 'selesai' ? 'selected' : '' }}>Selesai Ditangani</option>
                                                        <option value="menunggu" {{ $item->status === 'menunggu' ? 'selected' : '' }}>Tetap Menunggu</option>
                                                    </select>
                                                </div>

                                                <div class="d-flex justify-content-end">
                                                    <button type="submit" class="btn btn-primary fw-semibold">
                                                        <i class="bi bi-send me-1"></i>Simpan & Kirim Tanggapan
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

<script>
    (function () {
        // 1. Kontrol Perpindahan Tab Status (Mandiri untuk HP & Tunneling)
        document.querySelectorAll('[data-status-tab]').forEach(function (tabBtn) {
            tabBtn.addEventListener('click', function () {
                const targetId = tabBtn.getAttribute('data-status-tab');

                document.querySelectorAll('[data-status-tab]').forEach(function (btn) {
                    btn.classList.remove('active');
                    btn.setAttribute('aria-selected', 'false');
                });
                tabBtn.classList.add('active');
                tabBtn.setAttribute('aria-selected', 'true');

                document.querySelectorAll('.status-tab-pane').forEach(function (pane) {
                    pane.classList.toggle('d-none', pane.id !== targetId);
                });
            });
        });

        // 2. Kontrol Buka-Tutup Baris Konsultasi (Accordion Ringkas)
        document.querySelectorAll('.consultation-toggle').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetId = btn.getAttribute('data-target');
                const detailEl = document.getElementById(targetId);
                if (!detailEl) return;

                const isHidden = detailEl.classList.contains('d-none');
                detailEl.classList.toggle('d-none', !isHidden);
                btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');

                const labelEl = btn.querySelector('.toggle-label');
                if (labelEl) {
                    labelEl.innerHTML = isHidden
                        ? 'Tutup <i class="bi bi-chevron-up ms-1"></i>'
                        : 'Buka <i class="bi bi-chevron-down ms-1"></i>';
                }
            });
        });
    })();
</script>
@endsection