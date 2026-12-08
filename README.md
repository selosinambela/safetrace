# SafeTrace

Prototipe RPL D-III Teknik Informatika — pelaporan anonim dan pengelolaan kasus kekerasan/perundungan kampus. Laravel 13, PHP 8.3+, MySQL 8.4, Blade, Tailwind CSS, Leaflet, PWA. Bahasa Indonesia. Tidak menggunakan layanan AI eksternal atau CDN saat dijalankan.

## Jalankan di Windows (disarankan)

1. Instal Docker Desktop dengan WSL 2, buka Docker Desktop sampai engine berjalan. Internet diperlukan pada build pertama untuk mengambil image, Composer dan paket npm.
2. Ekstrak ZIP ke folder biasa, misalnya `C:\Projects\SafeTrace`.
3. Klik dua kali `START-SAFETRACE.bat` atau buka terminal dalam folder ini dan jalankan:

```sh
docker compose up --build -d
docker compose logs -f app
```

4. Setelah proses migrasi dan seeder selesai dan log menampilkan `SafeTrace local`, buka http://localhost:8000. Jika browser terbuka lebih awal, muat ulang. Tekan Ctrl+C untuk keluar dari tampilan log; container tetap berjalan.

Aplikasi hanya dibuka pada loopback komputer. MySQL tidak dipublikasikan ke jaringan. Scheduler otomatis berjalan di container. Klik `STOP-SAFETRACE.bat` atau jalankan `docker compose stop` untuk berhenti. `docker compose up -d` untuk membuka kembali. Data dan kunci berada di volume Docker. **Jangan menjalankan `docker compose down -v` kecuali ingin menghapus semua data demo.**

### Akses demo (khusus lokal)

Halaman staf: http://localhost:8000/staff/login

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Ketua | chair@safetrace.test | DemoSafeTrace!2026 |
| Petugas | officer@safetrace.test | DemoSafeTrace!2026 |
| Admin | admin@safetrace.test | DemoSafeTrace!2026 |

Pelapor tidak memiliki akun. Buat laporan melalui halaman publik untuk memperoleh kredensial acak. Untuk memuat tiga laporan fiktif yang menunjukkan pola dan agregasi area:

```sh
docker compose exec app php artisan safetrace:demo-cases
```

Akses demo fiktif: `ST-DEMO-1` / `demo-only-passphrase-1` (juga 2 dan 3). Data demo jelas bersifat simulasi. Jangan digunakan pada instalasi yang menangani data nyata.

## Alternatif: instalasi lokal tanpa Docker

Prasyarat: PHP 8.3+ dengan Argon2id, PDO MySQL, mbstring, DOM, XML, OpenSSL, curl, fileinfo, Composer 2, Node.js 22 dan MySQL 8.4. Periksa PHP CLI dengan `php -m`. XAMPP yang menggunakan MariaDB bukan target yang telah dirancang untuk migrasi ini. Buat database dan user MySQL terlebih dahulu dengan akses pada database tersebut (termasuk pembuatan trigger untuk instalasi demo).

```sql
CREATE DATABASE safetrace CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
CREATE USER 'safetrace'@'localhost' IDENTIFIED BY 'GANTI_PASSWORD_LOKAL';
GRANT ALL PRIVILEGES ON safetrace.* TO 'safetrace'@'localhost';
```

Salin `.env.example` menjadi `.env` (`Copy-Item .env.example .env` di PowerShell), sesuaikan DB_PASSWORD, DB_HOST, DB_USERNAME. Untuk demo lokal saja, set `SAFETRACE_DEMO=true`. Kemudian:

```sh
composer install
npm install
npm run build
php artisan key:generate
php artisan safetrace:keys
php artisan migrate --seed
php artisan serve
```

Jika tidak menggunakan akun demo, buat administrator awal dengan `php artisan safetrace:create-admin`. Jalankan scheduler pada terminal kedua: `php artisan schedule:work`. Konfigurasi PHP lokal (`php.ini`) harus mendukung `upload_max_filesize=10M`, `post_max_size=12M`, `memory_limit=256M`. Gunakan localhost saja. Untuk demo pola instan, jalankan `php artisan safetrace:patterns`; untuk menjalankan pemeriksaan SLA manual `php artisan safetrace:sla`.

## Fitur yang disertakan

