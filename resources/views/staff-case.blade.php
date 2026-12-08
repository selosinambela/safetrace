@extends('layout')
@section('title','Detail kasus | SafeTrace')
@section('content')
<a class="text-link" href="/staff">← Kembali ke daftar kasus</a>
<div class="page-heading"><p class="eyebrow">KASUS {{ substr($c->id,-8) }}</p><h1>{{ $c->category }}</h1></div>
@include('parts.status',['staffContext'=>true])
<div class="soft summary"><div><strong>Batas tindak lanjut</strong><p>{{ $c->sla_due_at ? $c->sla_due_at->timezone('Asia/Jakarta')->format('d/m/Y H:i').' WIB' : 'Tidak ada batas waktu aktif.' }}</p></div><div>@if($c->recurring_pattern)<span class="tag">Indikasi pola · perlu pemeriksaan manusia</span>@endif @if($c->escalation_level)<span class="tag warning">{{ (int)$c->escalation_level===1?'Eskalasi Ketua':'Eskalasi pimpinan melalui Ketua · tindak lanjut manual' }}</span>@endif</div></div>
<nav class="actions section-links" aria-label="Bagian kasus"><a href="#case-detail">Isi laporan</a><a href="#messages">Pesan</a><a href="#evidence">Bukti</a><a href="#handling">Penanganan</a></nav>
<div class="grid split"><div class="stack">
<article class="panel stack" id="case-detail"><h2>Isi laporan</h2><p class="pre">{{ $details['narrative'] }}</p><div class="line"></div><p>Area: {{ $c->area_code?:'Tidak disebutkan' }}</p><p>Terlapor: {{ $details['subject_name']?:'Tidak disebutkan' }}</p><p>Unit: {{ $details['unit']?:'Tidak disebutkan' }}</p>
@if($contact && $contact->consented_at && !$contact->revoked_at)
<form method="post" action="/staff/cases/{{ $c->id }}/contact">@csrf<button class="btn secondary">Buka kontak dengan izin</button></form>
@else
<small>Kontak tidak tersedia atau belum diizinkan pelapor.</small>
@endif
</article>
@include('parts.messages',['messageUrl'=>'/staff/cases/'.$c->id.'/message'])
@include('parts.evidence',['uploadUrl'=>'/staff/cases/'.$c->id.'/upload','staffView'=>true])
</div><div class="stack">
<section class="panel stack" id="handling"><h2>Langkah penanganan</h2><p class="small">Penugasan menentukan siapa yang menangani. Status menjelaskan perkembangan; keduanya dikelola terpisah.</p>
@if(auth()->user()->role==='chair' && !in_array($c->status,['resolved','closed']))
<form method="post" action="/staff/cases/{{ $c->id }}/assign" class="stack">@csrf<label>Petugas penanggung jawab<select name="staff_id" required><option value="">Pilih petugas</option>@foreach($staff as $s)<option value="{{ $s->id }}" @selected($c->assigned_to==$s->id)>{{ $s->name }}</option>@endforeach</select></label><button class="btn secondary">Simpan penugasan</button></form><div class="line"></div>
@endif
@if(count(\App\Services\CaseFlow::NEXT[$c->status]))
<form method="post" action="/staff/cases/{{ $c->id }}/transition" class="stack">@csrf<label>Status berikutnya<select name="status" data-transition-status>@foreach(\App\Services\CaseFlow::NEXT[$c->status] as $s)<option value="{{ $s }}">{{ \App\Services\CaseFlow::LABELS[$s] }}</option>@endforeach</select></label><label>Alasan / catatan<textarea name="reason" id="transition-reason" rows="3" maxlength="2000" aria-describedby="reason-hint"></textarea><small id="reason-hint">Alasan wajib untuk Menunggu Pelapor, Selesai, atau Ditutup.</small></label><p class="small">Catatan ini untuk staf. Sampaikan informasi bagi pelapor melalui pesan kasus.</p><button class="btn">Perbarui status</button></form>
@else
<p class="soft">Penanganan telah berakhir. Penugasan dan status tidak dapat diubah.</p>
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