@extends('layout')
@section('title','Buat laporan | SafeTrace')
@section('content')
<div class="page-heading"><p class="eyebrow">LANGKAH PERTAMA / CERITAKAN DENGAN AMAN</p><h1>Buat laporan</h1><p class="lead">Mulai dari yang Anda ketahui. Hanya kategori dan cerita kejadian yang wajib diisi. Tidak perlu mencantumkan nama Anda.</p></div>
<div class="form-layout"><div>
<ol class="wizard-nav" aria-label="Tahapan formulir" data-wizard-nav hidden><li aria-current="step"><span>1</span> Kejadian</li><li><span>2</span> Informasi tambahan</li><li><span>3</span> Tinjau & kirim</li></ol>
<form class="panel" method="post" action="/report" id="report-form" autocomplete="off">
@csrf
<fieldset data-step="0"><legend tabindex="-1">Apa yang terjadi?</legend><div class="stack">
<p class="muted">Ceritakan kejadian dengan bahasa Anda sendiri, tanpa menyertakan identitas yang tidak diperlukan.</p>
<label>Jenis kejadian <span class="optional">· wajib</span><select name="category" required><option value="">Pilih kategori kejadian</option>@foreach(config('safetrace.categories') as $x)<option>{{ $x }}</option>@endforeach</select></label>
<label>Area kejadian <span class="optional">· opsional</span><select name="area"><option value="">Tidak ingin menyebutkan</option>@foreach(config('safetrace.areas') as $x)<option>{{ $x }}</option>@endforeach</select></label>
<label>Cerita kejadian <span class="optional">· wajib</span><textarea name="narrative" rows="7" minlength="20" maxlength="10000" required aria-describedby="narrative-help" placeholder="Apa yang terjadi? Kapan terjadi? Apa yang perlu diketahui petugas?"></textarea><small id="narrative-help">20–10.000 karakter. Anda tidak perlu menuliskan nama atau nomor identitas pribadi.</small></label>
</div></fieldset>
<fieldset data-step="1"><legend tabindex="-1">Informasi tambahan</legend><div class="stack">
<p class="soft">Semua isian di bagian ini opsional. Anda boleh melanjutkan tanpa mengisinya.</p>
<h3>Informasi pihak yang dilaporkan</h3><p class="small">Nama atau inisial dan unit membantu petugas melihat kemiripan laporan. Kemiripan bukan bukti kesalahan.</p>
<label>Nama / inisial terlapor <span class="optional">· opsional</span><input name="subject_name" maxlength="150" placeholder="Bukan nama Anda"></label>
<label>Unit atau jabatan terlapor <span class="optional">· opsional</span><input name="unit" maxlength="150"></label>
<div class="line"></div><label>Kontak Anda <span class="optional">· opsional</span><input name="contact" maxlength="300" aria-describedby="contact-help" placeholder="Email atau nomor yang aman dihubungi"><small id="contact-help">Kontak dienkripsi dan belum dapat dibuka petugas. Anda perlu memberi izin dari ruang laporan setelah laporan dibuat.</small></label>
</div></fieldset>
<section data-step="2" hidden><h2 tabindex="-1">Tinjau sebelum dikirim</h2><p class="muted">Pastikan cerita sudah sesuai. Laporan yang dikirim tidak dapat diedit; informasi tambahan bisa disampaikan lewat pesan.</p>
<dl class="review-list" id="report-review"></dl>
<p class="soft">Setelah mengirim, simpan kode dan frasa akses yang muncul satu kali. Bukti dapat diunggah pada langkah berikutnya.</p>
</section>
<div class="form-actions"><button type="button" class="btn secondary" data-previous hidden>← Kembali</button><button type="button" class="btn" data-next hidden>Lanjutkan →</button><button type="submit" class="btn" data-send>Kirim laporan</button></div>
<noscript><p class="small">Semua bagian ditampilkan. Tinjau isian di atas sebelum mengirim laporan.</p></noscript>
</form></div>
<aside class="panel form-aside stack"><p class="eyebrow">ANDA TETAP MEMEGANG KENDALI</p><h2>Yang perlu disiapkan</h2><ol><li>Cerita kejadian, minimal 20 karakter.</li><li>Tempat aman untuk menyimpan kode dan frasa akses.</li><li>Bukti jika tersedia—boleh ditambahkan nanti.</li></ol><div class="line"></div><h3>Setelah laporan dikirim</h3><p class="small">Laporan berstatus Diterima. Satgas memeriksa informasi, kemudian menindaklanjutinya. Pantau pesan secara berkala dari ruang laporan.</p><h3>Perlu meninggalkan halaman?</h3><p class="small">Keluar cepat mengakhiri sesi dan membuka halaman netral. Isian belum terkirim tidak disimpan; riwayat browser tidak dihapus.</p></aside>
</div>
@endsection