- Pelapor: kredensial tracking acak + passphrase Argon2id, sesi per kasus, komunikasi dua arah dengan muat ulang, unggah bukti setelah laporan dibuat, persetujuan/cabut persetujuan kontak, keluar cepat.
- Ketua: seluruh kasus, penugasan petugas, status, komunikasi, bukti, eskalasi, statistik dan skema peta agregat.
- Petugas: kasus yang ditugaskan, status sesuai state machine, komunikasi dan bukti.
- Admin: konfigurasi SLA/ambang pola/agregasi, akun staf, tidak ada akses endpoint kasus. Admin provisioning staf adalah trust boundary organisasi; operator yang dapat membuat akun Ketua dapat memperoleh akses secara tidak langsung. Produksi memerlukan persetujuan terpisah untuk provisioning peran dan audit independen.
- Bukti: file terenkripsi privat, SHA-256 byte asli, log berantai, HMAC checkpoint pada volume terpisah, verifikasi, unduh attachment dan sertifikat PDF.
- Pola: kombinasi nama/inisial + unit yang dinormalisasi secara deterministik, HMAC, threshold, indikator prioritas. Tidak menghubungkan identitas pelapor atau menyatakan terlapor bersalah.
- SLA: penjadwalan satu menit; level 1 ke Ketua, level 2 ditandai untuk pimpinan melalui Ketua. Tidak mengirim email/WhatsApp atau menambah akun pimpinan. Dasbor merupakan kanal notifikasi; level 2 perlu tindak lanjut manual.
- PWA: manifest penyamaran Catatan Harian, layar keluar netral, tanpa cache kasus offline. Tidak menjamin penghapusan riwayat perangkat.

## Batasan implementasi

Prototipe, bukan sistem operasional resmi. Triase kata kunci/AI belum diimplementasikan karena opsional. Peta berupa skema area ilustratif (Leaflet CRS.Simple), bukan koordinat kampus nyata; hanya data yang melewati ambang ditampilkan. Angka SLA dan ambang awal adalah nilai demo yang bisa diubah, bukan ketentuan hukum. Pencocokan nama bersifat eksak setelah normalisasi, belum fuzzy matching atau ekstraksi otomatis dari narasi; pelapor mengisi identifier terstruktur. Laporan berbeda tidak membuktikan pelapor independen. Pemberitahuan pola ke pelapor default mati untuk mengurangi risiko inferensi. Perubahan durasi SLA berlaku untuk status berikutnya; interval eskalasi lanjutan membaca aturan aktif. Tidak ada notifikasi eksternal. Chat berbasis request-response, bukan WebSocket. Bukti tidak dipindai antivirus; MIME/ukuran divalidasi dan disajikan sebagai attachment. File asli dapat mengandung metadata, nama file dapat mengungkap identitas.

Checkpoint lokal terpisah mendeteksi perubahan database ketika checkpoint dan kuncinya tetap terpercaya. Tidak melindungi terhadap pihak yang menguasai host dan semua volume/kunci, rollback seluruh snapshot, atau penghapusan seluruh riwayat kasus. Update file checkpoint dan commit DB bukan transaksi lintas media; kegagalan di antaranya dapat menandai rantai tidak valid (fail closed), perlu investigasi, tidak boleh memperbaiki hash secara diam-diam. Produksi memerlukan checkpoint eksternal WORM, pemisahan hak akses, dan prosedur pemulihan. Trigger menolak UPDATE/DELETE log pada aplikasi, bukan DROP/TRUNCATE oleh administrator DB. Log audit belum dilindungi checkpoint kriptografis. File sesi terenkripsi menyimpan referensi kasus sementara, bukan IP/UA. Laravel dan server demo menghindari logging request; proxy, host, ISP, perangkat dan backup tetap berpotensi menyimpan metadata. Rate limit global + per sesi dapat dibypass dengan sesi baru hingga limit global; dapat menimbulkan denial of service. Produksi memerlukan mitigasi abuse privasi-sadar.

Sebelum penggunaan nyata: HTTPS, cookie secure, role provisioning dual control, DB least privilege (tanpa DDL runtime), secret manager, checkpoint independen, backup terenkripsi dengan kebijakan retensi/penghapusan, monitoring teredaksi, scanning file, audit keamanan, kebijakan privasi dan persetujuan institusi. Jangan gunakan akun/password demo atau Docker Compose lokal di server publik. Tidak ada klaim kepatuhan hukum otomatis. Lihat `docs/ARCHITECTURE.md`, `docs/TESTING.md` dan `docs/SECURITY.md`.

## Status verifikasi saat paket dibuat

PHP CLI syntax lint untuk source PHP, `node --check` untuk JavaScript, `sh -n` startup script, dan 8 smoke test PHP lulus. Composer, ekstensi MySQL/mbstring/DOM, MySQL server, Docker runtime, dan akses unduh dependensi tidak tersedia di lingkungan pembuat paket. Instalasi, migrasi nyata, render Blade, ekspor PDF, browser/PWA dan pengujian role secara end-to-end belum dijalankan. `vendor/`, `node_modules/`, lockfile dan hasil build aset tidak disertakan; dependensi diperoleh saat build awal. Tidak ada klaim bahwa build Docker telah sukses dijalankan. Gunakan checklist pengujian sebelum demo.
