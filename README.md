# StudyTrack — Study Task Manager

StudyTrack adalah aplikasi web berbasis PHP Native dan MySQL yang dirancang untuk membantu pengguna mengelola dan memantau tugas akademik.

## Teknologi yang Digunakan
- HTML5
- CSS3
- JavaScript
- PHP Native
- MySQL
- XAMPP

## Fitur Aplikasi

### Admin
- Login dan logout admin.
- Melihat dashboard.
- Menambah, melihat, mengedit, dan menghapus tugas.
- Melihat kalender tugas.
- Memantau progres pengerjaan tugas.
- Mengubah password admin.

### Visitor
- Melihat halaman beranda.
- Melihat informasi tentang StudyTrack.
- Melihat panduan penggunaan aplikasi.

## Struktur Folder

```text
StudyTrack/
├── assets/
│   └── css/
├── includes/
├── pages/
├── visitor/
├── index.php
├── login.php
├── logout.php
└── studytrack_db.sql
```

## Cara Menjalankan Aplikasi

1. Install dan jalankan XAMPP.
2. Aktifkan Apache dan MySQL.
3. Letakkan folder `studytrack` di dalam folder `htdocs`.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Buat database dengan nama `studytrack_db`.
6. Import file `studytrack_db.sql` ke database tersebut.
7. Buka aplikasi melalui browser:

   `http://localhost/studytrack/`

## Catatan

Aplikasi ini dibuat sebagai proyek Ujian Akhir Semester (UAS) mata kuliah Pemrograman Web Dinamis.
