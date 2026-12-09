<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="referrer" content="no-referrer"><meta name="theme-color" content="#eae8de">
<title>@yield('title','SafeTrace')</title>
@if(file_exists(public_path('assets/tailwind.css')))<link rel="stylesheet" href="{{ asset('assets/tailwind.css') }}">@endif
<link rel="stylesheet" href="{{ asset('style.css') }}">@stack('head')
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}"><script defer src="{{ asset('app.js') }}"></script>
</head><body>
<a class="skip-link" href="#main">Lewati ke konten</a>
<header class="site-header"><div class="nav">
<a class="brand" href="/" aria-label="SafeTrace beranda"><span class="mark" aria-hidden="true">S<span>↗</span></span>SafeTrace<span class="brand-caption">RUANG AMAN KAMPUS</span></a>
<nav aria-label="Navigasi utama">
@auth
<span class="role-label">Staf Satgas</span>
<a href="/staff" @if(request()->is('staff','staff/cases/*')) aria-current="page" @endif>Laporan</a><a href="/admin" @if(request()->is('admin*')) aria-current="page" @endif>Pengaturan</a>
@else
<a href="/" @if(request()->is('/')) aria-current="page" @endif>Beranda</a>
<a href="/report" @if(request()->is('report')) aria-current="page" @endif>Buat laporan</a>
<a href="/track" @if(request()->is('track')) aria-current="page" @endif>Lacak laporan</a>
<a href="/staff/login" @if(request()->is('staff/login')) aria-current="page" @endif>Masuk staf</a>
@if(session()->has('reporter_case'))<a href="/case">Ruang laporan</a>@endif
@endauth
<form method="post" action="/exit" class="inline">@csrf<button class="quiet exit-button" type="submit" title="Mengakhiri sesi dan membuka halaman netral; tidak menghapus riwayat browser.">{{ auth()->check()?'Keluar akun':'Keluar cepat' }} <span aria-hidden="true">↗</span></button></form>
</nav></div></header>
<main id="main" class="container">
@if($errors->any())<div class="alert" role="alert"><strong>Periksa kembali isian Anda</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul><p class="small">Untuk menjaga privasi, isi sensitif tidak diisi ulang otomatis setelah kesalahan.</p></div>@endif
@if(session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
@yield('content')
</main>
<footer><div class="footer-inner"><div><strong>SafeTrace</strong><p>Ruang untuk didengar. Alur untuk ditindaklanjuti.</p></div><span>Prototipe pelaporan dan penanganan kasus kampus</span><a href="/staff/login">Akses staf ↗</a></div></footer>
</body></html>