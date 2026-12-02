<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'KARYAKU') - KARYAKU</title>
    <link rel="stylesheet" href="{{ asset('css/karyaku.css') }}">
</head>

<body>
    <header class="site-nav @yield('navmode')">
        <div class="container">
            <a href="{{ route('home') }}" class="logo">KARYA<i>KU</i></a>
            <nav>
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}">Beranda</a>
                <a href="{{ route('gallery') }}"
                    class="{{ request()->routeIs('gallery', 'works.show') ? 'on' : '' }}">Galeri</a>
                <a href="{{ route('home') }}#tentang">Tentang</a>
            </nav>
            <div class="acts">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn sm ghost">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn sm orange">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn sm ghost">Masuk</a><a href="{{ route('register') }}"
                        class="btn sm orange">Daftar</a>
                @endauth
            </div>
        </div>
    </header>
    @if (session('ok'))
        <div class="container" style="padding-top:20px">
            <div class="flash">{{ session('ok') }}</div>
        </div>
    @endif
    @yield('content')
    <footer class="foot">
        <div class="container">
            <div class="cols">
                <div><a href="{{ route('home') }}" class="logo" style="display:inline-block">KARYA<i
                            style="color:#F97316;font-style:normal">KU</i></a>
                    <p style="margin-top:12px;max-width:340px">Platform portofolio dan manajemen karya kreatif untuk
                        siswa Desain Komunikasi Visual.</p>
                </div>
                <div>
                    <h4>Jelajahi</h4><a href="{{ route('gallery') }}">Galeri</a><a
                        href="{{ route('home') }}#tentang">Tentang</a>
                </div>
                <div>
                    <h4>Akun</h4><a href="{{ route('login') }}">Masuk</a><a href="{{ route('register') }}">Daftar</a>
                </div>
            </div>
            <div class="base"><span>&copy; {{ date('Y') }} KARYAKU</span><span>Berkarya, Berbagi,
                    Menginspirasi</span></div>
        </div>
    </footer>
    <script src="{{ asset('js/karyaku.js') }}"></script>
</body>

</html>
