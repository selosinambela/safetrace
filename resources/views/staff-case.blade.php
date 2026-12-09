@extends('layout')
@section('title','Detail kasus | SafeTrace')
@section('content')
<a class="text-link" href="/staff">← Kembali ke daftar kasus</a>
<div class="page-heading"><p class="eyebrow">KASUS {{ substr($c->id,-8) }}</p><h1>{{ $c->category }}</h1></div>
@include('parts.status',['staffContext'=>true])
<div class="soft summary"><div><strong>Batas tindak lanjut</strong><p>{{ $c->sla_due_at ? $c->sla_due_at->timezone('Asia/Jakarta')->format('d/m/Y H:i').' WIB' : 'Tidak ada batas waktu aktif.' }}</p></div><div>@if($c->recurring_pattern)<span class="tag">Indikasi pola · perlu pemeriksaan manusia</span>@endif @if($c->escalation_level)<span class="tag warning">{{ (int)$c->escalation_level===1?'Perlu tindak lanjut':'Tindak lanjut mendesak · koordinasikan secara manual' }}</span>@endif</div></div>
<nav class="actions section-links" aria-label="Bagian kasus"><a href="#case-detail">Isi laporan</a><a href="#messages">Pesan</a><a href="#evidence">Bukti</a><a href="#handling">Penanganan</a></nav>
<div class="grid split"><div class="stack">
<article class="panel stack" id="case-detail"><h2>Isi laporan</h2><p class="pre">{{ $details['narrative'] }}</p><div class="line"></div><p>Area: {{ $c->area_code?:'Tidak disebutkan' }}</p><p>Perkiraan waktu: {{ $details['incident_time']??'Belum tersedia (laporan lama)' }}</p><p>Lokasi / konteks: {{ $details['incident_context']??'Belum tersedia (laporan lama)' }}</p><p class="small">{{ isset($details['good_faith_at'])?'Pernyataan itikad baik diterima saat pengiriman.':'Laporan lama: belum ada pernyataan itikad baik.' }} Pernyataan ini bukan bukti kebenaran laporan.</p><p>Terlapor: {{ $details['subject_name']?:'Tidak disebutkan' }}</p><p>Unit: {{ $details['unit']?:'Tidak disebutkan' }}</p>
@if($contact && $contact->consented_at && !$contact->revoked_at)
<form method="post" action="/staff/cases/{{ $c->id }}/contact">@csrf<button class="btn secondary">Buka kontak dengan izin</button></form>
@else
<small>Kontak tidak tersedia atau belum diizinkan pelapor.</small>
@endif
</article>
@include('parts.messages',['messageUrl'=>'/staff/cases/'.$c->id.'/message'])
@include('parts.evidence',['uploadUrl'=>'/staff/cases/'.$c->id.'/upload','staffView'=>true])
</div><div class="stack">
<section class="panel stack" id="handling"><h2>Langkah penanganan</h2><p class="small">Nilai relevansi, kecukupan informasi, duplikasi, dan urgensi. Tidak ada bukti awal bukan alasan otomatis untuk menolak. Layak ditindaklanjuti bukan berarti tuduhan terbukti.</p>
@if(count(\App\Services\CaseFlow::NEXT[$c->status]))
<form method="post" action="/staff/cases/{{ $c->id }}/transition" class="stack">@csrf<label>Status berikutnya<select name="status" data-transition-status>@foreach(\App\Services\CaseFlow::NEXT[$c->status] as $s)<option value="{{ $s }}">{{ \App\Services\CaseFlow::LABELS[$s] }}</option>@endforeach</select></label><fieldset class="stack" data-review-checks><legend>Peninjauan awal</legend><label class="consent"><input type="checkbox" name="relevant" value="1"><span>Dalam lingkup penanganan kampus; kemiripan atau duplikasi sudah diperiksa.</span></label><label class="consent"><input type="checkbox" name="sufficient" value="1"><span>Informasi cukup untuk mulai pemeriksaan, bukan penetapan kesalahan.</span></label><small>Wajib hanya untuk Layak ditindaklanjuti / Ditangani. Jika belum cukup, pilih Menunggu Pelapor.</small></fieldset>
<label>Prioritas setelah penilaian<select name="priority">@foreach(['normal'=>'Rutin','high'=>'Tinggi','emergency'=>'Mendesak'] as $value=>$label)<option value="{{ $value }}" @selected($c->priority===$value)>{{ $label }}</option>@endforeach</select></label><label class="consent"><input type="checkbox" name="urgency_reviewed" value="1" required><span>Saya sudah menilai kebutuhan perlindungan dan urgensi tindak lanjut.</span></label>
<label>Catatan internal / dasar keputusan<textarea name="reason" required id="transition-reason" rows="3" maxlength="2000" aria-describedby="reason-hint"></textarea><small id="reason-hint">Wajib untuk setiap keputusan, termasuk pembukaan kembali.</small></label><label>Penjelasan untuk pelapor<textarea name="public_update" rows="3" maxlength="2000" required placeholder="Jelaskan langkah berikutnya, pertanyaan pelengkap, atau alasan penutupan tanpa informasi internal."></textarea></label><p class="small">Penjelasan otomatis dikirim sebagai pesan bersama perubahan status. Catatan internal hanya dibaca staf. Untuk membuka kembali, pilih Diterima dan jelaskan informasi baru yang menjadi dasarnya.</p><button class="btn">Perbarui status</button></form>
@else
<p class="soft">Penanganan telah berakhir. Status tidak dapat diubah.</p>
@endif
</section>
<section class="panel stack"><h2>Riwayat penanganan</h2><small>Semua waktu ditampilkan dalam WIB.</small>
@forelse($history as $h)
<div class="file"><strong>{{ \App\Services\CaseFlow::LABELS[$h->from_status] }} → {{ \App\Services\CaseFlow::LABELS[$h->to_status] }}</strong><small>{{ \Illuminate\Support\Carbon::parse($h->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</small>@if($h->reason_ciphertext)<p>{{ \Illuminate\Support\Facades\Crypt::decryptString($h->reason_ciphertext) }}</p>@endif</div>
@empty
<p class="small">Belum ada perubahan status setelah laporan diterima.</p>
@endforelse
<h3>Eskalasi</h3>
@forelse($escalations as $e)
<div class="file">Level {{ $e->level }} · {{ \Illuminate\Support\Carbon::parse($e->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</div>
@empty
<p class="small">Belum ada eskalasi batas waktu.</p>
@endforelse
</section></div></div>
@endsection