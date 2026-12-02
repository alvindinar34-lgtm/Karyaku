@extends('layouts.panel')
@section('title', 'Review Karya')
@section('content')
    <a href="{{ route('guru.dashboard') }}" class="small mute">
        &larr; Kembali ke antrian</a>
    <div class="top" style="margin-top:14px">
        <div>
            <div class="eyebrow">Review karya</div>
            <h1>{{ $work->title }}</h1>
        </div><span class="st {{ $work->status }}">{{ $work->status_label }}</span>
    </div>
    <div class="review">
        <div>
            <div class="stage"><img src="{{ $work->image_url }}" alt="{{ $work->title }}"></div>
            <dl class="dl">
                <dt>Siswa</dt>
                <dd>{{ $work->user->name }} {{ $work->user->kelas ? '(' . $work->user->kelas . ')' : '' }}</dd>
                <dt>Kategori</dt>
                <dd>{{ $work->category->name }}</dd>
                <dt>Software</dt>
                <dd>{{ $work->software }}</dd>
                <dt>Diunggah</dt>
                <dd>{{ $work->created_at->translatedFormat('d F Y') }}</dd>
            </dl>
            <p>{{ $work->description }}</p>
        </div>
        <div>
            @if ($work->status === 'pending')
                <form method="POST" action="{{ route('guru.decide', $work) }}">@csrf
                    <div class="field"><label>Feedback untuk siswa</label>
                        <textarea name="feedback" rows="7" placeholder="Tulis masukan yang jelas dan membangun...">{{ old('feedback') }}</textarea>
                        @error('feedback')
                            <div class="err">{{ $message }}</div>
                        @enderror
                        <span class="small mute">Wajib diisi untuk revisi dan penolakan.</span>
                    </div>
                    <div class="decision"><button class="btn green block" name="keputusan" value="approve"
                            style="justify-content:center">Approve &amp; publish</button>
                        <button class="btn orange block" name="keputusan" value="revision"
                            style="justify-content:center">Request revision</button>
                        <button class="btn ghost block" name="keputusan" value="reject"
                            style="justify-content:center;color:#b91c1c;border-color:#b91c1c"
                            onclick="return confirm('Tolak karya ini?')">Reject</button>
                    </div>
                </form>
            @else<p>Sudah diputuskan: <span class="st {{ $work->status }}">{{ $work->status_label }}</span></p>
                @if ($work->feedback)
                    <div class="fb" style="margin-top:14px"><b>Feedback:</b> {{ $work->feedback }}</div>
                @endif
            @endif
        </div>
    </div>
@endsection
