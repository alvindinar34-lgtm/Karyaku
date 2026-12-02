<?php
namespace App\Http\Controllers;
use App\Models\Work;
use Illuminate\Http\Request;

class InteractionController extends Controller
{
    public function like(Request $r, Work $work)
    {
        abort_unless($work->status === 'published', 404);
        $like = $work->likes()->where('user_id', $r->user()->id);
        $like->exists() ? $like->delete() : $work->likes()->create(['user_id' => $r->user()->id]);
        return back();
    }

    public function comment(Request $r, Work $work)
    {
        abort_unless($work->status === 'published', 404);
        $d = $r->validate(['body' => 'required|max:500']);
        $work->comments()->create(['user_id' => $r->user()->id, 'body' => $d['body']]);
        return back()->with('ok', 'Komentar terkirim.');
    }
}
