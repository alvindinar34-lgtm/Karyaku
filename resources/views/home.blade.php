@extends('layouts.main')
@section('navmode', 'dark')
@section('content')
    <section class="hero2">
        <div class="hero2-photo" style="background-image:url('{{ asset('images/school-hero.jpg') }}')"></div><i
            class="hl hl1"></i><i class="hl hl2"></i>
        <div class="container hero2-in">
            <div class="eyebrow">Portofolio siswa DKV</div>
            <h1 class="hero2-h">Karya kreatif,<br><em>dipamerkan</em><br>dengan layak.</h1>
            <p>KARYAKU membantu siswa DKV mengunggah karya, mendapat penilaian guru, lalu tampil di galeri yang bisa dilihat
                semua orang.</p>
            <div class="btns"><a href="{{ route('gallery') }}" class="btn-or">Explore Works @include('partials.ico', ['n' => 'arrow'])</a>
            @guest<a href="{{ route('register') }}" class="btn-ln">Get Started</a>@else<a
                href="{{ route('dashboard') }}" class="btn-ln">Dashboard</a>@endguest
        </div>
        <div class="hstats">
            <div><b>{{ $stats['works'] }}</b><span>Karya</span></div>
            <div><b>{{ $stats['students'] }}</b><span>Siswa</span></div>
            <div><b>{{ $stats['categories'] }}</b><span>Kategori</span></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="sec-head rv">
            <div>
                <div class="eyebrow">01 &mdash; Terbaru</div>
                <h2 class="h2">Karya terbaru dari kelas</h2>
            </div><a class="link-arrow" href="{{ route('gallery') }}">Lihat semua</a>
        </div>
        <div class="ggrid">
            @forelse ($latest as $w)
                @include('partials.gcard', ['w' => $w])
            @empty <div class="empty" style="grid-column:1/-1">Belum ada karya yang dipublikasikan.<br><span
                        class="small">Jalankan <code>php artisan migrate:fresh --seed</code> untuk mengisi data
                        contoh.</span></div>
            @endforelse
        </div>
    </div>
</section>

<section class="section tight" style="padding-top:0">
    <div class="container">
        <div class="sec-head rv">
            <div>
                <div class="eyebrow">02 &mdash; Kategori</div>
                <h2 class="h2">Pilih bidangmu</h2>
            </div>
        </div>
        <div class="cats rv">
            @foreach ($categories as $c)
                <a href="{{ route('gallery', ['kategori' => $c->slug]) }}"><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><b>{{ $c->name }}</b><em>{{ $c->works_count }}
                        karya &rarr;</em></a>
            @endforeach
        </div>
    </div>
</section>

<section class="section dark-sec" id="tentang">
    <div class="container">
        <div class="sec-head rv" style="margin-bottom:34px">
            <div>
                <div class="eyebrow">03 &mdash; Tentang</div>
                <h2 class="h2">Dari meja kerja ke galeri</h2>
            </div>
            <p style="max-width:420px;color:#94a3b8">Setiap karya diperiksa guru lebih dulu. Hanya karya yang disetujui
                yang tampil di galeri publik.</p>
        </div>
        <div class="steps rv">
            <div class="step">
                <div class="n">01</div>
                <h3>Daftar & Upload</h3>
                <p>Siswa membuat akun lalu mengunggah karya beserta deskripsi.</p>
            </div>
            <div class="step">
                <div class="n">02</div>
                <h3>Menunggu Review</h3>
                <p>Karya masuk antrian dan diperiksa oleh guru.</p>
            </div>
            <div class="step">
                <div class="n">03</div>
                <h3>Feedback</h3>
                <p>Guru menyetujui, atau meminta revisi dengan catatan jelas.</p>
            </div>
            <div class="step">
                <div class="n">04</div>
                <h3>Published</h3>
                <p>Karya yang disetujui tampil di galeri untuk semua pengunjung.</p>
            </div>
        </div>
    </div>
</section>

<section class="cta">
    <div class="container rv">
        <div class="eyebrow" style="justify-content:center">Mulai sekarang</div>
        <h2 class="h2" style="font-size:clamp(34px,4.6vw,64px);margin:16px auto 30px">Siap pamerkan karyamu?</h2>
    @guest<a href="{{ route('register') }}" class="btn-or">Buat akun gratis</a>@else<a
        href="{{ route('dashboard') }}" class="btn-or">Ke dashboard</a>@endguest
</div>
</section>
@endsection
