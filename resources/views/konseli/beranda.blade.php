@extends('layouts.app')

@section('title', 'Peta Belajar & Materi — Ruang Tumbuh')

@section('content')

<div class="mb-4">
    <span class="badge bg-terracotta-soft px-3 py-2 rounded-pill mb-2">
        Kelas {{ $classRoom->nama_kelas }} &bull; Halo, {{ $student->nama_panggilan }}!
    </span>
    <h1 class="h3 fw-bold text-dark mb-1">
        {{ $module ? $module->judul : 'Belum Ada Modul Aktif pada Kelas Ini' }}
    </h1>
    @if($module)
        <p class="text-muted mb-0">{{ $module->deskripsi_tujuan }}</p>
    @endif
</div>

@if(!$module)
    <div class="card card-accessible p-5 text-center">
        <p class="text-muted mb-0">Guru BK belum menautkan modul topik layanan pada kelas ini. Silakan hubungi Guru BK di kelas.</p>
    </div>
@else
    <div class="row g-4">
        {{-- Kolom Kiri: Peta Belajar & Navigasi Bagian Materi --}}
        <div class="col-lg-4">
            <div class="card card-accessible p-4 mb-4 shadow-sm">
                <h2 class="h5 fw-bold text-primary mb-2">
                    <i class="bi bi-signpost-split me-2"></i>Peta Belajar & Estimasi Waktu
                </h2>
                <div class="small text-dark" style="white-space: pre-line;">{{ $module->peta_belajar }}</div>
            </div>

            <div class="card card-accessible p-4 shadow-sm">
                <h2 class="h6 fw-bold text-dark mb-2">
                    <i class="bi bi-layers text-primary me-2"></i>Daftar Bagian Materi
                </h2>
                <p class="small text-muted mb-3">
                    Kamu bebas membuka atau mengulang bagian mana pun sesuai kecepatan belajarmu.
                </p>

                <div class="list-group">
                    @foreach($module->sections as $sec)
                        @php
                            $isCurrent = $activeSection && $activeSection->id === $sec->id;
                            $readCount = $sectionLogs[$sec->id] ?? 0;
                        @endphp
                        <a href="{{ route('konseli.beranda', ['bagian' => $sec->id]) }}"
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ $isCurrent ? 'active fw-semibold' : '' }}">
                            <span>{{ $sec->urutan }}. {{ $sec->judul_bagian }}</span>
                            @if($readCount > 0)
                                <span class="badge {{ $isCurrent ? 'bg-white text-primary' : 'bg-success-subtle text-success' }}">
                                    {{ $readCount }}x dibaca
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Pembaca Materi Bertahap (Potongan Kecil) --}}
        <div class="col-lg-8">
            @if(!$activeSection)
                <div class="card card-accessible p-5 text-center text-muted">
                    Modul ini belum memiliki bagian materi.
                </div>
            @else
                <div class="card card-accessible shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <span class="badge bg-terracotta-soft">
                            Bagian {{ $activeSection->urutan }} dari {{ $module->sections->count() }}
                        </span>
                        <a href="{{ route('konseli.beranda', ['bagian' => $activeSection->id]) }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-arrow-repeat me-1"></i>Ulangi Bagian Ini
                        </a>
                    </div>

                    <div class="card-body p-4">
                        <h2 class="h4 fw-bold text-dark mb-3">{{ $activeSection->judul_bagian }}</h2>

                        @if($activeSection->gambar_path)
                            <figure class="mb-4 text-center bg-light p-3 rounded border">
                                <img src="{{ asset('storage/' . $activeSection->gambar_path) }}"
                                     alt="{{ $activeSection->gambar_alt ?? $activeSection->judul_bagian }}"
                                     class="img-fluid rounded"
                                     style="max-height: 340px;">
                                @if($activeSection->gambar_alt)
                                    <figcaption class="figure-caption mt-2">{{ $activeSection->gambar_alt }}</figcaption>
                                @endif
                            </figure>
                        @endif

                        <div class="fs-6 text-dark mb-4" style="white-space: pre-line;">{{ $activeSection->konten_teks }}</div>

                        @if($activeSection->contoh_kasus)
                            <div class="bg-light border-start border-4 border-primary rounded p-3 mb-4">
                                <div class="fw-bold small text-primary mb-1">
                                    <i class="bi bi-lightbulb me-1"></i>Contoh Situasi Nyata
                                </div>
                                <p class="mb-0 small">{{ $activeSection->contoh_kasus }}</p>
                            </div>
                        @endif

                        {{-- Navigasi Antar Bagian Materi & Lanjut ke Aktivitas --}}
                        @php
                            $sectionsList = $module->sections->values();
                            $currentIndex = $sectionsList->search(fn ($item) => $item->id === $activeSection->id);
                            $prevSection = $currentIndex > 0 ? $sectionsList[$currentIndex - 1] : null;
                            $nextSection = $currentIndex < $sectionsList->count() - 1 ? $sectionsList[$currentIndex + 1] : null;
                        @endphp

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top">
                            @if($prevSection)
                                <a href="{{ route('konseli.beranda', ['bagian' => $prevSection->id]) }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-1"></i>Bagian Sebelumnya
                                </a>
                            @else
                                <span></span>
                            @endif

                            @if($nextSection)
                                <a href="{{ route('konseli.beranda', ['bagian' => $nextSection->id]) }}" class="btn btn-primary fw-semibold">
                                    Lanjut ke Bagian {{ $nextSection->urutan }} <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            @else
                                <a href="{{ route('konseli.aktivitas') }}" class="btn btn-primary fw-semibold">
                                    Lanjut ke Aktivitas & Polling Kelas <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endif
@endsection