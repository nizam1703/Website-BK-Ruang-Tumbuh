<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Schools
        DB::table('schools')->upsert([
            [
                'id' => 1,
                'nama_sekolah' => 'SMAN 1 Tanjung Karang',
                'kode_sekolah' => 'SMAN1TJK',
                'npsn' => '10807001',
                'alamat' => 'Jl. Gatot Subroto No. 48, Bandar Lampung',
                'is_active' => true,
                'created_at' => '2026-11-23 22:48:17',
                'updated_at' => '2026-11-23 22:48:17',
            ],
            [
                'id' => 2,
                'nama_sekolah' => 'SMAN 2 Bandar Lampung',
                'kode_sekolah' => 'SMAN2BDL',
                'npsn' => '10807002',
                'alamat' => 'Jl. Semarang No. 32, Bandar Lampung',
                'is_active' => true,
                'created_at' => '2026-11-23 22:48:49',
                'updated_at' => '2026-11-23 22:48:49',
            ],
        ], ['id'], ['nama_sekolah', 'kode_sekolah', 'npsn', 'alamat', 'is_active', 'updated_at']);
        DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check');
        // 2. Users (termasuk akun Bu Ratna & semua akun dari phpMyAdmin)
        DB::table('users')->upsert([
            [
                'id' => 1,
                'school_id' => null,
                'name' => 'Admin Teknis',
                'email' => 'admin@ruangtumbuh.test',
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => null,
                'password' => '$2y$12$j7U3IlbwJZ.FSRsBUA.kV.S4spnMXaCBdwXIPrHuNt6.AbdaG9mkm',
                'remember_token' => null,
                'created_at' => '2026-11-23 00:39:25',
                'updated_at' => '2026-11-23 00:39:25',
            ],
            [
                'id' => 2,
                'school_id' => null,
                'name' => 'Guru BK SMA',
                'email' => 'konselor@ruangtumbuh.test',
                'role' => 'konselor',
                'is_active' => true,
                'email_verified_at' => null,
                'password' => '$2y$12$7vkQrs8VOPa0T7aArM2sAeogK/dN5r/qN.v7tdn0tMZF3.N8hV1Hy',
                'remember_token' => null,
                'created_at' => '2026-11-23 00:39:25',
                'updated_at' => '2026-11-23 03:39:55',
            ],
            [
                'id' => 3,
                'school_id' => 1,
                'name' => 'Dra. Ratna Dewi Kusuma, M.Pd.',
                'email' => 'ratna.bk@sman1.sch.id',
                'role' => 'konselor',
                'is_active' => true,
                'email_verified_at' => null,
                'password' => '$2y$12$5sT7IAaCup5HFnVmQMhr8Os/yBDnHZZznvANpg9X9dtg/M5OsUE/i',
                'remember_token' => null,
                'created_at' => '2026-11-23 02:55:38',
                'updated_at' => '2026-11-23 23:13:12',
            ],
            [
                'id' => 4,
                'school_id' => 2,
                'name' => 'Budi Santoso, S.Pd., Kons.',
                'email' => 'budi.bk@sman1.sch.id',
                'role' => 'konselor',
                'is_active' => true,
                'email_verified_at' => null,
                'password' => '$2y$12$5CHXXnt6tKESMsQYsD69Cem61hCTp9DIfW4vwdWlnIbw3Sfev45qe',
                'remember_token' => null,
                'created_at' => '2026-11-23 02:56:14',
                'updated_at' => '2026-11-23 23:14:11',
            ],
            [
                'id' => 5,
                'school_id' => null,
                'name' => 'Super Admin Ruang Tumbuh',
                'email' => 'superadmin@ruangtumbuh.test',
                'role' => 'super_admin',
                'is_active' => true,
                'email_verified_at' => null,
                'password' => '$2y$12$9R8WjVwCEIMQyHnbgH1Ok.//i8RhOZRbpGxi4ovT/jqS9eexYiuDG',
                'remember_token' => null,
                'created_at' => '2026-11-23 22:38:05',
                'updated_at' => '2026-11-23 22:38:05',
            ],
            [
                'id' => 6,
                'school_id' => 1,
                'name' => 'Operator SMAN 1 Tanjung Karang',
                'email' => 'op.sman1tjk@ruangtumbuh.test',
                'role' => 'admin_sekolah',
                'is_active' => true,
                'email_verified_at' => null,
                'password' => '$2y$12$hBNItrAEYCnZuoqoFxQ.XebvXUXXgLoO.8PaOp.pZTEXtdV8/frAG',
                'remember_token' => null,
                'created_at' => '2026-11-23 22:49:25',
                'updated_at' => '2026-11-23 23:06:35',
            ],
            [
                'id' => 7,
                'school_id' => 2,
                'name' => 'Operator SMAN 2 Bandar Lampung',
                'email' => 'op.sman2bdl@ruangtumbuh.test',
                'role' => 'admin_sekolah',
                'is_active' => true,
                'email_verified_at' => null,
                'password' => '$2y$12$uD./d0kflEC/ARNvVCGZP.N3JGL4HzWbcBwr7Wjq.TS9UOHLbuwwW',
                'remember_token' => null,
                'created_at' => '2026-11-23 22:49:46',
                'updated_at' => '2026-11-23 23:06:30',
            ],
        ], ['id'], ['school_id', 'name', 'email', 'role', 'is_active', 'password', 'updated_at']);

        // 3. Modules
        DB::table('modules')->upsert([
            [
                'id' => 1,
                'judul' => 'Mengelola Stres Akademik dan Persiapan Ujian',
                'deskripsi_tujuan' => 'Membantu kamu mengenali tanda-tanda stres saat menghadapi tugas atau ujian sekolah, serta melatih cara mengatasinya secara sehat.',
                'peta_belajar' => "1. Membaca 2 bagian materi ringkas (5 menit)\r\n2. Mencoba simulasi studi kasus bercabang (7 menit)\r\n3. Mengisi polling dan diskusi kelas anonim (5 menit)\r\n4. Menulis jurnal refleksi pribadi (5 menit)",
                'panduan_fasilitasi' => 'Mulai sesi dengan menanyakan skala kelelahan belajar siswa minggu ini. Beri waktu 10 menit eksplorasi mandiri, lalu bahas hasil polling anonim secara klasikal tanpa menebak identitas siswa.',
                'is_published' => true,
                'created_at' => '2026-11-23 00:39:25',
                'updated_at' => '2026-11-23 02:59:36',
            ],
            [
                'id' => 2,
                'judul' => 'Membangun Komunikasi Asertif dan Menghadapi Tekanan Teman Sebaya',
                'deskripsi_tujuan' => 'Membantu kamu mengenali perbedaan komunikasi pasif, agresif, dan asertif, serta melatih cara menolak ajakan teman yang berisiko secara tegas namun tetap menghargai.',
                'peta_belajar' => "1. Memahami gaya komunikasi dan batas diri (6 menit)\r\n2. Berlatih mencocokkan situasi & respons asertif (5 menit)\r\n3. Simulasi studi kasus tekanan teman sebaya (7 menit)\r\n4. Mengisi polling kelas anonim & jurnal refleksi (7 menit)",
                'panduan_fasilitasi' => 'Awali sesi dengan meminta siswa mengingat pengalaman saat sulit berkata "tidak" kepada teman. Beri waktu 12 menit untuk eksplorasi mandiri, lalu diskusikan temuan polling kelas secara klasikal tanpa menunjuk individu.',
                'is_published' => true,
                'created_at' => '2026-11-23 03:38:11',
                'updated_at' => '2026-11-23 03:38:11',
            ],
        ], ['id'], ['judul', 'deskripsi_tujuan', 'peta_belajar', 'panduan_fasilitasi', 'is_published', 'updated_at']);

        // 4. Module Sections
        DB::table('module_sections')->upsert([
            [
                'id' => 3,
                'module_id' => 1,
                'urutan' => 1,
                'judul_bagian' => 'Mengenali Sinyal Stres pada Tubuh dan Pikiran',
                'konten_teks' => 'Stres akademik adalah reaksi wajar saat tuntutan belajar terasa menumpuk. Namun, jika dibiarkan tanpa jeda, stres dapat memicu sulit tidur, mudah cemas, dan sulit berkonsentrasi saat membaca soal.',
                'gambar_path' => 'materi/mya8ACeCikL7GzlwgaIvi0hAoiAx0X3kjZ5kOt6X.jpg',
                'gambar_alt' => 'Diagram empat tanda stres akademik pada remaja meliputi sulit tidur, tegang otot, mudah cemas, dan sulit fokus.',
                'contoh_kasus' => 'Nadia merasa jantungnya berdebar dan pikirannya mendadak kosong setiap kali melihat jadwal ujian yang berdekatan dengan tenggat tugas kelompok.',
                'created_at' => '2026-11-23 03:01:22',
                'updated_at' => '2026-11-23 03:01:22',
            ],
            [
                'id' => 4,
                'module_id' => 1,
                'urutan' => 2,
                'judul_bagian' => 'Teknik Jeda Belajar dan Memecah Target',
                'konten_teks' => 'Alih-alih memaksakan belajar semalam suntuk, pecah materi ujian menjadi target kecil berdurasi 25 menit dengan jeda istirahat 5 menit. Gunakan pernapasan perlahan untuk menenangkan diri sebelum mulai mengerjakan soal.',
                'gambar_path' => null,
                'gambar_alt' => null,
                'contoh_kasus' => 'Nadia membagi materi ulangan menjadi 3 subtopik kecil dan beristirahat sejenak setiap selesai merangkum satu subtopik.',
                'created_at' => '2026-11-23 03:04:00',
                'updated_at' => '2026-11-23 03:04:00',
            ],
        ], ['id'], ['module_id', 'urutan', 'judul_bagian', 'konten_teks', 'gambar_path', 'gambar_alt', 'contoh_kasus', 'updated_at']);

        // 5. Activities
        DB::table('activities')->upsert([
            [
                'id' => 2,
                'module_id' => 1,
                'tipe' => 'studi_kasus',
                'pertanyaan_atau_skenario' => 'Besok pagi ada ulangan Matematika dan pengumpulan laporan praktikum, sementara kamu baru mulai belajar pukul 20.00 dan merasa sangat panik. Langkah apa yang kamu pilih?',
                'urutan' => 1,
                'created_at' => '2026-11-23 03:07:45',
                'updated_at' => '2026-11-23 03:07:45',
            ],
            [
                'id' => 3,
                'module_id' => 1,
                'tipe' => 'kuis',
                'pertanyaan_atau_skenario' => 'Mengapa membagi waktu belajar menjadi sesi singkat 25 menit lebih efektif dibandingkan membaca 3 jam tanpa henti?',
                'urutan' => 2,
                'created_at' => '2026-11-23 03:09:35',
                'updated_at' => '2026-11-23 03:09:35',
            ],
        ], ['id'], ['module_id', 'tipe', 'pertanyaan_atau_skenario', 'urutan', 'updated_at']);

        // 6. Activity Options
        DB::table('activity_options')->upsert([
            [
                'id' => 5,
                'activity_id' => 2,
                'teks_pilihan' => 'Begadang sampai subuh agar semua materi selesai dihafal',
                'jenis_langkah' => 'Memaksakan diri tanpa jeda',
                'umpan_balik' => 'Kurang tidur justru menurunkan daya ingat dan konsentrasi keesokan paginya. Tubuh tetap membutuhkan waktu istirahat agar otak memproses informasi.',
                'is_expected' => false,
                'created_at' => '2026-11-23 03:07:45',
                'updated_at' => '2026-11-23 03:07:45',
            ],
            [
                'id' => 6,
                'activity_id' => 2,
                'teks_pilihan' => 'Menarik napas sejenak, memilih materi prioritas, dan belajar terfokus selama 90 menit sebelum tidur',
                'jenis_langkah' => 'Pengelolaan prioritas & emosi',
                'umpan_balik' => 'Langkah tepat. Menenangkan diri lebih dulu membantu pikiran jernih memilih materi prioritas tanpa mengorbankan waktu tidur.',
                'is_expected' => true,
                'created_at' => '2026-11-23 03:07:45',
                'updated_at' => '2026-11-23 03:07:45',
            ],
            [
                'id' => 7,
                'activity_id' => 2,
                'teks_pilihan' => 'Menutup buku dan bermain gim sampai larut malam karena merasa sudah terlambat',
                'jenis_langkah' => 'Menghindari masalah',
                'umpan_balik' => 'Mengalihkan perhatian sesaat boleh dilakukan, tetapi menghindari tugas sepenuhnya dapat menambah rasa cemas saat ujian dimulai esok hari.',
                'is_expected' => false,
                'created_at' => '2026-11-23 03:07:45',
                'updated_at' => '2026-11-23 03:07:45',
            ],
            [
                'id' => 8,
                'activity_id' => 3,
                'teks_pilihan' => 'Karena otak lebih mudah menjaga fokus dan menyerap informasi dalam potongan kecil disertai jeda singkat',
                'jenis_langkah' => 'Strategi belajar bertahap',
                'umpan_balik' => 'Tepat. Jeda singkat mencegah kelelahan kognitif sehingga informasi lebih mudah diingat.',
                'is_expected' => true,
                'created_at' => '2026-11-23 03:09:35',
                'updated_at' => '2026-11-23 03:09:35',
            ],
            [
                'id' => 9,
                'activity_id' => 3,
                'teks_pilihan' => 'Karena jumlah materi pelajaran menjadi berkurang',
                'jenis_langkah' => 'Keliru memahami konsep',
                'umpan_balik' => 'Jumlah materi tetap sama, tetapi cara otak memprosesnya menjadi lebih ringan karena dibagi ke dalam sesi fokus yang terukur.',
                'is_expected' => false,
                'created_at' => '2026-11-23 03:09:35',
                'updated_at' => '2026-11-23 03:09:35',
            ],
        ], ['id'], ['activity_id', 'teks_pilihan', 'jenis_langkah', 'umpan_balik', 'is_expected', 'updated_at']);

        // 7. Class Rooms
        DB::table('class_rooms')->upsert([
            [
                'id' => 1,
                'konselor_id' => 2,
                'school_id' => null,
                'module_id' => 1,
                'nama_kelas' => 'XII IPA 1',
                'kode_kelas' => 'BK12IPA1',
                'pin_akses' => null,
                'pertanyaan_pemantik' => 'Apa hal terbesar yang membuatmu ragu dalam menentukan pilihan setelah lulus SMA?',
                'is_active' => true,
                'created_at' => '2026-11-23 00:39:25',
                'updated_at' => '2026-11-23 00:39:25',
            ],
            [
                'id' => 4,
                'konselor_id' => 3,
                'school_id' => 1,
                'module_id' => 1,
                'nama_kelas' => 'XII IPA 1',
                'kode_kelas' => 'ADXFFN95',
                'pin_akses' => '112233',
                'pertanyaan_pemantik' => 'Apakah pembelajaran pada modul sesuai dengan yang kamu alami?',
                'is_active' => true,
                'created_at' => '2026-11-23 23:32:18',
                'updated_at' => '2026-11-24 09:26:08',
            ],
        ], ['id'], ['konselor_id', 'school_id', 'module_id', 'nama_kelas', 'kode_kelas', 'pin_akses', 'pertanyaan_pemantik', 'is_active', 'updated_at']);

        // 8. Student Sessions
        DB::table('student_sessions')->upsert([
            [
                'id' => 4,
                'class_room_id' => 1,
                'session_token' => 'g6bHlZxymenxbA0tlvmRSsleNGTx5xVCxD1V5PvF3fnGeSLxNGuaGpBUw2dbG0cK',
                'nama_panggilan' => 'nizam',
                'consent_given_at' => '2026-11-23 02:47:22',
                'created_at' => '2026-11-23 02:47:22',
                'updated_at' => '2026-11-23 02:47:22',
            ],
            [
                'id' => 8,
                'class_room_id' => 4,
                'session_token' => 'LZZSqT6HTCwFrOgF1dDe883Dk5KxaKcb3L5PlYnLeAyM09aXwIr9sRvdPNuY2eWr',
                'nama_panggilan' => 'nizam',
                'consent_given_at' => '2026-11-24 09:38:33',
                'created_at' => '2026-11-24 09:26:59',
                'updated_at' => '2026-11-24 09:38:33',
            ],
            [
                'id' => 9,
                'class_room_id' => 4,
                'session_token' => 'HeNPpJaYBWWFXQ0fs3DpLSEQ0gq23UZYeKtpUkJ6hCaVXvdmItScBIeJIR1s3GNg',
                'nama_panggilan' => 'y',
                'consent_given_at' => '2026-11-24 09:27:30',
                'created_at' => '2026-11-24 09:27:30',
                'updated_at' => '2026-11-24 09:27:30',
            ],
        ], ['id'], ['class_room_id', 'session_token', 'nama_panggilan', 'consent_given_at', 'updated_at']);

        // 9. Section Logs, Activity Responses, Class Polls, Reflection Journals, Consultations
        DB::table('section_logs')->upsert([
            ['id' => 7, 'student_session_id' => 8, 'module_section_id' => 3, 'view_count' => 2, 'created_at' => '2026-11-24 09:26:59', 'updated_at' => '2026-11-24 09:38:33'],
            ['id' => 8, 'student_session_id' => 9, 'module_section_id' => 3, 'view_count' => 1, 'created_at' => '2026-11-24 09:27:31', 'updated_at' => '2026-11-24 09:27:31'],
            ['id' => 9, 'student_session_id' => 9, 'module_section_id' => 4, 'view_count' => 1, 'created_at' => '2026-11-24 09:27:43', 'updated_at' => '2026-11-24 09:27:43'],
            ['id' => 10, 'student_session_id' => 8, 'module_section_id' => 4, 'view_count' => 1, 'created_at' => '2026-11-24 09:38:40', 'updated_at' => '2026-11-24 09:38:40'],
        ], ['id'], ['view_count', 'updated_at']);

        DB::table('activity_responses')->upsert([
            ['id' => 7, 'student_session_id' => 8, 'activity_id' => 2, 'activity_option_id' => 6, 'merasa_sulit' => false, 'created_at' => '2026-11-24 09:39:08', 'updated_at' => '2026-11-24 09:39:08'],
            ['id' => 8, 'student_session_id' => 8, 'activity_id' => 3, 'activity_option_id' => 9, 'merasa_sulit' => false, 'created_at' => '2026-11-24 09:39:17', 'updated_at' => '2026-11-24 09:39:17'],
        ], ['id'], ['activity_option_id', 'merasa_sulit', 'updated_at']);

        DB::table('class_polls')->upsert([
            ['id' => 4, 'class_room_id' => 4, 'student_session_id' => 8, 'pilihan_polling' => 'Sangat relevan dan sering saya alami', 'pendapat_teks' => 'sudah sesuai dan membantu', 'created_at' => '2026-11-24 09:39:48', 'updated_at' => '2026-11-24 09:39:48'],
        ], ['id'], ['pilihan_polling', 'pendapat_teks', 'updated_at']);

        DB::table('reflection_journals')->upsert([
            ['id' => 3, 'student_session_id' => 8, 'sudah_dipahami' => 'cara merileksasikan diri', 'masih_sulit' => 'tidak ada', 'langkah_berikutnya' => 'lebih tepat dalam memilih metode belajar', 'is_shared_to_counselor' => true, 'created_at' => '2026-11-24 09:40:58', 'updated_at' => '2026-11-24 09:44:17'],
        ], ['id'], ['sudah_dipahami', 'masih_sulit', 'langkah_berikutnya', 'is_shared_to_counselor', 'updated_at']);

        DB::table('consultations')->upsert([
            ['id' => 4, 'student_session_id' => 8, 'class_room_id' => 4, 'topik_singkat' => 'Ingin berdiskusi tentang pengelolaan belajar', 'lampirkan_jurnal' => true, 'jadwal_tatap_muka' => null, 'status' => 'menunggu', 'created_at' => '2026-11-24 09:44:17', 'updated_at' => '2026-11-24 09:44:17'],
        ], ['id'], ['topik_singkat', 'lampirkan_jurnal', 'status', 'updated_at']);

        DB::table('consultation_messages')->upsert([
            ['id' => 6, 'consultation_id' => 4, 'sender_role' => 'konseli', 'pesan' => 'Butuh saran dari konselor', 'created_at' => '2026-11-24 09:44:17', 'updated_at' => '2026-11-24 09:44:17'],
        ], ['id'], ['pesan', 'updated_at']);

        // 10. Sinkronkan sequence auto-increment PostgreSQL agar insert baru tidak bentrok ID
        $tables = [
            'schools', 'users', 'modules', 'module_sections', 'activities',
            'activity_options', 'class_rooms', 'student_sessions', 'section_logs',
            'activity_responses', 'class_polls', 'reflection_journals',
            'consultations', 'consultation_messages',
        ];

        foreach ($tables as $table) {
            DB::statement("SELECT setval(pg_get_serial_sequence('{$table}', 'id'), COALESCE((SELECT MAX(id) FROM {$table}), 1))");
        }
    }
}