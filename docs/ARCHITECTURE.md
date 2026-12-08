# Dokumentasi RPL — SafeTrace

## Arsitektur

Modular monolith Laravel: HTTP routes -> middleware (CSRF, throttle, privacy headers) -> controller -> policy -> service -> Eloquent/DB + private storage. Scheduler menjalankan job SLA dengan driver queue sync lokal, serta pemindaian pola. Blade menyajikan UI; Tailwind dan CSS lokal; Leaflet hanya agregat. Semua waktu database UTC.

## Use case

```mermaid
flowchart LR
 R[Pelapor tanpa akun] --> A((Buat dan lacak laporan))
 R --> B((Komunikasi dan unggah bukti))
 R --> C((Kelola izin kontak))
 O[Petugas] --> B
 O --> D((Tangani kasus yang ditugaskan))
 O --> E((Verifikasi dan ekspor bukti))
 K[Ketua] --> D
 K --> E
 K --> F((Penugasan dan pemantauan eskalasi))
 K --> G((Statistik agregat))
 M[Admin] --> H((Kelola staf dan parameter))
```

## ERD

```mermaid
erDiagram
 USERS ||--o{ CASES : assigned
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

`SLA_RULES.status` berelasi logis dengan `CASES.status`; aturan bukan foreign key karena status terminal tidak memiliki SLA. Detail kolom dan constraint tersedia dalam migrasi. `case_contacts` memiliki PK/FK case_id. Tidak ada tabel akun pelapor. `audit_logs` actor_kind membedakan staff/system/reporter.

## State machine

```mermaid
stateDiagram-v2
 [*] --> Diterima
 Diterima --> Diverifikasi
 Diverifikasi --> Ditangani
 Diverifikasi --> Ditutup
 Ditangani --> MenungguPelapor
 MenungguPelapor --> Ditangani
 Ditangani --> Selesai
 Ditangani --> Ditutup
 Selesai --> [*]
 Ditutup --> [*]
```

Transisi ditolak jika tidak diizinkan, divalidasi ulang di dalam row lock. Alasan wajib saat menunggu, selesai, atau ditutup. SLA tidak menutup kasus otomatis. Riwayat perubahan dan eskalasi append-only. Pesan pelapor tidak otomatis mengubah status; petugas mengembalikan status ke Ditangani.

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

FR-01 pelaporan tanpa akun; FR-02 tracking dan passphrase; FR-03 pesan dua arah; FR-04 kontak opsional dengan consent; FR-05 unggah dan akses bukti privat; FR-06 hash chain, checkpoint, verifikasi dan PDF; FR-07 matching lintas laporan; FR-08 penugasan dan state machine; FR-09 SLA dan eskalasi; FR-10 RBAC dan audit; FR-11 administrasi akun/parameter; FR-12 keluar cepat dan penyamaran PWA; FR-13 statistik dan agregasi area. Triase opsional tidak masuk implementasi.

## Kebutuhan nonfungsional

NFR-01 minimisasi metadata; NFR-02 enkripsi at rest pada narasi, kontak, pesan, bukti dan nama file; NFR-03 CSRF, XSS escaping, parameter binding, rate limiting; NFR-04 autentikasi terpisah dan least privilege; NFR-05 jejak audit; NFR-06 antarmuka responsif bahasa Indonesia; NFR-07 konfigurasi dan pengujian yang terdokumentasi; NFR-08 HTTPS pada produksi; NFR-09 kegagalan verifikasi terlihat, bukan disembunyikan.
