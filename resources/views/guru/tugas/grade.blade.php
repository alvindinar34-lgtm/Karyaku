@extends('layouts.panel')
@section('title', 'Nilai Tugas')
@section('content')
<a href="{{ route('assignments.show', $assignment) }}" class="small mute">&larr; {{ $assignment->title }}</a>
<div class="ph" style="margin-top:12px"><div><div class="ey2">Penilaian</div><h1 class="h-big" style="font-size:clamp(34px,4vw,54px)">{{ $submission->student->name }}</h1>
    <p class="sub"><span class="st {{ $submission->status_color }}">{{ $submission->status_label }}</span> &middot; dikumpulkan {{ $submission->submitted_at->translatedFormat('d M Y, H:i') }}</p></div></div>
<div class="two2">
    <div class="gl box"><div class="box-h"><h2>Hasil pengerjaan</h2></div>
        @if ($submission->is_image)<img src="{{ $submission->file_url }}" alt="" style="width:100%;border-radius:12px;margin-top:14px">@endif
        <p style="margin-top:14px"><a class="btn sm ghost" href="{{ $submission->file_url }}" target="_blank">Buka file</a></p>
        @if ($submission->note)<div class="fbk" style="margin-top:14px"><b>Keterangan siswa:</b> {{ $submission->note }}</div>@endif</div>
    <form class="gl box" method="POST" action="{{ route('assignments.grade', [$assignment, $submission]) }}">@csrf
        <div class="box-h"><h2>Nilai per kriteria</h2></div>
        @foreach ($assignment->criteria as $c)
            <div class="crit-row" style="grid-template-columns:1fr 90px;margin-top:12px"><label style="margin:0">{{ $c->name }} <span class="mute small">({{ $c->weight }}%)</span></label>
                <input type="number" min="0" max="100" required name="scores[{{ $c->id }}]" value="{{ old('scores.' . $c->id, $submission->scores->firstWhere('criterion_id', $c->id)?->score) }}"></div>
        @endforeach
        @error('scores.*')<div class="err">Nilai setiap kriteria wajib diisi (0-100).</div>@enderror
        <div class="field" style="margin-top:16px"><label>Feedback, kritik, dan saran</label><textarea name="feedback" rows="5">{{ old('feedback', $submission->feedback) }}</textarea>@error('feedback')<div class="err">{{ $message }}</div>@enderror</div>
        @if ($submission->final_score !== null)<p class="small mute">Nilai akhir saat ini: <b>{{ $submission->final_score }}</b></p>@endif
        <button class="btn-or" style="margin-top:12px">Simpan penilaian</button>
    </form>
</div>
@endsection
