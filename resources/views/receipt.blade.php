@extends('layout')
@section('title','Simpan akses laporan | SafeTrace')
@section('content')
<div class="narrow"><div class="receipt-mark" aria-hidden="true">✓</div><p class="eyebrow">LANGKAH KEDUA / SIMPAN AKSES</p><h1>Laporan Anda diterima.</h1><p class="lead">Simpan kedua kunci di bawah sebelum melanjutkan. Keduanya diperlukan untuk membuka laporan di lain waktu.</p>
<div class="panel stack"><div><h2>Kode pelacakan</h2><code class="secret">{{ $code }}</code></div><div><h2>Frasa akses</h2><code class="secret">{{ $pass }}</code></div>
<p class="soft">Hanya ditampilkan satu kali dan tidak dapat dipulihkan jika hilang. Jangan membagikan keduanya: siapa pun yang memilikinya dapat membuka laporan ini.</p>
<label class="check" data-saved-confirm hidden><input type="checkbox" id="saved-access"> Saya sudah menyimpan kode dan frasa akses di tempat aman.</label>
<a href="/case" class="btn" id="open-case">Lanjut ke ruang laporan →</a><p class="small">Berikutnya: unggah bukti bila ada, periksa pesan, dan atur izin kontak. Untuk kembali nanti, gunakan menu Lacak laporan.</p>
</div></div>
@endsection