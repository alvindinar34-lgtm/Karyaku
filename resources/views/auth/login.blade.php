@extends('layouts.auth')
@section('title', 'Masuk')
@section('form')
    <div class="eyebrow">Selamat datang</div><h1>Masuk</h1><p class="mute" style="margin-bottom:28px">Masuk untuk melanjutkan.</p>
    <form method="POST" action="{{ url('/masuk') }}">@csrf
        <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autofocus>@error('email')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="field"><label>Password</label><input type="password" name="password" placeholder="Password kamu"></div>
        <label class="small" style="display:flex;gap:8px;align-items:center;text-transform:none;letter-spacing:0;font-weight:500"><input type="checkbox" name="remember" value="1" style="width:auto"> Ingat saya</label>
        <button class="btn block" style="margin-top:22px">Masuk</button>
    </form>
    <p class="small mute" style="margin-top:20px">Belum punya akun? <a href="{{ route('register') }}" style="color:var(--blue);font-weight:700">Daftar</a></p>
@endsection
