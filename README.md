# Latihan Session dan Cookie (Pertemuan 8)

Kumpulan seluruh latihan pada materi **Session dan Cookie** (PHP native + MySQL/PDO).

## Cara menjalankan (XAMPP)
1. Salin folder ini ke `C:\xampp\htdocs\latihan-session-cookie`.
2. Start **Apache** dan **MySQL** di XAMPP.
3. Di phpMyAdmin (tab SQL), jalankan isi `database.sql`.
4. Buka `http://localhost/latihan-session-cookie/seed.php` sekali untuk membuat akun.
5. Buka halaman latihan sesuai tabel di bawah.

Akun: `admin/admin123`, `editor/editor123`, `viewer/viewer123`.

## Peta latihan

| Latihan | Isi | File |
|---|---|---|
| 1 | Konsep session (jawaban tertulis) | `latihan1/jawaban.md` |
| 2 | Counter kunjungan + reset | `latihan2/counter.php` |
| 2 | Keranjang belanja di session | `latihan2/cart.php` |
| 2 | Flash message saat login gagal | `rbac/login.php`, `inc/auth.php` (`flash_set`, `flash_get`) |
| RBAC | Pembatasan akses berbasis role (`admin.php`, `editor.php`, `beranda.php`) | folder `rbac/` |
| RBAC (tantangan) | Class `Auth` dengan `wajibLogin()` dan `wajibRole()` | `inc/auth.php` |
| 3 | Pilihan tema (cookie 30 hari, tombol reset) | `latihan3/tema.php`, `halaman_lain.php` |
| 3 | Sapaan pengunjung + `htmlspecialchars()` | `latihan3/sapaan.php` |
| 3 | Banner persetujuan cookie (1 tahun) | `latihan3/consent.php` |
| 4 | Manipulasi DevTools (jawaban tertulis) | `latihan4/jawaban.md` |
| 4 | Idle timeout 2 menit, pesan "Sesi Anda berakhir" | `inc/auth.php` (`IDLE_TIMEOUT`), `rbac/login.php` |
| 4 | Fingerprint User-Agent + kelemahannya | `inc/auth.php`, `latihan4/jawaban.md` |
| 5 | Audit keamanan: celah, ancaman, perbaikan | `latihan5/audit.md`, `rentan.php`, `aman.php` |
| Latihan akhir | Counter login memakai cookie | `counter_login/counter_cookie.php` |
| Latihan akhir (tantangan) | Counter login di database + perbandingan | `counter_login/counter_db.php`, `perbandingan.md` |
| Tugas mandiri | Login, role, dan session aman pada CRUD Tugas 1 | folder `tugas-mandiri-crud/` |

## Kebijakan akses (RBAC)
| Halaman | Admin | Editor | Viewer |
|---|:-:|:-:|:-:|
| `beranda.php` | ✓ | ✓ | ✓ |
| `editor.php` | ✓ | ✓ | ✗ |
| `admin.php` | ✓ | ✗ | ✗ |

Admin boleh membuka `editor.php` (pilihan kebijakan).

## Fitur keamanan
`session_regenerate_id(true)` saat login, cookie HttpOnly/SameSite/Secure (otomatis di HTTPS),
`use_strict_mode`, `use_only_cookies`, idle timeout, logout tuntas, cek role di server,
prepared statement, `password_hash`, dan escape output.
