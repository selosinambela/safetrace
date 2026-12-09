# SafeTrace

Prototipe pelaporan anonim dan penanganan kekerasan/perundungan kampus. Laravel 13, PHP 8.3+, MySQL 8.4, Blade, Tailwind CSS, Leaflet, dan PWA. Antarmuka berbahasa Indonesia; tanpa CDN atau layanan AI eksternal saat dijalankan.

## Cukup dua jenis pengguna

| Pengguna | Cara akses | Fungsi |
| --- | --- | --- |
| **Pelapor** | Tanpa akun; kode pelacakan + frasa akses per laporan | Membuat laporan, membaca status/pesan, mengunggah bukti, dan mengatur izin kontak. |
| **Staf Satgas** | Email + kata sandi | Menangani seluruh laporan dan mengelola pengaturan dari satu akun. |

Tidak ada lagi akun terpisah Ketua, Petugas, atau Admin. Tidak perlu menugaskan kasus sebelum menanganinya. Semua staf Satgas memiliki kewenangan yang sama; akun tambahan bersifat opsional, bukan peran tambahan.

## Akun demo: satu saja

Buka **http://127.0.0.1:8000/staff/login**.

- **Email:** `satgas@safetrace.test`
- **Kata sandi:** `DemoSafeTrace!2026`

Klik **Isi akun demo**, lalu **Masuk ke ruang kerja**. Akun demo dibuat oleh seeder hanya saat `APP_ENV=local` dan `SAFETRACE_DEMO=true`. Seeder tidak mereset kata sandi atau mengaktifkan ulang akun Satgas yang sudah ada. Gunakan akun demo hanya untuk simulasi lokal.

### Memperbarui instalasi lama

Jalankan migrasi dan seeder setelah memperbarui source:

```sh
php artisan migrate --seed
```

Atau dengan Docker:

```sh
docker compose exec app php artisan migrate --seed --force
```

Migrasi menonaktifkan akun lama dengan peran Ketua/Petugas/Admin, **tanpa menghapus akun, laporan, bukti, penugasan historis, atau riwayat audit**. Akun lama tidak diberi kewenangan gabungan secara otomatis. Pada mode demo, masuk memakai akun Satgas di atas. Di luar mode demo, buat akun Satgas awal dengan `php artisan safetrace:create-staff`; akun selanjutnya dibuat lewat Pengaturan. Rollback migrasi tidak mengaktifkan kembali akun lama.

Panduan lengkap dari menjalankan aplikasi sampai penutupan dan peninjauan ulang: **[Panduan penggunaan](docs/PANDUAN.md)**.

## Cara praktik paling singkat

1. **Pelapor:** buka beranda → **Buat laporan** → isi kategori, cerita, perkiraan waktu, konteks, dan pernyataan itikad baik → **Tinjau laporan** → **Kirim laporan**.
2. Simpan **kode + frasa akses** yang muncul sekali, centang konfirmasi, lalu buka ruang laporan.
3. **Satgas:** di browser/profil berbeda, masuk memakai satu akun demo → buka laporan → baca cerita/bukti → kirim tanggapan → perbarui status.
4. **Pelapor:** muat ulang ruang laporan untuk melihat dan membalas pesan.
5. **Satgas:** lanjutkan penanganan sampai Selesai atau Ditutup.

Gunakan browser/profil terpisah untuk pelapor dan Satgas. Keduanya berbagi sesi jika menggunakan profil yang sama; login staf menghapus sesi pelapor dan membuka laporan pelapor mengakhiri login staf.

### Pelapor

- **Kategori, cerita** (20–10.000 karakter), **perkiraan waktu, lokasi/konteks, dan pernyataan itikad baik** wajib. Jika tidak ingat waktu/lokasi, tuliskan ketidakpastian tersebut. Area, informasi terlapor, dan kontak bisa ditambahkan dari bagian opsional.
- Bukti dapat diunggah setelah laporan dibuat: **JPG, PNG, PDF; maksimal 10 MB per file**.
- Kembali melalui **Lacak laporan** dengan kode dan frasa akses. Tidak perlu email atau akun. Tidak tersedia pemulihan jika kedua kunci hilang.
- Cerita terkirim tidak dapat diedit; tambahan keterangan dikirim melalui pesan.
- Kontak hanya bisa dibuka Satgas setelah Anda mengizinkannya. Izin bisa dicabut, tetapi informasi yang sudah dibaca tidak dapat ditarik kembali.
- Gunakan **Periksa pembaruan** atau muat ulang untuk membaca pesan terbaru. Tidak ada notifikasi email/WhatsApp atau percakapan real-time.
- **Keluar cepat** mengakhiri sesi dan membuka halaman netral, bukan menghapus riwayat browser.

### Satgas

- Menu **Laporan** menampilkan seluruh kasus; gunakan filter status, indikasi pola, atau eskalasi.
- Buka kasus, periksa cerita/bukti, balas pesan, lalu perbarui status. Tidak perlu memilih petugas atau berpindah akun.
- Bila membutuhkan keterangan tambahan, pilih Menunggu Pelapor langsung dari tahap awal dan isi pertanyaan pada Penjelasan untuk pelapor.
- Setiap keputusan wajib memiliki catatan internal, penilaian urgensi/prioritas, dan penjelasan untuk pelapor. Penjelasan otomatis menjadi pesan; catatan internal tidak dibagikan. Sebelum memilih Layak ditindaklanjuti atau Ditangani, konfirmasikan relevansi dan kecukupan informasi.
- Bukti dapat diunduh, diperiksa integritasnya, dan diterbitkan sertifikat PDF. Pemeriksaan integritas bukan penetapan kebenaran isi bukti.
- Menu **Pengaturan** menyimpan aturan batas waktu, ambang pola/agregasi, dan akun Satgas tambahan dengan akses yang sama. Tidak perlu membuka pengaturan untuk praktik alur utama.
- Akun sendiri tidak bisa dinonaktifkan dari antarmuka.

### Status laporan

**Diterima → Layak ditindaklanjuti → Ditangani → Selesai.**

Dari Diterima atau Layak ditindaklanjuti, Satgas dapat meminta pelengkap (Menunggu Pelapor) atau menutup dengan alasan. Dari Menunggu Pelapor, kembali ke Layak ditindaklanjuti / Ditangani atau Ditutup. Ditangani dapat beralih ke Menunggu Pelapor, Selesai, atau Ditutup. Balasan tidak mengubah status otomatis. Selesai/Ditutup hanya dapat dibaca; Satgas dapat membuka kembali ke Diterima dengan dasar dan penjelasan baru. Layak ditindaklanjuti bukan berarti tuduhan terbukti.

Eskalasi level 1 berarti perlu tindak lanjut, level 2 berarti perlu koordinasi mendesak secara manual. Keduanya ditampilkan pada dasbor Satgas, tidak dikirim ke akun peran lain.

## Jalankan di Windows dengan Docker

1. Instal Docker Desktop dengan WSL 2 dan pastikan engine berjalan.
2. Buka terminal pada folder proyek.
3. Jalankan:

```sh
docker compose up --build -d
docker compose logs -f app
```

Setelah migrasi/seeder selesai dan muncul `SafeTrace local`, buka **http://localhost:8000**. Ctrl+C menghentikan tampilan log, bukan container. Gunakan `docker compose stop` untuk berhenti dan `docker compose up -d` untuk menjalankan kembali. Launcher `START-SAFETRACE.bat` dan `STOP-SAFETRACE.bat` juga tersedia.

Aplikasi dibuka hanya pada loopback; database tidak dipublikasikan. Internet diperlukan saat build pertama. Data/kunci disimpan dalam volume Docker. **Jangan menjalankan `docker compose down -v` kecuali memang ingin menghapus semua data demo.**

## Alternatif: instalasi lokal tanpa Docker

Prasyarat: PHP 8.3+ dengan Argon2id, PDO MySQL, mbstring, DOM/XML, OpenSSL, curl, fileinfo, Composer 2, Node.js 22, dan MySQL 8.4. MariaDB bukan target migrasi ini.

Buat database dan user MySQL dengan akses database (termasuk trigger untuk instalasi demo). Salin `.env.example` menjadi `.env` lalu isi konfigurasi database. Untuk demo lokal gunakan `APP_ENV=local` dan `SAFETRACE_DEMO=true`.

