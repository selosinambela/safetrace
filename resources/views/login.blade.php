@extends('layout')
@section('title','Masuk Satgas | SafeTrace')
@section('content')
<div class="narrow">
@include('parts.access-nav')
<div class="compact-heading"><p class="eyebrow">SATU AKUN / SELURUH PENANGANAN</p><h1>Masuk sebagai Satgas.</h1><p class="lead">Buka laporan, balas pesan, dan perbarui status dari satu ruang kerja. Pelapor tetap tidak perlu akun.</p></div>
<form method="post" action="/staff/login" class="panel stack" id="staff-login">@csrf
<label>Email Satgas<input type="email" name="email" required autocomplete="username"></label>
<label>Kata sandi<input type="password" name="password" required autocomplete="current-password"></label>
<button class="btn">Masuk ke ruang kerja →</button></form>
@if(config('safetrace.demo') && app()->environment('local'))
<div class="demo-access stack"><strong>Akun demo Satgas</strong><p class="small">Email: <code>satgas@safetrace.test</code><br>Kata sandi: <code>DemoSafeTrace!2026</code></p><button type="button" class="quiet" data-demo-email="satgas@safetrace.test" data-demo-password="DemoSafeTrace!2026" hidden>Isi akun demo</button><p id="demo-status" class="small" role="status"></p></div>
@endif
<p class="small access-help">Belum punya akun? Minta staf Satgas yang berwenang membuatkannya dari Pengaturan. Tidak ada pendaftaran mandiri.</p>
<p class="small access-help">Ingin melapor? <a class="text-link" href="/report">Buat laporan tanpa akun</a>. Sudah melapor? <a class="text-link" href="/track">Lacak laporan Anda</a>.</p>
</div>
@endsection
