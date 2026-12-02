@extends('layouts.panel')
@section('title', 'Dashboard')
@section('content')
    <div class="dash-photo" style="background-image:url('{{ asset('images/school-hero.jpg') }}')">
    </div>
    <div class="ph" style="margin-bottom:56px">
        <div>
            <div class="ey2">Dashboard Siswa</div>
            <h1 class="h-big" style="font-size:clamp(48px,6vw,84px)">Halo, {{ strtok(auth()->user()->name, ' ') }}.</h1>
            <p class="sub" style="max-width:none">Terus berkarya dan tunjukkan kreativitasmu di <b>KARYAKU!</b></p>
        </div>
        <a class="btn-or" style="margin-top:46px" href="{{ route('works.create') }}">@include('partials.ico', ['n' => 'cloud']) Upload
            Karya @include('partials.ico', ['n' => 'arrow'])</a>
    </div>
    <div class="scs">
        <div class="gl sc">
            <div class="ic">@include('partials.ico', ['n' => 'image'])</div>
            <div><b>{{ $stats['total'] }}</b><span>Total Karya</span></div>
        </div>
        <div class="gl sc o">
            <div class="ic or">@include('partials.ico', ['n' => 'eye'])</div>
            <div><b>{{ $stats['published'] }}</b><span>Dipublikasikan</span></div>
        </div>
        <div class="gl sc">
            <div class="ic">@include('partials.ico', ['n' => 'star'])</div>
            <div><b>{{ $stats['pending'] }}</b><span>Menunggu Review</span></div>
        </div>
    </div>
    <div class="two2">
        <div class="gl box">
            <div class="box-h">
                <h2>Karya terbaru</h2><a href="{{ route('works.index') }}">Semua @include('partials.ico', ['n' => 'arrow'])</a>
            </div>
            @forelse ($latest as $w)
                <div class="lrow"><img src="{{ $w->image_url }}" alt="">
                    <div><b>{{ $w->title }}</b><small>{{ $w->category->name }} &middot;
                            {{ $w->created_at->translatedFormat('d M Y') }}</small></div><span
                        class="st {{ $w->status }}">{{ $w->status_label }}</span>
                </div>
            @empty<div class="empty2">@include('partials.empty-art')<b>Belum ada karya</b>
                    <p>Mulai berkarya dan unggah hasil karyamu sekarang!</p><a class="btn-or sm"
                        href="{{ route('works.create') }}">@include('partials.ico', ['n' => 'upload']) Upload Karya</a>
                </div>
            @endforelse
        </div>
        <div class="gl box">
            <div class="box-h">
                <h2>Aktivitas</h2>
            </div>
            <div class="tl">
                @foreach ($reviewed as $w)
                    <div class="tl-i"><span class="tic">@include('partials.ico', ['n' => 'check'])</span>
                        <div><b>{{ $w->title }}:
                                {{ $w->status_label }}</b><small>{{ $w->reviewed_at?->diffForHumans() }}@if ($w->feedback)
                                    &middot; "{{ \Illuminate\Support\Str::limit($w->feedback, 60) }}"
                                @endif
                            </small></div>
                    </div>
                @endforeach
                @foreach ($activity as $c)
                    <div class="tl-i"><span class="tic">@include('partials.ico', ['n' => 'bell'])</span>
                        <div><b>{{ $c->user->name }} mengomentari
                                {{ $c->work->title }}</b><small>{{ $c->created_at->diffForHumans() }}</small></div>
                    </div>
                @endforeach
                @if ($reviewed->isEmpty() && $activity->isEmpty())
                    <div class="tl-i"><span class="tic">@include('partials.ico', ['n' => 'calendar'])</span>
                        <div><b>Belum ada aktivitas</b><small>Aktivitasmu akan muncul di sini.</small></div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
