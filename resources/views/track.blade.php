@extends('layout')
@section('title','Akses laporan | SafeTrace')
@section('content')
<div class="narrow">
@include('parts.access-nav')
<div class="compact-heading"><p class="eyebrow">PELAPOR / TANPA AKUN</p><h1>Buka laporan Anda.</h1><p class="lead">Masukkan dua kunci yang Anda simpan saat melapor. Bukan email atau kata sandi akun staf.</p></div>
<form method="post" action="/track" class="panel stack" autocomplete="off">@csrf
<label>Kode pelacakan<input name="tracking" required autocomplete="off" maxlength="64" placeholder="ST-..." spellcheck="false" autocapitalize="characters"></label>
<label>Frasa akses<input type="password" name="passphrase" required autocomplete="off" maxlength="128" id="passphrase" spellcheck="false"><small>Kunci rahasia yang diberikan bersama kode pelacakan.</small></label>
<button class="quiet" type="button" data-toggle-password="passphrase" aria-pressed="false" hidden>Tampilkan frasa akses</button>
<button class="btn">Buka ruang laporan →</button>
</form><details><summary>Belum punya kode atau akses hilang?</summary><p>Kode dan frasa akses diterbitkan satu kali setelah laporan dikirim. Jika belum melapor, <a class="text-link" href="/report">buat laporan baru</a>. Jika pernah melapor, periksa tempat Anda menyimpan kedua kunci; tidak tersedia pemulihan akses.</p></details>
<p class="small access-help">Untuk membuat laporan, Anda <strong>tidak perlu daftar atau masuk akun</strong>.</p>
</div>
@endsection