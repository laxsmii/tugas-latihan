# Latihan 1: Konsep Session

## Dasar: Temukan cookie session
Cara: buka situs berbasis PHP (contoh: `http://localhost/tugasmandiri/latihan-session-cookie/latihan2/counter.php`),
buka DevTools (klik kanan lalu Inspect), pilih **Application > Cookies**.

| Item | Hasil pengamatan |
|---|---|
| Nama cookie sesi | `PHPSESSID` |
| Nilai | `uvj4nlvm...` (string acak 26 karakter, berbeda tiap sesi) |
| Expires | `Session` (hilang saat browser ditutup) |
| HttpOnly / SameSite | HttpOnly: tidak tercentang, SameSite: kosong (halaman ini memakai `session_start()` bawaan PHP tanpa pengaturan tambahan) |

## Menengah: Klasifikasi data

| Data | Penyimpanan terbaik | Alasan |
|---|---|---|
| Tema gelap | **Cookie** | Preferensi tidak sensitif, perlu bertahan antar kunjungan. |
| Isi keranjang | **Session** (atau database jika harus bertahan lintas perangkat) | Data sementara per pengunjung, tidak perlu dibaca JavaScript. |
| Password | **Database** (di-hash dengan `password_hash`) | Tidak boleh di session atau cookie. Cukup diverifikasi saat login. |
| Jumlah kunjungan | **Cookie** untuk pengunjung anonim, **database** jika harus akurat per user | Cookie bisa diubah pengguna, database lebih dapat dipercaya. |
| Role user | **Database** sebagai sumber data, disalin ke **session** saat login | Jika di cookie, pengguna bisa mengubahnya menjadi `admin`. |

## Tantangan: Mengapa keranjang tamu sering hilang saat browser ditutup, tetapi tetap ada setelah login?
1. Pengunjung tamu: keranjang disimpan di `$_SESSION`. Server menyimpannya di file `sess_<ID>`
   dan memberi browser cookie `PHPSESSID`.
2. Cookie session dibuat tanpa `Expires` (`lifetime = 0`), jadi **dibuang browser saat ditutup**.
   Saat dibuka lagi, browser tidak membawa ID lama. Server membuat session baru yang kosong,
   sedangkan data lama menjadi yatim di server dan akhirnya dihapus garbage collector.
3. Setelah login, aplikasi mengenali pengguna lewat akunnya (`user_id`), bukan hanya lewat ID session.
   Keranjang disimpan di **database** yang terhubung ke akun, atau di **cookie persisten**
   (punya `Expires`). Saat login berikutnya, data itu dibaca kembali dan digabung ke keranjang
   di session. Karena itu keranjang tetap ada walaupun browser pernah ditutup.