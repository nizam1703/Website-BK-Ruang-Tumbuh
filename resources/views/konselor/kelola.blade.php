@extends('layouts.app')

@section('title', 'Pengelola Kelas & Konten — Ruang Tumbuh')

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

{{-- BAGIAN 1: PENGELOLA KELAS, KODE UNIK & PIN 6 DIGIT --}}
<div class="card card-accessible shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2">
        <div>
            <h1 class="h4 fw-bold mb-0">Pengelola Kelas, Kode Unik & PIN Akses</h1>
            <small class="text-muted">Kode kelas dibuat otomatis per kelas; bagikan Kode Unik + PIN 6 Digit untuk akses anonim siswa.</small>
        </div>
        <button type="button" class="btn btn-primary fw-semibold text-nowrap align-self-start align-self-sm-center" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
            <i class="bi bi-plus-circle me-1"></i>Buat Kelas Baru
        </button>
    </div>

    {{-- Tampilan Tabel untuk Layar Tablet & Desktop (≥ 768px) --}}
    <div class="table-responsive d-none d-md-block">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Kelas</th>
                    <th>Kode Unik & PIN 6 Digit</th>
                    <th>Modul Layanan</th>
                    <th>Pertanyaan Pemantik</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classRooms as $cls)
                    <tr>
                        <td class="fw-semibold">{{ $cls->nama_kelas }}</td>
                        <td>
                            <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                                <span class="badge bg-terracotta-soft fs-6">{{ $cls->kode_kelas }}</span>
                                <span class="badge bg-primary-subtle text-primary border fs-6">PIN: {{ $cls->pin_akses ?? '-' }}</span>
                            </div>
                            <form action="{{ route('konselor.kelas.pin', $cls) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none">
                                    <i class="bi bi-shuffle me-1"></i>Acak PIN Baru
                                </button>
                            </form>
                        </td>
                        <td>{{ $cls->module->judul ?? 'Belum dipilih' }}</td>
                        <td class="small text-muted" style="max-width: 240px;">
                            {{ $cls->pertanyaan_pemantik ? Str::limit($cls->pertanyaan_pemantik, 70) : 'Belum diisi' }}
                        </td>
                        <td>
                            <span class="badge {{ $cls->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $cls->is_active ? 'Aktif' : 'Ditutup' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditKelas{{ $cls->id }}">
                                <i class="bi bi-pencil me-1"></i>Atur
                            </button>
                            <form action="{{ route('konselor.kelas.destroy', $cls) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kelas {{ $cls->nama_kelas }}?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada ruang kelas dibuat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Tampilan Kartu Vertikal untuk Layar HP (< 768px) --}}
    <div class="d-md-none p-3">
        @forelse($classRooms as $cls)
            <div class="border rounded-3 p-3 mb-3 bg-white shadow-sm">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <div class="fw-bold fs-6 text-dark">{{ $cls->nama_kelas }}</div>
                        <div class="d-flex flex-wrap align-items-center gap-1 mt-1">
                            <span class="badge bg-terracotta-soft">{{ $cls->kode_kelas }}</span>
                            <span class="badge bg-primary-subtle text-primary border">PIN: {{ $cls->pin_akses ?? '-' }}</span>
                        </div>
                    </div>
                    <span class="badge {{ $cls->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                        {{ $cls->is_active ? 'Aktif' : 'Ditutup' }}
                    </span>
                </div>

                <div class="mb-2">
                    <form action="{{ route('konselor.kelas.pin', $cls) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2">
                            <i class="bi bi-shuffle me-1"></i>Acak PIN Baru
                        </button>
                    </form>
                </div>

                <div class="small mb-2">
                    <span class="text-muted d-block">Modul Layanan:</span>
                    <span class="fw-semibold text-dark">{{ $cls->module->judul ?? 'Belum dipilih' }}</span>
                </div>

                <div class="small mb-3">
                    <span class="text-muted d-block">Pertanyaan Pemantik:</span>
                    <span class="text-dark">{{ $cls->pertanyaan_pemantik ?: 'Belum diisi' }}</span>
                </div>

                <div class="d-flex gap-2 pt-2 border-top">
                    <button type="button" class="btn btn-sm btn-outline-primary flex-grow-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalEditKelas{{ $cls->id }}">
                        <i class="bi bi-pencil me-1"></i>Atur Kelas
                    </button>
                    <form action="{{ route('konselor.kelas.destroy', $cls) }}" method="POST" onsubmit="return confirm('Hapus kelas {{ $cls->nama_kelas }}?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger px-3" aria-label="Hapus Kelas">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-center py-3 text-muted mb-0">Belum ada ruang kelas dibuat.</p>
        @endforelse
    </div>
