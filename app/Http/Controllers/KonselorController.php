<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityOption;
use App\Models\ActivityResponse;
use App\Models\ClassPoll;
use App\Models\ClassRoom;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Models\Module;
use App\Models\ModuleSection;
use App\Models\SectionLog;
use App\Models\StudentSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KonselorController extends Controller
{
    // 1. LAYAR UTAMA 1: Dasbor Ringkasan Agregat Kelas (Anonim)
    public function dashboard(Request $request)
    {
        $classRooms = ClassRoom::with(['module.sections', 'module.activities.options'])
            ->where('konselor_id', auth()->id())
            ->latest()
            ->get();

        $selectedClass = $request->filled('kelas_id')
            ? $classRooms->firstWhere('id', (int) $request->kelas_id)
            : null;

        if (!$selectedClass) {
            $selectedClass = $classRooms->first();
        }

        $myClassIds = $classRooms->pluck('id');

        $pendingConsultationsCount = Consultation::where('status', 'menunggu')
            ->whereHas('studentSession', function ($query) use ($myClassIds) {
                $query->whereIn('class_room_id', $myClassIds);
            })
            ->count();

        $agregat = [
            'total_peserta' => 0,
            'total_poll' => 0,
            'section_stats' => collect(),
            'activity_stats' => collect(),
            'poll_distribution' => collect(),
            'pendapat_anonim' => collect(),
        ];

        if ($selectedClass) {
            $sessionIds = StudentSession::where('class_room_id', $selectedClass->id)->pluck('id');
            $agregat['total_peserta'] = $sessionIds->count();

            // 1. Statistik Bagian Materi Paling Sering Diulang (dari section_logs & view_count)
            if ($selectedClass->module) {
                $sectionLogs = $sessionIds->isNotEmpty()
                    ? SectionLog::whereIn('student_session_id', $sessionIds)
                        ->whereIn('module_section_id', $selectedClass->module->sections->pluck('id'))
                        ->get()
                        ->groupBy('module_section_id')
                    : collect();

                $agregat['section_stats'] = $selectedClass->module->sections->map(function ($sec) use ($sectionLogs) {
                    $logs = $sectionLogs->get($sec->id, collect());
                    $totalAkses = (int) $logs->sum('view_count');
                    $jumlahPengulang = $logs->filter(fn ($row) => (int) $row->view_count > 1)->count();

                    return [
                        'urutan' => $sec->urutan,
                        'judul_bagian' => $sec->judul_bagian,
                        'total_akses' => $totalAkses,
                        'jumlah_pengulang' => $jumlahPengulang,
                    ];
                });

                // 2. Statistik Topik & Aktivitas yang Masih Sulit (dari activity_responses)
                $responsesByActivity = $sessionIds->isNotEmpty()
                    ? ActivityResponse::whereIn('student_session_id', $sessionIds)
                        ->whereIn('activity_id', $selectedClass->module->activities->pluck('id'))
                        ->get()
                        ->groupBy('activity_id')
                    : collect();

                $agregat['activity_stats'] = $selectedClass->module->activities->map(function ($act) use ($responsesByActivity) {
                    $rows = $responsesByActivity->get($act->id, collect());
                    $totalRespon = $rows->count();
                    $expectedOptionIds = $act->options->where('is_expected', true)->pluck('id')->all();

                    $jumlahSulit = $rows->filter(function ($row) use ($expectedOptionIds) {
                        $markedDifficult = !empty($row->merasa_sulit);
                        $notExpectedOption = !empty($expectedOptionIds)
                            && !empty($row->activity_option_id)
                            && !in_array($row->activity_option_id, $expectedOptionIds);

                        return $markedDifficult || $notExpectedOption;
                    })->count();

                    return [
                        'tipe' => $act->tipe,
                        'pertanyaan' => $act->pertanyaan_atau_skenario,
                        'total_respon' => $totalRespon,
                        'jumlah_sulit' => $jumlahSulit,
                        'persen_sulit' => $totalRespon > 0 ? (int) round(($jumlahSulit / $totalRespon) * 100) : 0,
                    ];
                });
            }

            // 3. Sebaran Hasil Polling & Pendapat Anonim (dari class_polls)
            $polls = ClassPoll::where('class_room_id', $selectedClass->id)
                ->latest()
                ->get();

            $totalPoll = $polls->count();
            $agregat['total_poll'] = $totalPoll;

            if ($totalPoll > 0) {
                $pollOptions = [
                    'Sangat relevan dan sering saya alami',
                    'Cukup relevan dengan kondisi saya saat ini',
                    'Saya masih bingung dan butuh panduan lebih lanjut',
                    'Saya sudah memiliki rencana langkah yang jelas',
                ];

                // Sertakan label pilihan tambahan jika ada di DB yang di luar 4 opsi standar
                $extraLabels = $polls->pluck('pilihan_polling')
                    ->filter(fn ($val) => filled($val) && !in_array($val, $pollOptions, true))
                    ->unique()
                    ->values()
                    ->all();

                $allLabels = array_merge($pollOptions, $extraLabels);

                $agregat['poll_distribution'] = collect($allLabels)->map(function ($label) use ($polls, $totalPoll) {
                    $jumlah = $polls->where('pilihan_polling', $label)->count();
                    return [
                        'label' => $label,
                        'jumlah' => $jumlah,
                        'persen' => (int) round(($jumlah / $totalPoll) * 100),
                    ];
                })->values();

                $agregat['pendapat_anonim'] = $polls->pluck('pendapat_teks')
                    ->filter(fn ($val) => filled($val))
                    ->values();
            }
        }

        return view('konselor.dashboard', compact('classRooms', 'selectedClass', 'agregat', 'pendingConsultationsCount'));
    }

    // 2. LAYAR UTAMA 2: Pengelola Kelas & Konten Layanan
    public function kelola(Request $request)
    {
        $modules = Module::with(['sections', 'activities.options'])->latest()->get();

        $classRooms = ClassRoom::with('module')
            ->where('konselor_id', auth()->id())
            ->latest()
            ->get();

        $selectedModule = $request->filled('modul_id')
            ? $modules->firstWhere('id', (int) $request->modul_id)
            : null;

        if (!$selectedModule) {
            $selectedModule = $modules->first();
        }

        return view('konselor.kelola', compact('modules', 'classRooms', 'selectedModule'));
    }

    // Helper Kode Unik & PIN 6 Digit Kelas
    private function generateUniqueClassCode(): string
    {
        // Menghindari karakter yang sering tertukar seperti 0/O, 1/I/L
        $alphabet = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';

        do {
            $code = '';
            for ($i = 0; $i < 8; $i++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
        } while (ClassRoom::where('kode_kelas', $code)->exists());

        return $code;
    }

    private function generateSixDigitPin(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    public function storeClass(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:100'],
            'pin_akses' => ['nullable', 'digits:6'],
            'module_id' => ['nullable', 'exists:modules,id'],
            'pertanyaan_pemantik' => ['nullable', 'string', 'max:500'],
        ]);

        $kodeKelas = $this->generateUniqueClassCode();
        $pinAkses = !empty($validated['pin_akses'])
            ? $validated['pin_akses']
            : $this->generateSixDigitPin();

        ClassRoom::create([
            'konselor_id' => auth()->id(),
            'school_id' => auth()->user()->school_id,
            'module_id' => $validated['module_id'] ?? null,
            'nama_kelas' => $validated['nama_kelas'],
            'kode_kelas' => $kodeKelas,
            'pin_akses' => $pinAkses,
            'pertanyaan_pemantik' => $validated['pertanyaan_pemantik'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', "Ruang kelas berhasil dibuat. Kode Unik: {$kodeKelas} | PIN 6 Digit: {$pinAkses}");
    }

    public function updateClass(Request $request, ClassRoom $classRoom)
    {
        abort_if($classRoom->konselor_id !== auth()->id(), 403, 'Anda tidak memiliki akses untuk mengubah kelas ini.');

        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:100'],
            'pin_akses' => ['nullable', 'digits:6'],
            'regenerate_pin' => ['nullable', 'boolean'],
            'module_id' => ['nullable', 'exists:modules,id'],
            'pertanyaan_pemantik' => ['nullable', 'string', 'max:500'],
            'is_active' => ['required', 'boolean'],
        ]);

        if (!empty($validated['regenerate_pin'])) {
            $pinBaru = $this->generateSixDigitPin();
        } elseif (!empty($validated['pin_akses'])) {
            $pinBaru = $validated['pin_akses'];
        } elseif (!empty($classRoom->pin_akses)) {
            $pinBaru = $classRoom->pin_akses;
        } else {
            $pinBaru = $this->generateSixDigitPin();
        }

        $classRoom->update([
            'nama_kelas' => $validated['nama_kelas'],
            'pin_akses' => $pinBaru,
            'module_id' => $validated['module_id'] ?? null,
            'pertanyaan_pemantik' => $validated['pertanyaan_pemantik'] ?? null,
            'is_active' => (bool) $validated['is_active'],
        ]);

        return back()->with('success', 'Pengaturan kelas ' . $classRoom->nama_kelas . ' berhasil diperbarui.');
    }

    public function regeneratePin(ClassRoom $classRoom)
    {
        abort_if($classRoom->konselor_id !== auth()->id(), 403, 'Anda tidak memiliki akses ke kelas ini.');

        $pinBaru = $this->generateSixDigitPin();
        $classRoom->update(['pin_akses' => $pinBaru]);

        return back()->with('success', "PIN 6 digit baru untuk kelas {$classRoom->nama_kelas}: {$pinBaru}");
    }

    public function destroyClass(ClassRoom $classRoom)
    {
        abort_if($classRoom->konselor_id !== auth()->id(), 403, 'Anda tidak memiliki akses untuk menghapus kelas ini.');

        $nama = $classRoom->nama_kelas;
        $classRoom->delete();

        return back()->with('success', 'Ruang kelas ' . $nama . ' berhasil dihapus.');
    }

    // CRUD Modul Layanan
    public function storeModule(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'deskripsi_tujuan' => 'required|string',
            'peta_belajar' => 'required|string',
            'panduan_fasilitasi' => 'nullable|string',
        ]);

        $module = Module::create($validated + ['is_published' => true]);

        return redirect()->route('konselor.kelola', ['modul_id' => $module->id])
            ->with('success', 'Modul layanan baru berhasil dibuat.');
    }

    public function updateModule(Request $request, Module $module)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'deskripsi_tujuan' => 'required|string',
            'peta_belajar' => 'required|string',
            'panduan_fasilitasi' => 'nullable|string',
        ]);

        $module->update($validated);

        return redirect()->route('konselor.kelola', ['modul_id' => $module->id])
            ->with('success', 'Informasi modul dan panduan fasilitasi berhasil diperbarui.');
    }

    public function destroyModule(Module $module)
    {
        $judul = $module->judul;
        $module->delete();

        return redirect()->route('konselor.kelola')
            ->with('success', "Modul \"{$judul}\" beserta seluruh materi dan aktivitas di dalamnya berhasil dihapus.");
    }

    // Edit Bagian Materi Bertahap
    public function updateSection(Request $request, ModuleSection $section)
    {
        $validated = $request->validate([
            'urutan' => 'required|integer|min:1',
            'judul_bagian' => 'required|string|max:200',
            'konten_teks' => 'required|string|max:2000',
            'contoh_kasus' => 'nullable|string|max:1000',
            'gambar' => 'nullable|image|max:2048',
            'gambar_alt' => 'nullable|string|max:255',
            'hapus_gambar' => 'nullable|boolean',
        ]);

        $hapusGambar = $request->boolean('hapus_gambar');
        $adaGambarAkhir = $request->hasFile('gambar') || ($section->gambar_path && !$hapusGambar);

        if ($adaGambarAkhir && empty(trim($validated['gambar_alt'] ?? ''))) {
            return back()
                ->withErrors(['gambar_alt' => 'Teks alternatif gambar wajib diisi demi aksesibilitas (WCAG 2.1).'])
                ->withInput();
        }

        $gambarPath = $section->gambar_path;

        if ($hapusGambar && $gambarPath) {
            Storage::disk('public')->delete($gambarPath);
            $gambarPath = null;
        }

        if ($request->hasFile('gambar')) {
            if ($gambarPath) {
                Storage::disk('public')->delete($gambarPath);
            }
            $gambarPath = $request->file('gambar')->store('materi', 'public');
        }

        $section->update([
            'urutan' => $validated['urutan'],
            'judul_bagian' => $validated['judul_bagian'],
            'konten_teks' => $validated['konten_teks'],
            'contoh_kasus' => $validated['contoh_kasus'] ?? null,
            'gambar_path' => $gambarPath,
            'gambar_alt' => $adaGambarAkhir ? trim($validated['gambar_alt']) : null,
        ]);

        return redirect()->route('konselor.kelola', ['modul_id' => $section->module_id])
            ->with('success', 'Bagian materi bertahap berhasil diperbarui.');
    }

    // Edit Aktivitas Interaktif & Pilihan Umpan Balik
    public function updateActivity(Request $request, Activity $activity)
    {
        $filteredOptions = collect($request->input('options', []))
            ->filter(fn ($opt) => !empty(trim($opt['teks_pilihan'] ?? '')) || !empty(trim($opt['umpan_balik'] ?? '')))
            ->values()
            ->all();

        $request->merge(['options' => $filteredOptions]);

        $validated = $request->validate([
            'tipe' => 'required|in:kuis,mencocokkan,studi_kasus',
            'urutan' => 'required|integer|min:1',
            'pertanyaan_atau_skenario' => 'required|string|max:1000',
            'options' => 'required|array|min:2',
            'options.*.id' => 'nullable|integer',
            'options.*.teks_pilihan' => 'required|string|max:250',
            'options.*.jenis_langkah' => 'nullable|string|max:100',
            'options.*.umpan_balik' => 'required|string|max:500',
            'options.*.is_expected' => 'nullable|boolean',
        ], [
            'options.min' => 'Minimal harus mengisi 2 pilihan jawaban.',
            'options.*.teks_pilihan.required' => 'Teks pilihan wajib diisi.',
            'options.*.umpan_balik.required' => 'Setiap pilihan wajib memiliki penjelasan alasan umpan balik.',
        ]);

        $activity->update([
            'tipe' => $validated['tipe'],
            'urutan' => $validated['urutan'],
            'pertanyaan_atau_skenario' => $validated['pertanyaan_atau_skenario'],
        ]);

        $keptOptionIds = [];

        foreach ($validated['options'] as $opt) {
            $payload = [
                'teks_pilihan' => $opt['teks_pilihan'],
                'jenis_langkah' => $opt['jenis_langkah'] ?? null,
                'umpan_balik' => $opt['umpan_balik'],
                'is_expected' => !empty($opt['is_expected']),
            ];

            if (!empty($opt['id'])) {
                $existingOpt = ActivityOption::where('id', $opt['id'])
                    ->where('activity_id', $activity->id)
                    ->first();
                if ($existingOpt) {
                    $existingOpt->update($payload);
                    $keptOptionIds[] = $existingOpt->id;
                    continue;
                }
            }

            $newOpt = ActivityOption::create($payload + ['activity_id' => $activity->id]);
            $keptOptionIds[] = $newOpt->id;
        }

        $activity->options()->whereNotIn('id', $keptOptionIds)->delete();

        return redirect()->route('konselor.kelola', ['modul_id' => $activity->module_id])
            ->with('success', 'Aktivitas interaktif beserta pilihan umpan baliknya berhasil diperbarui.');
    }

    // CRUD Bagian Materi Bertahap
    public function storeSection(Request $request, Module $module)
    {
        $validated = $request->validate([
            'urutan' => 'required|integer|min:1',
            'judul_bagian' => 'required|string|max:200',
            'konten_teks' => 'required|string',
            'contoh_kasus' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
            'gambar_alt' => 'required_with:gambar|nullable|string|max:255',
        ], [
            'gambar_alt.required_with' => 'Teks alternatif gambar wajib diisi demi aksesibilitas (WCAG 2.1).',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('materi', 'public');
        }

        ModuleSection::create([
            'module_id' => $module->id,
            'urutan' => $validated['urutan'],
            'judul_bagian' => $validated['judul_bagian'],
            'konten_teks' => $validated['konten_teks'],
            'contoh_kasus' => $validated['contoh_kasus'] ?? null,
            'gambar_path' => $gambarPath,
            'gambar_alt' => $validated['gambar_alt'] ?? null,
        ]);

        return redirect()->route('konselor.kelola', ['modul_id' => $module->id])
            ->with('success', 'Bagian materi bertahap berhasil ditambahkan.');
    }

    public function destroySection(ModuleSection $section)
    {
        $moduleId = $section->module_id;
        if ($section->gambar_path) {
            Storage::disk('public')->delete($section->gambar_path);
        }
        $section->delete();

        return redirect()->route('konselor.kelola', ['modul_id' => $moduleId])
            ->with('success', 'Bagian materi berhasil dihapus.');
    }

    public function storeActivity(Request $request, Module $module)
    {
        $filteredOptions = collect($request->input('options', []))
            ->filter(fn ($opt) => !empty(trim($opt['teks_pilihan'] ?? '')) || !empty(trim($opt['umpan_balik'] ?? '')))
            ->values()
            ->all();

        $request->merge(['options' => $filteredOptions]);

        $validated = $request->validate([
            'tipe' => 'required|in:kuis,mencocokkan,studi_kasus',
            'urutan' => 'required|integer|min:1',
            'pertanyaan_atau_skenario' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*.teks_pilihan' => 'required|string',
            'options.*.jenis_langkah' => 'nullable|string|max:100',
            'options.*.umpan_balik' => 'required|string',
            'options.*.is_expected' => 'nullable|boolean',
        ], [
            'options.min' => 'Minimal harus mengisi 2 pilihan jawaban.',
            'options.*.teks_pilihan.required' => 'Teks pilihan wajib diisi.',
            'options.*.umpan_balik.required' => 'Setiap pilihan wajib memiliki penjelasan alasan umpan balik.',
        ]);

        $activity = Activity::create([
            'module_id' => $module->id,
            'tipe' => $validated['tipe'],
            'urutan' => $validated['urutan'],
            'pertanyaan_atau_skenario' => $validated['pertanyaan_atau_skenario'],
        ]);

        foreach ($validated['options'] as $opt) {
            ActivityOption::create([
                'activity_id' => $activity->id,
                'teks_pilihan' => $opt['teks_pilihan'],
                'jenis_langkah' => $opt['jenis_langkah'] ?? null,
                'umpan_balik' => $opt['umpan_balik'],
                'is_expected' => !empty($opt['is_expected']),
            ]);
        }

        return redirect()->route('konselor.kelola', ['modul_id' => $module->id])
            ->with('success', 'Aktivitas interaktif beserta umpan balik langsung berhasil ditambahkan.');
    }

    public function destroyActivity(Activity $activity)
    {
        $moduleId = $activity->module_id;
        $activity->delete();

        return redirect()->route('konselor.kelola', ['modul_id' => $moduleId])
            ->with('success', 'Aktivitas interaktif berhasil dihapus.');
    }

    // 3. HALAMAN PANDUAN FASILITASI
    public function panduan()
    {
        $modules = Module::with('sections')->get();
        $classRooms = ClassRoom::where('konselor_id', Auth::id())
            ->where('is_active', true)
            ->with('module')
            ->get();

        return view('konselor.panduan', compact('modules', 'classRooms'));
    }

    // 4. LAYAR UTAMA 3: Kotak Permintaan Konsultasi Sukarela
    public function konsultasi(Request $request)
    {
        $classRooms = ClassRoom::where('konselor_id', auth()->id())
            ->latest()
            ->get();

        $myClassIds = $classRooms->pluck('id');

        $selectedClassId = $request->filled('kelas_id') && $myClassIds->contains((int) $request->kelas_id)
            ? (int) $request->kelas_id
            : null;

        $query = Consultation::with(['studentSession.classRoom'])
            ->whereHas('studentSession', function ($q) use ($myClassIds, $selectedClassId) {
                $q->whereIn('class_room_id', $myClassIds);
                if ($selectedClassId) {
                    $q->where('class_room_id', $selectedClassId);
                }
            })
            ->latest();

        $consultations = $query->get();

        // Ambil jurnal refleksi yang dibagikan secara sukarela (opt-in) jika tabel tersedia
        $reflectionTable = collect(['reflections', 'student_reflections', 'reflection_journals'])
            ->first(fn ($tbl) => Schema::hasTable($tbl));

        $sharedReflections = collect();
        if ($reflectionTable && $consultations->isNotEmpty()) {
            $sessionIds = $consultations->pluck('student_session_id')->filter()->unique();
            $cols = Schema::getColumnListing($reflectionTable);

            $refQuery = DB::table($reflectionTable)
                ->whereIn('student_session_id', $sessionIds);

            $optInCol = collect(['dibagikan_ke_konselor', 'bagikan_ke_konselor', 'is_shared', 'share_with_counselor', 'opt_in'])
                ->first(fn ($c) => in_array($c, $cols, true));

            if ($optInCol) {
                $refQuery->where($optInCol, true);
            }

            $sharedReflections = $refQuery->get()->groupBy('student_session_id');
        }

        return view('konselor.konsultasi', compact(
            'consultations',
            'classRooms',
            'selectedClassId',
            'sharedReflections'
        ));
    }

    public function replyConsultation(Request $request, Consultation $consultation)
    {
        $classRoom = $consultation->studentSession?->classRoom;

        abort_if(
            !$classRoom || $classRoom->konselor_id !== auth()->id(),
            403,
            'Anda tidak memiliki akses untuk membalas konsultasi dari kelas ini.'
        );

        $validated = $request->validate([
            'balasan_konselor' => ['required', 'string', 'max:2000'],
            'jadwal_tatap_muka' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:menunggu,dibalas,dijadwalkan,selesai'],
        ]);

        $status = $validated['status']
            ?? (!empty($validated['jadwal_tatap_muka']) ? 'dijadwalkan' : 'dibalas');

        $consultation->update([
            'balasan_konselor' => $validated['balasan_konselor'],
            'jadwal_tatap_muka' => $validated['jadwal_tatap_muka'] ?? null,
            'status' => $status,
        ]);

        return back()->with('success', 'Balasan konsultasi berhasil dikirim kepada konseli.');
    }
}