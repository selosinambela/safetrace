@extends('layout')
@section('title','Ruang laporan | SafeTrace')
@section('content')
<div class="page-heading summary"><div><p class="eyebrow">LANGKAH KETIGA / PANTAU & LENGKAPI</p><h1>Ruang laporan Anda</h1><p class="muted">Referensi kasus {{ $c->id }}. Status, pesan, dan bukti untuk satu laporan. Simpan kode akses agar dapat kembali.</p></div><a href="/case" class="btn secondary">Periksa pembaruan ↻</a></div>
@include('parts.status')
@if($notice && $c->recurring_pattern)<p class="notice">Ada laporan lain dengan informasi terlapor yang serupa. Ini belum merupakan kesimpulan atas kasus.</p>@endif
<nav class="actions section-links" aria-label="Bagian laporan"><a href="#messages">Pesan petugas</a><a href="#evidence">Bukti pendukung</a>@if($contact)<a href="#contact-consent">Izin kontak</a>@endif</nav>
<div class="grid split">@include('parts.messages',['messageUrl'=>'/case/message'])
<div class="stack">@include('parts.evidence',['uploadUrl'=>'/case/evidence','staffView'=>false])
@if($contact)
<section class="panel stack" id="contact-consent"><p class="eyebrow">KENDALI INFORMASI PRIBADI</p><h2>Izin akses kontak</h2>
@php($allowed=$contact->consented_at && !$contact->revoked_at)
<p class="soft">{{ $allowed?'Akses diizinkan. Petugas berwenang dapat membuka kontak Anda.':'Kontak terkunci. Petugas belum diizinkan membuka kontak Anda.' }}</p>
<p class="small">Komunikasi melalui pesan kasus tetap dapat dilakukan tanpa membuka kontak.</p>
<form method="post" action="/case/consent">@csrf<button class="btn {{ $allowed?'secondary':'' }}" name="consent" value="{{ $allowed?'no':'yes' }}">{{ $allowed?'Cabut izin akses kontak':'Izinkan petugas membuka kontak' }}</button></form>
<small>Pencabutan izin mencegah pembukaan selanjutnya, bukan menghapus informasi yang sudah dilihat.</small></section>
@endif</div></div>
@endsection