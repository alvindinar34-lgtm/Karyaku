@extends('layouts.auth')
@section('title', 'Daftar')
@section('form')
    <div class="eyebrow">Bergabung</div><h1>Buat akun</h1><p class="mute" style="margin-bottom:26px">Daftar sebagai siswa atau guru.</p>
    <form method="POST" action="{{ url('/daftar') }}">@csrf
        <div class="field"><label>Nama lengkap</label><input name="name" value="{{ old('name') }}">@error('name')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}">@error('email')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="field"><label>Daftar sebagai</label>
            <select name="role" onchange="document.getElementById('gb').style.display=this.value==='guru'?'block':'none'">
                <option value="siswa" @selected(old('role') === 'siswa')>Siswa</option><option value="guru" @selected(old('role') === 'guru')>Guru</option></select></div>
        <div class="field" id="gb" style="display:{{ old('role') === 'guru' ? 'block' : 'none' }}"><label>Kode guru</label><input name="kode_guru" placeholder="Diberikan oleh sekolah">@error('kode_guru')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="field"><label>Kelas (siswa)</label><input name="kelas" value="{{ old('kelas') }}" placeholder="XI DKV 1"></div>
        <div class="field"><label>Password</label><input type="password" name="password">@error('password')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="field"><label>Ulangi password</label><input type="password" name="password_confirmation"></div>
        <button class="btn block">Daftar</button>
    </form>
    <p class="small mute" style="margin-top:20px">Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--blue);font-weight:700">Masuk</a></p>
@endsection