</div>

{{-- MODAL EDIT KELAS --}}
@foreach($classRooms as $cls)
    <div class="modal fade" id="modalEditKelas{{ $cls->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('konselor.kelas.update', $cls) }}" method="POST" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold">Atur Kelas {{ $cls->nama_kelas }}</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kelas</label>
                        <input type="text"
                               name="nama_kelas"
                               class="form-control"
                               value="{{ $cls->nama_kelas }}"
                               maxlength="100"
                               placeholder="Contoh: XI IPS 2"
                               required>
                        <div class="char-counter text-end mt-1" data-for="nama_kelas"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Unik Kelas (Otomatis)</label>
                        <input type="text" class="form-control bg-light text-uppercase" value="{{ $cls->kode_kelas }}" readonly>
                        <small class="text-muted">Kode unik dibuat otomatis oleh sistem agar tidak mudah ditebak.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">PIN Akses 6 Digit</label>
                        <input type="text"
                               name="pin_akses"
                               class="form-control"
                               value="{{ $cls->pin_akses }}"
                               inputmode="numeric"
                               pattern="[0-9]{6}"
                               maxlength="6"
                               placeholder="6 digit angka"
                               required>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="regenerate_pin" value="1" id="regenPin{{ $cls->id }}">
                            <label class="form-check-label small" for="regenPin{{ $cls->id }}">
                                Acak ulang PIN 6 digit baru saat disimpan
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Modul Topik Layanan</label>
                        <select name="module_id" class="form-select">
                            <option value="">-- Pilih Modul --</option>
                            @foreach($modules as $mod)
                                <option value="{{ $mod->id }}" {{ $cls->module_id === $mod->id ? 'selected' : '' }}>{{ $mod->judul }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pertanyaan Pemantik (Polling & Diskusi)</label>
                        <textarea name="pertanyaan_pemantik" class="form-control" rows="3" maxlength="500" placeholder="Tuliskan pertanyaan pemantik diskusi kelas...">{{ $cls->pertanyaan_pemantik }}</textarea>
                        <div class="char-counter text-end mt-1" data-for="pertanyaan_pemantik"></div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Status Akses Kelas</label>
                        <select name="is_active" class="form-select">
                            <option value="1" {{ $cls->is_active ? 'selected' : '' }}>Aktif (Dapat dimasuki siswa)</option>
                            <option value="0" {{ !$cls->is_active ? 'selected' : '' }}>Ditutup</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

{{-- BAGIAN 2: PENGELOLA MODUL & KONTEN LAYANAN --}}
<div class="card card-accessible shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-lg-row justify-content-between align-items-stretch align-items-lg-center gap-3">
        <div>
            <h2 class="h4 fw-bold mb-0">Pengelola Modul, Materi Bertahap & Aktivitas Interaktif</h2>
            <small class="text-muted">Susun materi potongan kecil serta aktivitas studi kasus/kuis dengan umpan balik beralasan.</small>
        </div>
        <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
            @if($modules->isNotEmpty())
                <form action="{{ route('konselor.kelola') }}" method="GET" class="flex-grow-1">
                    <select name="modul_id" class="form-select" onchange="this.form.submit()" aria-label="Pilih Modul Layanan">
                        @foreach($modules as $mod)
                            <option value="{{ $mod->id }}" {{ $selectedModule && $selectedModule->id === $mod->id ? 'selected' : '' }}>
                                Modul: {{ $mod->judul }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif
            <button type="button" class="btn btn-outline-primary fw-semibold text-nowrap" data-bs-toggle="modal" data-bs-target="#modalTambahModul">
                <i class="bi bi-folder-plus me-1"></i>Modul Baru
            </button>
        </div>
    </div>

    @if($selectedModule)
        <div class="card-body">
            {{-- Form Sunting Detail Modul & Panduan Fasilitasi --}}
            <form action="{{ route('konselor.modul.update', $selectedModule) }}" method="POST" data-autosave-key="edit_modul_{{ $selectedModule->id }}" class="bg-light p-3 rounded border mb-4">
                @csrf @method('PUT')
                <div class="mb-2">
                    <span class="badge bg-terracotta-soft text-wrap text-start lh-base">
                        <i class="bi bi-cloud-check me-1"></i>Draf otomatis tersimpan di browser saat mengetik
                    </span>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Judul Modul Layanan</label>
                        <input type="text" name="judul" class="form-control" value="{{ $selectedModule->judul }}" maxlength="200" required>
                        <div class="char-counter text-end mt-1" data-for="judul"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tujuan Layanan (Bahasa Konseli)</label>
                        <input type="text" name="deskripsi_tujuan" class="form-control" value="{{ $selectedModule->deskripsi_tujuan }}" maxlength="500" required>
                        <div class="char-counter text-end mt-1" data-for="deskripsi_tujuan"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Peta Belajar & Perkiraan Waktu</label>
                        <textarea name="peta_belajar" class="form-control" rows="3" maxlength="1000" required>{{ $selectedModule->peta_belajar }}</textarea>
                        <div class="char-counter text-end mt-1" data-for="peta_belajar"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Panduan Fasilitasi Guru BK</label>
                        <textarea name="panduan_fasilitasi" class="form-control" rows="3" maxlength="1000">{{ $selectedModule->panduan_fasilitasi }}</textarea>
                        <div class="char-counter text-end mt-1" data-for="panduan_fasilitasi"></div>
                    </div>
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                    <button type="submit" form="formHapusModul{{ $selectedModule->id }}" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-trash me-1"></i>Hapus Modul Ini
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold">
                        <i class="bi bi-save me-1"></i>Simpan Detail Modul
                    </button>
                </div>
            </form>

            <form id="formHapusModul{{ $selectedModule->id }}" action="{{ route('konselor.modul.destroy', $selectedModule) }}" method="POST" onsubmit="return confirm('Hapus modul {{ $selectedModule->judul }} secara permanen?');" class="d-none">
                @csrf
                @method('DELETE')
            </form>

            <div class="row g-4">
                {{-- Sub-kolom Materi Bertahap --}}
                <div class="col-lg-6">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="h5 fw-bold mb-0">Bagian Materi Bertahap ({{ $selectedModule->sections->count() }})</h3>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahSection">
                            <i class="bi bi-plus me-1"></i>Tambah Bagian
                        </button>
                    </div>

                    @forelse($selectedModule->sections as $sec)
                        <div class="border rounded p-3 mb-2 bg-white">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <strong>{{ $sec->urutan }}. {{ $sec->judul_bagian }}</strong>
                                <div class="d-flex align-items-center gap-2 text-nowrap">
                                    <button type="button" class="btn btn-sm btn-link text-primary p-0"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditSection{{ $sec->id }}"
                                            title="Edit bagian materi">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('konselor.section.destroy', $sec) }}" method="POST" onsubmit="return confirm('Hapus bagian materi ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Hapus bagian materi">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <p class="small text-muted mb-1 mt-1">{{ Str::limit($sec->konten_teks, 140) }}</p>
                            @if($sec->contoh_kasus)
                                <span class="badge bg-light text-dark border">Ada Contoh Kasus</span>
                            @endif
                            @if($sec->gambar_path)
                                <span class="badge bg-light text-dark border">Ada Gambar</span>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted small">Belum ada bagian materi pada modul ini.</p>
                    @endforelse
                </div>

                {{-- Sub-kolom Aktivitas Interaktif --}}
                <div class="col-lg-6">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="h5 fw-bold mb-0">Aktivitas Interaktif ({{ $selectedModule->activities->count() }})</h3>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahActivity">
                            <i class="bi bi-plus me-1"></i>Tambah Aktivitas
                        </button>
                    </div>

                    @forelse($selectedModule->activities as $act)
                        <div class="border rounded p-3 mb-2 bg-white">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <span class="badge bg-terracotta-soft text-uppercase">{{ str_replace('_', ' ', $act->tipe) }}</span>
                                <div class="d-flex align-items-center gap-2 text-nowrap">
                                    <button type="button" class="btn btn-sm btn-link text-primary p-0"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditActivity{{ $act->id }}"
                                            title="Edit aktivitas interaktif">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('konselor.activity.destroy', $act) }}" method="POST" onsubmit="return confirm('Hapus aktivitas ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Hapus aktivitas">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <p class="fw-semibold small mb-2">{{ $act->pertanyaan_atau_skenario }}</p>
                            <ul class="small ps-3 mb-0 text-muted">
                                @foreach($act->options as $opt)
                                    <li><strong>{{ $opt->teks_pilihan }}</strong> &rarr; <em>{{ Str::limit($opt->umpan_balik, 75) }}</em></li>
                                @endforeach
                            </ul>
                        </div>
                    @empty
                        <p class="text-muted small">Belum ada aktivitas interaktif pada modul ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @else
        <div class="card-body text-center py-5">
            <p class="text-muted mb-3">Belum ada modul topik layanan yang tersedia.</p>
            <button type="button" class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahModul">
                <i class="bi bi-folder-plus me-1"></i>Buat Modul Pertama
            </button>
        </div>
    @endif
</div>

{{-- Modal Buat Kelas Baru --}}
<div class="modal fade" id="modalTambahKelas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('konselor.kelas.store') }}" method="POST" data-autosave-key="tambah_kelas" class="modal-content">
            @csrf
            <div class="modal-header">
                <h3 class="modal-title h5 fw-bold">Buat Ruang Kelas Baru</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kelas</label>
                    <input type="text"
                           name="nama_kelas"
                           class="form-control"
                           maxlength="100"
                           placeholder="Contoh: XI IPS 2"
                           required>
                    <div class="char-counter text-end mt-1" data-for="nama_kelas"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">PIN Akses 6 Digit (Opsional)</label>
                    <input type="text"
                           name="pin_akses"
                           class="form-control"
                           inputmode="numeric"
                           pattern="[0-9]{6}"
                           maxlength="6"
                           placeholder="Kosongkan agar digenerate otomatis 6 digit">
                    <small class="text-muted">Kode unik kelas akan dibuat otomatis oleh sistem saat kelas disimpan.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Modul Topik Layanan</label>
                    <select name="module_id" class="form-select">
                        <option value="">-- Pilih Modul --</option>
                        @foreach($modules as $mod)
                            <option value="{{ $mod->id }}">{{ $mod->judul }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold">Pertanyaan Pemantik Polling Kelas</label>
                    <textarea name="pertanyaan_pemantik" class="form-control" rows="3" maxlength="500" placeholder="Tuliskan pertanyaan diskusi kelas..."></textarea>
                    <div class="char-counter text-end mt-1" data-for="pertanyaan_pemantik"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary fw-semibold">Buat Kelas</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Tambah Modul Baru --}}
<div class="modal fade" id="modalTambahModul" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('konselor.modul.store') }}" method="POST" data-autosave-key="tambah_modul" class="modal-content">
            @csrf
            <div class="modal-header">
                <h3 class="modal-title h5 fw-bold">Buat Modul Topik Layanan Baru</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Modul</label>
                    <input type="text" name="judul" class="form-control" maxlength="200" placeholder="Contoh: Mengelola Stres Akademik" required>
                    <div class="char-counter text-end mt-1" data-for="judul"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tujuan Layanan (Bahasa Siswa)</label>
                    <textarea name="deskripsi_tujuan" class="form-control" rows="2" maxlength="500" placeholder="Jelaskan tujuan layanan dalam bahasa yang mudah dipahami siswa..." required></textarea>
                    <div class="char-counter text-end mt-1" data-for="deskripsi_tujuan"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Urutan Kegiatan & Perkiraan Waktu (Peta Belajar)</label>
                    <textarea name="peta_belajar" class="form-control" rows="3" maxlength="1000" placeholder="1. Baca materi (5 menit)..." required></textarea>
                    <div class="char-counter text-end mt-1" data-for="peta_belajar"></div>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold">Panduan Fasilitasi Konselor</label>
                    <textarea name="panduan_fasilitasi" class="form-control" rows="3" maxlength="1000"></textarea>
                    <div class="char-counter text-end mt-1" data-for="panduan_fasilitasi"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary fw-semibold">Simpan Modul</button>
            </div>
        </form>
    </div>
