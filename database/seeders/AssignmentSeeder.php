<?php
namespace Database\Seeders;
use App\Models\{Assignment, AssignmentScore, AssignmentSubmission, Category, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AssignmentSeeder extends Seeder
{
    public function run(): void
    {
        if (Assignment::exists()) return;
        $guru = User::where('email', 'guru@karyaku.test')->first();
        if (! $guru) return;
        $uid = fn ($mail) => User::where('email', $mail . '@karyaku.test')->value('id');

        $make = function ($title, $cat, $desc, $days, $late, $published, $targets) use ($guru) {
            $a = Assignment::create([
                'teacher_id' => $guru->id, 'category_id' => Category::where('slug', Str::slug($cat))->value('id'),
                'title' => $title, 'description' => $desc, 'deadline' => now()->addDays($days)->setTime(23, 59),
                'allow_late' => $late, 'is_published' => $published, 'published_at' => $published ? now()->subDays(7) : null,
            ]);
            foreach (config('rubrik.' . Str::slug($cat), config('rubrik.default')) as [$n, $w]) $a->criteria()->create(['name' => $n, 'weight' => $w]);
            foreach ($targets as $t) $a->targets()->create($t);
            return $a;
        };
        $submit = function (Assignment $a, $mail, $img, $late = false, $graded = false) use ($uid) {
            $s = AssignmentSubmission::create([
                'assignment_id' => $a->id, 'student_id' => $uid($mail), 'file_path' => sprintf('seed/karya-%02d.jpg', $img),
                'note' => 'Hasil pengerjaan tugas, mohon dinilai.', 'submitted_at' => $late ? $a->deadline->copy()->addHours(5) : now()->subDays(2), 'is_late' => $late,
            ]);
            if ($graded) {
                $sum = 0;
                foreach ($a->criteria as $c) { $v = mt_rand(72, 95); AssignmentScore::create(['submission_id' => $s->id, 'criterion_id' => $c->id, 'score' => $v]); $sum += $v * $c->weight; }
                $s->update(['final_score' => round($sum / $a->criteria->sum('weight'), 2), 'graded_at' => now()->subDay(),
                    'feedback' => 'Komposisi sudah baik. Perhatikan kontras warna dan kerapian detail pada karya berikutnya.']);
            }
        };

        $poster = $make('Poster Festival Budaya', 'Desain Grafis', "Buat poster A3 untuk festival budaya sekolah.\nWajib: hierarki teks jelas, maksimal 3 warna, ada ruang kosong.", 10, false, true,
            [['kelas' => 'X DKV 1'], ['kelas' => 'X DKV 2'], ['kelas' => 'XI DKV 1']]);
        $foto = $make('Seri Foto Sudut Sekolah', 'Fotografi', 'Ambil 3 foto sudut sekolah dengan tema yang sama. Perhatikan pencahayaan dan komposisi.', 5, false, true, [['kelas' => '*']]);
        $logo = $make('Logo Kedai Kopi', 'Branding', 'Rancang logo dan palet warna untuk kedai kopi fiktif. Kumpulkan dalam format gambar atau PDF.', -2, true, true, [['kelas' => 'XI DKV 2']]);
        $make('Modeling Objek 3D Sederhana', 'Desain 3D', 'Buat model 3D objek sehari-hari lengkap dengan material dan pencahayaan.', 14, false, false, []);

        $submit($poster, 'dinda', 1, false, true);
        $submit($poster, 'riky', 2);
        $submit($poster, 'sari', 8);
        $submit($foto, 'sari', 13);
        $submit($logo, 'alvin', 5, true);
    }
}
