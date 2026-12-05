<?php
namespace App\Http\Controllers;
use App\Models\{Assignment, AssignmentSubmission};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Tugas sisi SISWA: lihat daftar, detail, kumpulkan, dan lihat nilai. */
class StudentAssignmentController extends Controller
{
    public function index(Request $r)
    {
        $u = $r->user();
        $subs = AssignmentSubmission::where('student_id', $u->id)->get()->keyBy('assignment_id');
        $items = Assignment::visibleTo($u)->with(['category', 'teacher'])->orderBy('deadline')->get()
            ->map(function ($a) use ($subs) {
                $a->mySub = $subs->get($a->id);
                $a->myStatus = $a->mySub ? $a->mySub->status : 'belum';
                return $a;
            });
        if ($r->status) $items = $items->where('myStatus', $r->status)->values();
        return view('siswa.tugas.index', compact('items'));
    }

    public function show(Request $r, Assignment $assignment)
    {
        $this->visible($r, $assignment);
        $assignment->load(['category', 'teacher', 'criteria']);
        $sub = $assignment->submissions()->with('scores')->where('student_id', $r->user()->id)->first();
        return view('siswa.tugas.show', compact('assignment', 'sub'));
    }

    public function submit(Request $r, Assignment $assignment)
    {
        $this->visible($r, $assignment);
        $sub = $assignment->submissions()->where('student_id', $r->user()->id)->first();
        abort_if($sub && $sub->graded_at, 403, 'Tugas sudah dinilai dan tidak bisa diubah.');
        if (! $assignment->can_submit) return back()->withErrors(['file' => 'Pengumpulan sudah ditutup (melewati deadline).']);

        $d = $r->validate([
            'file' => ($sub ? 'nullable' : 'required') . '|file|mimes:jpg,jpeg,png,webp,pdf,zip,mp4|max:20480',
            'note' => 'nullable|max:1000',
        ], ['file.required' => 'Unggah file hasil pengerjaan.', 'file.mimes' => 'Format file: JPG, PNG, WEBP, PDF, ZIP, atau MP4.', 'file.max' => 'Ukuran file maksimal 20 MB.']);

        $path = $sub?->file_path;
        if ($r->hasFile('file')) {
            if ($path && ! str_starts_with($path, 'seed/')) Storage::disk('public')->delete($path);
            $path = $r->file('file')->store('pengumpulan', 'public');
        }
        AssignmentSubmission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'student_id' => $r->user()->id],
            ['file_path' => $path, 'note' => $d['note'] ?? null, 'submitted_at' => now(), 'is_late' => $assignment->is_overdue]
        );
        return back()->with('ok', $assignment->is_overdue ? 'Tugas terkumpul (ditandai terlambat).' : 'Tugas berhasil dikumpulkan.');
    }

    /** Siswa hanya boleh membuka tugas yang dipublikasikan dan ditujukan kepadanya. */
    private function visible(Request $r, Assignment $a): void
    {
        abort_unless(Assignment::visibleTo($r->user())->whereKey($a->id)->exists(), 404);
    }
}
