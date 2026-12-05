@extends('layouts.panel')
@section('title', 'Dashboard Guru')
@section('content')
<div class="top"><div><div class="eyebrow">Dashboard guru</div><h1>Halo, {{ strtok(auth()->user()->name, ' ') }} {{ explode(' ', auth()->user()->name)[1] ?? '' }}.</h1></div></div>
<div class="kpis"><div class="kpi o"><b>{{ $stats['pending'] }}</b><span>Menunggu review</span></div><div class="kpi"><b>{{ $stats['published'] }}</b><span>Published</span></div><div class="kpi"><b>{{ $stats['revision'] }}</b><span>Sedang revisi</span></div><div class="kpi"><b>{{ $stats['mine'] }}</b><span>Sudah kamu review</span></div></div>
<div class="gl box" style="margin-bottom:30px"><div class="box-h"><h2>Tugas yang saya buat</h2><a href="{{ route('assignments.index') }}">Kelola @include('partials.ico', ['n' => 'arrow'])</a></div>
    <p class="small mute" style="margin:10px 0">{{ $toGrade }} pengumpulan menunggu dinilai</p>
    @forelse ($tugas as $t)<div class="lrow" style="grid-template-columns:1fr auto"><div><b>{{ $t->title }}</b><small>deadline {{ $t->deadline->translatedFormat('d M Y, H:i') }} &middot; {{ $t->submissions_count }} terkumpul</small></div><a class="btn sm" href="{{ route('assignments.show', $t) }}">Buka</a></div>
    @empty<p class="mute" style="padding:12px 0">Belum ada tugas. <a href="{{ route('assignments.create') }}">Buat tugas pertama</a>.</p>@endforelse</div>
<div class="cols2"><div><div class="blk-title"><h2>Antrian review</h2></div>
    @forelse ($pending as $w)<div class="rowi"><img src="{{ $w->image_url }}" alt=""><div><b>{{ $w->title }}</b><span class="small mute">{{ $w->user->name }} &middot; {{ $w->category->name }} &middot; {{ $w->created_at->diffForHumans() }}</span></div><a class="btn sm" href="{{ route('guru.review', $w) }}">Periksa</a></div>
    @empty<p class="mute" style="padding:20px 0">Tidak ada karya yang menunggu. Semua beres.</p>@endforelse</div>
<div><div class="blk-title"><h2>Aktivitas review</h2></div><ul class="act">@forelse ($history as $w)<li><b>{{ $w->title }}</b> <span class="mute">({{ $w->user->name }})</span><br><span class="st {{ $w->status }}">{{ $w->status_label }}</span> <span class="small mute">&middot; {{ $w->reviewed_at->diffForHumans() }}</span></li>@empty<li class="mute">Belum ada review.</li>@endforelse</ul></div></div>
@endsection
