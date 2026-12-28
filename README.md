## KELOMPOK 7 - APLIKASI PENDAFTARAN SEMINAR

## Disusun oleh:
1. Asmoro Nur Husein (2503020004)
2. Igo Ilham Ramadhan (250102016)
3. Nella Aulia Putri (250202024)

## Deskripsi Aplikasi:
*Sistem Pendaftaran Seminar* adalah aplikasi web yang dirancang untuk mempermudah pengelolaan acara serta pendaftaran peserta seminar di lingkungan kampus secara terpusat. Aplikasi ini menggantikan pencatatan manual menjadi alur digital yang terstruktur, mulai dari publikasi katalog seminar, pendaftaran seminar beserta perhitungan biaya dan kuota secara otomatis, hingga pencetakan bukti transaksi.

Aplikasi ini dibangun menggunakan *PHP Native*, *MySQL*, *HTML*, *CSS Native*, dan *JavaScript Native* dengan pembagian hak akses untuk dua peran pengguna:
1. *Peserta (User):* Dapat melihat katalog seminar aktif (gratis maupun berbayar) beserta jadwal, poster, dan kuota. Selain itu user dapat melakukan registrasi dan login, mendaftar satu atau beberapa seminar dalam satu transaksi, serta melihat dan mencetak bukti transaksi.
2. *Administrator (Admin):* Memiliki halaman khusus yang dilindungi autentikasi admin untuk mengelola data seminar (tambah, lihat, ubah, dan hapus seminar) serta memantau seluruh data transaksi dan rincian pendaftaran peserta.

## Pembagian Tugas:
1. Semua (kondisional):
    - Style.css
    - Script.js
    - README.md
2. Igo Ilham Ramadhan: 
    - Koneksi
    - Buat admin
    - Login
    - Proses Login
    - Registrasi
    - Proses Registrasi
    - Admin/Auth
3. Nella Aulia Putri:
    - Admin/Data
    - Admin/Tambah Seminar
    - Admin/Proses Tambah Seminar
    - Admin/Edit Seminar
    - Admin/Proses Edit Seminar
    - Admin/Hapus Seminar
    - Index (Bagian halaman utama atau katalog seminar)
4. Asmoro Nur Husein:
    - Transaksi
    - Proses Transaksi
    - Detail Transaksi
    - Admin/Transaksi Admin
    - Admin/Detail Transaksi
    - Auth
    - Logout

## Cara Instalasi
**Prasyarat:** Web server lokal dengan PHP dan MySQL (seperti *Laragon* atau *XAMPP*).
1. **Unduh / Clone repository**  
   Buka terminal di direktori web server lokal (`C:\laragon\www\` untuk Laragon atau `C:\xampp\htdocs\` untuk XAMPP), lalu jalankan:
   **git clone https://github.com/igoilhamramadhan-oss/seminar.git**

2. **Jalankan server lokal**  
   Buka Laragon atau XAMPP, lalu aktifkan layanan **Apache** dan **MySQL**.

3. **Import database (`database/db_seminar.sql`)**  
   Buka **phpMyAdmin** atau **HeidiSQL**, lalu langsung *import* file `database/db_seminar.sql`.

4. **Sesuaikan koneksi database (jika perlu)**  
   Buka file `config/koneksi.php` dan sesuaikan parameter berikut jika konfigurasi MySQL lokal berbeda:
   * `$host` = `"localhost"`
   * `$username` = `"root"`
   * `$password` = `""` *(kosong)*
   * `$database` = `"db_seminar"`

5. **Buka aplikasi di browser**  
   Akses URL berikut sesuai nama folder `seminar` : **http://localhost/seminar/**
    **Akun Uji Coba:**
        - Nama Lengkap  : Administrator Kelompok 7
        - Username      : admin
        - Password      : admin123
        - Role          : Admin