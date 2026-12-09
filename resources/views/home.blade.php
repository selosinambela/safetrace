@extends('layout')
@section('title','SafeTrace | Ruang untuk didengar')
@section('content')
<section class="hero">
<div class="hero-copy">
<p class="eyebrow"><span class="status-dot"></span> PELAPORAN & PENANGANAN KASUS KAMPUS</p>
<h1>Setiap cerita<br>layak <em>didengar.</em></h1>
<p class="lead">Laporkan kekerasan atau perundungan tanpa akun. Simpan akses pribadi, lalu pantau tindak lanjut dalam satu ruang.</p>
<div class="actions"><a class="btn" href="/report">Mulai laporan ↗</a><a class="btn secondary" href="/track">Lacak laporan saya</a></div>
<p class="hero-note">Tanpa akun <span>·</span> Kontak opsional <span>·</span> Akses pribadi per laporan</p>
</div>
<aside class="journey-card" aria-labelledby="journey-title">
<div class="summary"><span class="eyebrow">SATU LANGKAH UNTUK MEMULAI</span><span class="round-arrow" aria-hidden="true">↗</span></div>
<h2 id="journey-title">Mulai dari cerita.<br>Dengan alur yang jelas.</h2><p>Ketahui apa yang terjadi setelah Anda melapor.</p>
<ol class="journey-list">
<li><span class="step-number">01</span><div><h3>Ceritakan kejadian</h3><p>Isi kategori, cerita, waktu, dan konteks; lalu tinjau sebelum dikirim.</p></div></li>
<li><span class="step-number">02</span><div><h3>Simpan akses pribadi</h3><p>Kode dan frasa akses menjadi kunci untuk kembali.</p></div></li>
<li><span class="step-number">03</span><div><h3>Pantau & lengkapi</h3><p>Lihat status, kirim bukti, dan baca tanggapan petugas.</p></div></li>
</ol><div class="journey-foot"><span aria-hidden="true">↳</span> Anda menentukan informasi pribadi yang dibagikan.</div>
</aside></section>
<div class="account-strip"><p><strong>Pelapor tidak perlu akun.</strong> Satu akun Satgas untuk seluruh penanganan.</p><a class="text-link" href="/staff/login">Saya staf →</a></div><aside class="urgency-bar"><span class="urgency-symbol" aria-hidden="true">!</span><div><strong>Keselamatan Anda tetap yang utama.</strong><p>Jika ada bahaya langsung, cari tempat aman dan hubungi layanan darurat atau petugas kampus terpercaya. SafeTrace bukan layanan tanggap darurat.</p></div></aside>
<section class="section-block" aria-labelledby="purpose-title">
<div class="section-heading"><div><p class="eyebrow">MENGAPA SAFETRACE?</p><h2 id="purpose-title">Privasi terjaga. Tindak lanjut terarah.</h2></div><p>Kekerasan, perundungan, dan diskriminasi membutuhkan ruang pelaporan serta tindak lanjut yang bisa dipantau.</p></div>
<div class="grid three feature-grid">
<article class="panel feature"><span class="feature-index">01 / KENDALI INFORMASI</span><h3>Mulai tanpa membuka identitas</h3><p>Nama pelapor tidak diminta. Kontak bersifat opsional dan hanya dapat dibuka petugas berwenang setelah Anda memberi izin.</p></article>
<article class="panel feature"><span class="feature-index">02 / TINDAK LANJUT</span><h3>Tahu sampai di mana</h3><p>Status, komunikasi, dan bukti berada dalam satu ruang laporan. Kembali menggunakan kode serta frasa akses Anda.</p></article>
<article class="panel feature"><span class="feature-index">03 / TANGGUNG JAWAB</span><h3>Penanganan lebih terarah</h3><p>Satgas memeriksa laporan, berkomunikasi dengan pelapor, dan memperbarui status. Batas waktu membantu memantau tindak lanjut.</p></article>
</div></section>
<section class="panel faq compact-faq" aria-labelledby="quick-help">
<p class="eyebrow">PANDUAN SINGKAT</p><h2 id="quick-help">Yang perlu Anda tahu.</h2>
<div class="faq-grid">
<details><summary>Perlu membuat akun dulu?</summary><p><strong>Pelapor: tidak.</strong> Buat laporan langsung, lalu simpan kode dan frasa akses untuk kembali. <strong>Satgas: satu jenis akun.</strong> Gunakan email dan kata sandi staf berwenang; tidak ada pendaftaran mandiri.</p></details>
<details><summary>Apa yang terjadi setelah melapor?</summary><p><strong>Diterima → Layak ditindaklanjuti → Ditangani → Selesai atau Ditutup.</strong> Jika petugas memerlukan keterangan, status menjadi Menunggu Pelapor. Baca dan jawab pesan dari ruang laporan. Verifikasi bukan penetapan kesalahan terlapor.</p></details>
<details><summary>Harus ada bukti atau kontak?</summary><p>Tidak. Bukti JPG, PNG, atau PDF dapat ditambahkan nanti, maksimal 10 MB per file. Kontak juga opsional dan baru dapat dibuka petugas berwenang setelah Anda memberi izin.</p></details>
<details><summary>Bagaimana cara kembali ke laporan?</summary><p>Pilih <a class="text-link" href="/track">Lacak laporan</a> dan masukkan kode + frasa akses. Simpan keduanya saat pertama kali ditampilkan; tidak tersedia pemulihan jika hilang.</p></details>
<details><summary>Siapa yang menangani laporan?</summary><p>Staf Satgas menangani seluruh laporan dari satu ruang kerja: membaca cerita, membalas pesan, memeriksa bukti, dan memperbarui status. Pengaturan serta akun tambahan dikelola dari akun Satgas yang sama.</p></details>
<details><summary>Apa fungsi Keluar cepat?</summary><p>Sesi diakhiri dan halaman netral dibuka. Fitur ini tidak menghapus riwayat browser atau jejak pada perangkat.</p></details>
</div></section>
@endsection