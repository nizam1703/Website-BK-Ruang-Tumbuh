@extends('layouts.app')

@section('title', 'Versi Cetak Materi — Ruang Tumbuh')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <a href="{{ route('konseli.beranda') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Ruang Belajar
    </a>
    <button type="button" onclick="window.print()" class="btn btn-primary btn-sm fw-semibold">
        <i class="bi bi-printer me-1"></i>Cetak / Simpan sebagai PDF
    </button>
</div>

<div class="card card-accessible p-4 p-md-5">
    <div class="border-bottom pb-3 mb-4">
        <div class="small text-muted text-uppercase fw-semibold">Lembar Ringkasan Layanan Bimbingan dan Konseling SMA</div>
        <h1 class="h3 fw-bold text-dark mt-1 mb-2">{{ $module ? $module->judul : 'Materi Layanan BK' }}</h1>
        <div class="small text-muted">
            Kelas: <strong>{{ $classRoom->nama_kelas }}</strong> ({{ $classRoom->kode_kelas }}) &bull;
            Konseli: <strong>{{ $student->nama_panggilan }}</strong>
        </div>
    </div>

    @if(!$module)
        <p class="text-muted">Belum ada modul aktif untuk dicetak.</p>
    @else
        <div class="mb-4">
            <h2 class="h6 fw-bold text-uppercase text-primary">Tujuan Layanan</h2>
            <p class="mb-0">{{ $module->deskripsi_tujuan }}</p>
        </div>

        <div class="mb-4">
            <h2 class="h6 fw-bold text-uppercase text-primary">Peta Belajar</h2>
            <div style="white-space: pre-line;">{{ $module->peta_belajar }}</div>
        </div>

        <hr class="my-4">

        <h2 class="h5 fw-bold mb-3">Ringkasan Materi</h2>
        @foreach($module->sections as $sec)
            <div class="mb-4 pb-3 border-bottom">
                <h3 class="h6 fw-bold">{{ $sec->urutan }}. {{ $sec->judul_bagian }}</h3>
                <p style="white-space: pre-line;">{{ $sec->konten_teks }}</p>
                @if($sec->contoh_kasus)
                    <div class="p-3 bg-light border rounded small">
                        <strong>Contoh Situasi:</strong> {{ $sec->contoh_kasus }}
                    </div>
                @endif
            </div>
        @endforeach

        @if($module->activities->isNotEmpty())
            <h2 class="h5 fw-bold mt-4 mb-3">Latihan Studi Kasus & Refleksi Mandiri</h2>
            @foreach($module->activities as $act)
                <div class="mb-3 p-3 border rounded">
                    <div class="fw-semibold mb-2">{{ $loop->iteration }}. {{ $act->pertanyaan_atau_skenario }}</div>
                    <ul class="small mb-0">
                        @foreach($act->options as $opt)
                            <li class="mb-1">{{ $opt->teks_pilihan }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif

        <div class="mt-4 pt-3 border-top">
            <h2 class="h6 fw-bold">Pertanyaan Refleksi Pribadi (Untuk Dicatat Mandiri)</h2>
            <ol class="small text-muted mb-0">
                <li class="mb-2">Apa hal utama yang sudah kamu pahami dari topik layanan hari ini?</li>
                <li class="mb-2">Bagian mana yang masih terasa sulit atau membingungkan bagimu?</li>
                <li>Satu langkah kecil apa yang ingin kamu coba lakukan dalam waktu dekat?</li>
            </ol>
        </div>
    @endif
</div>
@endsection