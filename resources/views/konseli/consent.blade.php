@extends('layouts.app')

@section('title', 'Persetujuan & Privasi — Ruang Tumbuh')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-lg-8">
        <div class="card card-accessible shadow-sm bg-white">
            <div class="card-header bg-white py-3 border-bottom">
                <h1 class="h4 fw-bold mb-0 text-dark">
                    <i class="bi bi-file-earmark-lock2 text-primary me-2"></i>Ketentuan & Persetujuan Penggunaan
                </h1>
            </div>
            <div class="card-body p-4">
                <p class="lead fs-6">
                    Halo <strong>{{ $namaPanggilan }}</strong>, kamu akan bergabung ke kelas <strong>{{ $classRoom->nama_kelas }}</strong>
                    @if($classRoom->module)
                        pada topik <strong>"{{ $classRoom->module->judul }}"</strong>.
                    @endif
                </p>

                <div class="bg-light border rounded p-3 mb-4">
                    <h2 class="h6 fw-bold text-dark mb-2">Hal Penting yang Perlu Kamu Ketahui:</h2>
                    <ul class="mb-0 ps-3">
                        <li class="mb-2"><strong>Data Minimal & Anonim:</strong> Sistem hanya mencatat kode kelas, nama panggilan, jawaban aktivitas, dan catatan refleksimu. Kami tidak meminta data keluarga, kesehatan, maupun nilai rapor[cite: 8].</li>
                        <li class="mb-2"><strong>Privasi Jurnal Refleksi:</strong> Catatan jurnal refleksi hanya dapat dibaca oleh dirimu sendiri, kecuali kamu secara sukarela mencentang opsi untuk membagikannya kepada Guru BK[cite: 19].</li>
                        <li class="mb-2"><strong>Tidak Memengaruhi Nilai Rapor:</strong> Jawaban aktivitas dan polling tidak diberi peringkat publik dan tidak menentukan nilai rapor[cite: 8, 14].</li>
                        <li class="mb-2"><strong>Batas Layanan:</strong> Media ini adalah pelengkap bimbingan tatap muka dan <strong>bukan untuk keadaan darurat</strong>[cite: 5, 14].</li>
                        <li class="mb-0"><strong>Hak Kendali Data:</strong> Kamu dapat menghapus riwayat jawaban dan jurnal milikmu sendiri kapan saja, serta berhak menolak melanjutkan tanpa konsekuensi apa pun[cite: 14, 19].</li>
                    </ul>
                </div>

                <div class="alert alert-warning small mb-4">
                    <i class="bi bi-people me-1"></i>
                    Penggunaan media ini dilakukan dalam lingkungan layanan sekolah setelah memperoleh izin sekolah dan persetujuan orang tua/wali sesuai ketentuan pelindungan data pribadi anak[cite: 13, 14].
                </div>

                <form action="{{ route('konseli.consent.process') }}" method="POST" class="d-flex flex-column flex-sm-row gap-2 justify-content-end">
                    @csrf
                    <button type="submit" name="decision" value="reject" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-x-circle me-1"></i>Tidak Setuju & Keluar
                    </button>
                    <button type="submit" name="decision" value="accept" class="btn btn-primary btn-lg fw-semibold">
                        <i class="bi bi-check-circle me-1"></i>Saya Mengerti & Setuju
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection