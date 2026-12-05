# 🎓 Sistem Penerimaan Peserta Didik Baru (PPDB)
### SMK PGRI 2 Ponorogo

Sistem Informasi Penerimaan Peserta Didik Baru (PPDB) berbasis web yang dikembangkan menggunakan **PHP Native** dan **Bootstrap 5**. Aplikasi ini dirancang untuk memudahkan calon peserta didik baru melakukan pendaftaran secara online, memeriksa status pendaftaran, serta mencetak bukti pendaftaran secara instan dan rapi.

---

## 📂 Struktur Direktori Proyek

Repositori ini memiliki struktur folder sebagai berikut:

```text
ppdb/
│
├── config/
│   └── koneksi.php      # Konfigurasi koneksi database MySQL
├── cek_status.php       # Halaman pencarian status pendaftaran & cetak bukti (Print Ready)
├── daftar.php           # Halaman formulir pendaftaran online dengan validasi & event handling
└── index.php            # Halaman utama (Landing Page) & informasi 9 kompetensi keahlian
```

---

## 🛠️ Teknologi yang Digunakan

* **Backend:** PHP Native (Procedural / Object-Oriented)
* **Database:** MySQL / MariaDB (`db_ppdb`)
* **Frontend Framework:** Bootstrap 5.3.3 & Bootstrap Icons
* **Animasi & UI/UX:** AOS (Animate On Scroll) & Google Fonts (Plus Jakarta Sans)
* **JavaScript:** Native JS untuk Event Handling (`oninput`, `onkeyup`, `onchange`, `onsubmit`, `onclick`) dan Modal Konfirmasi.

---

## 🎓 9 Kompetensi Keahlian (Jurusan) Unggulan

Sistem ini mendukung pendaftaran untuk 9 program kejuruan resmi di SMK PGRI 2 Ponorogo:

1. **DKV** - Desain Komunikasi Visual
2. **RPL** - Rekayasa Perangkat Lunak
3. **TAB** - Teknik Alat Berat
4. **TBKR** - Teknik Bodi Kendaraan Ringan
5. **TKR** - Teknik Kendaraan Ringan
6. **TKJ** - Teknik Komputer dan Jaringan
7. **TP** - Teknik Pemesinan
8. **TPL** - Teknik Pengelasan
9. **TSM** - Teknik Sepeda Motor

---

## 🚀 Fitur Utama Sistem

* **Landing Page Interaktif (`index.php`):** Menampilkan informasi sekolah, statistik pendaftar secara *real-time*, profil 9 kompetensi keahlian dengan efek *hover*, serta galeri prestasi sekolah.
* **Formulir Pendaftaran Online (`daftar.php`):** 
  * Validasi input di sisi klien (Bootstrap Validation & JS) dan sisi server (PHP).
  * Pencegahan duplikasi data berdasarkan **NISN** unik.
  * Fitur Event Handling lengkap (`oninput`, `onkeyup`, `onchange`, `onsubmit`, `onclick`).
  * Konfirmasi data menggunakan *Bootstrap Modal* interaktif sebelum data disimpan ke database.
* **Cek Status & Cetak Bukti (`cek_status.php`):**
  * Pencarian data pendaftaran secara instan menggunakan NISN.
  * Fitur cetak bukti pendaftaran (*Print Ready*) yang dioptimalkan agar pas tercetak rapi dalam **1 halaman kertas penuh**.

---

## ⚙️ Panduan Instalasi & Penggunaan Lokal

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer lokal Anda:

1. **Clone Repositori Ini:**
   ```bash
   git clone https://github.com/justcallmeputri/ppdb.git
   ```
2. **Pindahkan Folder:**
   Letakkan folder `ppdb` ke dalam direktori server lokal Anda (Contoh: `C:/xampp/htdocs/ppdb/`).
3. **Konfigurasi Database:**
   * Buka *phpMyAdmin* di browser (`http://localhost/phpmyadmin`).
   * Buat database baru dengan nama `db_ppdb`.
   * Buat tabel dengan nama `pendaftaran` yang mencakup kolom:
     * `id` (INT, Primary Key, Auto Increment)
     * `nama_lengkap` (VARCHAR)
     * `nisn` (VARCHAR, Unique)
     * `tempat_lahir` (VARCHAR)
     * `tanggal_lahir` (DATE)
     * `jenis_kelamin` (VARCHAR)
     * `alamat` (TEXT)
     * `asal_sekolah` (VARCHAR)
     * `no_hp` (VARCHAR)
     * `jurusan` (VARCHAR)
     * `tanggal_daftar` (TIMESTAMP / DATETIME)
4. **Sesuaikan Koneksi Database:**
   Periksa file `config/koneksi.php` dan pastikan konfigurasi host, username, dan password database Anda sudah sesuai (default XAMPP: host `localhost`, user `root`, password ``).
5. **Jalankan Aplikasi:**
   Buka browser dan akses URL:
   ```text
   http://localhost/ppdb/index.php
   ```

---

## 👥 Kontributor & Pengembang

* **Pengembang Utama:** [justcallmeputri](https://github.com/justcallmeputri)
* **Instansi:** SMK PGRI 2 Ponorogo

---

© 2026 Panitia PPDB SMK PGRI 2 Ponorogo. All Rights Reserved.