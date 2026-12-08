@extends('layout')
@section('title','Masuk staf | SafeTrace')
@section('content')
<div class="narrow"><p class="eyebrow">KHUSUS STAF BERWENANG</p><h1>Masuk ke ruang kerja.</h1><p class="lead">Ketua dan petugas menangani laporan sesuai kewenangannya. Administrator mengelola akun serta pengaturan sistem.</p>
<form method="post" action="/staff/login" class="panel stack">@csrf<label>Email staf<input type="email" name="email" required autocomplete="username"></label><label>Kata sandi<input type="password" name="password" required autocomplete="current-password"></label><button class="btn">Masuk ke ruang kerja →</button></form>
<p class="soft">Anda pelapor? Tidak perlu masuk sebagai staf. Gunakan <a class="text-link" href="/track">Lacak laporan</a> dengan kode dan frasa akses Anda.</p></div>
@endsection