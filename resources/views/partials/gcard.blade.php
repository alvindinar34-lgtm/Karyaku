<a href="{{ route('works.show', $w) }}" class="gcard">
    <img src="{{ $w->image_url }}" alt="{{ $w->title }}" loading="lazy">
    <span class="gc-badge">{{ $w->category->name }}</span>
    <div class="gc-cap"><b>{{ $w->title }}</b><small>{{ $w->user->name }}</small></div>
    <div class="gc-meta"><span>@include('partials.ico', ['n' => 'eye'])
            {{ $w->views_short }}</span><span>@include('partials.ico', ['n' => 'bookmark']) {{ $w->likes_count ?? 0 }}</span></div>
</a>
