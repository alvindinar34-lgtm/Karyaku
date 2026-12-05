@extends('layouts.panel')
@section('title', $assignment->title)
@section('content')
<a href="{{ route('assignments.index') }}" class="small mute">&larr; Semua tugas</a>
<div class="ph" style="margin-top:12px"><div><div class="ey2">{{ $assignment->category->name }}</div><h1 class="h-big" style="font-size:clamp(34px,4vw,54px)">{{ $assignment->title }}</h1>
    <p class="sub">Deadline {{ $assignment->deadline->translatedFormat('d F Y, H:i') }} &middot; <span class="st {{ $assignment->is_published ? 'published' : 'draft' }}">{{ $assignment->is_published ? 'Dipublikasikan' : 'Draft' }}</span>@if ($assignment->allow_late) &middot; boleh terlambat @endif</p></div>
    <a class="btn ghost" style="margin-top:30px" href="{{ route('assignments.edit', $assignment) }}">Edit tugas</a></div>
<div class="two2" style="margin-bottom:24px">
    <div class="gl box"><div class="box-h"><h2>Instruksi</h2></div><p style="white-space:pre-line;margin-top:14px">{{ $assignment->description }}</p>
        @if ($assignment->reference_url)<p style="margin-top:14px"><a class="btn sm ghost" href="{{ $assignment->reference_url }}" target="_blank">Lihat file referensi</a></p>@endif</div>
    <div class="gl box"><div class="box-h"><h2>Kriteria</h2></div><table style="margin-top:8px">@foreach ($assignment->criteria as $c)<tr><td>{{ $c->name }}</td><td style="text-align:right"><b>{{ $c->weight }}%</b></td></tr>@endforeach</table></div>
</div>
@php $sudah = $subs->count(); $dinilai = $subs->whereNotNull('graded_at')->count(); @endphp
<div class="gl box"><div class="box-h"><h2>Pengumpulan siswa</h2><span class="mute small">{{ $sudah }} dari {{ $students->count() }} mengumpulkan &middot; {{ $dinilai }} dinilai</span></div>
<table><tr><th>Siswa</th><th>Kelas</th><th>Status</th><th>Dikumpulkan</th><th>Nilai</th><th></th></tr>
@forelse ($students as $s) @php $sub = $subs->get($s->id); $key = $sub ? $sub->status : 'belum'; @endphp
<tr><td><b>{{ $s->name }}</b></td><td>{{ $s->kelas ?? '-' }}</td>
    <td><span class="st {{ \App\Models\AssignmentSubmission::COLORS[$key] }}">{{ \App\Models\AssignmentSubmission::LABELS[$key] }}</span></td>
    <td>{{ $sub?->submitted_at->translatedFormat('d M Y, H:i') ?? '-' }}</td><td>{{ $sub?->final_score ?? '-' }}</td>
    <td>@if ($sub)<a class="btn sm" href="{{ route('assignments.submission', [$assignment, $sub]) }}">{{ $sub->graded_at ? 'Lihat / ubah nilai' : 'Nilai' }}</a>@endif</td></tr>
@empty<tr><td colspan="6" class="mute" style="padding:24px;text-align:center">Belum ada siswa yang menjadi target tugas ini.</td></tr>@endforelse</table></div>
@endsection
