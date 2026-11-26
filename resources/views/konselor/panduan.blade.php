@extends('layouts.app')

@section('title', 'Panduan Fasilitasi Layanan — Ruang Tumbuh')

@section('content')

<div class="mb-4">
    <h1 class="h3 fw-bold text-dark mb-1">Panduan Fasilitasi Layanan Klasikal</h1>
    <p class="text-muted mb-0">Langkah fasilitasi penggunaan media, daftar pertanyaan pemantik, dan rambu etika layanan.</p>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card card-accessible p-4 h-100 shadow-sm">
            <h2 class="h5 fw-bold text-primary mb-3"><i class="bi bi-compass me-2"></i>Alur Penggunaan Media di Kelas</h2>
            <ol class="ps-3 mb-3">
                <li class="mb-2"><strong>Pembukaan & Kode Kelas:</strong> Bagikan kode kelas aktif kepada siswa. Pastikan siswa membaca layar persetujuan (<em>informed consent</em>) sebelum masuk.</li>
                <li class="mb-2"><strong>Eksplorasi Mandiri (Self-Paced):</strong> Berikan waktu 10–15 menit bagi siswa untuk membaca materi bertahap dan mencoba studi kasus bercabang sesuai kecepatan masing-masing.</li>
                <li class="mb-2"><strong>Diskusi & Polling Anonim:</strong> Tampilkan sebaran hasil polling dari Dasbor Ringkasan Kelas sebagai bahan refleksi bersama tanpa menebak identitas pengirim.</li>
                <li class="mb-0"><strong>Refleksi & Tindak Lanjut:</strong> Ajak siswa mengisi jurnal refleksi pribadi dan informasikan jalur konsultasi sukarela apabila membutuhkan bimbingan tatap muka.</li>
            </ol>
            <div class="alert bg-terracotta-soft small mb-0">
                <strong>Catatan Etika:</strong> Media ini berfungsi sebagai pelengkap layanan tatap muka, bukan pengganti konselor maupun alat penilaian nilai rapor.
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card card-accessible p-4 mb-4 shadow-sm">
            <h2 class="h5 fw-bold mb-3"><i class="bi bi-chat-quote text-primary me-2"></i>Daftar Pertanyaan Pemantik Kelas Aktif</h2>
            @forelse($classRooms as $cls)
                <div class="p-3 bg-light rounded border mb-2">
                    <div class="fw-bold small text-primary">{{ $cls->nama_kelas }} (Kode: {{ $cls->kode_kelas }})</div>
                    <p class="mb-0">{{ $cls->pertanyaan_pemantik ?? 'Belum ada pertanyaan pemantik yang diatur.' }}</p>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada kelas aktif.</p>
            @endforelse
        </div>

        <div class="card card-accessible p-4 shadow-sm">
            <h2 class="h5 fw-bold mb-3"><i class="bi bi-journal-text text-primary me-2"></i>Panduan Fasilitasi per Modul</h2>
            @foreach($modules as $mod)
                <div class="mb-3 pb-3 border-bottom">
                    <h3 class="h6 fw-bold">{{ $mod->judul }}</h3>
                    <p class="small text-muted mb-0">{{ $mod->panduan_fasilitasi ?? 'Belum ada catatan panduan khusus pada modul ini.' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection