@extends('layouts.panel')
@section('title', 'Karya Saya')
@section('content')
    <div class="ph">
        <div>
            <div class="ey2">Karya Saya</div>
            <h1 class="h-big" style="font-size:clamp(46px,5.4vw,76px)">Karyaku,<br><em>Kreasiku.</em></h1>
            <p class="sub">Kelola dan lihat semua karya yang telah kamu buat di sini.</p>
        </div>@include('partials.pen')
    </div>
    <div class="scs">
        <div class="gl sc">
            <div class="ic">@include('partials.ico', ['n' => 'image'])</div>
            <div><b>{{ $stats['total'] }}</b><span>Total Karya</span></div>
        </div>
        <div class="gl sc o">
            <div class="ic or">@include('partials.ico', ['n' => 'eye'])</div>
            <div>
                <b>{{ $stats['views'] >= 1000 ? rtrim(rtrim(number_format($stats['views'] / 1000, 1), '0'), '.') . 'K' : $stats['views'] }}</b><span>Total
                    Dilihat</span></div>
        </div>
        <div class="gl sc">
            <div class="ic">@include('partials.ico', ['n' => 'star'])</div>
            <div><b>{{ $stats['likes'] }}</b><span>Total Favorit</span></div>
        </div>
    </div>
    <div class="pl-row">
        <div class="pl"><a class="{{ request('kategori') ? '' : 'on' }}"
                href="{{ route('works.index', array_filter(['status' => request('status'), 'q' => request('q')])) }}">Semua</a>
            @foreach ($categories->take(3) as $c)
                <a class="{{ request('kategori') === $c->slug ? 'on' : '' }}"
                    href="{{ route('works.index', array_filter(['kategori' => $c->slug, 'status' => request('status'), 'q' => request('q')])) }}">{{ $c->name }}</a>
            @endforeach
            @if ($categories->count() > 3)
                <details>
                    <summary>Lainnya @include('partials.ico', ['n' => 'chev'])</summary>
                    <div class="dd">
                        @foreach ($categories->slice(3) as $c)
                            <a
                                href="{{ route('works.index', array_filter(['kategori' => $c->slug])) }}">{{ $c->name }}</a>
                        @endforeach
                    </div>
                </details>
            @endif
            <details>
                <summary>Status @include('partials.ico', ['n' => 'chev'])</summary>
                <div class="dd"><a href="{{ route('works.index') }}">Semua status</a>
                    @foreach (\App\Models\Work::STATUS as $k => $v)
                        <a
                            href="{{ route('works.index', array_filter(['status' => $k, 'kategori' => request('kategori')])) }}">{{ $v }}</a>
                    @endforeach
                </div>
            </details>
        </div>
        <form class="sr" method="GET">@include('partials.ico', ['n' => 'search'])@foreach (['kategori', 'status'] as $k)
                @if (request($k))
                    <input type="hidden" name="{{ $k }}" value="{{ request($k) }}">
                @endif
            @endforeach
            <input name="q" value="{{ request('q') }}" placeholder="Cari karya...">
        </form>
    </div>
    <div class="wgrid">
        @forelse ($works as $w)
            <div class="gl wc2">
                <div class="pic"><img src="{{ $w->image_url }}" alt=""><span
                        class="gc-badge">{{ $w->category->name }}</span><span
                        class="stt st {{ $w->status }}">{{ $w->status_label }}</span></div>
                <div class="bd">
                    <h3>{{ $w->title }}<a href="{{ route('works.show', $w) }}"
                            title="Lihat">@include('partials.ico', ['n' => 'link'])</a></h3>
                    <div class="dt">@include('partials.ico', ['n' => 'calendar']) {{ $w->created_at->translatedFormat('d M Y') }}
                        @if ($w->images_count)
                            &middot; {{ $w->images_count + 1 }} gambar
                        @endif
                    </div>
                    <div class="ft"><span>@include('partials.ico', ['n' => 'eye'])
                            {{ $w->views_short }}</span><span>@include('partials.ico', ['n' => 'star']) {{ $w->likes_count }}</span>
                        <details>
                            <summary>@include('partials.ico', ['n' => 'dots'])</summary>
                            <div class="menu"><a href="{{ route('works.show', $w) }}">Lihat</a><a
                                    href="{{ route('works.edit', $w) }}">Edit</a>
                                <form method="POST" action="{{ route('works.destroy', $w) }}"
                                    onsubmit="return confirm('Hapus karya ini?')">@csrf @method('DELETE')<button
                                        class="del">Hapus</button></form>
                            </div>
                        </details>
                    </div>
                    @if ($w->feedback && in_array($w->status, ['revision', 'rejected']))
                        <div class="fbk"><b>Feedback guru:</b> {{ $w->feedback }}</div>
                    @endif
                </div>
            </div>
        @empty<div class="gl box" style="grid-column:1/-1">
                <div class="empty2">@include('partials.empty-art')<b>Belum ada karya di sini</b>
                    <p>Coba ubah filter, atau unggah karya baru.</p><a class="btn-or sm"
                        href="{{ route('works.create') }}">Upload Karya</a>
                </div>
            </div>
        @endforelse
    </div>
    {{ $works->links('vendor.pagination.karyaku') }}
@endsection
