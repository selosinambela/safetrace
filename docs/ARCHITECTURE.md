# Dokumentasi RPL — SafeTrace

## Arsitektur

Modular monolith Laravel: HTTP routes -> middleware (CSRF, throttle, privacy headers) -> controller -> policy -> service -> Eloquent/DB + private storage. Scheduler menjalankan job SLA dengan driver queue sync lokal, serta pemindaian pola. Blade menyajikan UI; Tailwind dan CSS lokal; Leaflet hanya agregat. Semua waktu database UTC.

## Use case

Dua aktor: Pelapor tanpa akun dan Staf Satgas. Seluruh akun staf aktif berperan `satgas` memiliki akses yang sama ke laporan serta pengaturan. Tidak ada penugasan wajib atau pemisahan akun Ketua/Petugas/Admin.

```mermaid
flowchart LR
 R[Pelapor tanpa akun] --> A((Buat dan lacak laporan))
 R --> B((Pesan dan bukti))
 R --> C((Kelola izin kontak))
 S[Staf Satgas] --> B
 S --> D((Tangani seluruh kasus))
 S --> E((Verifikasi dan ekspor bukti))
 S --> F((Pantau status dan eskalasi))
 S --> G((Statistik agregat))
 S --> H((Kelola akun Satgas dan aturan))
```

Akun lama tetap disimpan untuk referensi audit, tetapi dinonaktifkan oleh migrasi. Tidak ada kenaikan hak akses otomatis. Akun Satgas dibuat melalui seeder demo atau command provisioning awal. Setiap akun tambahan juga berperan Satgas.

## ERD

```mermaid
erDiagram
 USERS ||--o{ CASES : legacy_assignment
 CASES ||--o| CASE_CONTACTS : optional
 CASES ||--o{ CASE_MESSAGES : contains
 USERS o|--o{ CASE_MESSAGES : sends
 CASES ||--o{ CASE_TRANSITIONS : history
 USERS ||--o{ CASE_TRANSITIONS : performs
 CASES ||--o{ EVIDENCE_FILES : contains
 CASES ||--o{ EVIDENCE_LOGS : chains
 EVIDENCE_FILES ||--o{ EVIDENCE_LOGS : records
 CASES ||--o{ CASE_IDENTIFIERS : matches
 CASES ||--o{ CASE_ESCALATIONS : escalates
 CASES o|--o{ AUDIT_LOGS : concerns
 USERS o|--o{ AUDIT_LOGS : acts
 SLA_RULES { string status PK }
 SYSTEM_SETTINGS { string key PK }
```

`SLA_RULES.status` berelasi logis dengan `CASES.status`; aturan bukan foreign key karena status terminal tidak memiliki SLA. Detail kolom dan constraint tersedia dalam migrasi. Kolom assigned_to hanya dipertahankan untuk kompatibilitas riwayat lama; tidak digunakan untuk pembatasan atau penugasan baru. `case_contacts` memiliki PK/FK case_id. Tidak ada tabel akun pelapor. `audit_logs` actor_kind membedakan staff/system/reporter.

## State machine

```mermaid
stateDiagram-v2
 [*] --> Diterima
 Diterima --> LayakDitindaklanjuti
 Diterima --> MenungguPelapor
 Diterima --> Ditutup
 LayakDitindaklanjuti --> MenungguPelapor
 MenungguPelapor --> LayakDitindaklanjuti
 MenungguPelapor --> Ditutup
 LayakDitindaklanjuti --> Ditangani
 LayakDitindaklanjuti --> Ditutup
 Ditangani --> MenungguPelapor
 MenungguPelapor --> Ditangani
 Ditangani --> Selesai
 Ditangani --> Ditutup
 Selesai --> Diterima: dasar baru
 Ditutup --> Diterima: dasar baru
```

Transisi ditolak jika tidak diizinkan, divalidasi ulang di dalam row lock. Catatan internal, penjelasan publik, dan penilaian urgensi wajib untuk semua transisi. Relevansi dan kecukupan wajib untuk Layak ditindaklanjuti / Ditangani. Status, pesan publik terenkripsi, dan audit disimpan dalam satu transaksi. SLA tidak menutup kasus otomatis. Riwayat perubahan dan eskalasi append-only. Pesan pelapor tidak otomatis mengubah status; petugas mengembalikan status ke Ditangani.

## Sequence pola

```mermaid
sequenceDiagram
 actor Pelapor
 participant Web as ReporterController
 participant P as PatternMatcher
 participant DB as MySQL
 participant S as Scheduler
 participant K as Dasbor Satgas
 Pelapor->>Web: Laporan + identifier opsional
 Web->>DB: Simpan laporan terenkripsi
 Web->>P: Nama/inisial + unit
 P->>P: Normalisasi + HMAC-SHA256
 P->>DB: Simpan digest
 Web-->>Pelapor: Tracking + passphrase
 S->>P: Refresh berkala
 P->>DB: Hitung distinct case_id per digest
 P->>DB: Perbarui indikator jika >= ambang
 K->>DB: Ambil kasus sesuai policy
 DB-->>K: Indikasi pola tanpa daftar pelapor
```

## Kebutuhan fungsional

FR-01 pelaporan tanpa akun; FR-02 tracking dan passphrase; FR-03 pesan dua arah; FR-04 kontak opsional dengan consent; FR-05 unggah dan akses bukti privat; FR-06 hash chain, checkpoint, verifikasi dan PDF; FR-07 matching lintas laporan; FR-08 penanganan langsung dan state machine; FR-09 SLA dan eskalasi; FR-10 RBAC dan audit; FR-11 administrasi akun/parameter; FR-12 keluar cepat dan penyamaran PWA; FR-13 statistik dan agregasi area. FR-14 peninjauan awal, klarifikasi, prioritas, dan pembukaan kembali dengan alasan.

## Kebutuhan nonfungsional

NFR-01 minimisasi metadata; NFR-02 enkripsi at rest pada narasi, kontak, pesan, bukti dan nama file; NFR-03 CSRF, XSS escaping, parameter binding, rate limiting; NFR-04 autentikasi staf dan isolasi akses sesi pelapor; NFR-05 jejak audit; NFR-06 antarmuka responsif bahasa Indonesia; NFR-07 konfigurasi dan pengujian yang terdokumentasi; NFR-08 HTTPS pada produksi; NFR-09 kegagalan verifikasi terlihat, bukan disembunyikan.
