# PHP Login Register

Fitur : register, login, logout, session.  
Database : MySQL tabel `users`.  
Keamanan : password terenkripsi `password_hash`, CSRF token, prepared statement.

## Instalasi
1. Buat database : `php_auth`.
2. Import `sql/users.sql`.
3. Sesuaikan `config/database.php`.
4. Set DocumentRoot ke folder `public/` atau akses file di `public/`.
5. Buka `http://localhost/` untuk mencoba.

## Catatan
- Username unik.
- Password minimal 6 karakter.
- Token CSRF aktif untuk form POST.
