# Aplikasi PHP Modular

## Menjalankan aplikasi di XAMPP

1. Pastikan Apache dan MySQL berjalan di XAMPP.
2. Buka `http://localhost/lab9_php_modular/`.
3. Pilih **Login / Setup**, lalu buat akun administrator pertama. Database `lab9_php_modular` dan tabel `users` dibuat otomatis saat halaman setup/login pertama kali dibuka.
4. Login dan gunakan menu **Pengguna** untuk operasi CRUD.

Kredensial database default mengikuti konfigurasi XAMPP (`127.0.0.1:3306`, pengguna `root`, kata sandi kosong). Jika berbeda, atur environment variable `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASSWORD`.

Kata sandi akun harus berukuran 10-72 byte.

## URL rewrite

File `.htaccess` memakai `mod_rewrite` Apache. Pada `C:\xampp\apache\conf\httpd.conf`, pastikan baris `LoadModule rewrite_module modules/mod_rewrite.so` tidak diawali `#`, dan direktori `C:\xampp\htdocs` mengizinkan `AllowOverride All`. Setelah mengubah konfigurasi, restart Apache.

Contoh rute: `/home`, `/profil`, `/kontak`, `/pengguna`, `/login`, dan `/setup`. Rute edit/hapus pengguna menggunakan `/pengguna/{id}/edit` dan `/pengguna/{id}/hapus`. Rute yang tidak terdaftar menampilkan halaman 404.

## Library function

`helpers/functions.php` menyediakan `formatRupiah()`, `hitungDiskon()`, `validasiEmail()`, dan `ringkasTeks()`. Contoh pemakaian ada di halaman Home, Profil, dan Kontak.
