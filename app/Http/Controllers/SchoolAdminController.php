<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SchoolAdminController extends Controller
{
    public function index()
    {
        $schoolId = auth()->user()->school_id;
        abort_unless($schoolId, 403, 'Akun Admin Sekolah belum terhubung dengan sekolah.');

        $counselors = User::where('school_id', $schoolId)
            ->where('role', 'konselor')
            ->latest()
            ->get();

        return view('admin-sekolah.index', compact('counselors'));
    }

    public function storeCounselor(Request $request)
    {
        $schoolId = auth()->user()->school_id;
        abort_unless($schoolId, 403, 'Akun Admin Sekolah belum terhubung dengan sekolah.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'school_id' => $schoolId,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'konselor',
        ]);

        return back()->with('success', 'Akun Guru BK berhasil ditambahkan.');
    }

    public function updateCounselor(Request $request, User $counselor)
    {
        $schoolId = auth()->user()->school_id;
        abort_if(
            !$schoolId || $counselor->school_id !== $schoolId || $counselor->role !== 'konselor',
            403,
            'Anda hanya dapat mengelola konselor di sekolah Anda sendiri.'
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $counselor->id],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $counselor->update($updateData);

        return back()->with('success', 'Data akun Guru BK berhasil diperbarui.');
    }

    public function destroyCounselor(User $counselor)
    {
        $schoolId = auth()->user()->school_id;
        abort_if(
            !$schoolId || $counselor->school_id !== $schoolId || $counselor->role !== 'konselor',
            403,
            'Anda hanya dapat mengelola konselor di sekolah Anda sendiri.'
        );

        $counselor->delete();

        return back()->with('success', 'Akun Guru BK berhasil dihapus.');
    }
}