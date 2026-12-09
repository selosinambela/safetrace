# Skenario uji penerimaan

Jalankan `php tests/smoke.php` (tidak perlu Composer). Ini memeriksa primitif dan matriks transisi saja, bukan aplikasi lengkap.

Setelah Docker berjalan, gunakan dua browser/profil terpisah untuk pelapor dan staf. Hindari data nyata.

| Skenario | Langkah | Hasil yang diharapkan |
|---|---|---|
| Pelaporan | Isi kategori, narasi, waktu/konteks, itikad baik; nama/unit opsional | Kode + passphrase acak ditampilkan sekali; status Diterima |
| Tracking | Keluar cepat; coba passphrase salah lalu benar | Salah ditolak; benar membuka kasus yang sama |
| Akses Satgas | Masuk Satgas, buka kasus lalu Pengaturan | Satu akun dapat mengakses keduanya tanpa penugasan |
| Penolakan akses | Coba login akun lama/nonaktif; akses kasus tanpa autentikasi | Login ditolak; isi kasus/pengaturan tidak terbuka |
| Chat | Pelapor mengirim pesan; Satgas membalas; muat ulang kedua halaman | Pesan muncul dua arah |
| Consent | Buat laporan dengan kontak fiktif; coba POST pembukaan sebelum consent | 403 sebelum izin; setelah izin dapat dibuka; setelah dicabut ditolak lagi |
| State | Coba melompat received -> resolved melalui POST yang sah CSRF | Ditolak; tidak ada riwayat baru. Transisi normal berhasil |
| Bukti | Unggah PNG/PDF dummy, verifikasi sebagai Satgas, unduh PDF | File privat; verifikasi lolos; sertifikat menampilkan SHA-256 |
| Tamper | Pada instalasi demo saja, ubah byte file .enc di storage private (buat cadangan dulu), verifikasi ulang | Gagal verifikasi; setelah file asli dikembalikan harus valid lagi |
| Append-only | Jalankan UPDATE/DELETE terhadap audit_logs demo melalui MySQL | Trigger menolak; jangan mencoba DROP/TRUNCATE |
| Pola | Jalankan command demo-cases atau buat dua laporan dengan identifier dan unit sama, variasi kapital/spasi/tanda baca | Setelah refresh pola muncul sesuai threshold, tidak ada identitas pelapor lain |
| SLA | Atur SLA Diterima 1 menit dan eskalasi lanjutan 1 menit, buat laporan baru; tunggu scheduler atau jalankan command SLA | Level 1 lalu 2, status tidak otomatis ditutup; tidak ada duplikasi level/state |
| Agregasi | Dengan threshold 3, buat tiga kasus di area yang sama | Satgas melihat jumlah area, tidak ada titik kejadian individual |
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

Tabel di atas adalah cakupan penerimaan menyeluruh, bukan klaim semua skenario telah diuji ulang pada setiap perubahan. Hasil aktual peninjauan laporan tercatat di bawah.

Pemeriksaan policy tanpa database: `php tests/staff-access.php` setelah Composer terpasang. Ini mencakup role Satgas aktif, akun nonaktif, role lama/tidak dikenal.

## Pengujian peninjauan laporan (9 Desember 2026)

Lulus lokal: smoke (8 pemeriksaan), policy akses Satgas, lint PHP, kompilasi Blade, build aset, dan E2E peninjauan dengan Edge headless terhadap database terpisah. E2E mencakup validasi itikad baik, honeypot, prioritas awal, penolakan lompatan status/checklist kosong/penjelasan kosong, klarifikasi sejak Diterima, privasi catatan internal, balasan pelapor, penyelesaian, pembukaan kembali, penutupan, pembatasan pesan pada kasus tertutup, tata letak seluler, dan formulir tanpa JavaScript. Docker belum diuji pada mesin ini.

Script [triage.cjs](../tests/triage.cjs) memerlukan Playwright dan browser Edge. Jalankan hanya pada database uji terpisah yang sudah dimigrasi dan di-seed; script membuat satu laporan simulasi dan mempertahankan auditnya. Set environment DB_DATABASE pada server uji dan gunakan artisan serve --no-reload agar override tidak hilang. Gunakan penyimpanan/cache uji terpisah jika menjalankan bersamaan dengan sistem operasional.

Contoh PowerShell (terminal server):

```powershell
$env:DB_DATABASE='safetrace_ux_test'
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8001 --no-reload
```

Terminal pengujian dengan Playwright tersedia:

```powershell
$env:SAFETRACE_TEST_URL='http://127.0.0.1:8001'
node tests/triage.cjs
```

Jika Playwright diinstal di luar proyek, set PLAYWRIGHT_MODULE ke direktori modulnya. Akun demo dan kunci aplikasi harus sudah dikonfigurasi pada lingkungan uji. Jangan mengarahkan script ke database laporan nyata.
