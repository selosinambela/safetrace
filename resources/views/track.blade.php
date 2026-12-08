@extends('layout')
@section('title','Lacak laporan | SafeTrace')
@section('content')
<div class="narrow"><p class="eyebrow">KEMBALI KE RUANG LAPORAN</p><h1>Lanjutkan dari sini.</h1><p class="lead">Gunakan kode dan frasa akses yang Anda simpan saat mengirim laporan. Anda tidak memerlukan akun atau email.</p>
<form method="post" action="/track" class="panel stack" autocomplete="off">@csrf
<label>Kode pelacakan<input name="tracking" required autocomplete="off" maxlength="64" placeholder="ST-..." spellcheck="false" autocapitalize="characters"></label>
<label>Frasa akses<input type="password" name="passphrase" required autocomplete="off" maxlength="128" id="passphrase" spellcheck="false"></label>
<button class="quiet" type="button" data-toggle-password="passphrase" aria-pressed="false" hidden>Tampilkan frasa akses</button>
<button class="btn">Buka ruang laporan →</button>
<p class="small">Anda dapat melihat status, membaca pesan petugas, dan melengkapi bukti selama penanganan masih berlangsung.</p>
</form><details><summary>Kode atau frasa akses hilang?</summary><p>Periksa tempat Anda menyimpan kedua kunci. SafeTrace tidak menyediakan pemulihan akses karena tidak mengaitkan laporan dengan akun pribadi.</p></details><p class="small">Belum mengirim laporan? <a class="text-link" href="/report">Buat laporan baru</a>.</p></div>
@endsection