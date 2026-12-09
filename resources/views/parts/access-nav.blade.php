<nav class="access-nav" aria-label="Jenis akses">
<a href="/track" @if(request()->is('track')) aria-current="page" @endif><strong>Pelapor</strong><span>Kode + frasa akses</span></a>
<a href="/staff/login" @if(request()->is('staff/login')) aria-current="page" @endif><strong>Satgas</strong><span>Email + kata sandi</span></a>
</nav>