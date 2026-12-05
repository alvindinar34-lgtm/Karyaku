<?php
namespace App\Http\Controllers;
use App\Models\{Assignment, AssignmentSubmission, Category, Comment, Like, Tag, Work};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WorkController extends Controller
{
    private const MAX_EXTRAS = 5;

    public function dashboard(Request $r)
    {
        $u = $r->user();
        $stats = [
            'total' => $u->works()->count(),
            'published' => $u->works()->where('status', 'published')->count(),
            'pending' => $u->works()->where('status', 'pending')->count(),
        ];
        $latest = $u->works()->with('category')->latest()->take(4)->get();
        $activity = Comment::with(['user', 'work'])->where('user_id', '!=', $u->id)
            ->whereHas('work', fn ($q) => $q->where('user_id', $u->id))->latest()->take(5)->get();
        $reviewed = $u->works()->whereNotNull('reviewed_at')->latest('reviewed_at')->take(3)->get();
        $doneIds = AssignmentSubmission::where('student_id', $u->id)->pluck('assignment_id');
        $tasks = Assignment::visibleTo($u)->whereNotIn('id', $doneIds)->with('category')->orderBy('deadline')->take(3)->get();
        return view('siswa.dashboard', compact('stats', 'latest', 'activity', 'reviewed', 'tasks'));
    }

    public function index(Request $r)
    {
        $u = $r->user();
        $works = $u->works()->with('category')->withCount(['images', 'likes'])
            ->when($r->status, fn ($q) => $q->where('status', $r->status))
            ->when($r->kategori, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $r->kategori)))
            ->when($r->q, fn ($q) => $q->where('title', 'like', "%{$r->q}%"))
            ->latest()->paginate(9)->withQueryString();
        $stats = [
            'total' => $u->works()->count(),
            'views' => (int) $u->works()->sum('views'),
            'likes' => Like::whereIn('work_id', $u->works()->select('id'))->count(),
        ];
        return view('siswa.index', ['works' => $works, 'stats' => $stats, 'categories' => Category::all()]);
    }

    public function create() { return view('siswa.form', ['work' => new Work, 'categories' => Category::all()]); }

    public function store(Request $r)
    {
        $d = $this->rules($r, true);
        $d['image'] = $r->file('image')->store('karya', 'public');
        $d['status'] = $r->aksi === 'draft' ? 'draft' : 'pending';
        $tags = $d['tags'] ?? null;
        unset($d['aksi'], $d['tags'], $d['extras'], $d['hapus']);
        $work = $r->user()->works()->create($d);
        $this->addExtras($work, $r->file('extras', []));
        $this->syncTags($work, $tags);
        return redirect()->route('works.index')->with('ok', $d['status'] === 'draft' ? 'Disimpan sebagai draft.' : 'Karya dikirim, tunggu review guru ya.');
    }

    public function edit(Request $r, Work $work)
    {
        $this->own($r, $work);
        $work->load('images', 'tags');
        return view('siswa.form', ['work' => $work, 'categories' => Category::all()]);
    }

    public function update(Request $r, Work $work)
    {
        $this->own($r, $work);
        $d = $this->rules($r, false);

        $hapus = collect($r->input('hapus', []))->map(fn ($i) => (int) $i);
        $remaining = $work->images()->whereNotIn('id', $hapus)->count();
        $new = $r->file('extras', []);
        if ($remaining + count($new) > self::MAX_EXTRAS) {
            return back()->withErrors(['extras' => 'Maksimal ' . self::MAX_EXTRAS . ' gambar tambahan.'])->withInput();
        }
        foreach ($work->images()->whereIn('id', $hapus)->get() as $img) {
            $this->removePath($img->path);
            $img->delete();
        }
        $this->addExtras($work, $new);

        if ($r->hasFile('image')) {
            $this->removePath($work->image);
            $d['image'] = $r->file('image')->store('karya', 'public');
        }
        $tags = $d['tags'] ?? null;
        // Setelah diedit, karya harus direview ulang (kecuali disimpan sebagai draft).
        $d['status'] = $r->aksi === 'draft' ? 'draft' : 'pending';
        $d['published_at'] = null;
        unset($d['aksi'], $d['tags'], $d['extras'], $d['hapus']);
        $work->update($d);
        $this->syncTags($work, $tags);
        return redirect()->route('works.index')->with('ok', 'Karya diperbarui.');
    }

    public function destroy(Request $r, Work $work)
    {
        $this->own($r, $work);
        $this->removePath($work->image);
        foreach ($work->images as $img) $this->removePath($img->path);
        $work->delete();
        return back()->with('ok', 'Karya dihapus.');
    }

    private function rules(Request $r, bool $needImage): array
    {
        return $r->validate([
            'title' => 'required|max:120', 'description' => 'required|max:2000',
            'category_id' => 'required|exists:categories,id', 'software' => 'required|max:100',
            'image' => ($needImage ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:4096',
            'extras' => 'nullable|array|max:' . self::MAX_EXTRAS, 'extras.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'hapus' => 'nullable|array', 'hapus.*' => 'integer',
            'tags' => 'nullable|max:120', 'aksi' => 'required|in:draft,kirim',
        ], ['extras.max' => 'Maksimal ' . self::MAX_EXTRAS . ' gambar tambahan.']);
    }

    private function addExtras(Work $work, array $files): void
    {
        foreach ($files as $extraImage) $work->images()->create(['path' => $extraImage->store('karya', 'public')]);
    }

    private function syncTags(Work $work, ?string $tagNames): void
    {
        $tagIds = collect(explode(',', $tagNames ?? ''))->map(fn($tagName) => trim(mb_strtolower($tagName)))
            ->filter(fn($tagName) => Str::slug($tagName) !== '')->unique()->take(5)
            ->map(fn($normalizedTagName) => Tag::firstOrCreate(['slug' => Str::slug($normalizedTagName)], ['name' => $normalizedTagName])->id)->all();

        $work->tags()->sync($tagIds);
    }

    private function own(Request $r, Work $work): void { abort_unless($work->user_id === $r->user()->id, 403); }

    private function removePath(string $path): void
    {
        if (! str_starts_with($path, 'seed/')) Storage::disk('public')->delete($path);
    }
}
