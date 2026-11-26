@extends('layouts.app')

@section('title', 'Masuk Guru BK & Admin — Ruang Tumbuh')

@section('content')
<div class="row justify-content-center align-items-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="card card-accessible shadow-sm bg-white">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <h1 class="h4 fw-bold text-dark">Masuk Pengelola Layanan</h1>
                    <p class="text-muted small mb-0">Khusus akun Guru BK (Konselor) dan Pengelola Teknis terdaftar</p>
                </div>

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email"
                               class="form-control form-control-lg @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="konselor@ruangtumbuh.test"
                               required
                               autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                        <input type="password"
                               class="form-control form-control-lg @error('password') is-invalid @enderror"
                               id="password"
                               name="password"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold">
                        Masuk ke Dasbor
                    </button>
                </form>

                <div class="text-center mt-4">
                    <a href="{{ route('home') }}" class="text-decoration-none small">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke halaman masuk siswa
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection