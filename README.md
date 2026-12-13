# Perpustakaan — Praktikum PBO Pertemuan 07

Proyek PHP 8.0+ ini memakai Composer 2 untuk memuat kelas dan trait secara otomatis. Demo menyimulasikan satu peminjaman tanpa database.

## Editor Lab Sheet

Salin seluruh isi `editor/Praktikum-07.php` ke editor, lalu klik **Cek Otomatis**. File mandiri ini tidak memerlukan Composer. Tombol Jalankan dapat menghasilkan layar kosong karena file tersebut hanya berisi definisi trait dan kelas.

## Menjalankan proyek

Buka Terminal Laragon di folder yang berisi composer.json. Jalankan perintah berikut.

```sh
composer install
php index.php
php uji.php
git log --oneline
```

Untuk melihat demo di browser, jalankan `php -S localhost:8000`, lalu buka http://localhost:8000/. Tekan Ctrl+C untuk menghentikannya. Folder vendor dibuat oleh Composer dan diabaikan Git melalui .gitignore.

## Cara kerja

- Composer memetakan awalan namespace `App\` ke `src/`. Contohnya, `App\Models\Buku` dimuat dari `src/Models/Buku.php`. Program utama cukup memuat `vendor/autoload.php` satu kali.
- `src/Traits/Timestampable.php` berisi properti privat createdAt dan dua method yang dipakai bersama oleh Buku dan Anggota. Trait menghindari pengulangan kode tanpa mengharuskan kedua kelas memiliki induk yang sama.
- Setiap objek memiliki waktu tersendiri. Sebelum touch() dipanggil, getCreatedAt() mengembalikan null. Setiap pemanggilan touch() mencatat waktu saat itu. Demo menggunakan WIB.
- `src/Services/Peminjaman.php` menerima objek Anggota dan Buku. Contoh hasilnya adalah “Andi meminjam buku "Laskar Pelangi".”
- `uji.php` menguji versi editor dan versi Composer secara berdampingan. File editor dimuat tersendiri hanya untuk membandingkan kedua versi. Aplikasi utama tidak memuat file editor.

## Penjelasan demo

Panggil touch() pada Buku saja dan periksa getCreatedAt() milik Anggota. Nilainya masih null karena yang digunakan bersama adalah kode trait, sedangkan data waktunya disimpan oleh setiap objek. Setelah Anggota juga memanggil touch(), kedua objek memiliki catatan waktu.
