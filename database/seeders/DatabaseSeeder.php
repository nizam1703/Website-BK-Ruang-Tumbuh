<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Teknis
        User::create([
            'name' => 'Admin Teknis',
            'email' => 'admin@ruangtumbuh.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 2. Akun Guru BK (Konselor)
        $konselor = User::create([
            'name' => 'Guru BK SMA',
            'email' => 'konselor@ruangtumbuh.test',
            'password' => Hash::make('password123'),
            'role' => 'konselor',
            'is_active' => true,
        ]);

        // 3. Contoh Modul Layanan: Perencanaan Studi Lanjut & Karier (Tabel 7 Proposal)
        $moduleId = DB::table('modules')->insertGetId([
            'judul' => 'Merencanakan Pilihan Setelah Lulus SMA',
            'deskripsi_tujuan' => 'Membantu kamu mengenali minat, kemampuan, dan langkah tepat dalam menentukan pilihan kuliah atau bekerja.',
            'peta_belajar' => "1. Membaca materi ringkas (5 menit)\n2. Simulasi studi kasus bercabang (7 menit)\n3. Polling & diskusi kelas anonim (5 menit)\n4. Menulis jurnal refleksi pribadi (5 menit)",
            'panduan_fasilitasi' => 'Ajak siswa membaca materi secara mandiri selama 5 menit, lalu gunakan hasil polling anonim sebagai bahan diskusi klasikal tanpa menyebut nama siswa.',
            'is_published' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('module_sections')->insert([
            [
                'module_id' => $moduleId,
                'urutan' => 1,
                'judul_bagian' => 'Mengenali Minat dan Kemampuan Diri',
                'konten_teks' => 'Memilih langkah setelah SMA bukan sekadar mengikuti pilihan orang lain. Kamu perlu memetakan mata pelajaran yang kamu kuasai, aktivitas yang kamu nikmati, serta kondisi dukungan keluarga.',
                'contoh_kasus' => 'Raka suka merakit perangkat elektronik dan memperbaiki komputer teman, tetapi ia ragu karena teman-teman dekatnya memilih jurusan manajemen.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'module_id' => $moduleId,
                'urutan' => 2,
                'judul_bagian' => 'Mengumpulkan Informasi Jalur Studi & Kerja',
                'konten_teks' => 'Bandingkan syarat masuk perguruan tinggi, peluang beasiswa, serta kebutuhan keterampilan di dunia kerja sebelum mengunci satu keputusan.',
                'contoh_kasus' => 'Sebelum mendaftar, Raka mencari informasi program vokasi teknik komputer dan prospek kerjanya.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 4. Studi Kasus Bercabang (Sesuai Tabel 7 Proposal)
        $activityId = DB::table('activities')->insertGetId([
            'module_id' => $moduleId,
            'tipe' => 'studi_kasus',
            'pertanyaan_atau_skenario' => 'Kamu adalah siswa kelas XII yang bingung memilih antara melanjutkan kuliah atau langsung bekerja setelah lulus. Apa langkah pertamamu?',
            'urutan' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('activity_options')->insert([
            [
                'activity_id' => $activityId,
                'teks_pilihan' => 'Langsung mengikuti pilihan teman dekat',
                'jenis_langkah' => 'Keputusan tanpa pertimbangan',
                'umpan_balik' => 'Pilihan teman belum tentu cocok untukmu. Coba kenali minat dan kemampuanmu lebih dahulu.',
                'is_expected' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'activity_id' => $activityId,
                'teks_pilihan' => 'Mencari informasi jalur studi lanjut dan menimbang minat serta kemampuan diri',
                'jenis_langkah' => 'Pengumpulan informasi',
                'umpan_balik' => 'Langkah tepat. Informasi dan pemahaman diri membantu membuat keputusan. Lanjutkan ke menyusun beberapa pilihan.',
                'is_expected' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'activity_id' => $activityId,
                'teks_pilihan' => 'Menunggu keputusan dari orang tua atau guru',
                'jenis_langkah' => 'Menunggu',
                'umpan_balik' => 'Masukan mereka penting, tetapi coba lebih dahulu merumuskan pilihanmu sendiri lalu diskusikan.',
                'is_expected' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'activity_id' => $activityId,
                'teks_pilihan' => 'Berdiskusi dengan teman atau konselor untuk memetakan pilihan',
                'jenis_langkah' => 'Kolaborasi',
                'umpan_balik' => 'Baik. Diskusi membantu melihat sudut pandang lain; pilihan tetap perlu diuji dengan informasi yang cukup.',
                'is_expected' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 5. Contoh Kelas Aktif dengan Kode Kelas
        DB::table('class_rooms')->insert([
            'konselor_id' => $konselor->id,
            'module_id' => $moduleId,
            'nama_kelas' => 'XII IPA 1',
            'kode_kelas' => 'BK12IPA1',
            'pertanyaan_pemantik' => 'Apa hal terbesar yang membuatmu ragu dalam menentukan pilihan setelah lulus SMA?',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}