@extends('layout')
@section('title','SafeTrace | Ruang untuk didengar')
@section('content')
<section class="hero">
<div class="hero-copy">
<p class="eyebrow"><span class="status-dot"></span> PELAPORAN & PENANGANAN KASUS KAMPUS</p>
<h1>Ruang untuk<br>didengar.<br><span class="headline-accent">Langkah untuk<br>ditindaklanjuti.</span></h1>
<p class="lead">Laporkan kekerasan atau perundungan tanpa membuat akun. Sampaikan cerita, simpan akses pribadi, dan pantau tindak lanjut Satgas dalam satu ruang.</p>
<div class="actions"><a class="btn" href="/report">Mulai laporan ↗</a><a class="btn secondary" href="/track">Saya sudah punya laporan</a></div>
<p class="hero-note">Tanpa akun <span>·</span> Kontak opsional <span>·</span> Akses pribadi per laporan</p>
</div>
<aside class="journey-card" aria-labelledby="journey-title">
<div class="summary"><span class="eyebrow">LANGKAH KECIL, ALUR YANG JELAS</span><span class="round-arrow" aria-hidden="true">↗</span></div>
<h2 id="journey-title">Anda tidak harus<br>memulai dengan semuanya.</h2><p>Cukup ceritakan yang Anda rasa aman untuk dibagikan.</p>
<ol class="journey-list">
<li><span class="step-number">01</span><div><h3>Ceritakan kejadian</h3><p>Pilih kategori, isi cerita, lalu tinjau sebelum dikirim.</p></div></li>
<li><span class="step-number">02</span><div><h3>Simpan akses pribadi</h3><p>Kode dan frasa akses menjadi kunci untuk kembali.</p></div></li>
<li><span class="step-number">03</span><div><h3>Pantau & lengkapi</h3><p>Lihat status, kirim bukti, dan baca tanggapan petugas.</p></div></li>
</ol><div class="journey-foot"><span aria-hidden="true">↳</span> Anda menentukan informasi pribadi yang dibagikan.</div>
</aside></section>
<aside class="urgency-bar"><span class="urgency-symbol" aria-hidden="true">!</span><div><strong>Keselamatan Anda tetap yang utama.</strong><p>Jika ada bahaya langsung, cari tempat aman dan hubungi layanan darurat atau petugas kampus terpercaya. SafeTrace bukan layanan tanggap darurat.</p></div></aside>
<section class="section-block" aria-labelledby="purpose-title">
<div class="section-heading"><div><p class="eyebrow">MENGAPA SAFETRACE?</p><h2 id="purpose-title">Bukan hanya menerima laporan.<br>Memperjelas langkah setelahnya.</h2></div><p>Kekerasan, perundungan, dan diskriminasi membutuhkan ruang pelaporan serta tindak lanjut yang bisa dipantau.</p></div>
<div class="grid three feature-grid">
<article class="panel feature"><span class="feature-index">01 / KENDALI INFORMASI</span><h3>Mulai tanpa membuka identitas</h3><p>Nama pelapor tidak diminta. Kontak bersifat opsional dan hanya dapat dibuka petugas berwenang setelah Anda memberi izin.</p></article>
<article class="panel feature"><span class="feature-index">02 / TINDAK LANJUT</span><h3>Tahu sampai di mana</h3><p>Status, komunikasi, dan bukti berada dalam satu ruang laporan. Kembali menggunakan kode serta frasa akses Anda.</p></article>
<article class="panel feature"><span class="feature-index">03 / TANGGUNG JAWAB</span><h3>Penanganan lebih terarah</h3><p>Ketua mengatur penugasan. Petugas menindaklanjuti kasus. Batas waktu dan eskalasi membantu memantau penanganan.</p></article>
</div></section>
<section class="grid two section-block">
<div><p class="eyebrow">SETELAH LAPORAN DIKIRIM</p><h2>Setiap status punya makna.</h2><p class="muted">Verifikasi adalah pemeriksaan informasi, bukan penetapan kesalahan seseorang.</p>
<ol class="process-list"><li><strong>Diterima</strong><span>Laporan tersimpan untuk diperiksa Satgas.</span></li><li><strong>Diverifikasi</strong><span>Informasi awal telah diperiksa.</span></li><li><strong>Ditangani</strong><span>Petugas melakukan tindak lanjut dan dapat meminta keterangan tambahan.</span></li><li><strong>Selesai atau ditutup</strong><span>Penanganan diakhiri dengan catatan petugas.</span></li></ol></div>
<div class="panel faq"><p class="eyebrow">SEBELUM MEMULAI</p><h2>Hal yang perlu Anda tahu</h2>
<details><summary>Apakah saya harus memiliki bukti?</summary><p>Tidak. Anda dapat mengirim cerita terlebih dahulu. Bukti JPG, PNG, atau PDF dapat ditambahkan dari ruang laporan setelah laporan dibuat.</p></details>
<details><summary>Bagaimana saya kembali ke laporan?</summary><p>Simpan kode pelacakan dan frasa akses yang ditampilkan satu kali. Masukkan keduanya di menu Lacak laporan. Tidak ada pemulihan jika akses hilang.</p></details>
<details><summary>Apa yang dilakukan Keluar cepat?</summary><p>Sesi diakhiri dan halaman netral dibuka. Fitur ini tidak menghapus riwayat browser atau jejak pada perangkat.</p></details>
<details><summary>Siapa yang dapat menangani laporan?</summary><p>Ketua Satgas dapat melihat dan menugaskan kasus. Petugas hanya mengakses kasus yang ditugaskan kepadanya. Administrator mengelola akun dan pengaturan, bukan isi kasus.</p></details></div>
</section>
@endsection