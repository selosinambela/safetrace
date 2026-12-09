@extends('layout')
@section('title','Buat laporan | SafeTrace')
@section('content')
<div class="page-heading compact-heading"><p class="eyebrow">PELAPOR / TANPA AKUN</p><h1>Ceritakan kejadian.</h1><p class="lead">Isi cerita, perkiraan waktu, dan konteks kejadian. Tinjau, kirim, lalu simpan akses pribadi Anda.</p></div>
<div class="form-layout"><div>
<ol class="wizard-nav" aria-label="Tahapan formulir" data-wizard-nav hidden><li aria-current="step"><span>1</span> Isi laporan</li><li><span>2</span> Tinjau & kirim</li></ol>
<form class="panel" method="post" action="/report" id="report-form" autocomplete="off">@csrf
<fieldset data-step="0"><legend class="sr-only" tabindex="-1">Isi laporan</legend><div class="stack">
<label>Jenis kejadian <span class="optional">· wajib</span><select name="category" required><option value="">Pilih kategori kejadian</option>@foreach(config('safetrace.categories') as $x)<option>{{ $x }}</option>@endforeach</select></label>
<label>Cerita kejadian <span class="optional">· wajib</span><textarea name="narrative" rows="5" minlength="20" maxlength="10000" required aria-describedby="narrative-help" placeholder="Apa yang terjadi, kapan, dan apa yang perlu diketahui petugas?"></textarea><small id="narrative-help">20–10.000 karakter. Hindari identitas pribadi yang tidak diperlukan.</small></label>
<label>Perkiraan waktu kejadian <span class="optional">· wajib</span><input name="incident_time" maxlength="200" required placeholder="Contoh: awal Desember; tulis tidak ingat jika belum tahu"></label>
<label>Lokasi / konteks kejadian <span class="optional">· wajib</span><input name="incident_context" maxlength="500" required placeholder="Contoh: ruang kelas atau grup percakapan; tidak perlu alamat pribadi"></label>
<label class="consent"><input type="checkbox" name="urgent" value="1"><span>Saya membutuhkan perhatian segera karena ada ancaman atau risiko yang masih berlangsung.</span></label>
<p class="small">Permintaan ini membantu antrean awal, bukan layanan respons darurat. Satgas akan menilai urgensinya.</p>
<label class="consent"><input type="checkbox" name="good_faith" value="1" required><span>Saya menyampaikan laporan sesuai pengetahuan saya dengan itikad baik, tanpa sengaja mengada-ada. Ketidakpastian boleh dijelaskan.</span></label>
<div hidden aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
<details class="optional-fields"><summary>Tambahkan area, terlapor, atau kontak <span class="optional">· opsional</span></summary><div class="stack">
<label>Area kejadian<select name="area"><option value="">Tidak ingin menyebutkan</option>@foreach(config('safetrace.areas') as $x)<option>{{ $x }}</option>@endforeach</select></label>
<div class="grid two"><label>Nama / inisial terlapor<input name="subject_name" maxlength="150" placeholder="Bukan nama Anda"></label><label>Unit atau jabatan terlapor<input name="unit" maxlength="150"></label></div>
<p class="small">Informasi terlapor membantu melihat kemiripan laporan, bukan membuktikan kesalahan.</p>
<label>Kontak Anda<input name="contact" maxlength="300" aria-describedby="contact-help" placeholder="Email atau nomor yang aman dihubungi"><small id="contact-help">Disimpan terenkripsi. Petugas baru dapat membukanya setelah Anda memberi izin dari ruang laporan.</small></label>
</div></details>
</div></fieldset>
<section data-step="1" hidden><h2 tabindex="-1">Sudah sesuai?</h2><p class="small">Setelah dikirim, cerita tidak dapat diedit. Keterangan tambahan tetap bisa dikirim lewat pesan.</p><dl class="review-list" id="report-review"></dl><p class="soft">Setelah kirim: simpan kode dan frasa akses, lalu masuk ke ruang laporan untuk menambahkan bukti atau membaca pesan.</p></section>
<div class="form-actions"><button type="button" class="btn secondary" data-previous hidden>← Ubah isian</button><button type="button" class="btn" data-next hidden>Tinjau laporan →</button><button type="submit" class="btn" data-send>Kirim laporan</button></div>
<noscript><p class="small">Tinjau isian di atas sebelum mengirim. Informasi tambahan dapat dibuka bila diperlukan.</p></noscript>
</form></div>
<aside class="panel form-aside stack compact-aside"><p class="eyebrow">SINGKATNYA</p><h2>Tidak perlu daftar akun.</h2><p class="small">Setelah laporan dikirim, Anda mendapat <strong>kode pelacakan + frasa akses</strong>. Simpan keduanya untuk kembali. Akses tidak dapat dipulihkan jika hilang.</p><div class="line"></div><h3>Bukti boleh menyusul.</h3><p class="small">Tidak memiliki bukti awal bukan berarti laporan palsu. Tambahkan JPG, PNG, atau PDF dari ruang laporan. Maksimal 10 MB per file.</p><details><summary>Privasi & keluar cepat</summary><p>Nama pelapor tidak diminta. Keluar cepat mengakhiri sesi dan membuka halaman netral, tetapi tidak menghapus riwayat browser. Isian belum terkirim tidak disimpan.</p></details></aside>
</div>
@endsection