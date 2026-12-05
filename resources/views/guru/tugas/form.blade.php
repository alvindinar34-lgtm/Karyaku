@extends('layouts.panel')
@section('title', $a->exists ? 'Edit Tugas' : 'Buat Tugas')
@section('content')
@php
    $selKelas = $a->exists ? $a->targets->pluck('kelas')->filter(fn ($k) => $k && $k !== '*')->all() : [];
    $selSiswa = $a->exists ? $a->targets->pluck('user_id')->filter()->all() : [];
    $semua = $a->exists && $a->targets->contains('kelas', '*');
    $selKelas = old('kelas', $selKelas); $selSiswa = old('siswa', $selSiswa);
    $semua = session()->hasOldInput() ? (bool) old('semua') : $semua;
@endphp
<div class="ph"><div><div class="ey2">{{ $a->exists ? 'Edit Tugas' : 'Tugas Baru' }}</div><h1 class="h-big" style="font-size:clamp(40px,4.4vw,60px)">{!! $a->exists ? 'Perbarui<br><em>Tugas.</em>' : 'Buat Tugas<br><em>untuk Siswa.</em>' !!}</h1></div></div>
<form method="POST" enctype="multipart/form-data" action="{{ $a->exists ? route('assignments.update', $a) : route('assignments.store') }}" style="max-width:900px">
@csrf @if ($a->exists) @method('PUT') @endif
<div class="gl fgrid" style="margin-bottom:22px">
    <div class="field"><label>Judul tugas</label><input name="title" value="{{ old('title', $a->title) }}">@error('title')<div class="err">{{ $message }}</div>@enderror</div>
    <div class="field"><label>Deskripsi dan instruksi pengerjaan</label><textarea name="description" rows="5">{{ old('description', $a->description) }}</textarea>@error('description')<div class="err">{{ $message }}</div>@enderror</div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
        <div class="field"><label>Kategori tugas</label>
            <select name="category_id" id="category_id"><option value="">Pilih kategori</option>@foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $a->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select>
            @error('category_id')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="field"><label>atau tambah kategori sendiri</label><input name="kategori_baru" id="kategori_baru" value="{{ old('kategori_baru') }}" placeholder="Contoh: Infografis"></div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
        <div class="field"><label>Deadline pengumpulan</label><input type="datetime-local" name="deadline" value="{{ old('deadline', $a->deadline?->format('Y-m-d\TH:i')) }}">@error('deadline')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="field"><label>File referensi / materi (opsional)</label><input type="file" name="reference">@error('reference')<div class="err">{{ $message }}</div>@enderror
            @if ($a->reference_url)<small class="mute">Saat ini: <a href="{{ $a->reference_url }}" target="_blank">lihat file</a> (unggah baru untuk mengganti)</small>@endif</div>
    </div>
    <label class="chk"><input type="checkbox" name="allow_late" value="1" @checked(old('allow_late', $a->allow_late))> Siswa masih boleh mengumpulkan atau memperbarui setelah deadline (ditandai terlambat)</label>
</div>

<div class="gl fgrid" style="margin-bottom:22px">
    <h3 style="margin-bottom:6px">Kriteria penilaian</h3><p class="mute small" style="margin-bottom:14px">Rekomendasi muncul otomatis sesuai kategori. Kriteria dan bobot bisa diubah; total bobot harus 100%.</p>
    @if ($locked)
        <p class="fbk" style="margin-bottom:12px">Kriteria dikunci karena sudah ada pengumpulan yang dinilai.</p>
        @foreach ($a->criteria as $c)<div class="crit-row" style="grid-template-columns:1fr 90px"><input value="{{ $c->name }}" readonly><input value="{{ $c->weight }}%" readonly></div>@endforeach
    @else
        <div id="crit" data-rubrics="{{ json_encode($rubrics) }}" data-init="{{ json_encode(old('criteria') ? array_values(old('criteria')) : $init) }}" data-edit="{{ $a->exists ? 1 : 0 }}">
            <div id="crit-rows"></div>
            <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:6px">
                <button type="button" class="btn sm ghost" id="crit-add">+ Tambah kriteria</button>
                <button type="button" class="btn sm ghost" id="crit-rec">Gunakan rekomendasi kategori</button>
                <b id="crit-total" class="crit-total"></b></div>
        </div>
        @error('criteria')<div class="err">{{ $message }}</div>@enderror @error('criteria.*.name')<div class="err">{{ $message }}</div>@enderror
    @endif
</div>

<div class="gl fgrid" style="margin-bottom:22px">
    <h3 style="margin-bottom:6px">Target penerima</h3><p class="mute small" style="margin-bottom:14px">Tugas hanya muncul di dashboard siswa yang menjadi target.</p>
    <label class="chk" style="margin-bottom:12px"><input type="checkbox" name="semua" value="1" @checked($semua)> Semua kelas</label>
    <div class="field"><label>Pilih kelas</label><div class="tgrid">@foreach ($kelasList as $k)<label class="chk"><input type="checkbox" name="kelas[]" value="{{ $k }}" @checked(in_array($k, $selKelas))> {{ $k }}</label>@endforeach</div></div>
    <div class="field"><label>atau siswa tertentu (tahan Ctrl untuk memilih banyak)</label><select name="siswa[]" multiple size="6">@foreach ($students as $s)<option value="{{ $s->id }}" @selected(in_array($s->id, $selSiswa))>{{ $s->name }} ({{ $s->kelas ?? '-' }})</option>@endforeach</select></div>
    @error('target')<div class="err">{{ $message }}</div>@enderror
</div>
<div style="display:flex;gap:12px;flex-wrap:wrap"><button class="btn-or" name="aksi" value="publish">Publikasikan tugas</button><button class="btn ghost" name="aksi" value="draft" style="padding:14px 26px">Simpan draft</button><a class="btn ghost" href="{{ route('assignments.index') }}" style="padding:14px 26px;border-color:#cbd5e1;color:#64748b">Batal</a></div>
</form>
<script src="{{ asset('js/tugas.js') }}"></script>
@endsection
