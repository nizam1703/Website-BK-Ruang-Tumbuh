@extends('layouts.app')

@section('title', 'Panel Super Admin — Ruang Tumbuh')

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

<div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Panel Super Admin</h1>
        <p class="text-muted mb-0">Kelola daftar sekolah mitra dan akun Admin Sekolah secara terpisah dan aman.</p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahSekolah">
            <i class="bi bi-building-add me-1"></i>Tambah Sekolah
        </button>
        <button type="button" class="btn btn-outline-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahAdminSekolah">
            <i class="bi bi-person-plus me-1"></i>Tambah Admin Sekolah
        </button>
    </div>
</div>

{{-- Daftar Sekolah --}}
<div class="card card-accessible shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">
        <i class="bi bi-buildings me-1"></i>Daftar Sekolah Terdaftar ({{ $schools->count() }})
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Sekolah</th>
                        <th>Kode</th>
                        <th>NPSN</th>
                        <th>Konselor</th>
                        <th>Kelas</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schools as $sch)
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark">{{ $sch->nama_sekolah }}</div>
                                @if($sch->alamat)
                                    <div class="small text-muted">{{ $sch->alamat }}</div>
                                @endif
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $sch->kode_sekolah }}</span></td>
                            <td>{{ $sch->npsn ?? '-' }}</td>
                            <td>{{ $sch->konselor_count ?? 0 }}</td>
                            <td>{{ $sch->class_rooms_count ?? 0 }}</td>
                            <td>
                                @if($sch->is_active)
                                    <span class="badge bg-success-subtle text-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditSekolah{{ $sch->id }}">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </button>

                                <form action="{{ route('super-admin.sekolah.update', $sch) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="nama_sekolah" value="{{ $sch->nama_sekolah }}">
                                    <input type="hidden" name="kode_sekolah" value="{{ $sch->kode_sekolah }}">
                                    <input type="hidden" name="npsn" value="{{ $sch->npsn }}">
                                    <input type="hidden" name="alamat" value="{{ $sch->alamat }}">
                                    <input type="hidden" name="is_active" value="{{ $sch->is_active ? 0 : 1 }}">
                                    <button type="submit" class="btn btn-sm {{ $sch->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                                        {{ $sch->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada sekolah yang ditambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Daftar Akun Admin Sekolah --}}
<div class="card card-accessible shadow-sm">
    <div class="card-header bg-white fw-bold">
        <i class="bi bi-people me-1"></i>Daftar Akun Admin Sekolah ({{ $schoolAdmins->count() }})
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Sekolah</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schoolAdmins as $adm)
                        <tr>
                            <td class="fw-semibold">{{ $adm->name }}</td>
                            <td>{{ $adm->email }}</td>
                            <td>{{ $adm->school->nama_sekolah ?? '-' }}</td>
                            <td class="text-end text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditAdminSekolah{{ $adm->id }}">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada akun Admin Sekolah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah Sekolah --}}
