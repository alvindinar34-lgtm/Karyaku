@extends('layouts.panel')
@section('title', 'Tugas')
@section('content')
<div class="ph"><div><div class="ey2">Manajemen Tugas</div><h1 class="h-big" style="font-size:clamp(40px,4.6vw,64px)">Tugas<br><em>Siswa.</em></h1><p class="sub">Buat tugas, pantau pengumpulan, dan beri nilai.</p></div>
    <a class="btn-or" style="margin-top:40px" href="{{ route('assignments.create') }}">@include('partials.ico', ['n' => 'upload']) Buat Tugas</a></div>
<div class="gl box"><table>
    <tr><th>Tugas</th><th>Kategori</th><th>Deadline</th><th>Terkumpul</th><th>Status</th><th></th></tr>
    @forelse ($items as $a)
    <tr><td><a href="{{ route('assignments.show', $a) }}"><b>{{ $a->title }}</b></a></td><td>{{ $a->category->name }}</td>
        <td class="{{ $a->is_overdue ? 'late' : '' }}">{{ $a->deadline->translatedFormat('d M Y, H:i') }}</td>
        <td>{{ $a->submissions_count }} / {{ $a->targetStudents()->count() }}</td>
        <td><span class="st {{ $a->is_published ? 'published' : 'draft' }}">{{ $a->is_published ? 'Dipublikasikan' : 'Draft' }}</span></td>
        <td style="white-space:nowrap"><a class="btn sm ghost" href="{{ route('assignments.edit', $a) }}">Edit</a>
            <form method="POST" action="{{ route('assignments.destroy', $a) }}" style="display:inline" onsubmit="return confirm('Hapus tugas beserta semua pengumpulannya?')">@csrf @method('DELETE')<button class="btn sm red">Hapus</button></form></td></tr>
    @empty<tr><td colspan="6" class="mute" style="padding:30px;text-align:center">Belum ada tugas. Klik <b>Buat Tugas</b> untuk memulai.</td></tr>@endforelse
</table>{{ $items->links('vendor.pagination.karyaku') }}</div>
@endsection
