# Lab9Web.

# Lab9Web.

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


<img width="1417" height="827" alt="Hasil 6 2" src="https://github.com/user-attachments/assets/03af166b-4b0a-4dbe-9567-bada417b02a8" />
<img width="1445" height="774" alt="Hasil 6 1" src="https://github.com/user-attachments/assets/dcb4f747-cb9b-481f-8abb-0d90a3bdd621" />
<img width="1435" height="815" alt="Hasil 5" src="https://github.com/user-attachments/assets/d05a50e6-25c3-484a-b534-9427d05e0192" />
<img width="1600" height="745" alt="Hasil 4" src="https://github.com/user-attachments/assets/d3d4da1d-1e5e-4811-b569-0b40907833db" />
<img width="1411" height="826" alt="Hasil 3" src="https://github.com/user-attachments/assets/6d7e1974-3e0a-4578-ad21-db4801730764" />
<img width="1442" height="790" alt="hasil 2" src="https://github.com/user-attachments/assets/51362123-bf31-4c45-814e-38dc5231ba47" />
<img width="1415" height="796" alt="Hasil 1" src="https://github.com/user-attachments/assets/adfeae4e-ea08-46ed-9a88-67b576bca170" />
<img width="985" height="759" alt="gambar 6" src="https://github.com/user-attachments/assets/fd363e8e-cbb4-4de5-982b-f1664e06275b" />
<img width="978" height="756" alt="gambar 5" src="https://github.com/user-attachments/assets/b31bef94-fa99-4186-b93b-25663b211c12" />
<img width="967" height="763" alt="gambar 4" src="https://github.com/user-attachments/assets/6336c468-fc72-44d6-b00f-d777296a1e20" />
<img width="971" height="765" alt="gambar 3" src="https://github.com/user-attachments/assets/c38efc01-a48b-4d4f-9f5d-60ced7140303" />
<img width="987" height="792" alt="gambar 2" src="https://github.com/user-attachments/assets/19627673-4da2-4415-a389-baeca1eca846" />
<img width="985" height="759" alt="gambar 1" src="https://github.com/user-attachments/assets/e77b857b-0896-4bf5-b93e-652275516378" />
<img width="993" height="759" alt="gambar 1 2" src="https://github.com/user-attachments/assets/3a9b6fc1-a401-4a52-a402-940db5f2c618" />
<img width="1434" height="822" alt="Hasil 6" src="https://github.com/user-attachments/assets/ce0f7387-ff7c-4a6a-bd20-49278b899b2f" />
<img width="1449" height="835" alt="Hasil 6 3" src="https://github.com/user-attachments/assets/bf87bc14-96b6-4a30-b2a9-a5b086570022" />