</div>

@if($selectedModule)
{{-- Modal Tambah Bagian Materi --}}
<div class="modal fade" id="modalTambahSection" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('konselor.section.store', $selectedModule) }}" method="POST" enctype="multipart/form-data" data-autosave-key="tambah_section_{{ $selectedModule->id }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h3 class="modal-title h5 fw-bold">Tambah Bagian Materi Bertahap</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Urutan</label>
                        <input type="number" name="urutan" class="form-control" value="{{ $selectedModule->sections->count() + 1 }}" min="1" required>
                    </div>
                    <div class="col-md-9">
                        <label class="form-label fw-semibold">Judul Bagian</label>
                        <input type="text" name="judul_bagian" class="form-control" maxlength="200" required>
                        <div class="char-counter text-end mt-1" data-for="judul_bagian"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Teks Materi Ringkas</label>
                    <textarea name="konten_teks" class="form-control" rows="4" maxlength="2000" required></textarea>
                    <div class="char-counter text-end mt-1" data-for="konten_teks"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Contoh Nyata / Ilustrasi Situasi (Opsional)</label>
                    <textarea name="contoh_kasus" class="form-control" rows="2" maxlength="1000"></textarea>
                    <div class="char-counter text-end mt-1" data-for="contoh_kasus"></div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Gambar/Diagram Pendukung (Opsional)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Teks Alternatif Gambar (Wajib jika ada gambar)</label>
                        <input type="text" name="gambar_alt" class="form-control" maxlength="255" placeholder="Deskripsi singkat gambar">
                        <div class="char-counter text-end mt-1" data-for="gambar_alt"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary fw-semibold">Simpan Bagian Materi</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Tambah Aktivitas Interaktif --}}
<div class="modal fade" id="modalTambahActivity" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form action="{{ route('konselor.activity.store', $selectedModule) }}" method="POST" data-autosave-key="tambah_activity_{{ $selectedModule->id }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h3 class="modal-title h5 fw-bold">Tambah Aktivitas Interaktif & Umpan Balik</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Jenis Aktivitas</label>
                        <select name="tipe" class="form-select">
                            <option value="studi_kasus">Studi Kasus Bercabang (Branching Scenario)</option>
                            <option value="kuis">Kuis Pemahaman</option>
                            <option value="mencocokkan">Mencocokkan Situasi & Respon</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Urutan</label>
                        <input type="number" name="urutan" class="form-control" value="{{ $selectedModule->activities->count() + 1 }}" min="1" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Skenario Kasus / Pertanyaan</label>
                    <textarea name="pertanyaan_atau_skenario" class="form-control" rows="3" maxlength="1000" required></textarea>
                    <div class="char-counter text-end mt-1" data-for="pertanyaan_atau_skenario"></div>
                </div>

                <h4 class="h6 fw-bold mt-4 mb-2">Pilihan Jawaban & Penjelasan Alasan Umpan Balik (Minimal 2 Pilihan)</h4>
                @for($i = 0; $i < 3; $i++)
                    <div class="p-3 bg-light rounded border mb-3">
                        <div class="fw-semibold small mb-2">Pilihan {{ $i + 1 }} {{ $i === 2 ? '(Opsional)' : '(Wajib)' }}</div>
                        <div class="mb-2">
                            <label class="form-label small text-muted mb-1">Teks Pilihan Langkah / Jawaban (Maks. 250 karakter)</label>
                            <textarea name="options[{{ $i }}][teks_pilihan]" class="form-control form-control-sm" rows="2" maxlength="250" placeholder="Tuliskan pilihan tindakan atau jawaban..." {{ $i < 2 ? 'required' : '' }}></textarea>
                            <div class="char-counter text-end mt-1" data-for="options[{{ $i }}][teks_pilihan]"></div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small text-muted mb-1">Label Kategori Langkah (Opsional, Maks. 100 karakter)</label>
                            <input type="text" name="options[{{ $i }}][jenis_langkah]" class="form-control form-control-sm" maxlength="100" placeholder="Contoh: Pengelolaan prioritas & emosi">
                            <div class="char-counter text-end mt-1" data-for="options[{{ $i }}][jenis_langkah]"></div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small text-muted mb-1">Penjelasan Alasan Umpan Balik (Maks. 500 karakter)</label>
                            <textarea name="options[{{ $i }}][umpan_balik]" class="form-control form-control-sm" rows="2" maxlength="500" placeholder="Jelaskan alasan di balik pilihan ini (bukan sekadar benar/salah)..." {{ $i < 2 ? 'required' : '' }}></textarea>
                            <div class="char-counter text-end mt-1" data-for="options[{{ $i }}][umpan_balik]"></div>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="options[{{ $i }}][is_expected]" value="1" id="optExpected{{ $i }}">
                            <label class="form-check-label small" for="optExpected{{ $i }}">Langkah yang disarankan / tepat</label>
                        </div>
                    </div>
                @endfor
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary fw-semibold">Simpan Aktivitas</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Setiap Bagian Materi Bertahap --}}
@foreach($selectedModule->sections as $sec)
    <div class="modal fade" id="modalEditSection{{ $sec->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form action="{{ route('konselor.section.update', $sec) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h3 class="modal-title h5 fw-bold">Edit Bagian Materi #{{ $sec->urutan }}</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Urutan</label>
                            <input type="number" name="urutan" class="form-control" value="{{ $sec->urutan }}" min="1" required>
                        </div>
                        <div class="col-md-9">
                            <label class="form-label fw-semibold">Judul Bagian</label>
                            <input type="text" name="judul_bagian" class="form-control" value="{{ $sec->judul_bagian }}" maxlength="200" required>
                            <div class="char-counter text-end mt-1" data-for="judul_bagian"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Teks Materi Ringkas</label>
                        <textarea name="konten_teks" class="form-control" rows="4" maxlength="2000" required>{{ $sec->konten_teks }}</textarea>
                        <div class="char-counter text-end mt-1" data-for="konten_teks"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Contoh Nyata / Ilustrasi Situasi (Opsional)</label>
                        <textarea name="contoh_kasus" class="form-control" rows="2" maxlength="1000">{{ $sec->contoh_kasus }}</textarea>
                        <div class="char-counter text-end mt-1" data-for="contoh_kasus"></div>
                    </div>

                    @if($sec->gambar_path)
                        <div class="p-2 bg-light rounded border mb-3 d-flex align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ asset('storage/' . $sec->gambar_path) }}" alt="{{ $sec->gambar_alt }}" class="rounded" style="height: 48px; width: 48px; object-fit: cover;">
                                <span class="small text-muted">Gambar saat ini terpasang</span>
                            </div>
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="hapus_gambar" value="1" id="hapusGambar{{ $sec->id }}">
                                <label class="form-check-label small text-danger" for="hapusGambar{{ $sec->id }}">Hapus gambar</label>
                            </div>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ $sec->gambar_path ? 'Ganti Gambar (Opsional)' : 'Gambar/Diagram Pendukung (Opsional)' }}</label>
                            <input type="file" name="gambar" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Teks Alternatif Gambar (Wajib jika ada gambar)</label>
                            <input type="text" name="gambar_alt" class="form-control" value="{{ $sec->gambar_alt }}" maxlength="255" placeholder="Deskripsi singkat gambar">
                            <div class="char-counter text-end mt-1" data-for="gambar_alt"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Perubahan Bagian</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

{{-- Modal Edit Setiap Aktivitas Interaktif --}}
@foreach($selectedModule->activities as $act)
    <div class="modal fade" id="modalEditActivity{{ $act->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <form action="{{ route('konselor.activity.update', $act) }}" method="POST" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h3 class="modal-title h5 fw-bold">Edit Aktivitas Interaktif #{{ $act->urutan }}</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Jenis Aktivitas</label>
                            <select name="tipe" class="form-select">
                                <option value="studi_kasus" {{ $act->tipe === 'studi_kasus' ? 'selected' : '' }}>Studi Kasus Bercabang (Branching Scenario)</option>
                                <option value="kuis" {{ $act->tipe === 'kuis' ? 'selected' : '' }}>Kuis Pemahaman</option>
                                <option value="mencocokkan" {{ $act->tipe === 'mencocokkan' ? 'selected' : '' }}>Mencocokkan Situasi & Respon</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Urutan</label>
                            <input type="number" name="urutan" class="form-control" value="{{ $act->urutan }}" min="1" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Skenario Kasus / Pertanyaan</label>
                        <textarea name="pertanyaan_atau_skenario" class="form-control" rows="3" maxlength="1000" required>{{ $act->pertanyaan_atau_skenario }}</textarea>
                        <div class="char-counter text-end mt-1" data-for="pertanyaan_atau_skenario"></div>
                    </div>

                    <h4 class="h6 fw-bold mt-4 mb-2">Pilihan Jawaban & Penjelasan Alasan Umpan Balik (Minimal 2 Pilihan)</h4>
                    @php
                        $existingOptions = $act->options->values();
                    @endphp
                    @for($i = 0; $i < 3; $i++)
                        @php
                            $optItem = $existingOptions->get($i);
                        @endphp
                        <div class="p-3 bg-light rounded border mb-3">
                            <div class="fw-semibold small mb-2">Pilihan {{ $i + 1 }} {{ $i === 2 ? '(Opsional)' : '(Wajib)' }}</div>
                            @if($optItem)
                                <input type="hidden" name="options[{{ $i }}][id]" value="{{ $optItem->id }}">
                            @endif
                            <div class="mb-2">
                                <label class="form-label small text-muted mb-1">Teks Pilihan Langkah / Jawaban (Maks. 250 karakter)</label>
                                <textarea name="options[{{ $i }}][teks_pilihan]" class="form-control form-control-sm" rows="2" maxlength="250" placeholder="Tuliskan pilihan tindakan atau jawaban..." {{ $i < 2 ? 'required' : '' }}>{{ $optItem->teks_pilihan ?? '' }}</textarea>
                                <div class="char-counter text-end mt-1" data-for="options[{{ $i }}][teks_pilihan]"></div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small text-muted mb-1">Label Kategori Langkah (Opsional, Maks. 100 karakter)</label>
                                <input type="text" name="options[{{ $i }}][jenis_langkah]" class="form-control form-control-sm" value="{{ $optItem->jenis_langkah ?? '' }}" maxlength="100" placeholder="Contoh: Pengelolaan prioritas & emosi">
                                <div class="char-counter text-end mt-1" data-for="options[{{ $i }}][jenis_langkah]"></div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small text-muted mb-1">Penjelasan Alasan Umpan Balik (Maks. 500 karakter)</label>
                                <textarea name="options[{{ $i }}][umpan_balik]" class="form-control form-control-sm" rows="2" maxlength="500" placeholder="Jelaskan alasan di balik pilihan ini (bukan sekadar benar/salah)..." {{ $i < 2 ? 'required' : '' }}>{{ $optItem->umpan_balik ?? '' }}</textarea>
                                <div class="char-counter text-end mt-1" data-for="options[{{ $i }}][umpan_balik]"></div>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="options[{{ $i }}][is_expected]" value="1" id="editOptExpected{{ $act->id }}_{{ $i }}" {{ ($optItem && $optItem->is_expected) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="editOptExpected{{ $act->id }}_{{ $i }}">Langkah yang disarankan / tepat</label>
                            </div>
                        </div>
                    @endfor
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Perubahan Aktivitas</button>
                </div>
            </form>
        </div>
    </div>
@endforeach
@endif
@endsection