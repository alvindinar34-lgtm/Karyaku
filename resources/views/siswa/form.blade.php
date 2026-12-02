@extends('layouts.panel')
@section('title', $work->exists ? 'Edit Karya' : 'Upload Karya')
@section('content')
    <div class="ph">
        <div>
            <div class="ey2">{{ $work->exists ? 'Edit Karya' : 'Upload Karya' }}</div>
            <h1 class="h-big" style="font-size:clamp(42px,4.6vw,64px)">{!! $work->exists ? 'Perbarui<br><em>Karyamu.</em>' : 'Bagikan Karyamu<br>ke <em>Dunia.</em>' !!}</h1>
            <p class="sub">Unggah karya terbaikmu dengan mudah.</p>
        </div>@include('partials.upload-art')
    </div>
    @if ($work->feedback && $work->status === 'revision')
        <div class="fbk gl" style="padding:14px 18px;margin-bottom:20px;border-left:4px solid var(--blue)"><b>Feedback
                guru:</b> {{ $work->feedback }}</div>
    @endif
    <form method="POST" enctype="multipart/form-data"
        action="{{ $work->exists ? route('works.update', $work) : route('works.store') }}" style="max-width:900px">
        @csrf @if ($work->exists)
            @method('PUT')
        @endif
        <label class="dz" for="image">@include('partials.ico', ['n' => 'cloud'])<b
                id="filename">{{ $work->exists ? 'Ganti gambar sampul (opsional)' : 'Drag & Drop file di sini' }}</b>
            <p>atau <u>pilih file</u></p><small>Format: JPG, PNG, WEBP &bull; Maksimal 4MB</small>
            <img id="preview" src="{{ $work->exists ? $work->image_url : '' }}" alt=""
                style="display:{{ $work->exists ? 'block' : 'none' }}">
        </label>
        <input type="file" name="image" id="image" accept="image/*" style="display:none">
        @error('image')
            <div class="err">{{ $message }}</div>
        @enderror
        <div class="tip">@include('partials.ico', ['n' => 'bulb'])<div><b>Tips:</b>Gunakan gambar berkualitas tinggi agar karya
                terlihat lebih baik.</div>
        </div>
        <div class="gl fgrid">
            <div class="field"><label>Judul karya</label><input name="title" value="{{ old('title', $work->title) }}">
                @error('title')
                    <div class="err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field"><label>Deskripsi</label>
                <textarea name="description" rows="4">{{ old('description', $work->description) }}</textarea>
                @error('description')
                    <div class="err">{{ $message }}</div>
                @enderror
            </div>
            <div class="grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
                <div class="field"><label>Kategori</label><select name="category_id">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('category_id', $work->category_id) == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="err">{{ $message }}</div>
                    @enderror
                </div>
                <div class="field"><label>Software yang digunakan</label><input name="software"
                        value="{{ old('software', $work->software) }}" placeholder="Photoshop, Figma...">
                    @error('software')
                        <div class="err">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="field"><label>Tag (pisahkan dengan koma, maks 5)</label><input name="tags"
                    value="{{ old('tags', $work->exists ? $work->tags->pluck('name')->implode(', ') : '') }}"
                    placeholder="poster, tipografi, logo">
                @error('tags')
                    <div class="err">{{ $message }}</div>
                @enderror
            </div>
            <div class="field"><label>Gambar tambahan (opsional, maks 5)</label><input type="file" name="extras[]"
                    id="extras" accept="image/*" multiple>
                <div class="xthumbs" id="extras-preview"></div>
                @error('extras')
                    <div class="err">{{ $message }}</div>
                    @enderror @error('extras.*')
                    <div class="err">{{ $message }}</div>
                @enderror
                @if ($work->exists && $work->images->count())
                    <div class="xold">
                        @foreach ($work->images as $img)
                            <label><img src="{{ $img->url }}" alt=""><input type="checkbox" name="hapus[]"
                                    value="{{ $img->id }}"> hapus</label>
                        @endforeach
                    </div>
                @endif
            </div>
            <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:6px"><button class="btn-or" name="aksi"
                    value="kirim">Kirim untuk review</button><button class="btn ghost" name="aksi" value="draft"
                    style="padding:14px 26px">Simpan draft</button><a class="btn ghost" href="{{ route('works.index') }}"
                    style="padding:14px 26px;border-color:#cbd5e1;color:#64748b">Batal</a></div>
        </div>
    </form>
@endsection
