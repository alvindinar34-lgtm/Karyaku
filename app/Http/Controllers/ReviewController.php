<?php
namespace App\Http\Controllers;
use App\Models\{Assignment, AssignmentSubmission, Work};
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function dashboard(Request $r)
    {
        $stats = [
            'pending' => Work::where('status', 'pending')->count(),
            'published' => Work::where('status', 'published')->count(),
            'revision' => Work::where('status', 'revision')->count(),
            'mine' => Work::where('reviewed_by', $r->user()->id)->count(),
        ];
        $pending = Work::with(['user', 'category'])->where('status', 'pending')->oldest()->get();
        $history = Work::with('user')->where('reviewed_by', $r->user()->id)->latest('reviewed_at')->take(6)->get();
        $uid = $r->user()->id;
        $tugas = Assignment::where('teacher_id', $uid)->withCount('submissions')->latest()->take(4)->get();
        $toGrade = AssignmentSubmission::whereNull('graded_at')->whereHas('assignment', fn ($q) => $q->where('teacher_id', $uid))->count();
        return view('guru.dashboard', compact('stats', 'pending', 'history', 'tugas', 'toGrade'));
    }

    public function show(Work $work)
    {
        abort_if($work->status === 'draft', 404);
        $work->load(['user', 'category']);
        return view('guru.review', compact('work'));
    }

    public function decide(Request $r, Work $work)
    {
        abort_unless($work->status === 'pending', 422, 'Karya ini sudah tidak menunggu review.');
        $d = $r->validate([
            'keputusan' => 'required|in:approve,revision,reject',
            'feedback' => 'required_if:keputusan,revision,reject|nullable|max:1000',
        ], ['feedback.required_if' => 'Feedback wajib diisi untuk revisi atau penolakan.']);

        $status = ['approve' => 'published', 'revision' => 'revision', 'reject' => 'rejected'][$d['keputusan']];
        $work->update([
            'status' => $status, 'feedback' => $d['feedback'] ?? null,
            'reviewed_by' => $r->user()->id, 'reviewed_at' => now(),
            'published_at' => $status === 'published' ? now() : null,
        ]);
        return redirect()->route('guru.dashboard')->with('ok', 'Keputusan tersimpan: ' . $work->status_label . '.');
    }
}
