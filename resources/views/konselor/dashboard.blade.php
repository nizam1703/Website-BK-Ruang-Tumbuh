@extends('layouts.app')

@section('title', 'Dasbor Ringkasan Kelas — Ruang Tumbuh')

@section('content')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Dasbor Ringkasan Agregat Kelas</h1>
        <p class="text-muted mb-0">Gambaran pemahaman dan pendapat kelas tanpa menampilkan identitas individu siswa.</p>
    </div>

    @if($classRooms->isNotEmpty())
        <form action="{{ route('konselor.dashboard') }}" method="GET" class="d-flex align-items-center gap-2">
            <label for="kelas_id" class="fw-semibold text-nowrap">Pilih Kelas:</label>
            <select name="kelas_id" id="kelas_id" class="form-select" onchange="this.form.submit()">
                @foreach($classRooms as $cls)
                    <option value="{{ $cls->id }}" {{ $selectedClass && $selectedClass->id === $cls->id ? 'selected' : '' }}>
                        {{ $cls->nama_kelas }} ({{ $cls->kode_kelas }})
                    </option>
                @endforeach
            </select>
        </form>
    @endif
</div>

@if($pendingConsultationsCount > 0)
    <div class="alert bg-terracotta-soft border border-warning-subtle d-flex justify-content-between align-items-center mb-4">
        <div>
            <i class="bi bi-bell-fill me-2"></i>
            Terdapat <strong>{{ $pendingConsultationsCount }} permintaan konsultasi sukarela</strong> yang menunggu balasan Anda.
        </div>
        <a href="{{ route('konselor.konsultasi') }}" class="btn btn-primary btn-sm fw-semibold">Buka Kotak Konsultasi</a>
    </div>
@endif

@if(!$selectedClass)
    <div class="card card-accessible p-5 text-center">
        <p class="text-muted mb-3">Anda belum memiliki ruang kelas aktif.</p>
        <div>
            <a href="{{ route('konselor.kelola') }}" class="btn btn-primary fw-semibold">Buat Ruang Kelas Pertama</a>
        </div>
    </div>
@else
    {{-- Info Kelas & Kartu Statistik Agregat --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-accessible p-3 h-100">
                <div class="text-muted small">Kode Akses Kelas</div>
                <div class="h3 fw-bold text-primary mb-1">{{ $selectedClass->kode_kelas }}</div>
                <div class="small text-muted">Modul: {{ $selectedClass->module->judul ?? 'Belum dipilih' }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-accessible p-3 h-100">
                <div class="text-muted small">Total Sesi Konseli Masuk</div>
                <div class="h3 fw-bold text-dark mb-1">{{ $agregat['total_peserta'] }} Siswa</div>
                <div class="small text-muted">Data dicatat secara anonim</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-accessible p-3 h-100">
                <div class="text-muted small">Partisipasi Polling Kelas</div>
                <div class="h3 fw-bold text-success mb-1">{{ $agregat['total_poll'] }} Respon</div>
                <div class="small text-muted">Tanpa peringkat atau label nilai</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Bagian 1: Bagian Materi Paling Sering Diulang --}}
        <div class="col-lg-6">
            <div class="card card-accessible h-100 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h5 fw-bold mb-0"><i class="bi bi-arrow-repeat text-primary me-2"></i>Bagian Materi Paling Sering Diulang</h2>
                </div>
                <div class="card-body">
                    @if($agregat['section_stats']->isEmpty())
                        <p class="text-muted mb-0">Belum ada data pembacaan materi pada kelas ini.</p>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($agregat['section_stats'] as $sec)
                                <div class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <span class="fw-semibold">Bagian {{ $sec['urutan'] }}: {{ $sec['judul_bagian'] }}</span>
                                        <span class="badge bg-terracotta-soft">{{ $sec['total_akses'] }}x dibuka</span>
                                    </div>
                                    <div class="small text-muted">
                                        Diulang lebih dari sekali oleh <strong>{{ $sec['jumlah_pengulang'] }} konseli</strong>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Bagian 2: Topik / Aktivitas yang Masih Dianggap Sulit --}}
        <div class="col-lg-6">
            <div class="card card-accessible h-100 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h5 fw-bold mb-0"><i class="bi bi-question-circle text-warning me-2"></i>Topik & Aktivitas yang Masih Sulit</h2>
                </div>
                <div class="card-body">
                    @if($agregat['activity_stats']->isEmpty())
                        <p class="text-muted mb-0">Belum ada aktivitas interaktif pada modul kelas ini.</p>
                    @else
                        @foreach($agregat['activity_stats'] as $act)
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small mb-2">
                                    <span class="badge bg-secondary-subtle text-secondary text-uppercase">{{ str_replace('_', ' ', $act['tipe']) }}</span>
                                    <span class="fw-semibold text-warning">{{ $act['jumlah_sulit'] }} dari {{ $act['total_respon'] }} respon perlu penguatan ({{ $act['persen_sulit'] }}%)</span>
                                </div>
                                <p class="small text-dark mb-2">{{ $act['pertanyaan'] }}</p>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $act['persen_sulit'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        {{-- Bagian 3: Sebaran Hasil Polling & Pendapat Anonim --}}
        <div class="col-12">
            <div class="card card-accessible shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h5 fw-bold mb-0"><i class="bi bi-pie-chart text-primary me-2"></i>Sebaran Hasil Polling & Diskusi Kelas (Anonim)</h2>
                </div>
                <div class="card-body">
                    <p class="fw-semibold text-dark mb-3">
                        Pertanyaan Pemantik: "{{ $selectedClass->pertanyaan_pemantik ?? 'Belum diatur' }}"
                    </p>

                    @if($agregat['poll_distribution']->isEmpty())
                        <p class="text-muted mb-0">Belum ada jawaban polling masuk dari konseli.</p>
                    @else
                        <div class="row g-4">
                            <div class="col-md-6">
                                <h3 class="h6 fw-bold text-muted mb-3">Distribusi Pilihan Kelas</h3>
                                @foreach($agregat['poll_distribution'] as $item)
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between small fw-semibold mb-1">
                                            <span>{{ $item['label'] }}</span>
                                            <span>{{ $item['jumlah'] }} siswa ({{ $item['persen'] }}%)</span>
                                        </div>
                                        <div class="progress" style="height: 12px;">
                                            <div class="progress-bar bg-primary" style="width: {{ $item['persen'] }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                <h3 class="h6 fw-bold text-muted mb-3">Aspirasi / Pendapat Kelas (Tanpa Nama)</h3>
                                <div class="bg-light rounded p-3 border" style="max-height: 240px; overflow-y: auto;">
                                    @forelse($agregat['pendapat_anonim'] as $pendapat)
                                        <div class="p-2 mb-2 bg-white rounded border small">
                                            "{{ $pendapat }}"
                                        </div>
                                    @empty
                                        <p class="text-muted small mb-0">Belum ada pendapat tertulis yang dikirim.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif
@endsection