# Counter Login: Cookie vs Database

| Aspek | Cookie (`counter_cookie.php`) | Database (`counter_db.php`) |
|---|---|---|
| Lokasi data | Browser pengguna | Server (tabel `users.jumlah_login`) |
| Keamanan | Dapat diubah pengguna lewat DevTools (mis. jadi 9999) | Hanya server yang bisa mengubah |
| Akurasi | Hitungan per browser, bukan per user; hilang jika cookie dihapus atau ganti browser | Akurat per user di semua perangkat |
| Cocok untuk | Data tidak penting (preferensi, demo) | Data yang harus dipercaya (statistik, audit) |

Kesimpulan: untuk jumlah login yang benar-benar dapat diandalkan, simpan di database per user.
