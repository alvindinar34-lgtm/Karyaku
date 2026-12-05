<?php
namespace Database\Seeders;
use App\Models\{Category, Comment, Like, Tag, User, Work};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    // Password semua akun demo: password123
    // Guru: guru@karyaku.test | Siswa: dinda@, riky@, sari@, alvin@ karyaku.test (dan beberapa siswa lain)
    public function run(): void
    {
        mt_srand(7);
        $this->call(CategorySeeder::class);
        $cat = fn ($n) => Category::where('slug', Str::slug($n))->value('id');
        $guru = User::firstOrCreate(['email' => 'guru@karyaku.test'], ['name' => 'Bu Rina', 'role' => 'guru', 'password' => 'password123']);

        $names = ['Dinda Pratama', 'Riky Ahmad', 'Sari Wulandari', 'Alvin Dinar', 'Nabila Putri', 'Fajar Ramadhan', 'Citra Lestari', 'Bagas Saputra', 'Mawar Anggraini', 'Rizky Maulana', 'Tiara Salsabila', 'Dimas Prakoso'];
        $kelas = ['X DKV 1', 'X DKV 2', 'XI DKV 1', 'XI DKV 2', 'XII DKV 1', 'XII DKV 2'];
        $s = [];
        foreach ($names as $i => $n) {
            $s[] = User::firstOrCreate(['email' => Str::lower(Str::before($n, ' ')) . '@karyaku.test'],
                ['name' => $n, 'role' => 'siswa', 'kelas' => $kelas[$i % 6], 'password' => 'password123']);
        }
        if (Work::exists()) { $this->call(AssignmentSeeder::class); return; }

        // [judul, kategori, software, siswa(index), status, deskripsi, gambar, views, [tag]]
        $rows = [
            ['Good Design Good Mood', 'Desain Grafis', 'Adobe Illustrator', 0, 'published', 'Poster tipografi dengan permainan bentuk geometri dan kontras warna navy-oranye.', 1, 1200, ['poster', 'tipografi']],
            ['Dream Big', 'Desain Grafis', 'Canva', 1, 'published', 'Poster motivasi untuk mading sekolah. Fokus ke ukuran huruf yang besar dan jelas.', 2, 640, ['poster', 'motivasi']],
            ['Urban Vibes', 'Fotografi', 'Adobe Lightroom', 2, 'published', 'Seri ilustrasi suasana kota di malam hari dengan nuansa biru.', 3, 856, ['kota', 'malam']],
            ['Lost in Thoughts', 'Ilustrasi', 'Procreate', 0, 'published', 'Ilustrasi pegunungan untuk tugas ilustrasi lanskap.', 4, 2100, ['lanskap', 'ilustrasi digital']],
            ['Kopi Senja', 'Branding', 'Adobe Illustrator', 3, 'published', 'Konsep logo dan kemasan untuk kedai kopi fiktif.', 5, 743, ['logo', 'kemasan']],
            ['Digital Dreams', 'Motion Graphic', 'After Effects', 4, 'published', 'Frame utama dari animasi pendek bertema teknologi.', 6, 520, ['animasi', 'abstrak']],
            ['Ruang Kota', 'UI/UX', 'Figma', 0, 'pending', 'Desain aplikasi panduan wisata kota untuk tugas UI/UX.', 7, 0, ['mobile', 'wireframe']],
            ['Bold Type', 'Desain Grafis', 'Photoshop', 5, 'published', 'Eksperimen tipografi tebal untuk cover majalah.', 8, 398, ['tipografi', 'majalah']],
            ['Nusantara', 'Ilustrasi', 'Adobe Illustrator', 2, 'revision', 'Ilustrasi peta budaya Indonesia.', 9, 0, ['peta', 'budaya']],
            ['Rasa Lokal', 'Branding', 'Photoshop', 0, 'draft', 'Draft identitas visual jajanan pasar.', 10, 0, ['logo', 'kuliner']],
            ['Concept UI Design', 'UI/UX', 'Figma', 6, 'published', 'Konsep visual antarmuka dengan bentuk 3D untuk aplikasi belajar.', 11, 642, ['ui', '3d']],
            ['Brand Identity', 'Branding', 'Adobe Illustrator', 7, 'published', 'Elemen identitas merek dengan garis lengkung oranye.', 12, 743, ['logo', 'identitas']],
            ['Sudut Sekolah', 'Fotografi', 'Adobe Lightroom', 3, 'published', 'Foto gedung sekolah dari halaman, diambil pagi hari.', 13, 3200, ['sekolah', 'arsitektur']],
            ['Langit Sore', 'Fotografi', 'Snapseed', 8, 'published', 'Langit sore di atas gedung sekolah.', 14, 430, ['langit', 'alam']],
            ['Halaman Sekolah', 'Fotografi', 'Adobe Lightroom', 9, 'published', 'Lapangan dan koridor sekolah dengan komposisi simetris.', 15, 512, ['sekolah', 'arsitektur']],
            ['Pohon di Pagi Hari', 'Fotografi', 'Snapseed', 10, 'published', 'Pohon besar di sudut sekolah dengan cahaya pagi.', 16, 365, ['alam', 'pagi']],
            ['Festival Kreatif', 'Desain Grafis', 'Adobe Illustrator', 11, 'published', 'Poster acara festival kreatif tahunan jurusan DKV.', 17, 980, ['poster', 'event']],
            ['Opening Title', 'Motion Graphic', 'After Effects', 6, 'published', 'Frame judul pembuka untuk video profil jurusan.', 18, 288, ['animasi', 'video']],
        ];
        foreach ($rows as $i => [$t, $c, $sw, $u, $st, $desc, $img, $views, $tags]) {
            $pub = $st === 'published';
            $w = Work::create([
                'user_id' => $s[$u]->id, 'category_id' => $cat($c), 'title' => $t, 'description' => $desc, 'software' => $sw,
                'image' => sprintf('seed/karya-%02d.jpg', $img), 'status' => $st, 'views' => $views,
                'feedback' => $st === 'revision' ? 'Komposisinya sudah bagus, tapi warna teks kurang kontras. Coba perbaiki lalu kirim lagi.' : null,
                'reviewed_by' => in_array($st, ['published', 'revision']) ? $guru->id : null,
                'reviewed_at' => in_array($st, ['published', 'revision']) ? now()->subDays(30 - $i) : null,
                'published_at' => $pub ? now()->subDays(30 - $i) : null,
                'created_at' => now()->subDays(32 - $i),
            ]);
            $w->tags()->sync(collect($tags)->map(fn ($n) => Tag::firstOrCreate(['slug' => Str::slug($n)], ['name' => $n])->id)->all());
            if ($pub) {
                $likers = collect($s)->shuffle()->take(mt_rand(3, 11));
                foreach ($likers as $l) Like::create(['work_id' => $w->id, 'user_id' => $l->id]);
            }
        }
        $first = fn ($t) => Work::where('title', $t)->first();
        foreach (['Good Design Good Mood' => ['seed/karya-08.jpg', 'seed/karya-02.jpg'], 'Lost in Thoughts' => ['seed/karya-09.jpg']] as $t => $paths) {
            foreach ($paths as $p) $first($t)?->images()->create(['path' => $p]);
        }
        Comment::create(['work_id' => $first('Lost in Thoughts')->id, 'user_id' => $s[1]->id, 'body' => 'Keren banget! Warnanya enak dilihat.']);
        Comment::create(['work_id' => $first('Lost in Thoughts')->id, 'user_id' => $s[2]->id, 'body' => 'Gradasi gunungnya halus, ajarin dong.']);
        Comment::create(['work_id' => $first('Sudut Sekolah')->id, 'user_id' => $s[0]->id, 'body' => 'Komposisinya rapi, suka sudut ambilnya.']);
        $this->call(AssignmentSeeder::class);
    }
}
