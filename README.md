# Ruang Tumbuh — Media Interaktif Layanan Bimbingan dan Konseling SMA

**Ruang Tumbuh** adalah aplikasi web berbasis Laravel yang dirancang sebagai media pendukung layanan Bimbingan dan Konseling (BK) di tingkat SMA. Aplikasi ini memfasilitasi penyampaian materi layanan secara bertahap (*self-paced*), aktivitas interaktif dengan umpan balik beralasan, polling kelas anonim, jurnal refleksi pribadi siswa, serta pengajuan konsultasi sukarela kepada Guru BK tanpa menghilangkan peran layanan tatap muka.

---

## Fitur Utama

### 1. Peran Konseli (Siswa)
- **Akses Kelas Anonim Terproteksi:** Masuk ke ruang belajar menggunakan **Kode Unik Kelas** dan **PIN 6 Digit** disertai persetujuan awal (*informed consent*).
- **Peta Belajar & Materi Bertahap:** Membaca tujuan layanan, alur kegiatan, serta bagian materi per tahap yang dilengkapi ilustrasi kasus dan gambar pendukung.
- **Versi Cetak (Luring):** Tampilan khusus ramah cetak untuk mendukung akses belajar secara luring atau pada kondisi koneksi terbatas.
- **Aktivitas Interaktif & Polling Kelas:** Mengerjakan studi kasus bercabang, kuis pemahaman, atau mencocokkan situasi dengan penjelasan alasan umpan balik secara langsung, serta mengirim respons polling dan pendapat kelas secara anonim.
- **Jurnal Refleksi Pribadi:** Ruang catatan refleksi terbimbing yang bersifat privat dan tidak otomatis terlihat oleh Guru BK kecuali siswa memilih melampirkannya saat konsultasi.
- **Ruang Konsultasi Sukarela:** Mengajukan permintaan konseling tatap muka atau pertanyaan lanjutan kepada Guru BK, lengkap dengan opsi melampirkan jurnal refleksi dan percakapan balasan.
- **Kendali Penuh Data Sesi:** Siswa dapat menghapus seluruh data sesinya (riwayat baca, jawaban aktivitas, polling, jurnal, dan konsultasi) secara permanen melalui menu navigasi.

### 2. Peran Konselor (Guru BK)
- **Dasbor Ringkasan Agregat Kelas (Anonim):** Memantau jumlah sesi konseli masuk, bagian materi yang paling sering dibuka/diulang, aktivitas yang masih dianggap sulit oleh siswa, serta sebaran hasil polling kelas tanpa mengekspos identitas individu siswa.
- **Pengelola Kelas & Konten Layanan:** Membuat dan mengatur ruang kelas (kode unik otomatis & PIN 6 digit), menyusun modul layanan, menambahkan bagian materi bertahap beserta gambar dan teks alternatif aksesibel, serta membuat aktivitas interaktif dengan umpan balik.
- **Panduan Fasilitasi:** Mengakses panduan pelaksanaan layanan untuk tiap modul dan kelas aktif.
- **Kotak Konsultasi:** Meninjau permintaan konsultasi sukarela dari siswa, membaca jurnal refleksi yang dilampirkan secara sukarela (*opt-in*), memberikan balasan, serta mengatur jadwal tatap muka.

### 3. Peran Admin Sekolah & Super Admin
- **Admin Sekolah:** Mengelola akun Guru BK pada sekolah terkait.
- **Super Admin:** Mengelola data sekolah dan akun Admin Sekolah.

---

## Teknologi yang Digunakan

- **Backend:** PHP, Laravel Framework
- **Frontend:** Blade Template, Bootstrap 5, Bootstrap Icons, Vite, Sass
- **Database:** MySQL / MariaDB
- **Penyimpanan Media:** Laravel Local/Public Storage (`storage/app/public`)

---

## Struktur Direktori Utama

```text
app/
├── Http/Controllers/
│   ├── KonseliController.php      # Alur ruang belajar, aktivitas, jurnal, & konsultasi siswa
│   └── KonselorController.php     # Dasbor agregat, kelola kelas/modul, & kotak konsultasi Guru BK
└── Models/
    ├── ClassRoom.php              # Data kelas, kode unik, & PIN 6 digit
    ├── Module.php                 # Modul layanan BK
    ├── ModuleSection.php          # Bagian materi bertahap
    ├── Activity.php               # Aktivitas interaktif (studi kasus/kuis/mencocokkan)
    ├── ActivityOption.php         # Pilihan jawaban & alasan umpan balik
    ├── ActivityResponse.php       # Jawaban aktivitas konseli
    ├── SectionLog.php             # Log pembacaan/pengulangan materi
    ├── ClassPoll.php              # Respons polling & pendapat anonim kelas
    ├── ReflectionJournal.php      # Jurnal refleksi pribadi konseli
    ├── Consultation.php           # Permintaan konsultasi sukarela
    └── ConsultationMessage.php    # Pesan percakapan konsultasi

resources/views/
├── layouts/
│   └── app.blade.php              # Layout utama, navbar, & sidebar responsif
├── konseli/
│   ├── beranda.blade.php          # Peta belajar & materi bertahap
│   ├── aktivitas.blade.php        # Aktivitas interaktif & polling kelas
│   ├── jurnal.blade.php           # Jurnal refleksi pribadi
│   ├── konsultasi.blade.php       # Ruang konsultasi sukarela
│   ├── consent.blade.php          # Persetujuan awal sebelum masuk kelas
│   └── versi_cetak.blade.php      # Versi cetak luring
└── konselor/
    ├── dashboard.blade.php        # Ringkasan agregat kelas
    ├── kelola.blade.php           # Pengelola kelas, modul, materi, & aktivitas
    ├── panduan.blade.php          # Panduan fasilitasi Guru BK
    └── konsultasi.blade.php       # Kotak konsultasi Guru BK