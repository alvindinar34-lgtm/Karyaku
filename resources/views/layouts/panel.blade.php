<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Dashboard') - KARYAKU</title>
    <link rel="stylesheet" href="{{ asset('css/karyaku.css') }}">
</head>

<body>
    <div class="shell">
        <aside class="sb">
            <a href="{{ route('home') }}" class="sb-logo">KARYA<i>KU</i><small>Create • Share • Inspire</small></a>
            <nav class="sb-nav">
                @if (auth()->user()->isGuru())
                    <a href="{{ route('guru.dashboard') }}"
                        class="{{ request()->routeIs('guru.*') ? 'on' : '' }}">@include('partials.ico', ['n' => 'review']) Review
                        Karya</a>
                @else
                    <a href="{{ route('siswa.dashboard') }}"
                        class="{{ request()->routeIs('siswa.dashboard') ? 'on' : '' }}">@include('partials.ico', ['n' => 'home'])
                        Dashboard</a>
                    <a href="{{ route('works.index') }}"
                        class="{{ request()->routeIs('works.index', 'works.edit') ? 'on' : '' }}">@include('partials.ico', ['n' => 'image'])
                        Karya Saya</a>
                    <a href="{{ route('works.create') }}"
                        class="{{ request()->routeIs('works.create') ? 'on' : '' }}">@include('partials.ico', ['n' => 'upload']) Upload
                        Karya</a>
                @endif
                <a href="{{ route('gallery') }}"
                    class="{{ request()->routeIs('gallery', 'works.show') ? 'on' : '' }}">@include('partials.ico', ['n' => 'images'])
                    Galeri Publik</a>
            </nav>
            <div class="sb-user"><span class="av">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <div>
                    <b>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 16) }}</b><small>{{ auth()->user()->isGuru() ? 'Guru' : 'Siswa' }}</small>
                </div>@include('partials.ico', ['n' => 'chev'])
            </div>
            <form class="sb-out" method="POST" action="{{ route('logout') }}">
                @csrf<button>@include('partials.ico', ['n' => 'logout']) Keluar</button></form>
            <span class="sb-orb"></span>
        </aside>
        <main class="ct main">
            <div class="ct-top"><span class="bell">@include('partials.ico', ['n' => 'bell'])</span><span
                    class="av">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span></div>
            @if (session('ok'))
                <div class="flash">{{ session('ok') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
    <script src="{{ asset('js/karyaku.js') }}"></script>
</body>

</html>
