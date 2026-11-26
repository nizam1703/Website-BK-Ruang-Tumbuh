<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityOption;
use App\Models\ActivityResponse;
use App\Models\ClassPoll;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Models\ReflectionJournal;
use App\Models\SectionLog;
use Illuminate\Http\Request;

class KonseliController extends Controller
{
    // 1. LAYAR UTAMA 1: Beranda (Tujuan, Peta Belajar, & Materi Bertahap Self-Paced)
    public function beranda(Request $request)
    {
        $student = $request->attributes->get('student_session');
        $currentStudent = $student;
        $classRoom = $student->classRoom;
        $module = $classRoom->module ? $classRoom->module->load('sections') : null;

        $activeSection = null;
        $sectionLogs = collect();

        if ($module && $module->sections->isNotEmpty()) {
            $requestedSectionId = $request->query('bagian');
            $activeSection = $requestedSectionId
                ? $module->sections->firstWhere('id', (int) $requestedSectionId)
                : $module->sections->first();

            if (!$activeSection) {
                $activeSection = $module->sections->first();
            }

            // Catat hitungan baca/ulang untuk ringkasan agregat anonim Guru BK
            $log = SectionLog::firstOrCreate(
                [
                    'student_session_id' => $student->id,
                    'module_section_id' => $activeSection->id,
                ],
                ['view_count' => 0]
            );
            $log->increment('view_count');

            $sectionLogs = SectionLog::where('student_session_id', $student->id)
                ->pluck('view_count', 'module_section_id');
        }

        return view('konseli.beranda', compact(
            'student',
            'currentStudent',
            'classRoom',
            'module',
            'activeSection',
            'sectionLogs'
        ));
    }

    // Halaman Versi Cetak (Alternatif Akses Luring / Koneksi Terbatas)
    public function versiCetak(Request $request)
    {
        $student = $request->attributes->get('student_session');
        $currentStudent = $student;
        $classRoom = $student->classRoom;
        $module = $classRoom->module
            ? $classRoom->module->load(['sections', 'activities.options'])
            : null;

        return view('konseli.versi_cetak', compact('student', 'currentStudent', 'classRoom', 'module'));
    }

    // 2. LAYAR UTAMA 2: Aktivitas Interaktif & Polling Kelas Anonim
    public function aktivitas(Request $request)
    {
        $student = $request->attributes->get('student_session');
        $currentStudent = $student;
        $classRoom = $student->classRoom;
        $module = $classRoom->module
            ? $classRoom->module->load('activities.options')
            : null;

        $myResponses = ActivityResponse::with('option')
            ->where('student_session_id', $student->id)
            ->get()
            ->keyBy('activity_id');

        $myPoll = ClassPoll::where('class_room_id', $classRoom->id)
            ->where('student_session_id', $student->id)
            ->first();

        $allPolls = ClassPoll::where('class_room_id', $classRoom->id)->latest()->get();
        $totalPoll = $allPolls->count();

        $pollOptions = [
            'Sangat relevan dan sering saya alami',
            'Cukup relevan dengan kondisi saya saat ini',
            'Saya masih bingung dan butuh panduan lebih lanjut',
            'Saya sudah memiliki rencana langkah yang jelas',
        ];

        $pollSummary = collect($pollOptions)->map(function ($label) use ($allPolls, $totalPoll) {
            $count = $allPolls->where('pilihan_polling', $label)->count();
            return [
                'label' => $label,
                'jumlah' => $count,
                'persen' => $totalPoll > 0 ? round(($count / $totalPoll) * 100) : 0,
            ];
        });

        $anonymousOpinions = $allPolls->pluck('pendapat_teks')->filter()->values();

        return view('konseli.aktivitas', compact(
            'student',
            'currentStudent',
            'classRoom',
            'module',
            'myResponses',
            'myPoll',
            'totalPoll',
            'pollSummary',
            'anonymousOpinions'
        ));
    }

