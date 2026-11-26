@extends('layouts.app')

@section('title', 'Jurnal Refleksi Pribadi — Ruang Tumbuh')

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
        <h1 class="h3 fw-bold text-dark mb-1">Jurnal Refleksi Pribadi</h1>
        <p class="text-muted mb-0">
            Kelas: <strong>{{ $classRoom->nama_kelas }}</strong> ({{ $classRoom->kode_kelas }})
        </p>
    </div>
    <a href="{{ route('konseli.konsultasi') }}" class="btn btn-outline-primary fw-semibold">
        <i class="bi bi-chat-heart me-1"></i>Ke Ruang Konsultasi
    </a>
</div>

<div class="card card-accessible shadow-sm mb-4">
    <div class="card-body p-4">
        <p class="text-muted mb-3">
            Catatan ini bersifat pribadi dan <strong>tidak otomatis terlihat</strong> oleh Guru BK kecuali kamu memilih melampirkannya saat mengajukan konsultasi.
        </p>

        <div class="alert alert-warning border-0 bg-warning-subtle text-dark mb-4">
            <div class="fw-semibold mb-1"><i class="bi bi-shield-lock me-1"></i>Imbauan Privasi & Keamanan</div>
            <div class="small mb-0">
                Tuliskan refleksimu secara ringkas dan bermakna. Hindari mencantumkan nama lengkap orang lain, nomor kontak pribadi, alamat rumah, atau hal sensitif yang berisiko jika perangkat dipinjam orang lain.
            </div>
        </div>

        <form action="{{ route('konseli.jurnal.save') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="sudah_dipahami" class="form-label fw-semibold">1. Apa hal utama yang sudah kamu pahami dari topik hari ini?</label>
                <textarea id="sudah_dipahami"
                          name="sudah_dipahami"
                          class="form-control"
                          rows="3"
                          maxlength="1000"
                          placeholder="Tuliskan poin utama yang kamu pahami..."
                          required>{{ old('sudah_dipahami', $journal->sudah_dipahami ?? '') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="masih_sulit" class="form-label fw-semibold">2. Bagian atau situasi apa yang masih terasa sulit bagimu?</label>
                <textarea id="masih_sulit"
                          name="masih_sulit"
                          class="form-control"
                          rows="3"
                          maxlength="1000"
                          placeholder="Tuliskan bagian yang masih membingungkan atau menantang..."
                          required>{{ old('masih_sulit', $journal->masih_sulit ?? '') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="langkah_berikutnya" class="form-label fw-semibold">3. Apa langkah kecil yang akan kamu lakukan berikutnya?</label>
                <textarea id="langkah_berikutnya"
                          name="langkah_berikutnya"
                          class="form-control"
                          rows="3"
                          maxlength="1000"
                          placeholder="Tuliskan rencana atau langkah kecilmu..."
                          required>{{ old('langkah_berikutnya', $journal->langkah_berikutnya ?? '') }}</textarea>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="small text-muted">
                    @if($journal && $journal->is_shared_to_counselor)
                        <i class="bi bi-paperclip text-primary me-1"></i>Status: Dilampirkan pada konsultasi
                    @else
                        <i class="bi bi-lock me-1"></i>Status: Pribadi (belum dilampirkan ke Guru BK)
                    @endif
                </span>
                <button type="submit" class="btn btn-primary fw-semibold">
                    <i class="bi bi-save me-1"></i>Simpan Jurnal Refleksi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection