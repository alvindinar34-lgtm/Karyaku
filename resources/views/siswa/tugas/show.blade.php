@extends('layouts.panel')
@section('title', $assignment->title)
@section('content')
<a href="{{ route('student.assignments.index') }}" class="small mute">&larr; Semua tugas</a>
<div class="ph" style="margin-top:12px"><div><div class="ey2">{{ $assignment->category->name }}</div><h1 class="h-big" style="font-size:clamp(34px,4vw,54px)">{{ $assignment->title }}</h1>
    <p class="sub">Dari {{ $assignment->teacher->name }} &middot; deadline <b>{{ $assignment->deadline->translatedFormat('d F Y, H:i') }}</b>@if ($assignment->allow_late) (boleh terlambat) @endif</p></div>
    @php $key = $sub ? $sub->status : 'belum'; @endphp<span class="st {{ \App\Models\AssignmentSubmission::COLORS[$key] }}" style="margin-top:40px">{{ \App\Models\AssignmentSubmission::LABELS[$key] }}</span></div>
<div class="two2">
<div>
    <div class="gl box" style="margin-bottom:24px"><div class="box-h"><h2>Instruksi</h2></div><p style="white-space:pre-line;margin-top:14px">{{ $assignment->description }}</p>
        @if ($assignment->reference_url)<p style="margin-top:14px"><a class="btn sm ghost" href="{{ $assignment->reference_url }}" target="_blank">Unduh file referensi</a></p>@endif</div>
    <div class="gl box"><div class="box-h"><h2>Kriteria penilaian</h2></div><table style="margin-top:8px">@foreach ($assignment->criteria as $c)<tr><td>{{ $c->name }}</td><td style="text-align:right"><b>{{ $c->weight }}%</b></td></tr>@endforeach</table></div>
</div>
<div>
    @if ($sub && $sub->graded_at)
        <div class="gl box"><div class="box-h"><h2>Hasil penilaian</h2></div>
            <div style="text-align:center;padding:16px 0"><b style="font-size:56px;color:var(--ink2);letter-spacing:-.04em">{{ $sub->final_score }}</b><div class="mute">Nilai akhir</div></div>
            <table>@foreach ($assignment->criteria as $c)<tr><td>{{ $c->name }} <span class="mute small">({{ $c->weight }}%)</span></td><td style="text-align:right"><b>{{ $sub->scores->firstWhere('criterion_id', $c->id)?->score ?? '-' }}</b></td></tr>@endforeach</table>
            @if ($sub->feedback)<div class="fbk" style="margin-top:16px"><b>Feedback guru:</b><br>{{ $sub->feedback }}</div>@endif
            <p style="margin-top:14px"><a class="btn sm ghost" href="{{ $sub->file_url }}" target="_blank">Lihat file yang kamu kumpulkan</a></p></div>
    @else
        <form class="gl box" method="POST" enctype="multipart/form-data" action="{{ route('student.assignments.submit', $assignment) }}">@csrf
            <div class="box-h"><h2>Pengumpulan</h2></div>
            @if ($sub)<p class="small" style="margin-top:12px">File saat ini: <a href="{{ $sub->file_url }}" target="_blank">buka file</a> &middot; dikumpulkan {{ $sub->submitted_at->translatedFormat('d M Y, H:i') }}@if ($sub->is_late) (terlambat)@endif</p>@endif
            @if ($assignment->can_submit)
                <div class="field" style="margin-top:14px"><label>{{ $sub ? 'Ganti file (opsional)' : 'File hasil pengerjaan' }}</label><input type="file" name="file">@error('file')<div class="err">{{ $message }}</div>@enderror<small class="mute">JPG, PNG, WEBP, PDF, ZIP, atau MP4 &middot; maks 20 MB</small></div>
                <div class="field"><label>Keterangan (opsional)</label><textarea name="note" rows="3">{{ old('note', $sub->note ?? '') }}</textarea></div>
                @if ($assignment->is_overdue)<p class="small" style="color:#b91c1c;margin-bottom:10px">Deadline sudah lewat, pengumpulan akan ditandai terlambat.</p>@endif
                <button class="btn-or">{{ $sub ? 'Perbarui pengumpulan' : 'Kumpulkan tugas' }}</button>
            @else<p class="fbk" style="margin-top:14px">Pengumpulan sudah ditutup karena melewati deadline.</p>@endif
        </form>
    @endif
</div></div>
@endsection
