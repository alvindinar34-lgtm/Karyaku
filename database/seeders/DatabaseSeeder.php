<?php
namespace Database\Seeders;
use App\Models\{Category, Comment, Like, Tag, User, Work};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    // Akun demo (password: password123): guru@karyaku.test, dinda@karyaku.test, riky@karyaku.test, sari@karyaku.test
    public function run(): void
    {
        foreach (['Ilustrasi', 'Desain Grafis', 'Motion Graphic', 'Fotografi', 'UI/UX', 'Branding'] as $c) {
            Category::firstOrCreate(['slug' => Str::slug($c)], ['name' => $c]);
        }
        $cat = fn ($n) => Category::where('slug', Str::slug($n))->value('id');
        $guru = User::firstOrCreate(['email' => 'guru@karyaku.test'], ['name' => 'Bu Rina', 'role' => 'guru', 'password' => 'password123']);
        $s = [
            User::firstOrCreate(['email' => 'dinda@karyaku.test'], ['name' => 'Dinda Pratama', 'role' => 'siswa', 'kelas' => 'XI DKV 1', 'password' => 'password123']),
            User::firstOrCreate(['email' => 'riky@karyaku.test'], ['name' => 'Riky Ahmad', 'role' => 'siswa', 'kelas' => 'XI DKV 2', 'password' => 'password123']),
            User::firstOrCreate(['email' => 'sari@karyaku.test'], ['name' => 'Sari Wulandari', 'role' => 'siswa', 'kelas' => 'XII DKV 1', 'password' => 'password123']),
        ];
        if (Work::exists()) return;

        // [judul, kategori, software, pembuat, status, deskripsi]
        $rows = [
            ['Good Design Good Mood', 'Desain Grafis', 'Adobe Illustrator', 0, 'published', 'Poster tipografi dengan permainan bentuk geometri dan kontras warna navy-oranye.'],
            ['Dream Big', 'Desain Grafis', 'Canva', 1, 'published', 'Poster motivasi untuk mading sekolah. Fokus ke ukuran huruf yang besar dan jelas.'],
            ['Urban Vibes', 'Fotografi', 'Adobe Lightroom', 2, 'published', 'Seri foto suasana kota di sore hari, diedit dengan nuansa biru.'],
            ['Lost in Thoughts', 'Ilustrasi', 'Procreate', 0, 'published', 'Ilustrasi tentang seseorang yang termenung. Dibuat untuk tugas ilustrasi karakter.'],
            ['Kopi Senja', 'Branding', 'Adobe Illustrator', 1, 'published', 'Konsep logo dan kemasan untuk kedai kopi fiktif.'],
            ['Digital Dreams', 'Motion Graphic', 'After Effects', 2, 'published', 'Frame utama dari animasi pendek bertema teknologi.'],
            ['Ruang Kota', 'UI/UX', 'Figma', 0, 'pending', 'Desain aplikasi panduan wisata kota untuk tugas UI/UX.'],
            ['Bold Type', 'Desain Grafis', 'Photoshop', 1, 'pending', 'Eksperimen tipografi tebal untuk cover majalah.'],
            ['Nusantara', 'Ilustrasi', 'Adobe Illustrator', 2, 'revision', 'Ilustrasi peta budaya Indonesia.'],
            ['Rasa Lokal', 'Branding', 'Photoshop', 0, 'draft', 'Draft identitas visual jajanan pasar.'],
        ];
        foreach ($rows as $i => [$t, $c, $sw, $u, $st, $desc]) {
            Work::create([
                'user_id' => $s[$u]->id, 'category_id' => $cat($c), 'title' => $t, 'description' => $desc, 'software' => $sw,
                'image' => sprintf('seed/karya-%02d.jpg', $i + 1), 'status' => $st,
                'feedback' => $st === 'revision' ? 'Komposisinya sudah bagus, tapi warna teks kurang kontras. Coba perbaiki lalu kirim lagi.' : null,
                'reviewed_by' => in_array($st, ['published', 'revision']) ? $guru->id : null,
                'reviewed_at' => in_array($st, ['published', 'revision']) ? now()->subDays(10 - $i) : null,
                'published_at' => $st === 'published' ? now()->subDays(10 - $i) : null,
                'created_at' => now()->subDays(12 - $i),
            ]);
        }
        foreach (Work::published()->get() as $w) {
            foreach ($s as $k => $user) if (($w->id + $k) % 2 === 0) Like::create(['work_id' => $w->id, 'user_id' => $user->id]);
        }
        Comment::create(['work_id' => 4, 'user_id' => $s[1]->id, 'body' => 'Keren banget! Warnanya enak dilihat.']);
        Comment::create(['work_id' => 4, 'user_id' => $s[2]->id, 'body' => 'Detail rambutnya bagus, ajarin dong.']);
        Comment::create(['work_id' => 1, 'user_id' => $s[2]->id, 'body' => 'Tipografinya tegas, suka!']);

        // Tag dan gambar tambahan contoh
        $tagMap = ['Good Design Good Mood' => ['poster', 'tipografi'], 'Dream Big' => ['poster', 'motivasi'], 'Urban Vibes' => ['kota', 'malam'],
            'Lost in Thoughts' => ['karakter', 'ilustrasi digital'], 'Kopi Senja' => ['logo', 'kemasan'], 'Digital Dreams' => ['animasi', 'abstrak'],
            'Ruang Kota' => ['mobile', 'wireframe'], 'Bold Type' => ['tipografi', 'majalah'], 'Nusantara' => ['peta', 'budaya'], 'Rasa Lokal' => ['logo', 'kuliner']];
        foreach ($tagMap as $title => $names) {
            $ids = collect($names)->map(fn ($n) => Tag::firstOrCreate(['slug' => Str::slug($n)], ['name' => $n])->id)->all();
            Work::where('title', $title)->first()?->tags()->sync($ids);
        }
        $extra = ['Good Design Good Mood' => ['seed/karya-08.jpg', 'seed/karya-02.jpg'], 'Lost in Thoughts' => ['seed/karya-09.jpg'], 'Kopi Senja' => ['seed/karya-10.jpg']];
        foreach ($extra as $title => $paths) {
            $w = Work::where('title', $title)->first();
            foreach ($paths as $path) $w?->images()->create(['path' => $path]);
        }
    }
}
