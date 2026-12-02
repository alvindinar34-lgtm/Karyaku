<a href="{{ route('works.show', $w) }}" class="item rv">
    <img src="{{ $w->image_url }}" alt="{{ $w->title }}" loading="lazy">
    @if (($w->images_count ?? 0) > 0)
        <span class="badge-n">{{ $w->images_count + 1 }} gambar</span>
    @endif
    <div class="cap"><b>{{ $w->title }}</b><span>{{ $w->user->name }} &middot; {{ $w->category->name }}</span>
    </div>
</a>
