@extends('layouts.app')

@section('title', 'Admin Sekolah — Kelola Guru BK')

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

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Kelola Guru BK (Konselor)</h1>
        <p class="text-muted mb-0">
            Sekolah: <strong>{{ auth()->user()->school->nama_sekolah ?? 'Sekolah Terdaftar' }}</strong>
        </p>
    </div>

    <button type="button"
            class="btn btn-primary fw-semibold text-nowrap align-self-start align-self-sm-center"
            data-bs-toggle="modal"
            data-bs-target="#modalTambahKonselor"
            onclick="openRuangTumbuhModal('modalTambahKonselor')">
        <i class="bi bi-person-plus me-1"></i>Tambah Guru BK
    </button>
</div>

<div class="card card-accessible shadow-sm">
    <div class="card-header bg-white fw-bold">
        <i class="bi bi-person-lines-fill me-1"></i>Daftar Guru BK di Sekolah Ini ({{ $counselors->count() }})
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama Guru BK</th>
                        <th>Email</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($counselors as $konselor)
                        <tr>
                            <td class="fw-semibold">{{ $konselor->name }}</td>
                            <td>{{ $konselor->email }}</td>
                            <td class="text-end text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditKonselor{{ $konselor->id }}"
                                        onclick="openRuangTumbuhModal('modalEditKonselor{{ $konselor->id }}')">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </button>

                                <form action="{{ route('admin-sekolah.konselor.destroy', $konselor) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Hapus akun Guru BK {{ $konselor->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">Belum ada akun Guru BK di sekolah ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah Akun Guru BK --}}
<div class="modal fade" id="modalTambahKonselor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin-sekolah.konselor.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold">Tambah Akun Guru BK</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup" onclick="closeRuangTumbuhModal('modalTambahKonselor')"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="konselor_name" class="form-label fw-semibold">Nama Lengkap Guru BK</label>
                    <input type="text"
                           id="konselor_name"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Ratna"
                           required>
                </div>

                <div class="mb-3">
                    <label for="konselor_email" class="form-label fw-semibold">Email Login</label>
                    <input type="email"
                           id="konselor_email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="ratna.bk@ruangtumbuh.test"
                           required>
                </div>

                <div class="mb-0">
                    <label for="konselor_password" class="form-label fw-semibold">Kata Sandi</label>
                    <input type="password"
                           id="konselor_password"
                           name="password"
                           class="form-control"
                           minlength="8"
                           placeholder="Minimal 8 karakter"
                           required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" onclick="closeRuangTumbuhModal('modalTambahKonselor')">Batal</button>
                <button type="submit" class="btn btn-primary fw-semibold">
                    <i class="bi bi-check-circle me-1"></i>Simpan Akun Konselor
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Akun Guru BK --}}
@foreach($counselors as $konselor)
    <div class="modal fade" id="modalEditKonselor{{ $konselor->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin-sekolah.konselor.update', $konselor) }}" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold">Edit Akun Guru BK</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup" onclick="closeRuangTumbuhModal('modalEditKonselor{{ $konselor->id }}')"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name_{{ $konselor->id }}" class="form-label fw-semibold">Nama Lengkap Guru BK</label>
                        <input type="text"
                               id="edit_name_{{ $konselor->id }}"
                               name="name"
                               class="form-control"
                               value="{{ $konselor->name }}"
                               maxlength="120"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_email_{{ $konselor->id }}" class="form-label fw-semibold">Email Login</label>
                        <input type="email"
                               id="edit_email_{{ $konselor->id }}"
                               name="email"
                               class="form-control"
                               value="{{ $konselor->email }}"
                               maxlength="150"
                               required>
                    </div>

                    <div class="mb-0">
                        <label for="edit_password_{{ $konselor->id }}" class="form-label fw-semibold">Kata Sandi Baru (Opsional)</label>
                        <input type="password"
                               id="edit_password_{{ $konselor->id }}"
                               name="password"
                               class="form-control"
                               minlength="8"
                               placeholder="Kosongkan jika tidak ingin mengganti sandi">
                        <small class="text-muted">Minimal 8 karakter jika diisi.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" onclick="closeRuangTumbuhModal('modalEditKonselor{{ $konselor->id }}')">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

<script>
    function openRuangTumbuhModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(el).show();
            return;
        }
        el.style.display = 'block';
        el.style.backgroundColor = 'rgba(0, 0, 0, 0.55)';
        el.classList.add('show');
        el.removeAttribute('aria-hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeRuangTumbuhModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (window.bootstrap && window.bootstrap.Modal) {
            const inst = window.bootstrap.Modal.getInstance(el);
            if (inst) {
                inst.hide();
                return;
            }
        }
        el.style.display = 'none';
        el.style.backgroundColor = '';
        el.classList.remove('show');
        el.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    @if($errors->any())
    document.addEventListener('DOMContentLoaded', function () {
        openRuangTumbuhModal('modalTambahKonselor');
    });
    @endif
</script>
@endsection