# Panduan penggunaan SafeTrace

## 1. Menjalankan aplikasi

**Pada komputer lokal yang sudah disiapkan**, buka PowerShell di folder proyek:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .runtime/start-local.ps1
```

Biarkan terminal terbuka, lalu buka http://127.0.0.1:8000. Jangan jalankan server kedua jika sudah aktif. Untuk clone GitHub baru, runtime lokal tidak disertakan: ikuti [instalasi Docker atau manual](../README.md). Setelah memperbarui instalasi lama, jalankan `php artisan migrate --seed` dengan PHP yang sesuai; pada instalasi portabel gunakan `.runtime/php/php.exe artisan migrate --seed`, lalu `npm.cmd run build` dan `.runtime/php/php.exe artisan view:clear`.

Untuk simulasi, gunakan data fiktif dan dua profil browser: satu Pelapor, satu Satgas. Login keduanya dalam profil yang sama akan saling mengganti sesi.

## 2. Pelapor: dari pengiriman sampai selesai

1. Klik **Buat laporan**. Tidak perlu akun, KTP, atau uang jaminan.
2. Pilih jenis kejadian, tulis cerita (20–10.000 karakter), perkiraan waktu, dan lokasi/konteks. Jika belum tahu, tulis “tidak ingat” atau jelaskan ketidakpastiannya; jangan mengarang.
3. Jika ada risiko yang masih berlangsung, centang kebutuhan perhatian segera. Ini menandai prioritas awal tinggi, bukan menjanjikan respons darurat.
4. Centang pernyataan itikad baik. Bagian area, terlapor, unit, dan kontak tetap opsional.
5. Klik **Tinjau laporan**, periksa isian, lalu **Kirim laporan**. Tanpa JavaScript, formulir tetap dapat dikirim langsung.
6. **Simpan kode pelacakan dan frasa akses** di tempat pribadi. Keduanya muncul sekali dan tidak dapat dipulihkan. Jangan membagikannya kepada orang lain atau memasukkannya ke laporan lanjutan.
7. Konfirmasi sudah menyimpan, lalu buka ruang laporan. Tambahkan bukti JPG/PNG/PDF maksimal 10 MB per file jika ada. Tidak memiliki bukti awal bukan berarti laporan palsu.
8. Baca pesan Satgas; jawab permintaan pelengkap melalui pesan. Cerita awal tidak dapat diedit, tetapi keterangan tambahan dapat dikirim selama laporan aktif.
9. Jika mengisi kontak, izinkan pembukaan hanya bila diperlukan. Izin dapat dicabut; pencabutan tidak menghapus informasi yang sudah dilihat.
10. Untuk kembali, klik **Lacak laporan**, masukkan kode dan frasa akses. Klik **Periksa pembaruan** untuk pesan terbaru; tidak ada notifikasi email/WhatsApp otomatis.
11. Setelah **Selesai/Ditutup**, baca penjelasan Satgas. Pesan/bukti menjadi baca-saja. Jika ada informasi baru, buat laporan lanjutan dan sebutkan **referensi kasus** yang tampil di ruang laporan (bukan kode/frasa akses). Satgas dapat meninjau dan membuka kembali kasus awal.
12. Gunakan **Keluar cepat** saat selesai. Ini mengakhiri sesi, tidak menghapus riwayat browser.

## 3. Satgas: satu akun, seluruh penanganan

Masuk melalui **Masuk staf** di http://127.0.0.1:8000/staff/login.

| Akun demo lokal | Nilai |
| --- | --- |
| Email | `satgas@safetrace.test` |
| Kata sandi | `DemoSafeTrace!2026` |

Akun ini hanya untuk demo lokal, dibuat saat mode demo aktif. Akun lama Ketua/Petugas/Admin dinonaktifkan oleh migrasi; riwayatnya tetap ada. Di luar demo, buat akun awal dengan `php artisan safetrace:create-staff`. Akun tambahan opsional melalui Pengaturan dan mempunyai kewenangan Satgas yang sama.

### A. Tinjau awal

1. Buka **Laporan**, pilih kasus. Daftar mendahulukan prioritas mendesak/tinggi; gunakan filter status atau eskalasi.
2. Baca cerita, waktu/konteks, pesan, dan bukti. Periksa relevansi lingkup kampus serta kemungkinan laporan yang sama. Pola serupa bukan bukti kesalahan atau alasan otomatis menutup.
3. Nilai urgensi dan kebutuhan perlindungan. Tanda perhatian dari pelapor adalah masukan, bukan hasil penilaian final.
4. Pada **Langkah penanganan**, pilih keputusan:

| Kondisi | Keputusan | Isi penjelasan untuk pelapor |
| --- | --- | --- |
| Informasi cukup untuk mulai pemeriksaan | Layak ditindaklanjuti | Langkah berikutnya; belum ada penetapan kesalahan |
| Informasi belum cukup | Menunggu Pelapor | Pertanyaan spesifik yang dibutuhkan |
| Spam, di luar lingkup, duplikat yang telah ditelaah, atau belum dapat diperiksa setelah klarifikasi | Ditutup | Alasan dan langkah lanjutan yang relevan; jangan otomatis menyebut pelapor bohong |

5. Untuk Layak ditindaklanjuti / Ditangani, centang hasil pemeriksaan relevansi/duplikasi dan kecukupan. Untuk setiap keputusan, pilih prioritas, konfirmasi penilaian urgensi, isi **catatan internal** dan **penjelasan untuk pelapor**.
6. Klik **Perbarui status**. Status, riwayat, dan penjelasan tersimpan bersama. Penjelasan langsung muncul sebagai pesan pelapor; catatan internal tidak ikut dikirim.

### B. Klarifikasi dan tindak lanjut

1. Jika Menunggu Pelapor, periksa balasan secara berkala. Balasan tidak otomatis mengubah status.
2. Setelah cukup, pilih Layak ditindaklanjuti (bila masih peninjauan awal) atau Ditangani (bila melanjutkan pemeriksaan). Isi penilaian serta penjelasan.
3. Gunakan pesan untuk komunikasi lanjutan, unggah/unduh bukti sesuai kebutuhan. Kontak hanya dapat dibuka setelah pelapor mengizinkan.
4. Pemeriksaan integritas dan sertifikat PDF memeriksa konsistensi berkas/rantai penyimpanan, **bukan membuktikan kebenaran kejadian**.
5. Setelah penanganan selesai, pilih Selesai dan jelaskan hasil/kelanjutan yang sesuai. Jika perlu penghentian, pilih Ditutup dengan alasan. Tidak ada penutupan otomatis hanya karena batas waktu lewat.

### C. Peninjauan ulang dan pengaturan

- Bila menerima informasi baru, buka kasus lama, pilih **Diterima**, tulis dasar pembukaan kembali dan penjelasan. Riwayat sebelumnya tidak dihapus; pesan/bukti dapat ditambahkan kembali.
- **Pengaturan** berisi batas waktu, ambang pola/agregasi, dan akun tambahan. Tidak perlu mengubahnya untuk praktik utama. Semua Satgas memiliki akses ke seluruh kasus dan pengaturan.
- Eskalasi adalah penanda tindak lanjut di dasbor, bukan pengiriman otomatis ke layanan luar. Koordinasi dilakukan manual.
- Keluar dari akun setelah selesai.

## 4. Batas kepercayaan dan kendala umum

- Sistem menjamin proses pencatatan/peninjauan sesuai kontrolnya, **tidak menjamin semua laporan benar**. Keputusan tetap membutuhkan pemeriksaan manusia. Tidak ada sanksi otomatis berdasarkan laporan masuk.
- Formulir memiliki validasi, honeypot, dan pembatasan pengiriman 10 laporan/jam per alamat jaringan yang di-HMAC, ditambah batas sesi/global. Saat terkena batas, tunggu masa pembatasan. Pengguna pada jaringan bersama dapat berbagi kuota. CAPTCHA dan verifikasi email tidak digunakan.
- Jika validasi gagal, baca pesan kesalahan lalu isi ulang data sensitif; data tersebut sengaja tidak disimpan dalam flash session.
- Laporan lama tetap dapat dibaca walaupun belum memiliki waktu/konteks atau pernyataan itikad baik.
- Ini prototipe, bukan layanan tanggap darurat. Pada bahaya langsung, cari tempat aman dan hubungi petugas/layanan darurat setempat.
