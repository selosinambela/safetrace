# Skenario uji penerimaan

Jalankan `php tests/smoke.php` (tidak perlu Composer). Ini memeriksa primitif dan matriks transisi saja, bukan aplikasi lengkap.

Setelah Docker berjalan, gunakan dua browser/profil terpisah untuk pelapor dan staf. Hindari data nyata.

| Skenario | Langkah | Hasil yang diharapkan |
|---|---|---|
| Pelaporan | Isi kategori dan narasi fiktif, nama/unit opsional | Kode + passphrase acak ditampilkan sekali; status Diterima |
| Tracking | Keluar cepat; coba passphrase salah lalu benar | Salah ditolak; benar membuka kasus yang sama |
| Role | Masuk ketua, pilih kasus, tugaskan petugas | Petugas dapat membuka kasus yang ditugaskan; kasus lain 403 |
| Admin | Login admin lalu buka URL detail kasus staf yang diketahui | 403; tidak ada daftar kasus di halaman admin |
| Chat | Pelapor mengirim pesan; petugas membalas; muat ulang kedua halaman | Pesan muncul dua arah |
| Consent | Buat laporan dengan kontak fiktif; coba POST pembukaan sebelum consent | 403 sebelum izin; setelah izin dapat dibuka; setelah dicabut ditolak lagi |
| State | Coba melompat received -> resolved melalui POST yang sah CSRF | Ditolak; tidak ada riwayat baru. Transisi normal berhasil |
| Bukti | Unggah PNG/PDF dummy, verifikasi sebagai ketua, unduh PDF | File privat; verifikasi lolos; sertifikat menampilkan SHA-256 |
| Tamper | Pada instalasi demo saja, ubah byte file .enc di storage private (buat cadangan dulu), verifikasi ulang | Gagal verifikasi; setelah file asli dikembalikan harus valid lagi |
| Append-only | Jalankan UPDATE/DELETE terhadap audit_logs demo melalui MySQL | Trigger menolak; jangan mencoba DROP/TRUNCATE |
| Pola | Jalankan command demo-cases atau buat dua laporan dengan identifier dan unit sama, variasi kapital/spasi/tanda baca | Setelah refresh pola muncul sesuai threshold, tidak ada identitas pelapor lain |
| SLA | Atur SLA Diterima 1 menit dan eskalasi lanjutan 1 menit, buat laporan baru; tunggu scheduler atau jalankan command SLA | Level 1 lalu 2, status tidak otomatis ditutup; tidak ada duplikasi level/state |
| Agregasi | Dengan threshold 3, buat tiga kasus di area yang sama | Ketua melihat jumlah area, tidak ada titik kejadian individual |
| PWA | Periksa DevTools Application/Cache Storage, keluar cepat, buka kembali URL /case | Tidak ada case cache, sesi lama ditolak; riwayat browser mungkin masih ada |

Command lokal untuk melihat status:

```sh
docker compose ps
docker compose logs app
docker compose exec app php artisan migrate:status
docker compose exec app php artisan route:list
docker compose exec app php artisan schedule:list
docker compose exec app php artisan safetrace:patterns
docker compose exec app php artisan safetrace:sla
docker compose exec app php tests/smoke.php
```

Uji ini adalah rencana, belum tercatat lulus end-to-end pada lingkungan pembuatan. Jalankan dan dokumentasikan hasil aktual sebelum presentasi.
