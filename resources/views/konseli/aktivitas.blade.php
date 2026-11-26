@extends('layouts.app')

@section('title', 'Aktivitas Interaktif & Polling Kelas — Ruang Tumbuh')

@section('content')

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- BAGIAN 1: AKTIVITAS INTERAKTIF DENGAN UMPAN BALIK LANGSUNG --}}
<div class="mb-4">
    <h1 class="h3 fw-bold text-dark mb-1">Aktivitas Interaktif & Latihan Situasi</h1>
    <p class="text-muted mb-0">
        Pilih langkah yang menurutmu paling sesuai. Tidak ada peringkat atau nilai rapor—setiap pilihan akan menampilkan penjelasan alasan sebagai bahan belajarmu.
    </p>
</div>

@if(!$module || $module->activities->isEmpty())
    <div class="card card-accessible p-4 mb-5 text-muted text-center">
        Belum ada aktivitas interaktif yang ditambahkan pada modul ini.
    </div>
@else
    <div class="mb-5">
        @foreach($module->activities as $act)
            @php
                $savedResponse = $myResponses->get($act->id);
            @endphp
            <div id="aktivitas-{{ $act->id }}" class="card card-accessible shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <span class="badge bg-terracotta-soft text-uppercase">
                        Aktivitas {{ $loop->iteration }} &bull; {{ str_replace('_', ' ', $act->tipe) }}
                    </span>
                    @if($savedResponse)
                        <span class="badge bg-success-subtle text-success">
                            <i class="bi bi-check-circle me-1"></i>Sudah dicoba
                        </span>
                    @endif
                </div>

                <div class="card-body p-4">
                    <p class="fw-semibold fs-6 text-dark mb-3">{{ $act->pertanyaan_atau_skenario }}</p>

                    <form action="{{ route('konseli.aktivitas.submit', $act) }}" method="POST">
                        @csrf
                        <div class="d-flex flex-column gap-2 mb-3">
                            @foreach($act->options as $opt)
                                @php
                                    $isSelected = $savedResponse && $savedResponse->activity_option_id === $opt->id;
                                @endphp
                                <label class="border rounded-3 p-3 d-flex align-items-start gap-3 {{ $isSelected ? 'border-primary bg-light' : 'bg-white' }}" style="cursor: pointer;">
                                    <input class="form-check-input mt-1"
                                           type="radio"
                                           name="activity_option_id"
                                           value="{{ $opt->id }}"
                                           {{ $isSelected ? 'checked' : '' }}
                                           required>
                                    <div>
                                        <div class="fw-semibold text-dark">{{ $opt->teks_pilihan }}</div>
                                        @if($isSelected && $opt->jenis_langkah)
                                            <span class="badge bg-secondary-subtle text-secondary mt-1">{{ $opt->jenis_langkah }}</span>
                                        @endif
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-2">
                            <div class="form-check">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="merasa_sulit"
                                       value="1"
                                       id="sulit_{{ $act->id }}"
                                       {{ ($savedResponse && $savedResponse->merasa_sulit) ? 'checked' : '' }}>
                                <label class="form-check-label small text-muted" for="sulit_{{ $act->id }}">
                                    Tandai topik ini masih terasa sulit (dilaporkan secara anonim agar Guru BK dapat membantu menjelaskan ulang di kelas)
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary fw-semibold">
                                <i class="bi bi-check2-circle me-1"></i>{{ $savedResponse ? 'Perbarui Pilihan' : 'Lihat Umpan Balik' }}
                            </button>
                        </div>
                    </form>

                    {{-- Kotak Umpan Balik Langsung Beralasan --}}
                    @if($savedResponse && $savedResponse->option)
                        <div class="mt-4 p-3 rounded-3 border {{ $savedResponse->option->is_expected ? 'bg-success-subtle border-success-subtle' : 'bg-terracotta-soft border-warning-subtle' }}">
                            <div class="fw-bold small mb-1">
                                <i class="bi {{ $savedResponse->option->is_expected ? 'bi-stars' : 'bi-info-circle' }} me-1"></i>
                                Umpan Balik atas Pilihanmu
                                @if($savedResponse->option->jenis_langkah)
                                    ({{ $savedResponse->option->jenis_langkah }})
                                @endif
                            </div>
                            <p class="mb-0 small text-dark">{{ $savedResponse->option->umpan_balik }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif

{{-- BAGIAN 2: POLLING & DISKUSI KELAS ANONIM --}}
<div id="polling-kelas" class="card card-accessible shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h2 class="h4 fw-bold mb-1"><i class="bi bi-bar-chart-steps text-primary me-2"></i>Polling & Diskusi Kelas (Anonim)</h2>
        <p class="small text-muted mb-0">
            Nama panggilanmu tidak ditampilkan pada ringkasan kelas maupun pada tampilan Guru BK.
        </p>
    </div>

    <div class="card-body p-4">
        <div class="p-3 bg-light rounded border mb-4">
            <div class="small text-muted fw-semibold">Pertanyaan Pemantik Kelas {{ $classRoom->nama_kelas }}:</div>
            <div class="fw-bold fs-6 text-dark mt-1">
                {{ $classRoom->pertanyaan_pemantik ?? 'Bagaimana pemahaman dan perasaanmu setelah mempelajari topik layanan hari ini?' }}
            </div>
        </div>

        <div class="row g-4">
            {{-- Form Kirim Polling Anonim --}}
            <div class="col-lg-6">
                <form action="{{ route('konseli.polling.submit') }}" method="POST">
                    @csrf
                    <label class="form-label fw-semibold">Pilih Respons yang Paling Menggambarkan Kondisimu:</label>
                    <div class="d-flex flex-column gap-2 mb-3">
                        @foreach($pollSummary as $opt)
                            <label class="border rounded p-2 px-3 d-flex align-items-center gap-2 bg-white" style="cursor: pointer;">
                                <input class="form-check-input mt-0"
                                       type="radio"
                                       name="pilihan_polling"
                                       value="{{ $opt['label'] }}"
                                       {{ ($myPoll && $myPoll->pilihan_polling === $opt['label']) ? 'checked' : '' }}
                                       required>
                                <span class="small">{{ $opt['label'] }}</span>
                            </label>
                        @endforeach
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Pendapat atau Pertanyaan Singkat untuk Diskusi Kelas (Opsional, Anonim)</label>
                        <textarea name="pendapat_teks"
                                  class="form-control"
                                  rows="3"
                                  maxlength="400"
                                  placeholder="Tulis pendapat atau pertanyaanmu tanpa mencantumkan nama...">{{ $myPoll->pendapat_teks ?? '' }}</textarea>
                        <div class="char-counter text-end mt-1" data-for="pendapat_teks"></div>
                    </div>

                    <button type="submit" class="btn btn-primary fw-semibold">
                        <i class="bi bi-send me-1"></i>{{ $myPoll ? 'Perbarui Respons Anonim' : 'Kirim ke Polling Kelas' }}
                    </button>
                </form>
            </div>

            {{-- Ringkasan Grafik & Pendapat Kelas Anonim --}}
            <div class="col-lg-6">
                <h3 class="h6 fw-bold text-dark mb-3">Sebaran Jawaban Kelas Saat Ini ({{ $totalPoll }} Respon)</h3>

                @foreach($pollSummary as $item)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small fw-semibold mb-1">
                            <span>{{ $item['label'] }}</span>
                            <span>{{ $item['jumlah'] }} ({{ $item['persen'] }}%)</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-primary" style="width: {{ $item['persen'] }}%"></div>
                        </div>
                    </div>
                @endforeach

                <h3 class="h6 fw-bold text-dark mt-4 mb-2">Aspirasi Teman Sekelas (Tanpa Nama)</h3>
                <div class="bg-light rounded p-3 border" style="max-height: 200px; overflow-y: auto;">
                    @forelse($anonymousOpinions as $opini)
                        <div class="p-2 mb-2 bg-white rounded border small">
                            "{{ $opini }}"
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Belum ada pendapat tertulis yang dikirim di kelas ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="text-end mt-4 pt-3 border-top">
            <a href="{{ route('konseli.refleksi') }}" class="btn btn-primary fw-semibold">
                Lanjut ke Jurnal Refleksi & Konsultasi <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
@endsection