    // Simpan Pilihan Aktivitas Interaktif & Tampilkan Umpan Balik Langsung
    public function submitActivity(Request $request, Activity $activity)
    {
        $student = $request->attributes->get('student_session');

        $validated = $request->validate([
            'activity_option_id' => 'required|exists:activity_options,id',
            'merasa_sulit' => 'nullable|boolean',
        ], [
            'activity_option_id.required' => 'Silakan pilih salah satu langkah atau jawaban terlebih dahulu.',
        ]);

        $option = ActivityOption::where('id', $validated['activity_option_id'])
            ->where('activity_id', $activity->id)
            ->firstOrFail();

        ActivityResponse::updateOrCreate(
            [
                'student_session_id' => $student->id,
                'activity_id' => $activity->id,
            ],
            [
                'activity_option_id' => $option->id,
                'merasa_sulit' => $request->boolean('merasa_sulit'),
            ]
        );

        return redirect()
            ->to(route('konseli.aktivitas') . '#aktivitas-' . $activity->id)
            ->with('success', 'Pilihanmu tercatat! Silakan baca penjelasan umpan balik di bawah pilihanmu.');
    }

    // Simpan Polling & Pendapat Anonim Kelas
    public function submitPoll(Request $request)
    {
        $student = $request->attributes->get('student_session');
        $classRoom = $student->classRoom;

        $validated = $request->validate([
            'pilihan_polling' => 'required|string|max:150',
            'pendapat_teks' => 'nullable|string|max:400',
        ], [
            'pilihan_polling.required' => 'Silakan pilih salah satu respons polling terlebih dahulu.',
        ]);

        ClassPoll::updateOrCreate(
            [
                'class_room_id' => $classRoom->id,
                'student_session_id' => $student->id,
            ],
            [
                'pilihan_polling' => $validated['pilihan_polling'],
                'pendapat_teks' => !empty(trim($validated['pendapat_teks'] ?? ''))
                    ? trim($validated['pendapat_teks'])
                    : null,
            ]
        );

        return redirect()
            ->to(route('konseli.aktivitas') . '#polling-kelas')
            ->with('success', 'Pendapatmu telah dikirim secara anonim ke ringkasan kelas.');
    }

    // 3A. LAYAR JURNAL REFLEKSI PRIBADI & HAPUS DATA SENDIRI
    public function jurnal(Request $request)
    {
        $student = $request->attributes->get('student_session');
        $currentStudent = $student;
        $classRoom = $student->classRoom;

        $journal = ReflectionJournal::where('student_session_id', $student->id)->first();

        return view('konseli.jurnal', compact(
            'student',
            'currentStudent',
            'classRoom',
            'journal'
        ));
    }

    // Alias kompatibilitas jika ada akses ke /refleksi-konsultasi
    public function refleksi(Request $request)
    {
        return redirect()->route('konseli.jurnal');
    }

    // Simpan / Perbarui Jurnal Refleksi Pribadi (3 Pertanyaan Terbimbing)
    public function saveJournal(Request $request)
    {
        $student = $request->attributes->get('student_session');

        $validated = $request->validate([
            'sudah_dipahami' => 'required|string|max:1000',
            'masih_sulit' => 'required|string|max:1000',
            'langkah_berikutnya' => 'required|string|max:1000',
        ], [
            'sudah_dipahami.required' => 'Pertanyaan 1 (apa yang sudah dipahami) wajib diisi.',
            'masih_sulit.required' => 'Pertanyaan 2 (apa yang masih sulit) wajib diisi.',
            'langkah_berikutnya.required' => 'Pertanyaan 3 (apa yang akan dilakukan berikutnya) wajib diisi.',
        ]);

        $existing = ReflectionJournal::where('student_session_id', $student->id)->first();

        ReflectionJournal::updateOrCreate(
            ['student_session_id' => $student->id],
            [
                'sudah_dipahami' => trim($validated['sudah_dipahami']),
                'masih_sulit' => trim($validated['masih_sulit']),
                'langkah_berikutnya' => trim($validated['langkah_berikutnya']),
                'is_shared_to_counselor' => $existing ? $existing->is_shared_to_counselor : false,
            ]
        );

        return redirect()
            ->route('konseli.jurnal')
            ->with('success', 'Jurnal refleksi pribadimu berhasil disimpan.');
    }

