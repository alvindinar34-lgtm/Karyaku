<?php
namespace App\Http\Controllers;
use App\Models\{Assignment, AssignmentScore, AssignmentSubmission, Category, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Manajemen tugas sisi GURU: buat, kelola, lihat pengumpulan, dan menilai. */
class AssignmentController extends Controller
{
    public function index(Request $r)
    {
        $items = Assignment::where('teacher_id', $r->user()->id)->with(['category', 'targets'])->withCount('submissions')->latest()->paginate(10);
        return view('guru.tugas.index', compact('items'));
    }

    public function create()
    {
        return view('guru.tugas.form', $this->formData(new Assignment(['allow_late' => false])));
    }

    public function store(Request $r)
    {
        [$d, $criteria, $targets] = $this->validated($r);
        if ($r->hasFile('reference')) $d['reference_file'] = $r->file('reference')->store('tugas', 'public');
        $publish = $r->aksi === 'publish';
        $d += ['teacher_id' => $r->user()->id, 'is_published' => $publish, 'published_at' => $publish ? now() : null];

        $a = DB::transaction(function () use ($d, $criteria, $targets) {
            $a = Assignment::create($d);
            $a->criteria()->createMany($criteria);
            $a->targets()->createMany($targets);
            return $a;
        });
        return redirect()->route('assignments.show', $a)->with('ok', $publish ? 'Tugas dipublikasikan ke siswa.' : 'Tugas disimpan sebagai draft.');
    }

    public function show(Request $r, Assignment $assignment)
    {
        $this->own($r, $assignment);
        $assignment->load(['category', 'criteria', 'targets']);
        $students = $assignment->targetStudents()->orderBy('kelas')->orderBy('name')->get();
        $subs = $assignment->submissions()->get()->keyBy('student_id');
        return view('guru.tugas.show', compact('assignment', 'students', 'subs'));
    }

    public function edit(Request $r, Assignment $assignment)
    {
        $this->own($r, $assignment);
        return view('guru.tugas.form', $this->formData($assignment->load(['criteria', 'targets'])));
    }

    public function update(Request $r, Assignment $assignment)
    {
        $this->own($r, $assignment);
        $locked = $assignment->submissions()->whereNotNull('graded_at')->exists(); // kriteria dikunci jika sudah ada nilai
        [$d, $criteria, $targets] = $this->validated($r, $locked);

        if ($r->hasFile('reference')) {
            if ($assignment->reference_file) Storage::disk('public')->delete($assignment->reference_file);
            $d['reference_file'] = $r->file('reference')->store('tugas', 'public');
        }
        if ($r->aksi === 'publish') {
            $d['is_published'] = true;
            $d['published_at'] = $assignment->published_at ?? now();
        } elseif (! $assignment->submissions()->exists()) {
            $d['is_published'] = false; // kembali ke draft hanya jika belum ada pengumpulan
        }
        DB::transaction(function () use ($assignment, $d, $criteria, $targets, $locked) {
            $assignment->update($d);
            if (! $locked) { $assignment->criteria()->delete(); $assignment->criteria()->createMany($criteria); }
            $assignment->targets()->delete(); $assignment->targets()->createMany($targets);
        });
        return redirect()->route('assignments.show', $assignment)->with('ok', 'Tugas diperbarui.');
    }

    public function destroy(Request $r, Assignment $assignment)
    {
        $this->own($r, $assignment);
        if ($assignment->reference_file) Storage::disk('public')->delete($assignment->reference_file);
        foreach ($assignment->submissions as $s) {
            if (! str_starts_with($s->file_path, 'seed/')) Storage::disk('public')->delete($s->file_path);
        }
        $assignment->delete();
        return redirect()->route('assignments.index')->with('ok', 'Tugas dihapus.');
    }

    // ---------- penilaian ----------
    public function submission(Request $r, Assignment $assignment, AssignmentSubmission $submission)
    {
        $this->own($r, $assignment); $this->belongs($assignment, $submission);
        $submission->load(['student', 'scores']);
        $assignment->load(['category', 'criteria']);
        return view('guru.tugas.grade', compact('assignment', 'submission'));
    }

    public function grade(Request $r, Assignment $assignment, AssignmentSubmission $submission)
    {
        $this->own($r, $assignment); $this->belongs($assignment, $submission);
        $d = $r->validate(['scores' => 'required|array', 'scores.*' => 'required|integer|min:0|max:100', 'feedback' => 'nullable|max:2000']);

        $criteria = $assignment->criteria; $sum = 0;
        foreach ($criteria as $c) {
            $v = (int) ($d['scores'][$c->id] ?? 0);
            AssignmentScore::updateOrCreate(['submission_id' => $submission->id, 'criterion_id' => $c->id], ['score' => $v]);
            $sum += $v * $c->weight; // nilai akhir = rata-rata berbobot
        }
        $submission->update(['final_score' => round($sum / max($criteria->sum('weight'), 1), 2), 'feedback' => $d['feedback'] ?? null, 'graded_at' => now()]);
        return redirect()->route('assignments.show', $assignment)->with('ok', 'Penilaian disimpan: ' . $submission->student->name . '.');
    }

    // ---------- helper ----------
    private function formData(Assignment $a): array
    {
        $categories = Category::orderBy('id')->get();
        $rubrics = $categories->mapWithKeys(fn ($c) => [$c->id => $this->rubric($c->slug)])->all() + ['default' => $this->rubric('default')];
        $students = User::where('role', 'siswa')->orderBy('name')->get(['id', 'name', 'kelas']);
        $kelasList = $students->pluck('kelas')->filter()->unique()->sort()->values();
        $init = $a->exists ? $a->criteria->map(fn ($c) => ['name' => $c->name, 'weight' => $c->weight])->all() : [];
        $locked = $a->exists && $a->submissions()->whereNotNull('graded_at')->exists();
        return compact('a', 'categories', 'rubrics', 'students', 'kelasList', 'init', 'locked');
    }

    private function rubric(string $slug): array
    {
        return collect(config("rubrik.$slug", config('rubrik.default')))->map(fn ($x) => ['name' => $x[0], 'weight' => $x[1]])->all();
    }

    /** @return array [data tugas, kriteria, target] */
    private function validated(Request $r, bool $locked = false): array
    {
        $rules = [
            'title' => 'required|max:150', 'description' => 'required|max:5000',
            'category_id' => 'nullable|exists:categories,id', 'kategori_baru' => 'nullable|max:60',
            'deadline' => 'required|date', 'reference' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,zip,doc,docx,ppt,pptx|max:10240',
            'kelas' => 'nullable|array', 'kelas.*' => 'string|max:40', 'siswa' => 'nullable|array', 'siswa.*' => 'exists:users,id',
            'aksi' => 'required|in:draft,publish',
        ];
        if (! $locked) $rules += ['criteria' => 'required|array|min:1|max:10', 'criteria.*.name' => 'required|max:100', 'criteria.*.weight' => 'required|integer|min:1|max:100'];
        $r->validate($rules, ['criteria.required' => 'Tambahkan minimal satu kriteria penilaian.', 'criteria.*.name.required' => 'Nama kriteria wajib diisi.']);

        $criteria = [];
        if (! $locked) {
            $criteria = collect($r->input('criteria'))->map(fn ($c) => ['name' => trim($c['name']), 'weight' => (int) $c['weight']])->values()->all();
            if (array_sum(array_column($criteria, 'weight')) !== 100) {
                throw ValidationException::withMessages(['criteria' => 'Total bobot kriteria harus tepat 100%.']);
            }
        }
        $newName = trim((string) $r->kategori_baru);
        if ($newName !== '') $categoryId = Category::firstOrCreate(['slug' => Str::slug($newName)], ['name' => $newName])->id;
        else $categoryId = $r->category_id;
        if (! $categoryId) throw ValidationException::withMessages(['category_id' => 'Pilih kategori atau isi kategori baru.']);

        $targets = $r->boolean('semua') ? [['kelas' => '*']] : array_merge(
            collect($r->input('kelas', []))->map(fn ($k) => ['kelas' => $k])->all(),
            collect($r->input('siswa', []))->map(fn ($id) => ['user_id' => (int) $id])->all()
        );
        if ($r->aksi === 'publish' && ! $targets) throw ValidationException::withMessages(['target' => 'Pilih kelas atau siswa penerima sebelum mempublikasikan.']);

        $d = ['title' => $r->title, 'description' => $r->description, 'category_id' => $categoryId,
            'deadline' => \Carbon\Carbon::parse($r->deadline), 'allow_late' => $r->boolean('allow_late')];
        return [$d, $criteria, $targets];
    }

    private function own(Request $r, Assignment $a): void { abort_unless($a->teacher_id === $r->user()->id, 403); }
    private function belongs(Assignment $a, AssignmentSubmission $s): void { abort_unless($s->assignment_id === $a->id, 404); }
}
