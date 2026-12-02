@extends(auth()->check() ? 'layouts.panel' : 'layouts.main')
@section('title', 'Galeri Publik')
@section('content')
    <div class="container" @guest style="padding-top:60px;padding-bottom:70px" @endguest>
        <div class="ph">
            <div>
                <div class="ey2">Galeri Publik</div>
                <h1 class="h-big" style="font-size:clamp(40px,4.8vw,66px)">Jelajahi Karya<br>Komunitas <em>KARYAKU.</em></h1>
                <p class="sub">Temukan inspirasi dari karya-karya kreatif lainnya.</p>
            </div>
            <form class="sr" method="GET" style="margin-top:{{ auth()->check() ? '60' : '30' }}px">
                @include('partials.ico', ['n' => 'search'])@foreach (['kategori', 'tag'] as $k)
                    @if (request($k))
                        <input type="hidden" name="{{ $k }}" value="{{ request($k) }}">
                    @endif
                @endforeach
                <input name="q" value="{{ request('q') }}" placeholder="Cari karya...">
            </form>
        </div>
        <div class="pl-row" style="margin-top:0">
            <div class="pl"><a class="{{ request('kategori') ? '' : 'on' }}"
                    href="{{ route('gallery', array_filter(['q' => request('q'), 'tag' => request('tag')])) }}">Semua</a>
                @foreach ($categories->take(4) as $c)
                    <a class="{{ request('kategori') === $c->slug ? 'on' : '' }}"
                        href="{{ route('gallery', array_filter(['q' => request('q'), 'kategori' => $c->slug])) }}">{{ $c->name }}</a>
                @endforeach
                @if ($categories->count() > 4)
                    <details>
                        <summary>Lainnya @include('partials.ico', ['n' => 'chev'])</summary>
                        <div class="dd">
                            @foreach ($categories->slice(4) as $c)
                                <a href="{{ route('gallery', ['kategori' => $c->slug]) }}">{{ $c->name }}</a>
                            @endforeach
                        </div>
                    </details>
                @endif
            </div>
        </div>
        @if ($tags->count() || request('tag'))
            <div class="hint"><span>Tag:</span>
                @foreach ($tags as $t)
                    <a style="{{ request('tag') === $t->slug ? 'color:var(--orange);border-color:var(--orange)' : '' }}"
                        href="{{ route('gallery', array_filter(['q' => request('q'), 'kategori' => request('kategori'), 'tag' => $t->slug])) }}">#{{ $t->slug }}</a>
                @endforeach
                @if (request('tag'))
                    <a href="{{ route('gallery', array_filter(['q' => request('q'), 'kategori' => request('kategori')])) }}"
                        style="color:var(--mute);border-color:var(--mute)">hapus tag</a>
                @endif
            </div>
        @endif
        <div class="ggrid">
            @forelse ($works as $w)
            @include('partials.gcard', ['w' => $w]) @empty
                <p class="mute" style="grid-column:1/-1">Belum ada karya yang cocok.</p>
            @endforelse
        </div>
        {{ $works->links('vendor.pagination.karyaku') }}
    </div>
@endsection
