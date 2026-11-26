@extends('layouts.app')

@section('title', 'Masuk Kelas — Ruang Tumbuh')

@section('content')
<div class="row justify-content-center align-items-center py-4">
    <div class="col-md-7 col-lg-5">
        <div class="card card-accessible shadow-sm bg-white">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-2">
                        Layanan Bimbingan Klasikal & Konsultasi
                    </span>
                    <h1 class="h3 fw-bold text-dark">Selamat Datang di Ruang Tumbuh</h1>
                    <p class="text-muted mb-0">
                        Masukkan kode unik kelas, PIN 6 digit dari Guru BK, dan nama panggilanmu untuk memulai sesi belajar mandiri.
                    </p>
                </div>

                <form action="{{ route('konseli.check') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="kode_kelas" class="form-label fw-semibold">Kode Unik Kelas</label>
                        <input type="text"
                               id="kode_kelas"
                               name="kode_kelas"
                               class="form-control form-control-lg text-uppercase @error('kode_kelas') is-invalid @enderror"
                               value="{{ old('kode_kelas') }}"
                               maxlength="12"
                               placeholder="Contoh: 7K4M9P2X"
                               required>
                        @error('kode_kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="pin_akses" class="form-label fw-semibold">PIN Akses Kelas (6 Digit dari Guru BK)</label>
                        <input type="text"
                               id="pin_akses"
                               name="pin_akses"
                               class="form-control form-control-lg @error('pin_akses') is-invalid @enderror"
                               value="{{ old('pin_akses') }}"
                               inputmode="numeric"
                               pattern="[0-9]{6}"
                               maxlength="6"
                               placeholder="Contoh: 482910"
                               required>
                        @error('pin_akses')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="nama_panggilan" class="form-label fw-semibold">Nama Panggilan</label>
                        <input type="text"
                               class="form-control form-control-lg @error('nama_panggilan') is-invalid @enderror"
                               id="nama_panggilan"
                               name="nama_panggilan"
                               value="{{ old('nama_panggilan') }}"
                               placeholder="Cukup nama panggilanmu saja"
                               required>
                        <div class="form-text text-muted">
                            <i class="bi bi-shield-check text-success me-1"></i>Tidak perlu menulis nama lengkap, NISN, atau email.
                        </div>
                        @error('nama_panggilan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold">
                        Lanjutkan <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection