@extends('layouts.panel')
@section('title', 'Tugas')
@section('content')
<div class="ph"><div><div class="ey2">Tugas</div><h1 class="h-big" style="font-size:clamp(40px,4.6vw,64px)">Tugas dari<br><em>Guru.</em></h1><p class="sub">Kerjakan, kumpulkan sebelum deadline, dan lihat nilaimu di sini.</p></div></div>
<div class="pl" style="margin-bottom:22px"><a class="{{ request('status') ? '' : 'on' }}" href="{{ route('student.assignments.index') }}">Semua</a>
    @foreach (\App\Models\AssignmentSubmission::LABELS as $k => $v)<a class="{{ request('status') === $k ? 'on' : '' }}" href="{{ route('student.assignments.index', ['status' => $k]) }}">{{ $v }}</a>@endforeach</div>
<div class="gl box"><table><tr><th>Tugas</th><th>Kategori</th><th>Guru</th><th>Diberikan</th><th>Deadline</th><th>Status</th><th></th></tr>
@forelse ($items as $a)
<tr><td><a href="{{ route('student.assignments.show', $a) }}"><b>{{ $a->title }}</b></a></td><td>{{ $a->category->name }}</td><td>{{ $a->teacher->name }}</td>
    <td>{{ $a->published_at?->translatedFormat('d M Y') }}</td><td class="{{ $a->is_overdue && ! $a->mySub ? 'late' : '' }}">{{ $a->deadline->translatedFormat('d M Y, H:i') }}</td>
    <td><span class="st {{ \App\Models\AssignmentSubmission::COLORS[$a->myStatus] }}">{{ \App\Models\AssignmentSubmission::LABELS[$a->myStatus] }}</span>@if ($a->mySub?->final_score !== null)<div class="small"><b>{{ $a->mySub->final_score }}</b></div>@endif</td>
    <td><a class="btn sm" href="{{ route('student.assignments.show', $a) }}">{{ $a->mySub ? 'Lihat' : 'Kerjakan' }}</a></td></tr>
@empty<tr><td colspan="7" class="mute" style="padding:30px;text-align:center">Belum ada tugas untukmu.</td></tr>@endforelse</table></div>
@endsection
