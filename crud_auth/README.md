# CRUD + Login, Role (RBAC), dan Session Aman (PHP native + MySQL)

## Cara menjalankan (XAMPP + VS Code)
1. Salin folder `crud_auth` ke `C:\xampp\htdocs\`.
2. Buka folder itu di VS Code, nyalakan Apache dan MySQL di XAMPP.
3. Buka phpMyAdmin, tab SQL, jalankan isi `database.sql`.
4. Buka `http://localhost/crud_auth/seed.php` sekali, lalu HAPUS `seed.php`.
5. Buka `http://localhost/crud_auth/login.php`.

## Akun awal
| Username | Password  | Role   |
|----------|-----------|--------|
| admin    | admin123  | admin  |
| editor   | editor123 | editor |
| viewer   | viewer123 | viewer |

## Matriks akses (kebijakan RBAC)
| Halaman                | Admin | Editor | Viewer |
|------------------------|:-----:|:------:|:------:|
| index.php (lihat data) |  ✓    |   ✓    |   ✓    |
| tambah.php, edit.php   |  ✓    |   ✓    |   ✗    |
| hapus.php              |  ✓    |   ✗    |   ✗    |

## Fitur keamanan
- Password di-hash (`password_hash` / `password_verify`), query pakai prepared statement.
- `session_regenerate_id(true)` saat login (anti session fixation).
- Cookie session: HttpOnly, Secure (otomatis di HTTPS), SameSite=Lax, `use_strict_mode`, `use_only_cookies`.
- Timeout idle 15 menit dan timeout absolut 1 jam (ubah di `auth.php`).
- Logout tuntas: kosongkan `$_SESSION`, hapus cookie, `session_destroy()`.
- Cek role di server pada setiap halaman (`wajibRole()`), bukan hanya menyembunyikan tombol.
- Hapus lewat POST + token CSRF; output di-escape dengan `htmlspecialchars` (anti XSS).

## Menyesuaikan dengan CRUD Tugas 1
Ganti tabel `items` dan field di `index.php`, `tambah.php`, `edit.php`, `hapus.php`
dengan tabel milikmu. Bagian `require 'auth.php'; wajibRole([...]);` di baris atas tiap file tetap sama.

## Ide untuk demo
Login sebagai tiga role. Coba buka `hapus.php` sebagai viewer (muncul 403).
Ubah `IDLE_TIMEOUT` jadi 120 untuk menunjukkan idle timeout.
