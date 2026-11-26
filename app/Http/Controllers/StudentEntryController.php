<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\StudentSession;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StudentEntryController extends Controller
{
    // Halaman Utama: Input Kode Kelas, PIN 6 Digit, & Nama Panggilan
    public function index()
    {
        if (session('student_session_token')) {
            return redirect()->route('konseli.beranda');
        }

        return view('landing');
    }

    // Validasi Kode Kelas & PIN 6 Digit (Belum menyimpan ke database)
    public function checkCode(Request $request)
    {
        $validated = $request->validate([
            'kode_kelas' => 'required|string|max:12',
            'pin_akses' => 'required|digits:6',
            'nama_panggilan' => 'required|string|max:50',
        ], [
            'kode_kelas.required' => 'Kode kelas wajib diisi.',
            'pin_akses.required' => 'PIN 6 digit dari Guru BK wajib diisi.',
            'pin_akses.digits' => 'PIN akses harus terdiri dari tepat 6 digit angka.',
            'nama_panggilan.required' => 'Nama panggilan wajib diisi.',
        ]);

        $kode = strtoupper(trim($validated['kode_kelas']));
        $classRoom = ClassRoom::with('school')
            ->where('kode_kelas', $kode)
            ->where('is_active', true)
            ->first();

        $schoolInactive = $classRoom?->school && !$classRoom->school->is_active;

        if (
            !$classRoom ||
            $schoolInactive ||
            !hash_equals((string) $classRoom->pin_akses, (string) $validated['pin_akses'])
        ) {
            return back()
                ->withInput($request->only('kode_kelas', 'nama_panggilan'))
                ->withErrors([
                    'kode_kelas' => 'Kode kelas, PIN 6 digit, atau status kelas tidak valid. Periksa kembali informasi dari Guru BK.',
                ]);
        }

        // Simpan sementara di session browser sebelum persetujuan (informed consent)
        session([
            'pending_class_room_id' => $classRoom->id,
            'pending_nama_panggilan' => trim($validated['nama_panggilan']),
            'pending_pin_verified' => true,
        ]);

        return redirect()->route('konseli.consent');
    }

    // Layar Persetujuan (Informed Consent) & Kebijakan Privasi
    public function showConsent()
    {
        if (
            !session('pending_class_room_id') ||
            !session('pending_nama_panggilan') ||
            !session('pending_pin_verified')
        ) {
            return redirect()->route('home');
        }

        $classRoom = ClassRoom::with('module')->findOrFail(session('pending_class_room_id'));

        return view('konseli.consent', [
            'classRoom' => $classRoom,
            'namaPanggilan' => session('pending_nama_panggilan'),
        ]);
    }

    // Proses Persetujuan: Setuju (simpan/lanjutkan sesi) atau Tolak (keluar tanpa menyimpan data)
    public function processConsent(Request $request)
    {
        $action = $request->input('decision');

        if ($action !== 'accept') {
            // Penolakan tidak menyimpan data apa pun
            session()->forget(['pending_class_room_id', 'pending_nama_panggilan', 'pending_pin_verified']);
            return redirect()->route('home')->with('info', 'Anda memilih tidak melanjutkan. Tidak ada data yang disimpan.');
        }

        $classRoomId = session('pending_class_room_id');
        $namaPanggilan = trim((string) session('pending_nama_panggilan'));

        if (!$classRoomId || $namaPanggilan === '' || !session('pending_pin_verified')) {
            return redirect()->route('home');
        }

        $token = Str::random(64);

        // Cek apakah nama panggilan yang sama sudah ada pada kelas ini
        $existingSession = StudentSession::where('class_room_id', $classRoomId)
            ->whereRaw('LOWER(nama_panggilan) = ?', [mb_strtolower($namaPanggilan)])
            ->first();

        if ($existingSession) {
            // Gunakan sesi yang sudah ada agar jumlah siswa tidak ganda & progres tetap tersimpan
            $existingSession->update([
                'nama_panggilan' => $namaPanggilan,
                'session_token' => $token,
                'consent_given_at' => now(),
            ]);
        } else {
            StudentSession::create([
                'class_room_id' => $classRoomId,
                'session_token' => $token,
                'nama_panggilan' => $namaPanggilan,
                'consent_given_at' => now(),
            ]);
        }

        session()->forget(['pending_class_room_id', 'pending_nama_panggilan', 'pending_pin_verified']);
        session(['student_session_token' => $token]);

        return redirect()->route('konseli.beranda');
    }

    // Tombol Keluar Sesi Konseli
    public function exitSession()
    {
        session()->forget([
            'student_session_token',
            'pending_class_room_id',
            'pending_nama_panggilan',
            'pending_pin_verified',
        ]);

        return redirect()->route('home')->with('info', 'Anda telah keluar dari sesi kelas.');
    }
}