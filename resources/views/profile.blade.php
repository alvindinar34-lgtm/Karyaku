@extends('layouts.main')
@section('title', $user->name)
@section('content')
    <div class="container">
        <div class="profile-head">
            <div class="avatar-big">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
            <div>
                <div class="eyebrow">Profil siswa</div>
                <h1>{{ $user->name }}</h1>
                <p class="mute">{{ $user->kelas ?? 'Siswa DKV' }}</p>
            </div>
            <div class="kpis">
                <div class="kpi"><b>{{ $stats['works'] }}</b><span>Karya</span></div>
                <div class="kpi"><b>{{ $stats['likes'] }}</b><span>Suka</span></div>
                <div class="kpi"><b>{{ $stats['categories'] }}</b><span>Bidang</span></div>
            </div>
        </div>
        <div class="ggrid">
            @forelse ($works as $w)
            @include('partials.gcard', ['w' => $w]) @empty
                <p class="mute">Belum ada karya yang dipublikasikan.</p>
            @endforelse
        </div>
        <div style="height:80px"></div>
    </div>
@endsection
