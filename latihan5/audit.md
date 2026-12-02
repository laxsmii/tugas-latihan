# Latihan 5: Audit Keamanan

Kode awal ada di `rentan.php`, hasil perbaikan ada di `aman.php`.

| No | Celah | Ancaman | Perbaikan |
|---|---|---|---|
| 1 | Kredensial hard-coded (`admin`/`123`), password plaintext, dan perbandingan longgar `==` | Siapa pun yang membaca kode tahu password-nya. `==` bisa menimbulkan hasil tak terduga (type juggling) | Simpan user di DB dengan `password_hash()`, cek dengan `password_verify()`; bandingkan dengan `===` |
| 2 | Tidak ada `session_regenerate_id(true)` setelah login | Session fixation: penyerang memaksa korban memakai ID yang sudah ia ketahui | Panggil `session_regenerate_id(true)` setelah login berhasil, aktifkan `use_strict_mode` |
| 3 | Role disimpan di cookie (`role=admin`) | Pengguna bisa mengubah cookie menjadi `admin` lewat DevTools (privilege escalation) | Simpan role di `$_SESSION` (diambil dari DB), jangan di cookie |
| 4 | Cookie tanpa HttpOnly/Secure/SameSite, berlaku 1 tahun | Dapat dicuri lewat XSS atau sniffing HTTP, dikirim lintas situs (CSRF), dan bertahan terlalu lama | Set `httponly`, `secure`, `samesite`, dan umur seperlunya |
| 5 | `echo $_GET['nama']` tanpa escape | XSS: skrip penyerang berjalan di browser korban dan bisa mencuri data | `htmlspecialchars($_GET['nama'] ?? '', ENT_QUOTES, 'UTF-8')` |
| 6 | `$_POST['user']` dan `$_POST['pass']` dipakai tanpa `isset`/validasi | Warning "Undefined index", logika tidak terduga, dan input tak tervalidasi | Pakai `??`, `trim()`, dan validasi input kosong |
| 7 | (Tambahan) Tidak ada pembatasan percobaan login | Brute force password | Batasi percobaan login (rate limiting) atau penundaan setelah gagal |
