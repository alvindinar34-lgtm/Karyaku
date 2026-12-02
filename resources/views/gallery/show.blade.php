@extends(auth()->check() ? 'layouts.panel' : 'layouts.main')
@section('title', $work->title)
@section('content')
<div class="container">
    @if ($work->status !== 'published')<div class="notice" style="margin-top:24px">Pratinjau: karya ini berstatus <b>{{ $work->status_label }}</b> dan belum tampil di galeri.</div>@endif
    <div class="show">
        <div>
            <div class="stage"><img src="{{ $work->image_url }}" alt="{{ $work->title }}"></div>
            @foreach ($work->images as $img)<div class="stage"><img src="{{ $img->url }}" alt="{{ $work->title }} {{ $loop->iteration + 1 }}" loading="lazy"></div>@endforeach
            @if ($work->status === 'published')
            <h3 style="font-size:22px;margin:40px 0 4px">Komentar ({{ $work->comments->count() }})</h3>
            @auth<form method="POST" action="{{ route('works.comment', $work) }}" style="margin:16px 0">@csrf<textarea name="body" rows="3" placeholder="Tulis komentar..."></textarea>@error('body')<div class="err">{{ $message }}</div>@enderror<button class="btn sm" style="margin-top:10px">Kirim komentar</button></form>
            @else<p class="small mute" style="margin:10px 0">Masuk untuk memberi komentar. <a href="{{ route('login') }}" style="color:var(--blue);font-weight:700">Masuk</a></p>@endauth
            @foreach ($work->comments->sortByDesc('created_at') as $c)<div class="comment"><b>{{ $c->user->name }}</b> <span class="small mute">{{ $c->created_at->diffForHumans() }}</span><p>{{ $c->body }}</p></div>@endforeach
            @endif
        </div>
        <aside>
            <a href="{{ route('gallery') }}" class="small mute">&larr; Kembali ke galeri</a>
            <div class="eyebrow" style="margin-top:22px">{{ $work->category->name }}</div><h1>{{ $work->title }}</h1>
            <p>{{ $work->description }}</p>
            @if ($work->tags->count())<div class="tagrow">@foreach ($work->tags as $t)<a href="{{ route('gallery', ['tag' => $t->slug]) }}">#{{ $t->name }}</a>@endforeach</div>@endif
            <dl class="dl"><dt>Pembuat</dt><dd><a class="who" href="{{ route('profile', $work->user) }}">{{ $work->user->name }}</a></dd><dt>Kelas</dt><dd>{{ $work->user->kelas ?? '-' }}</dd><dt>Software</dt><dd>{{ $work->software }}</dd><dt>Diunggah</dt><dd>{{ $work->created_at->translatedFormat('d F Y') }}</dd></dl>
            @if ($work->status === 'published')
                @auth<form method="POST" action="{{ route('works.like', $work) }}">@csrf<button class="btn {{ $liked ? 'orange' : 'ghost' }}">{{ $liked ? 'Disukai' : 'Suka' }} &middot; {{ $work->likes_count }}</button></form>
                @else<span class="small mute">{{ $work->likes_count }} suka &middot; <a href="{{ route('login') }}" style="color:var(--blue);font-weight:700">masuk</a> untuk menyukai</span>@endauth
            @endif
            @if ($related->count())<h3 style="font-size:16px;margin-top:36px">Karya lainnya</h3><div class="related">@foreach ($related as $r)<a class="item" href="{{ route('works.show', $r) }}"><img src="{{ $r->image_url }}" alt="{{ $r->title }}"></a>@endforeach</div>@endif
        </aside>
    </div>
</div>
@endsection
