<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = ['teacher_id', 'category_id', 'title', 'description', 'reference_file', 'deadline', 'allow_late', 'is_published', 'published_at'];
    protected $casts = ['deadline' => 'datetime', 'allow_late' => 'boolean', 'is_published' => 'boolean', 'published_at' => 'datetime'];

    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function category() { return $this->belongsTo(Category::class); }
    public function criteria() { return $this->hasMany(AssignmentCriterion::class); }
    public function targets() { return $this->hasMany(AssignmentTarget::class); }
    public function submissions() { return $this->hasMany(AssignmentSubmission::class); }

    /** Tugas yang sudah dipublikasikan dan ditujukan kepada siswa ini (kelas, semua kelas, atau siswa tertentu). */
    public function scopeVisibleTo($q, User $u)
    {
        return $q->where('is_published', true)->whereHas('targets', function ($t) use ($u) {
            $t->where(function ($w) use ($u) {
                $w->where('kelas', '*')->orWhere('user_id', $u->id);
                if ($u->kelas) $w->orWhere('kelas', $u->kelas);
            });
        });
    }

    /** Query seluruh siswa yang menjadi target tugas ini. */
    public function targetStudents()
    {
        $t = $this->targets;
        $all = $t->contains('kelas', '*');
        $kelas = $t->pluck('kelas')->filter(fn ($k) => $k && $k !== '*')->all();
        $ids = $t->pluck('user_id')->filter()->all();
        return User::where('role', 'siswa')->when(! $all, fn ($q) => $q->where(fn ($w) => $w->whereIn('kelas', $kelas)->orWhereIn('id', $ids)));
    }

    public function getIsOverdueAttribute(): bool { return now()->gt($this->deadline); }
    public function getCanSubmitAttribute(): bool { return $this->is_published && (! $this->is_overdue || $this->allow_late); }
    public function getReferenceUrlAttribute(): ?string { return $this->reference_file ? asset('storage/' . $this->reference_file) : null; }
}