```sh
composer install
npm install
npm run build
php artisan key:generate
php artisan safetrace:keys
php artisan migrate --seed
php artisan serve
```

Jalankan `php artisan schedule:work` pada terminal kedua untuk pemantauan batas waktu dan pola. Konfigurasi PHP: `upload_max_filesize=10M`, `post_max_size=12M`, `memory_limit=256M`.

Pada folder kerja lokal yang telah disiapkan dengan runtime portabel, jalankan:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .runtime/start-local.ps1
```

Folder `.runtime` hanya ada pada instalasi lokal tersebut, diabaikan Git, dan **tidak tersedia pada clone GitHub baru**. Script ini memulai database lokal terpisah pada port 3307, scheduler, dan server port 8000. Biarkan terminal terbuka; Ctrl+C menghentikan web server. Untuk clone baru gunakan Docker atau instalasi manual di atas.

## Laporan simulasi tambahan

```sh
docker compose exec app php artisan safetrace:demo-cases
```

Tanpa Docker: `php artisan safetrace:demo-cases`. Setelah berhasil (mode lokal + demo), gunakan `ST-DEMO-1` / `demo-only-passphrase-1` untuk pelacakan; pasangan 2 dan 3 juga tersedia. Ini akses laporan fiktif, **bukan akun staf**.

## Jika mengalami kendala

- **Login ditolak:** gunakan akun Satgas baru; akun Ketua/Petugas/Admin sudah tidak digunakan. Periksa mode demo, migrasi, seeder, kata sandi, dan status aktif akun.
- **Daftar kosong:** buat laporan fiktif terlebih dahulu. Semua kasus langsung tersedia bagi Satgas, tanpa penugasan.
- **Tidak ada pilihan demo:** hanya ditampilkan pada mode lokal + demo. Di luar demo, buat akun awal melalui `safetrace:create-staff`.
- **Pesan belum terlihat:** muat ulang halaman.
- **Lupa kode/frasa:** periksa tempat penyimpanan pribadi. Sistem tidak menyediakan pemulihan akses.

## Batasan penting

Prototipe, bukan layanan tanggap darurat atau sistem operasional resmi. Untuk bahaya langsung, cari tempat aman dan hubungi layanan darurat/petugas kampus terpercaya. Hindari data nyata saat demo.

Satu peran Satgas sengaja menggabungkan penanganan, pengelolaan akun, dan pengaturan. Setiap akun Satgas dapat membaca semua kasus; tidak ada pemisahan Ketua/Petugas/Admin. Enkripsi, izin kontak, autentikasi, dan audit tetap digunakan. Jangan memberikan akun Satgas kepada pihak yang hanya boleh mengakses pengaturan.

Peta adalah skema area ilustratif, bukan lokasi kejadian nyata. Indikasi pola berdasarkan identifier terstruktur yang dinormalisasi, bukan AI atau bukti kesalahan terlapor. Nilai SLA/ambang awal hanya untuk demo. Bukti tidak dipindai antivirus dan dapat mengandung metadata identitas.

Checkpoint lokal terpisah mendeteksi perubahan rantai selama kunci/checkpoint tetap tepercaya; tidak melindungi dari penguasaan seluruh host atau rollback seluruh snapshot. Update checkpoint dan commit database bukan transaksi lintas media. Riwayat bukti/transisi/eskalasi/audit append-only di database, tetapi bukan perlindungan terhadap administrator database yang menghapus tabel. Audit belum memiliki checkpoint kriptografis tersendiri.

Sebelum penggunaan nyata diperlukan HTTPS, pengelolaan secret, provisioning terkontrol, checkpoint independen, backup terenkripsi, retensi, mitigasi abuse, scanning file, dan peninjauan keamanan/institusi. Tidak ada jaminan anonimitas absolut atau klaim kepatuhan hukum otomatis.

Lihat [arsitektur](docs/ARCHITECTURE.md), [skenario pengujian](docs/TESTING.md), dan [model ancaman](docs/SECURITY.md). Build Docker tetap perlu diuji pada mesin dengan Docker Desktop; verifikasi lokal bukan bukti build Docker berhasil.