<div class="modal fade" id="modalTambahSekolah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('super-admin.sekolah.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold">Tambah Sekolah Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="nama_sekolah" class="form-label fw-semibold">Nama Sekolah</label>
                    <input type="text" id="nama_sekolah" name="nama_sekolah" class="form-control" value="{{ old('nama_sekolah') }}" placeholder="Contoh: SMAN 1 Tanjung Karang" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="kode_sekolah" class="form-label fw-semibold">Kode Sekolah Unik</label>
                        <input type="text" id="kode_sekolah" name="kode_sekolah" class="form-control text-uppercase" value="{{ old('kode_sekolah') }}" maxlength="20" placeholder="Contoh: SMAN1TJK" required>
                    </div>
                    <div class="col-md-6">
                        <label for="npsn" class="form-label fw-semibold">NPSN (Opsional)</label>
                        <input type="text" id="npsn" name="npsn" class="form-control" value="{{ old('npsn') }}" maxlength="20" placeholder="8 digit NPSN">
                    </div>
                </div>
                <div class="mb-0">
                    <label for="alamat" class="form-label fw-semibold">Alamat (Opsional)</label>
                    <textarea id="alamat" name="alamat" class="form-control" rows="2" maxlength="500" placeholder="Alamat sekolah">{{ old('alamat') }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i>Simpan Sekolah
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Tambah Admin Sekolah --}}
<div class="modal fade" id="modalTambahAdminSekolah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('super-admin.admin-sekolah.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold">Buat Akun Admin Sekolah</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="school_id" class="form-label fw-semibold">Pilih Sekolah</label>
                    <select id="school_id" name="school_id" class="form-select" required>
                        <option value="">-- Pilih Sekolah --</option>
                        @foreach($schools as $sch)
                            <option value="{{ $sch->id }}" {{ (string) old('school_id') === (string) $sch->id ? 'selected' : '' }}>
                                {{ $sch->nama_sekolah }} ({{ $sch->kode_sekolah }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="admin_name" class="form-label fw-semibold">Nama Admin Sekolah</label>
                    <input type="text" id="admin_name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Nama operator / koordinator" required>
                </div>
                <div class="mb-3">
                    <label for="admin_email" class="form-label fw-semibold">Email Login</label>
                    <input type="email" id="admin_email" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@sekolah.sch.id" required>
                </div>
                <div class="mb-0">
                    <label for="admin_password" class="form-label fw-semibold">Kata Sandi Awal</label>
                    <input type="password" id="admin_password" name="password" class="form-control" minlength="8" placeholder="Minimal 8 karakter" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary fw-semibold">
                    <i class="bi bi-person-plus me-1"></i>Daftarkan Admin Sekolah
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Sekolah --}}
@foreach($schools as $sch)
    <div class="modal fade" id="modalEditSekolah{{ $sch->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('super-admin.sekolah.update', $sch) }}" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold">Edit Data Sekolah</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_nama_sekolah_{{ $sch->id }}" class="form-label fw-semibold">Nama Sekolah</label>
                        <input type="text" id="edit_nama_sekolah_{{ $sch->id }}" name="nama_sekolah" class="form-control" value="{{ $sch->nama_sekolah }}" maxlength="150" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="edit_kode_sekolah_{{ $sch->id }}" class="form-label fw-semibold">Kode Sekolah Unik</label>
                            <input type="text" id="edit_kode_sekolah_{{ $sch->id }}" name="kode_sekolah" class="form-control text-uppercase" value="{{ $sch->kode_sekolah }}" maxlength="20" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_npsn_{{ $sch->id }}" class="form-label fw-semibold">NPSN (Opsional)</label>
                            <input type="text" id="edit_npsn_{{ $sch->id }}" name="npsn" class="form-control" value="{{ $sch->npsn }}" maxlength="20">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_alamat_{{ $sch->id }}" class="form-label fw-semibold">Alamat (Opsional)</label>
                        <textarea id="edit_alamat_{{ $sch->id }}" name="alamat" class="form-control" rows="2" maxlength="500">{{ $sch->alamat }}</textarea>
                    </div>
                    <div class="mb-0">
                        <label for="edit_is_active_{{ $sch->id }}" class="form-label fw-semibold">Status Sekolah</label>
                        <select id="edit_is_active_{{ $sch->id }}" name="is_active" class="form-select">
                            <option value="1" {{ $sch->is_active ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !$sch->is_active ? 'selected' : '' }}>Nonaktif</option>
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

{{-- Modal Edit Akun Admin Sekolah --}}
@foreach($schoolAdmins as $adm)
    <div class="modal fade" id="modalEditAdminSekolah{{ $adm->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('super-admin.admin-sekolah.update', $adm) }}" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold">Edit Akun Admin Sekolah</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_admin_school_{{ $adm->id }}" class="form-label fw-semibold">Pilih Sekolah</label>
                        <select id="edit_admin_school_{{ $adm->id }}" name="school_id" class="form-select" required>
                            <option value="">-- Pilih Sekolah --</option>
                            @foreach($schools as $sch)
                                <option value="{{ $sch->id }}" {{ (int) $adm->school_id === (int) $sch->id ? 'selected' : '' }}>
                                    {{ $sch->nama_sekolah }} ({{ $sch->kode_sekolah }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_admin_name_{{ $adm->id }}" class="form-label fw-semibold">Nama Admin Sekolah</label>
                        <input type="text" id="edit_admin_name_{{ $adm->id }}" name="name" class="form-control" value="{{ $adm->name }}" maxlength="120" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_admin_email_{{ $adm->id }}" class="form-label fw-semibold">Email Login</label>
                        <input type="email" id="edit_admin_email_{{ $adm->id }}" name="email" class="form-control" value="{{ $adm->email }}" maxlength="150" required>
                    </div>
                    <div class="mb-0">
                        <label for="edit_admin_password_{{ $adm->id }}" class="form-label fw-semibold">Kata Sandi Baru (Opsional)</label>
                        <input type="password" id="edit_admin_password_{{ $adm->id }}" name="password" class="form-control" minlength="8" placeholder="Kosongkan jika tidak ingin mengganti sandi">
                        <small class="text-muted">Minimal 8 karakter jika diisi.</small>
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
@endsection