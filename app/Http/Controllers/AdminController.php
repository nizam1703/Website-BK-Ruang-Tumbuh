<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $konselors = User::where('role', 'konselor')
            ->withCount('classRooms')
            ->latest()
            ->get();

        try {
            DB::connection()->getPdo();
            $dbStatus = 'Terhubung (' . DB::connection()->getDatabaseName() . ')';
            $dbHealthy = true;
        } catch (\Exception $e) {
            $dbStatus = 'Gangguan Koneksi Database';
            $dbHealthy = false;
        }

        $systemStats = [
            'db_status' => $dbStatus,
            'db_healthy' => $dbHealthy,
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'total_konselor_aktif' => User::where('role', 'konselor')->where('is_active', true)->count(),
            'total_kelas_aktif' => ClassRoom::where('is_active', true)->count(),
        ];

        return view('admin.dashboard', compact('konselors', 'systemStats'));
    }

    public function storeKonselor(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ], [
            'name.required' => 'Nama Guru BK wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'konselor',
            'is_active' => true,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Akun Guru BK baru berhasil ditambahkan dan diaktifkan.');
    }

    public function updateKonselor(Request $request, User $user)
    {
        abort_if($user->role !== 'konselor', 403);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
        ], [
            'name.required' => 'Nama Guru BK wajib diisi.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Data akun Guru BK "' . $user->name . '" berhasil diperbarui.');
    }

    public function toggleStatus(User $user)
    {
        abort_if($user->role !== 'konselor', 403);

        $user->is_active = !$user->is_active;
        $user->save();

        $statusText = $user->is_active ? 'diaktifkan kembali' : 'dicabut sementara';

        return redirect()->route('admin.dashboard')
            ->with('success', "Izin akses akun Guru BK \"{$user->name}\" telah {$statusText}.");
    }

    public function destroyKonselor(User $user)
    {
        abort_if($user->role !== 'konselor', 403);

        $nama = $user->name;
        $user->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', "Akun Guru BK \"{$nama}\" telah dihapus dari sistem.");
    }

    public function clearSystemCache()
    {
        Artisan::call('view:clear');
        Artisan::call('cache:clear');

        return redirect()->route('admin.dashboard')
            ->with('success', 'Cache tampilan dan aplikasi berhasil dibersihkan.');
    }
}