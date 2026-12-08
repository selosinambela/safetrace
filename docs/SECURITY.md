# Threat model STRIDE

| Ancaman | Contoh | Mitigasi implementasi | Residual / produksi |
|---|---|---|---|
| Spoofing | Tebak kode, staf palsu | Kode acak, Argon2id, regenerasi sesi, rate limit | MFA staf, anti-abuse, provisioning dual control |
| Tampering | Modifikasi bukti/log | SHA-256 file, hash chain, checkpoint HMAC, trigger append-only | Checkpoint WORM eksternal, hak DB terpisah |
| Repudiation | Menyangkal perubahan status | Audit staff ID, waktu, histori state version | Audit eksternal dan sink append-only |
| Information disclosure | IDOR, kontak tanpa consent, metadata | Policy per kasus, envelope encryption, private disk, no-store | HTTPS, KMS, retensi, redaksi, audit infrastruktur |
| Denial of service | Flood laporan/unggahan | Rate limit sesi/global, batas ukuran | Rate limit edge tanpa retensi IP, resource quotas dan monitoring |
| Elevation of privilege | Admin membaca kasus | Policy menolak role admin | Admin provisioning dapat menciptakan akun lain; kontrol organisasi dan pemisahan persetujuan |

## Trust boundaries

Pelapor browser -> aplikasi; staf browser -> aplikasi; aplikasi -> database/storage; scheduler -> database; checkpoint store terpisah. Kunci APP_KEY, HMAC pola, KEK kontak, dan HMAC checkpoint dipisah. KEK membungkus DEK acak per kontak dengan AES-256-GCM serta case ID sebagai AAD. Pencabutan consent tidak dapat menarik kembali informasi yang sudah dibaca. Key rotation memerlukan migrasi terencana; key_version dicatat tetapi rotasi otomatis belum tersedia. Jangan menyimpan kunci di Git atau menyertakan volume nyata dalam ZIP.

Tidak ada penyimpanan IP/UA dalam tabel domain, cache rate limiter hanya menggunakan sesi/global, file session terenkripsi, logger null, server demo output request dibuang, tidak ada CDN/analytics. PHP-FPM/Nginx/Apache/reverse proxy/hosting di produksi harus diatur tanpa access logs berisi metadata pelapor; nonaktifkan APM/request body dump dan tracing. HTTPS tetap diperlukan. Periksa log, error reporter, crash dump, dan konfigurasi pihak ketiga; ini bukan jaminan anonimitas absolut. Hindari data pribadi dalam laporan dan bukti jika tidak perlu. Kontak tidak terlihat sebelum izin tetapi detail narasi dapat mengandung identitas yang diisi sendiri.

Sertifikat PDF adalah snapshot pemeriksaan, bukan bukti hukum kebenaran konten. Hash chain tidak menggantikan pemeriksaan forensik. Peta mengagregasi laporan, bukan individu, dan k-threshold bukan jaminan formal k-anonymity terhadap semua serangan diferensial. Pencocokan HMAC tidak menghasilkan kesimpulan kesalahan seseorang.
