@extends('layouts.app')

@section('title', 'Ruang Konsultasi Sukarela — Ruang Tumbuh')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Ruang Konsultasi Sukarela</h1>
        <p class="text-muted mb-0">
            Kelas: <strong>{{ $classRoom->nama_kelas }}</strong> ({{ $classRoom->kode_kelas }})
        </p>
    </div>
    <a href="{{ route('konseli.jurnal') }}" class="btn btn-outline-primary fw-semibold">
        <i class="bi bi-journal-text me-1"></i>Buka Jurnal Refleksi
    </a>
</div>

<div class="card card-accessible shadow-sm mb-4">
    <div class="card-body p-4">
        <p class="text-muted mb-3">
            Ajukan konseling individu tatap muka atau sampaikan pertanyaan lanjutan secara sukarela kepada Guru BK.
        </p>

        <div class="alert alert-warning border-0 bg-warning-subtle text-dark mb-4">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-1"></i>Bukan Layanan Darurat 24 Jam</div>
            <div class="small mb-0">
                Fitur ini ditujukan untuk penjadwalan dan tindak lanjut bimbingan sekolah. Jika kamu atau temanmu berada dalam kondisi darurat, krisis keselamatan diri, atau membutuhkan pertolongan segera, segera hubungi orang tua/wali, temui Guru BK secara langsung di sekolah, atau hubungi layanan darurat <strong>119 / 112</strong>.
            </div>
        </div>

        <form action="{{ route('konseli.konsultasi.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="topik_singkat" class="form-label fw-semibold">Topik Singkat Konsultasi</label>
                <input type="text"
                       id="topik_singkat"
                       name="topik_singkat"
                       class="form-control"
                       maxlength="150"
                       value="{{ old('topik_singkat') }}"
                       placeholder="Contoh: Ingin berdiskusi tentang pengelolaan jadwal belajar"
                       required>
            </div>

            <div class="mb-3">
                <label for="pesan" class="form-label fw-semibold">Pesan & Usulan Waktu Tatap Muka</label>
                <textarea id="pesan"
                          name="pesan"
                          class="form-control"
                          rows="4"
                          maxlength="1500"
                          placeholder="Ceritakan singkat kebutuhanmu dan waktu luang di sekolah (misal: jam istirahat atau sepulang sekolah)..."
                          required>{{ old('pesan') }}</textarea>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input"
                       type="checkbox"
                       name="lampirkan_jurnal"
                       value="1"
                       id="lampirkan_jurnal"
                       {{ old('lampirkan_jurnal', $journal->is_shared_to_counselor ?? false) ? 'checked' : '' }}
                       {{ $journal ? '' : 'disabled' }}>
                <label class="form-check-label small" for="lampirkan_jurnal">
                    Lampirkan catatan Jurnal Refleksi Pribadiku agar dapat dibaca Guru BK untuk sesi konsultasi ini
                    @unless($journal)
                        <span class="text-muted">(belum ada jurnal tersimpan)</span>
                    @endunless
                </label>
            </div>

            <button type="submit" class="btn btn-primary fw-semibold">
                <i class="bi bi-send me-1"></i>Kirim Permintaan Konsultasi
            </button>
        </form>
    </div>
</div>

{{-- Riwayat Permintaan & Percakapan Konsultasi --}}
<div class="card card-accessible shadow-sm">
    <div class="card-header bg-white fw-bold">
        <i class="bi bi-chat-dots me-1"></i>Riwayat Konsultasi Saya ({{ $consultations->count() }})
    </div>
    <div class="card-body">
        @forelse($consultations as $item)
            <div id="konsultasi-{{ $item->id }}" class="border rounded-3 p-3 mb-3 bg-white">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <h2 class="h6 fw-bold mb-1">{{ $item->topik_singkat }}</h2>
                        <div class="small text-muted">
                            Dikirim {{ $item->created_at?->diffForHumans() }}
                            @if($item->lampirkan_jurnal)
                                &bull; <span class="text-primary fw-semibold">Jurnal dilampirkan</span>
                            @endif
                        </div>
                    </div>
                    <span class="badge {{ $item->status === 'selesai' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-dark' }}">
                        {{ ucfirst($item->status ?? 'menunggu') }}
                    </span>
                </div>

                <div class="mb-3">
                    @foreach($item->messages as $msg)
                        <div class="p-2 rounded mb-2 {{ $msg->sender_role === 'konseli' ? 'bg-light border' : 'bg-primary-subtle border border-primary-subtle' }}">
                            <div class="small fw-semibold mb-1">
                                {{ $msg->sender_role === 'konseli' ? 'Kamu' : 'Guru BK' }}
                                @if($msg->created_at)
                                    <span class="text-muted fw-normal">&bull; {{ $msg->created_at->format('d M H:i') }}</span>
                                @endif
                            </div>
                            <div class="small mb-0">{{ $msg->pesan }}</div>
                        </div>
                    @endforeach
                </div>

                <form action="{{ route('konseli.konsultasi.reply', $item) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <input type="text"
                           name="pesan"
                           class="form-control form-control-sm"
                           maxlength="1000"
                           placeholder="Tulis pesan lanjutan untuk Guru BK..."
                           required>
                    <button type="submit" class="btn btn-sm btn-outline-primary fw-semibold text-nowrap">
                        Balas
                    </button>
                </form>
            </div>
        @empty
            <p class="text-muted small mb-0">Belum ada permintaan konsultasi yang diajukan pada sesi ini.</p>
        @endforelse
    </div>
</div>
@endsection