<p align="center">
  <img src="public/assets/VIBRASI KAWAN LOGO.png" width="250" alt="Logo Vibrasi Kawan">
  <br>
  <h1 align="center"><font color="#D8656F">VIBRASI KAWAN</font></h1>
</p>

## About Vibrasi Kawan

**Vibrasi Kawan** adalah sistem manajemen klinik psikologi berbasis web yang dirancang untuk menjembatani dan mempermudah pengelolaan layanan konsultasi kesehatan mental antara klien, psikolog, dan administrator. Aplikasi ini dikembangkan untuk mengatasi berbagai kendala operasional konvensional, seperti penjadwalan manual yang rentan bentrok, catatan sesi yang tersebar, serta kesulitan dalam memantau rekam perkembangan klien.


## Fitur Utama

**Booking Terintegrasi:** Memungkinkan klien mencari psikolog, melihat ketersediaan slot jadwal secara real-time, dan melakukan pemesanan tanpa risiko jadwal tumpang-tindih.
**Manajemen Jadwal Praktik:** Memfasilitasi psikolog untuk membuka, mengelola, atau menghapus slot waktu luang secara mandiri dengan sistem penguncian otomatis pada slot yang telah dibooking.

**Rekam Klinis Digital:** Penyimpanan catatan sesi berbasis teks yang aman, lengkap dengan kategori masalah, lampiran laporan hasil konseling, dan tugas mandiri yang dapat diakses langsung oleh klien.

**Analisis Tren Masalah:** Menyediakan visualisasi data statistik tren kategori masalah baik untuk tinjauan psikolog individu maupun agregat lintas psikolog bagi administrator.
**Kontrol Akses Berbasis Peran (RBAC):** Pemisahan hak akses yang ketat antara **Klien**, **Psikolog**, dan **Admin** guna menjamin keamanan, privasi, serta kerahasiaan data medis klien.

## 👥 Tim Pengembang

Dikembangkan oleh mahasiswa Prodi D4 Teknik Informatika, Fakultas Vokasi, Universitas Airlangga (Kelompok Praktikum PPLW Framework).

| Nama | NIM | Peran | Master | Transaksi | Bagian yang dikerjakan |
|---|---|---|---|---|---|
| Mia Jasika | 434251032 | Anggota 1 | M1 Jadwal Praktik | T1 Booking Sesi, T2 Konfirmasi Booking | Repository dan branch, autentikasi, RBAC (tabel `roles`, middleware), seeder akun, riwayat konseling klien, README |
| Ratna Aulia | 434251028 | Anggota 2 | M2 Psikolog | T3 Penyelesaian Sesi + Tagihan, T4 Pembayaran | Layout Blade, halaman Guest, dashboard tiap role |
| Hanifah Salzabila | 434251029 | Anggota 3 | M3 Kategori Masalah | T5 Catatan Sesi (Rekam Klinis) | Pengujian otomatis, laporan Query Builder, ERD, Docker |

## Teknologi

Laravel, PHP 8.x, PostgreSQL, Blade, Bootstrap 5 (AdminLTE), Bootstrap Icons, Composer, npm/Vite.

## ERD

[ERD Vibrasi Kawan]<br>
<img src="public/assets/ERD.png" width="250" alt="Gambar ERD">


## Role dan Hak Akses

| Role | Keterangan |
|---|---|
| Guest | Pengunjung belum login: landing page (daftar psikolog), login, registrasi |
| Klien (Role 2) | Booking sesi, riwayat konseling, membaca catatan, unggah bukti pembayaran |
| Psikolog (Role 1) | Atur jadwal, konfirmasi booking, selesaikan sesi, verifikasi pembayaran, catatan sesi, laporan tren |
| Admin | Kelola psikolog, akun klien, kategori masalah, lihat laporan agregat |

Role disimpan di tabel `roles` (relasi ke `users`). Pembatasan akses dilakukan di server lewat middleware `role`; akses terlarang menghasilkan **403**, Guest dialihkan ke halaman login.

### Matriks Hak Akses

C = create, R = read, U = update, D = delete, `-` = tidak ada akses.

| Fitur | Guest | Klien (Role 2) | Psikolog (Role 1) | Admin |
|---|---|---|---|---|
| M1 Jadwal Praktik | - | R (slot tersedia) | C R U D (miliknya; hanya slot tersedia yang bisa dihapus) | R |
| M2 Psikolog | R (landing) | R | R | C R U D |
| M3 Kategori Masalah | - | - | R | C R U D |
| Akun klien | - | - | - | R U (aktifkan/nonaktifkan) |
| T1 Booking Sesi | - | C R (miliknya) | R (kliennya) | - |
| T2 Konfirmasi Booking | - | R (miliknya) | R U | - |
| T3 Penyelesaian Sesi | - | R (miliknya) | C R U | - |
| T4 Pembayaran | - | C R (miliknya) | R U (verifikasi, kliennya) | - |
| T5 Catatan Sesi | - | R (miliknya) | C R U (kliennya, booking selesai) | - |
| Laporan tren | - | - | R (kliennya) | R (agregat) |
| Rekap pendapatan | - | - | R (miliknya) | R |

Admin tidak dapat membuka isi catatan maupun lampiran klien (403).

## Data Master dan Transaksi

**Data master**

| Kode | Nama | Keterangan |
|---|---|---|
| M1 | Jadwal Praktik | Slot praktik psikolog; status `tersedia`, `terbooking`, `ditutup` |
| M2 | Psikolog | Akun dan profil psikolog (nomor SIPP), dikelola admin |
| M3 | Kategori Masalah | Daftar kategori yang dapat diaktifkan/dinonaktifkan |

Relasi: Psikolog `hasMany` Jadwal Praktik; Rekam Klinis `belongsToMany` Kategori Masalah.

**Transaksi**

| Kode | Nama | Pelaku | Efek |
|---|---|---|---|
| T1 | Booking Sesi | Klien | Slot menjadi `terbooking`; booking `menunggu_verifikasi` |
| T2 | Konfirmasi Booking | Psikolog | Terima, atau tolak dengan alasan (slot menjadi `ditutup`) |
| T3 | Penyelesaian Sesi + Tagihan | Psikolog | Booking `selesai`; tagihan = durasi/60 x Rp175.000 |
| T4 | Pembayaran | Klien lalu Psikolog | Unggah bukti, lalu verifikasi `lunas` atau ditolak |
| T5 | Catatan Sesi | Psikolog | Header-detail (`rekam_klinis` + `rekam_klinis_kategori`) dalam `DB::transaction()` |

**Laporan (Query Builder):** tren masalah per kategori (join, groupBy, count, persentase) dan rekap pendapatan per psikolog.


## Akun Seeder

| Role | Email | Password |
|---|---|---|
| Admin | admin@vibrasikawan.test | admin123 |
| Psikolog | psikolog@vibrasikawan.test | PsikologTes |
| Klien | klien@vibrasikawan.test | KlienTes |
| Klien | klien2@vibrasikawan.test | passklien2 |

## Catatan

Fitur yang tidak dikerjakan pada versi ini: login Google, lupa password, edit profil, REST API, grafik tren interaktif.

## Menjalankan dengan Docker

Prasyarat: Docker Desktop (status *Engine running*).

```bash
cp .env.example .env        # isi DB_PASSWORD dan APP_KEY
docker compose up --build
docker compose exec app php artisan db:seed --force
```

Buka **http://localhost:8000**, lalu login memakai akun pada bagian Akun Seeder.

Perintah lain: `docker compose down` (matikan), `docker compose exec app php artisan test` (jalankan tes).
