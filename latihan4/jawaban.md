# Latihan 4: Eksperimen dan Timeout

## Dasar: Manipulasi di DevTools
Langkah: login di `rbac/login.php`, buka F12 > Application > Cookies, lalu
(a) ubah nilai `PHPSESSID`, refresh; (b) hapus cookie `PHPSESSID`, refresh.

**Hasil dan penjelasan**
- **Ubah nilai `PHPSESSID`:** browser mengirim ID yang tidak dikenal server. Karena
  `session.use_strict_mode = 1`, PHP menolak ID itu dan membuat ID baru. `$_SESSION` kosong,
  `$_SESSION['login']` tidak ada, sehingga aplikasi mengarahkan kembali ke halaman login.
  (Tanpa strict mode, PHP akan memakai ID buatan klien dan itu membuka celah session fixation.)
- **Hapus cookie `PHPSESSID`:** browser tidak mengirim ID apa pun. Server membuat session baru
  yang kosong, jadi hasilnya sama: dianggap belum login dan diarahkan ke login.
- **Kesimpulan:** status login hanya "menempel" pada session ID. Siapa pun yang memegang ID
  yang valid dianggap pemilik akun, jadi ID harus dijaga (HttpOnly, Secure, regenerate, timeout).

## Menengah: Idle timeout 2 menit
Sudah diterapkan di `inc/auth.php` (`Auth::IDLE_TIMEOUT = 120`). Jika lebih dari 2 menit tidak
ada request, session dihancurkan dan pengguna diarahkan ke `rbac/login.php?expired=1`
dengan pesan **"Sesi Anda berakhir"**.

## Tantangan: Fingerprint sederhana
Sudah diterapkan di `Auth::masuk()` (menyimpan `hash('sha256', User-Agent)`) dan
`Auth::mulai()` (membandingkan tiap request; beda berarti logout paksa).

**Kelemahan:**
1. User-Agent bisa dipalsukan. Penyerang yang mencuri session ID cukup menyalin User-Agent korban,
   dan itu sering ikut bocor bersama ID, sehingga proteksinya lemah.
2. Banyak pengguna memakai browser dan perangkat yang sama, sehingga User-Agent sangat umum
   dan tidak unik.
3. False positive: browser yang diperbarui otomatis mengubah User-Agent, pengguna ikut ter-logout
   padahal sah.
4. Tidak melindungi dari XSS yang berjalan di browser korban sendiri (User-Agent-nya tetap sama).
5. Menambah data yang dilacak per pengguna (isu privasi). Fingerprint sebaiknya pelengkap,
   bukan pengganti HTTPS, HttpOnly, dan regenerate ID.
