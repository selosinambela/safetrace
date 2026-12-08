@php
$reporterHints = [
 'received'=>'Laporan sudah tersimpan dan menunggu pemeriksaan Satgas. Anda dapat menambahkan bukti atau keterangan lewat pesan.',
 'verified'=>'Informasi awal telah diperiksa. Satgas akan melanjutkan penanganan. Verifikasi bukan penetapan kesalahan terlapor.',
 'handling'=>'Kasus sedang ditindaklanjuti. Periksa pesan secara berkala dan jawab pertanyaan petugas jika ada.',
 'waiting'=>'Petugas membutuhkan keterangan tambahan dari Anda. Baca pesan di bawah, lalu kirim jawaban agar penanganan dapat dilanjutkan.',
 'resolved'=>'Penanganan dinyatakan selesai. Anda masih dapat membaca pesan dan daftar bukti, tetapi tidak dapat menambahkan pesan atau file.',
 'closed'=>'Kasus telah ditutup. Anda masih dapat membaca pesan dan daftar bukti. Pengiriman pesan dan bukti baru tidak tersedia.'
];
$staffHints = [
 'received'=>'Baca isi laporan dan bukti, tentukan penugasan bila diperlukan, lalu ubah status ke Diverifikasi setelah pemeriksaan awal.',
 'verified'=>'Tentukan petugas yang menangani, kemudian lanjutkan ke Ditangani. Jika perlu ditutup, catat alasannya.',
 'handling'=>'Lakukan tindak lanjut dan dokumentasikan komunikasi. Minta keterangan lewat pesan sebelum memilih Menunggu Pelapor.',
 'waiting'=>'Periksa balasan pelapor. Setelah keterangan diterima, ubah status kembali ke Ditangani; balasan tidak mengubah status secara otomatis.',
 'resolved'=>'Penanganan sudah selesai. Pesan dan bukti hanya dapat dibaca; perubahan status tidak tersedia.',
 'closed'=>'Kasus sudah ditutup. Pesan dan bukti hanya dapat dibaca; perubahan status tidak tersedia.'
];
@endphp
<section class="panel status-banner">
<div class="summary"><div><p class="eyebrow">STATUS SAAT INI</p><h2>{{ \App\Services\CaseFlow::LABELS[$c->status] }}</h2><p class="small">{{ $c->category }} · Diterima {{ $c->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p></div><span class="tag {{ $c->status==='waiting'?'warning':'' }}">{{ in_array($c->status,['resolved','closed'])?'Penanganan berakhir':'Penanganan berlangsung' }}</span></div>
<p class="status-explanation">{{ ($staffContext??false)?$staffHints[$c->status]:$reporterHints[$c->status] }}</p>
@if($c->status!=='closed')
<ol class="status-track" aria-label="Tahapan penanganan">@foreach(['received','verified','handling','resolved'] as $state)<li @if($c->status===$state || ($state==='handling' && $c->status==='waiting')) aria-current="step" @endif>{{ $state==='handling' && $c->status==='waiting'?'Menunggu keterangan':\App\Services\CaseFlow::LABELS[$state] }}</li>@endforeach</ol>
@endif
</section>