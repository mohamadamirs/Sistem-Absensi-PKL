<div align="center">

# 📋 Sistem-Absensi-PKL

### Sistem Informasi PKL Terpadu — Absensi QR Code, Kegiatan Harian, Izin/Cuti, Berita & Pesan

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Blade](https://img.shields.io/badge/Blade-AdminLTE%203-1E88E5?style=for-the-badge&logo=laravel&logoColor=white)](https://adminlte.io)
[![Status](https://img.shields.io/badge/Status-Active-success?style=for-the-badge)]()

<p>
  <a href="#daftar-isi">Daftar Isi</a> •
  <a href="#tentang">Tentang</a> •
  <a href="#fitur">Fitur</a> •
  <a href="#peran">Peran</a> •
  <a href="#alur">Alur Kerja</a> •
  <a href="#screenshot">Screenshot</a> •
  <a href="#instalasi">Instalasi</a>
</p>

</div>

---

<a id="daftar-isi"></a>
## 🗂️ Daftar Isi

- [📌 Tentang Proyek](#tentang)
- [✨ Fitur Utama](#fitur)
- [👥 Peran & Hak Akses](#peran)
- [🔄 Alur Kerja Sistem](#alur)
- [🗄️ Struktur Data](#data)
- [🛠️ Teknologi](#teknologi)
- [🖼️ Screenshot Aplikasi](#screenshot)
- [🚀 Instalasi & Menjalankan](#instalasi)
- [🔑 Akun Demo (Seeder)](#akun)
- [💡 Catatan & Troubleshooting](#catatan)

---

<a id="tentang"></a>
## 📌 Tentang Proyek

**Sistem-Absensi-PKL** adalah aplikasi web berbasis Laravel untuk mengelola kegiatan **Praktik Kerja Lapangan (PKL)** secara terpusat. Aplikasi ini menghubungkan **Admin**, **Peserta PKL**, **Pembimbing Instansi (guru/dosen)**, dan **Pembimbing Lapangan (Kominfo)** dalam satu alur digital — mulai dari penugasan pembimbing, kelengkapan data peserta, absensi harian berbasis **QR Code**, pelaporan kegiatan, pengajuan izin/cuti, moderasi berita, hingga komunikasi dua arah.

> [!TIP]
> Absensi menggunakan **QR Code bertanda tangan digital** (`signed URL`) yang berlaku hanya **1 menit**, sehingga aman dari penyalahgunaan tautan.

> [!NOTE]
> Data yang tampil pada screenshot adalah **data dummy lokal** untuk keperluan pratinjau/portofolio. Seeder bawaan hanya membuat 4 akun demo.

---

<a id="fitur"></a>
## ✨ Fitur Utama

| Fitur | Deskripsi | Pengguna |
|---|---|---|
| 🔐 **Autentikasi & Role** | Login aman (Laravel Fortify) dengan 4 peran dan middleware akses | Semua |
| 👑 **Manajemen Pengguna** | CRUD akun semua peran, atur profil, dan penugasan pembimbing | Admin |
| 🧑‍🏫 **Penugasan Pembimbing** | Menentukan Pembimbing Instansi & Pembimbing Kominfo untuk tiap peserta | Admin |
| 🏢 **Manajemen Ruangan/Bidang** | CRUD data bidang, lokasi/tempat, dan kapasitas maksimal | Admin |
| 📰 **Manajemen Berita** | CRUD berita + moderasi status (`menunggu_persetujuan`, `diterbitkan`, `ditolak`) | Admin |
| 📨 **Surat Masuk Peserta** | Melihat daftar surat masuk, mengubah status, dan menghapus data | Admin |
| ⚙️ **Pengaturan Sistem** | Mengatur jam mulai/selesai absensi dan batas waktu pengajuan izin/cuti | Admin |
| 📝 **Kelengkapan Data Peserta** | Data diri, asal sekolah, jurusan, periode magang, unggah surat permohonan, persetujuan syarat | Peserta |
| 📅 **Kegiatan Harian** | CRUD laporan kegiatan harian lengkap dengan judul, deskripsi, tanggal, dan foto | Peserta |
| ✅ **Absensi QR Code** | Absensi harian dengan QR Code untuk satu peserta maupun massal, validasi jam & anti-absen ganda | Peserta & Pembimbing |
| 🏖️ **Izin / Cuti** | Pengajuan izin/cuti dengan tanggal, keterangan, dan bukti foto; ada batas waktu pengajuan | Peserta |
| 🖼️ **Ajukan Berita** | Peserta mengirim berita/foto; Admin memoderasi sebelum diterbitkan | Peserta & Admin |
| 💬 **Pesan Internal** | Percakapan dua arah antara peserta dengan Pembimbing Instansi dan Pembimbing Kominfo | Peserta & Pembimbing |
| 👤 **Profil & Statistik** | Halaman profil dengan counter dinamis (kegiatan, absensi, izin, sisa hari magang) serta edit profil & foto | Semua |
| 📱 **QR Generator** | Generate QR Code absensi peserta (single/massal) oleh Admin & Pembimbing | Admin & Pembimbing |

---

<a id="peran"></a>
## 👥 Peran & Hak Akses

<details open>
<summary><b>👑 Admin</b> — Pusat kendali aplikasi</summary>

<br>

- Melihat **dashboard** ringkasan sistem.
- Mengelola **pengguna** (CRUD) dan menugaskan **Pembimbing Instansi** serta **Pembimbing Kominfo** ke peserta melalui halaman *Assign Pembimbing*.
- Generate **QR Code absensi** peserta (satuan & massal).
- Mengelola **ruangan/bidang PKL**: bidang, tempat, kapasitas maksimal.
- Mengelola dan memoderasi **berita** peserta: setujui (`diterbitkan`), tolak (`ditolak`), atau kembalikan ke `menunggu_persetujuan`.
- Mengelola **surat masuk** peserta: melihat daftar, mengubah status, menghapus.
- Mengatur **pengaturan absensi** (jam mulai–selesai) dan **izin/cuti** (batas waktu pengajuan hari ini).
- Mengubah **profil** sendiri.

</details>

<details>
<summary><b>🎓 Peserta PKL</b> — Pengguna utama fitur PKL</summary>

<br>

Alur peserta:
1. **Login** → jika data belum lengkap diarahkan ke halaman *Lengkapi Data*.
2. **Melengkapi data**: nama, NISN, asal sekolah, kelas, jurusan, telepon, tanggal lahir, alamat, mulai & selesai magang, unggah surat permohonan (PDF), dan centang persetujuan.
3. Jika pembimbing belum ditugaskan, peserta melihat halaman **Menunggu Penempatan Pembimbing**.
4. Setelah pembimbing lengkap, peserta dapat mengakses:
   - **Dashboard** berisi detail Pembimbing Instansi (Guru/Dosen) dan Pembimbing Lapangan (Kominfo).
   - **Kegiatan Harian**: tambah, lihat detail, edit, hapus (dengan upload foto).
   - **Absensi**: absensi manual dalam rentang jam yang ditentukan + riwayat absensi.
   - **Absen via Scan**: halaman pemindai QR Code menggunakan kamera perangkat.
   - **Izin / Cuti**: ajukan izin dengan bukti foto (dibatasi deadline pengajuan).
   - **Ajukan Berita**: kirim judul, paragraf, dan foto untuk dimoderasi Admin.
   - **Pesan**: percakapan dengan Pembimbing Instansi dan Pembimbing Kominfo.
   - **Profil**: lihat ringkasan statistik dan edit data diri/foto.

</details>

<details>
<summary><b>🧑‍🏫 Pembimbing Instansi (Guru/Dosen)</b></summary>

<br>

- Melihat **dashboard** pembimbing instansi.
- Melihat **daftar peserta** bimbingan.
- Melihat **detail peserta**.
- **Generate QR Code absensi** peserta (URL bertanda tangan berlaku 1 menit).
- Mengirim dan membaca **pesan** dengan peserta.
- Mengelola **profil**.

</details>

<details>
<summary><b>🏢 Pembimbing Lapangan (Kominfo)</b></summary>

<br>

- Melihat **dashboard** pembimbing lapangan.
- Melihat **daftar peserta** bimbingan.
- Melihat **detail peserta**.
- **Generate QR Code absensi** peserta.
- Mengirim dan membaca **pesan** dengan peserta.
- Mengelola **profil**.

</details>

---

<a id="alur"></a>
## 🔄 Alur Kerja Sistem

```mermaid
flowchart TD
    A["Admin membuat akun pengguna"] --> B["Admin menugaskan Pembimbing Instansi & Kominfo"]
    B --> C["Peserta melengkapi data & mengunggah surat permohonan"]
    C --> D["Peserta mengakses dashboard dan fitur PKL"]
    D --> E["Kegiatan Harian: CRUD + foto"]
    D --> F["Izin/Cuti: tanggal, keterangan, bukti foto"]
    D --> G["Ajukan Berita"]
    G --> H{"Admin moderasi berita"}
    H -->|diterbitkan| I["Berita terbit"]
    H -->|ditolak| J["Berita ditolak"]
    D --> K["Pesan dengan Pembimbing Instansi & Kominfo"]
    L["Pembimbing membuat QR Code absensi"] --> M["QR dipindai perangkat peserta"]
    M --> N{"Tanda tangan valid & dalam jam absensi?"}
    N -->|Ya dan belum absen| O["Absensi tercatat: Hadir"]
    N -->|Tidak| P["Absensi ditolak dengan pesan"]
```

**Aturan penting absensi:**
- QR Code dibuat dengan `URL::temporarySignedRoute()` dan **kedaluwarsa dalam 1 menit**.
- Absensi hanya diterima jika waktu saat ini berada di antara `absensi_start_time` dan `absensi_end_time` (default 07:00–10:00 bila setting kosong).
- Peserta hanya bisa absen **satu kali per hari**; absensi ganda ditolak.
- Peserta dengan data belum lengkap atau belum punya pembimbing dibatasi oleh middleware `profile.complete` dan `pembimbing.assigned`.

---

<a id="data"></a>
## 🗄️ Struktur Data

```mermaid
erDiagram
    USERS ||--o| PESERTA : "memiliki profil"
    USERS ||--o| PEMBIMBING_INSTANSI : "profil pembimbing"
    USERS ||--o| PEMBIMBING_KOMINFO : "profil pembimbing"
    PEMBIMBING_INSTANSI ||--o{ PESERTA : "membimbing"
    PEMBIMBING_KOMINFO ||--o{ PESERTA : "membimbing"
    PESERTA ||--o{ KEGIATAN : "melaporkan"
    PESERTA ||--o{ ABSENSI : "mencatat"
    PESERTA ||--o{ IZIN_CUTI : "mengajukan"
    PESERTA ||--o{ BERITA : "mengirim"
    PESERTA ||--o{ SURAT_MASUK : "memiliki"
```

| Model | Fungsi |
|---|---|
| `User` | Akun login semua peran (`admin`, `peserta`, `pembimbing_instansi`, `pembimbing_kominfo`) |
| `Peserta` | Data peserta PKL: NISN, sekolah, jurusan, periode magang, pembimbing |
| `PembimbingInstansi` | Profil pembimbing guru/dosen: bidang, telepon, foto |
| `PembimbingKominfo` | Profil pembimbing lapangan/Kominfo: bidang, telepon, foto |
| `Ruangan` | Data bidang/ruangan: nama bidang, tempat, kapasitas maksimal |
| `Kegiatan` | Laporan kegiatan harian peserta + foto dokumentasi |
| `Absensi` | Riwayat kehadiran peserta (tanggal & status `Hadir`) |
| `IzinCuti` | Pengajuan izin/cuti peserta + bukti foto |
| `Berita` | Berita/pengumuman peserta dengan status moderasi |
| `SuratMasuk` | Surat masuk terkait peserta & status |
| `Message` | Pesan polimorfik antara peserta dan pembimbing |
| `Setting` | Pengaturan global: jam absensi & deadline izin/cuti |

---

<a id="teknologi"></a>
## 🛠️ Teknologi

| Komponen | Keterangan |
|---|---|
| **Framework** | Laravel 12 (PHP 8.2+) |
| **Autentikasi** | Laravel Fortify + middleware role kustom |
| **Frontend** | Blade + AdminLTE 3 + Bootstrap + Font Awesome + Flatpickr + SweetAlert2 |
| **Database** | MySQL / MariaDB |
| **QR Code** | `bacon/bacon-qr-code` (renderer SVG) + validasi signed URL |
| **Storage** | Laravel Filesystem (`storage:link`) untuk foto peserta, kegiatan, izin, berita, avatar, surat |

---

<a id="screenshot"></a>
## 🖼️ Screenshot Aplikasi

<details open>
<summary><b>Klik untuk membuka / menutup galeri screenshot</b></summary>

<br>

| Beranda Publik | Dashboard Admin |
|:---:|:---:|
| ![Beranda](docs/screenshots/01-beranda.jpg) | ![Dashboard Admin](docs/screenshots/02-admin-dashboard.jpg) |

| Manajemen Pengguna | Dashboard Peserta |
|:---:|:---:|
| ![Pengguna Admin](docs/screenshots/03-admin-pengguna.jpg) | ![Dashboard Peserta](docs/screenshots/04-peserta-dashboard.jpg) |

| Kegiatan Harian Peserta | Absen via Scan QR |
|:---:|:---:|
| ![Kegiatan](docs/screenshots/05-peserta-kegiatan.jpg) | ![Scan QR](docs/screenshots/06-peserta-absensi-scan.jpg) |

| Dashboard Pembimbing |
|:---:|
| ![Pembimbing](docs/screenshots/07-pembimbing-dashboard.jpg) |

</details>

---

<a id="instalasi"></a>
## 🚀 Instalasi & Menjalankan

**Prasyarat:** PHP >= 8.2 (disarankan 8.4), Composer, MySQL/MariaDB, web server (atau `php artisan serve`).

```bash
# 1. Clone repositori
git clone https://github.com/mohamadamirs/Sistem-Absensi-PKL.git
cd Sistem-Absensi-PKL

# 2. Install dependency PHP
composer install

# 3. Salin konfigurasi environment & generate key
cp .env.example .env
php artisan key:generate

# 4. Buat database (contoh via CLI)
mysql -u root -e "CREATE DATABASE laravel_kosongan;"

# 5. Sesuaikan kredensial di .env
#    DB_DATABASE=laravel_kosongan
#    DB_USERNAME=...
#    DB_PASSWORD=...

# 6. Jalankan migrasi + seeder akun demo
php artisan migrate --seed

# 7. Buat symlink storage publik
php artisan storage:link

# 8. Jalankan aplikasi
php artisan serve
```

Aplikasi dapat diakses di `http://127.0.0.1:8000`.

> [!IMPORTANT]
> Pastikan ekstensi PHP yang dibutuhkan Laravel & database aktif (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd` bila diperlukan). Jika foto/QR tidak tampil, jalankan ulang `php artisan storage:link`.

---

<a id="akun"></a>
## 🔑 Akun Demo (Seeder)

| Peran | Email | Password |
|---|---|---|
| 👑 Admin | `admin@example.com` | `password` |
| 🎓 Peserta | `peserta@example.com` | `password` |
| 🧑‍🏫 Pembimbing Instansi | `instansi@example.com` | `password` |
| 🏢 Pembimbing Lapangan (Kominfo) | `kominfo@example.com` | `password` |

> [!NOTE]
> Setelah login sebagai Admin, lengkapi data master (ruangan, akun pembimbing, penugasan pembimbing) agar peserta dapat menggunakan fitur PKL. Data dummy pada screenshot tidak disertakan di repositori.

---

<a id="catatan"></a>
## 💡 Catatan & Troubleshooting

<details>
<summary><b>Klik untuk melihat tips troubleshooting</b></summary>

<br>

- **Halaman error 500 setelah clone** → cek `.env` (DB, `APP_KEY`), jalankan `php artisan key:generate`, `php artisan migrate`, dan `php artisan config:clear`.
- **Foto/berkas tidak muncul** → jalankan `php artisan storage:link` dan cek permission folder `storage/` serta `bootstrap/cache/`.
- **QR Code tidak valid/kedaluwarsa** → QR hanya berlaku 1 menit; minta pembimbing generate ulang.
- **Absensi ditolak di luar jam** → sesuaikan jam absensi di menu **Admin → Pengaturan → Absensi**.
- **Izin/cuti hari ini ditolak** → pengajuan untuk hari ini harus dilakukan sebelum jam deadline pada **Admin → Pengaturan → Izin/Cuti**.
- **Ikon/tampilan kurang rapi** → beberapa aset (AdminLTE/Font Awesome/Poppins) dimuat melalui CDN, pastikan koneksi internet tersedia.

</details>

---

<div align="center">

Dibuat dengan ❤️ menggunakan **Laravel 12**

[⬆️ Kembali ke Daftar Isi](#daftar-isi)

</div>
