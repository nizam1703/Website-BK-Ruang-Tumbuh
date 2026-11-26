<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
    public function index()
    {
        $schools = School::withCount(['konselor', 'classRooms'])
            ->latest()
            ->get();

        $schoolAdmins = User::with('school')
            ->where('role', 'admin_sekolah')
            ->latest()
            ->get();

        return view('super-admin.index', compact('schools', 'schoolAdmins'));
    }

    public function storeSchool(Request $request)
    {
        $validated = $request->validate([
            'nama_sekolah' => ['required', 'string', 'max:150'],
            'kode_sekolah' => ['required', 'string', 'max:20', 'unique:schools,kode_sekolah'],
            'npsn' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ]);

        School::create([
            'nama_sekolah' => $validated['nama_sekolah'],
            'kode_sekolah' => strtoupper(trim($validated['kode_sekolah'])),
            'npsn' => $validated['npsn'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', 'Sekolah baru berhasil ditambahkan.');
    }

    public function updateSchool(Request $request, School $school)
    {
        $validated = $request->validate([
            'nama_sekolah' => ['required', 'string', 'max:150'],
            'kode_sekolah' => ['required', 'string', 'max:20', 'unique:schools,kode_sekolah,' . $school->id],
            'npsn' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'is_active' => ['required', 'boolean'],
        ]);

        $school->update([
            'nama_sekolah' => $validated['nama_sekolah'],
            'kode_sekolah' => strtoupper(trim($validated['kode_sekolah'])),
            'npsn' => $validated['npsn'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'is_active' => (bool) $validated['is_active'],
        ]);

        return back()->with('success', 'Data sekolah berhasil diperbarui.');
    }

    public function storeSchoolAdmin(Request $request)
    {
        $validated = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'school_id' => (int) $validated['school_id'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'admin_sekolah',
            'is_active' => true,
        ]);

        return back()->with('success', 'Akun Admin Sekolah berhasil dibuat.');
    }

    public function updateSchoolAdmin(Request $request, User $adminSekolah)
    {
        abort_if(
            $adminSekolah->role !== 'admin_sekolah',
            404,
            'Akun Admin Sekolah tidak ditemukan.'
        );

        $validated = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $adminSekolah->id],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $updateData = [
            'school_id' => (int) $validated['school_id'],
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = $validated['password'];
        }

        $adminSekolah->update($updateData);

        return back()->with('success', 'Data akun Admin Sekolah berhasil diperbarui.');
    }
}