    // 3B. LAYAR RUANG KONSULTASI SUKARELA
    public function konsultasi(Request $request)
    {
        $student = $request->attributes->get('student_session');
        $currentStudent = $student;
        $classRoom = $student->classRoom;

        $journal = ReflectionJournal::where('student_session_id', $student->id)->first();

        $consultations = Consultation::with('messages')
            ->where('student_session_id', $student->id)
            ->latest()
            ->get();

        return view('konseli.konsultasi', compact(
            'student',
            'currentStudent',
            'classRoom',
            'journal',
            'consultations'
        ));
    }

    // Ajukan Permintaan Konsultasi Sukarela (Dengan Opsi Opt-In Lampirkan Jurnal)
    public function storeConsultation(Request $request)
    {
        $student = $request->attributes->get('student_session');
        $classRoom = $student->classRoom;

        $validated = $request->validate([
            'topik_singkat' => 'required|string|max:150',
            'pesan' => 'required|string|max:1500',
            'lampirkan_jurnal' => 'nullable|boolean',
        ], [
            'topik_singkat.required' => 'Topik singkat konsultasi wajib diisi.',
            'pesan.required' => 'Pesan atau keterangan permintaan jadwal wajib diisi.',
        ]);

        $journal = ReflectionJournal::where('student_session_id', $student->id)->first();
        $shareJournal = $request->boolean('lampirkan_jurnal') && $journal !== null;

        if ($journal) {
            $journal->update(['is_shared_to_counselor' => $shareJournal]);
        }

        $consultation = Consultation::create([
            'student_session_id' => $student->id,
            'class_room_id' => $classRoom->id,
            'topik_singkat' => trim($validated['topik_singkat']),
            'lampirkan_jurnal' => $shareJournal,
            'status' => 'menunggu',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'sender_role' => 'konseli',
            'pesan' => trim($validated['pesan']),
        ]);

        return redirect()
            ->to(route('konseli.konsultasi') . '#konsultasi-' . $consultation->id)
            ->with('success', 'Permintaan konsultasi sukarela berhasil dikirim kepada Guru BK.');
    }

    // Kirim Pesan Lanjutan pada Konsultasi yang Sudah Ada
    public function replyConsultation(Request $request, Consultation $consultation)
    {
        $student = $request->attributes->get('student_session');
        abort_if($consultation->student_session_id !== $student->id, 403);

        $validated = $request->validate([
            'pesan' => 'required|string|max:1000',
        ], [
            'pesan.required' => 'Pesan balasan tidak boleh kosong.',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'sender_role' => 'konseli',
            'pesan' => trim($validated['pesan']),
        ]);

        if ($consultation->status === 'selesai') {
            $consultation->update(['status' => 'menunggu']);
        }

        return redirect()
            ->to(route('konseli.konsultasi') . '#konsultasi-' . $consultation->id)
            ->with('success', 'Pesan lanjutan berhasil dikirim kepada Guru BK.');
    }

    // Hapus Seluruh Data Sendiri (Hak Kendali Data Konseli)
    public function deleteMyData(Request $request)
    {
        $student = $request->attributes->get('student_session');

        // Menghapus student_session akan menghapus seluruh log, jawaban, polling, jurnal, & konsultasi (cascade)
        $student->delete();

        session()->forget(['student_session_token', 'pending_class_room_id', 'pending_nama_panggilan']);

        return redirect()->route('home')
            ->with('success', 'Seluruh riwayat jawaban, polling, jurnal refleksi, dan data sesimu telah dihapus permanen dari sistem.');
    }
}