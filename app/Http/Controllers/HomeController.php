<?php

namespace App\Http\Controllers;

use App\Models\{Category, Tag, User, Work};
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        $latest = Work::published()->with(['user', 'category'])->withCount(['images', 'likes'])->latest('published_at')->take(8)->get();

        $stats = ['works' => Work::published()->count(), 'students' => User::where('role', 'siswa')->count(), 'categories' => Category::count()];

        return view('home', ['latest' => $latest, 'stats' => $stats, 'categories' => Category::withCount(['works' => fn($q) => $q->published()])->get()]);
    }

    public function gallery(Request $r)
    {
        $works = Work::published()->with(['user', 'category'])->withCount(['likes', 'comments', 'images'])

            ->when($r->kategori, fn($q) => $q->whereHas('category', fn($c) => $c->where('slug', $r->kategori)))

            ->when($r->tag, fn($q) => $q->whereHas('tags', fn($t) => $t->where('slug', $r->tag)))

            ->when($r->q, fn($q) => $q->where(fn($w) => $w->where('title', 'like', "%{$r->q}%")

                ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$r->q}%"))

                ->orWhereHas('tags', fn($t) => $t->where('name', 'like', "%{$r->q}%"))))

            ->latest('published_at')->paginate(12)->withQueryString();

        $tags = Tag::withCount(['works' => fn($q) => $q->published()])->whereHas('works', fn($q) => $q->published())
            ->orderByDesc('works_count')->take(10)->get();

        return view('gallery.index', ['works' => $works, 'categories' => Category::all(), 'tags' => $tags]);
    }

    public function show(Request $r, Work $work)
    {
        $u = $r->user();
        abort_unless($work->status === 'published' || ($u && ($u->id === $work->user_id || $u->isGuru())), 404);

        if ($work->status === 'published' && ! ($u && $u->id === $work->user_id) && ! session()->has("viewed.{$work->id}")) {
            $work->increment('views');
            session(["viewed.{$work->id}" => true]);
        }
        $work->load(['user', 'category', 'comments.user', 'images', 'tags'])->loadCount('likes');

        $related = Work::published()->with('user')->where('id', '!=', $work->id)
            ->where('category_id', $work->category_id)->latest('published_at')->take(4)->get();

        $liked = $u ? $work->likes()->where('user_id', $u->id)->exists() : false;

        return view('gallery.show', compact('work', 'related', 'liked'));
    }

    public function profile(User $user)
    {
        abort_unless($user->role === 'siswa', 404);

        $works = Work::published()->with(['user', 'category'])->withCount(['likes', 'images'])->where('user_id', $user->id)->latest('published_at')->get();

        $stats = ['works' => $works->count(), 'likes' => $works->sum('likes_count'), 'categories' => $works->pluck('category_id')->unique()->count()];

        return view('profile', compact('user', 'works', 'stats'));
    }
}
