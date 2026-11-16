# Inventaris Sekolah

Sistem inventaris dan peminjaman barang sekolah berbasis PHP dan MySQL dengan hak akses admin dan siswa.

> **Jenis proyek:** Praktikum / Tugas Kuliah

## Ringkasan

Inventaris Sekolah adalah aplikasi pengelola barang dan peminjaman yang saya bangun sebagai tugas praktikum. Aplikasi ini mencatat data barang sekolah beserta jumlah dan kondisinya, lalu melacak peminjaman barang oleh siswa sampai barang dikembalikan. Kontrol akses dibedakan berdasarkan peran, yaitu admin untuk mengelola barang dan peminjaman, serta siswa untuk mengajukan peminjaman. Data disimpan di MySQL dengan prepared statement, dan status login dijaga melalui session PHP.

## Fitur

- Login dan registrasi dengan verifikasi `password_verify` serta pemilihan peran admin atau siswa saat pendaftaran (`login.php`, `register.php`).
- Kontrol akses berbasis peran melalui fungsi `requireLogin()`, `requireAdmin()`, dan `requireGuest()` (`auth.php`).
- Daftar barang dengan kode, jumlah, kondisi, dan keterangan, beserta aksi ubah dan hapus khusus admin (`index.php`).
- Tambah dan ubah barang dengan validasi kode barang agar tidak ganda (`tambah.php`, `edit.php`).
- Siswa hanya dapat meminjams barang yang jumlahnya tersedia dan kondisinya Baik (`pinjam.php`).
- Proses pengembalian oleh admin yang memperbarui kondisi barang, menambah stok, dan mencatat tanggal pengembalian (`kembali.php`).
- Daftar peminjaman lengkap dengan status Dipinjam, Dikembalikan, atau Terlambat (`peminjaman.php`).
- Riwayat peminjaman pribadi per siswa serta pembaruan status otomatis lewat skrip cron (`riwayat.php`, `cron_status.php`).

## Teknologi

![PHP](https://img.shields.io/badge/PHP-777BB4%20warna?style=for-the-badge&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-4479A1%20warna?style=for-the-badge&logo=mysql)
![HTML](https://img.shields.io/badge/HTML-E34F26%20warna?style=for-the-badge&logo=html5)
![CSS](https://img.shields.io/badge/CSS-1572B6%20warna?style=for-the-badge&logo=css3)
![Session](https://img.shields.io/badge/Session-4F5D95%20warna?style=for-the-badge)

## Cara Menjalankan

Aplikasi ini berjalan di lingkungan XAMPP dengan PHP dan MySQL lokal.

1. Salin/duplikasi folder ke `C:\xampp\htdocs\project-miniineventaris\`
2. Jalankan Apache + MySQL dari XAMPP Control Panel
3. Buka http://localhost/phpmyadmin, buat database dengan nama `inventaris_sekolah`, lalu buat database secara manual sesuai tabel yang dipakai di kode. Repo ini tidak menyertakan berkas `.sql` yang dapat diimport.
4. Sesuaikan kredensial di `config.php` (host, user, password, nama database)
5. Buka http://localhost/project-miniineventaris/ di browser

Tabel yang dipakai di kode: `users`, `barang`, `peminjaman`.

## Struktur Proyek

```
project-miniineventaris/
├── auth.php
├── config.php
├── cron_status.php
├── edit.php
├── hapus.php
├── index.php
├── kembali.php
├── login.php
├── logout.php
├── peminjaman.php
├── pinjam.php
├── register.php
├── riwayat.php
├── style.css
└── tambah.php
```

## Catatan

- Kredensial database ditulis langsung di `config.php` dengan user `root` dan password kosong (default XAMPP). Untuk deployment nyata, kredensial sebaiknya dipindahkan ke environment variable atau file konfigurasi di luar repo.
- Pendaftaran mandiri mengizinkan pemilihan peran admin maupun siswa. Untuk penggunaan produksi, pemilihan peran saat pendaftaran sebaiknya dibatasi.
- `cron_status.php` adalah endpoint yang dijalankan terjadwal (cron job) untuk menandai peminjaman yang melewati tanggal kembali sebagai Terlambat. Endpoint ini tidak dilindungi autentikasi.
- Halaman `index.php` menampilkan data barang tanpa escaping keluaran ke HTML. Untuk penggunaan produksi, keluaran sebaiknya di-escape.

## Lisensi

MIT License — lihat [LICENSE](LICENSE)
