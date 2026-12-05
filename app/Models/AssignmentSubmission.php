<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AssignmentSubmission extends Model
{
    public const LABELS = ['belum' => 'Belum mengumpulkan', 'terkumpul' => 'Sudah mengumpulkan', 'terlambat' => 'Terlambat', 'dinilai' => 'Sudah dinilai'];
    // kelas warna yang sudah ada di CSS (.st + draft/revision/rejected/published)
    public const COLORS = ['belum' => 'draft', 'terkumpul' => 'revision', 'terlambat' => 'rejected', 'dinilai' => 'published'];

    protected $fillable = ['assignment_id', 'student_id', 'file_path', 'note', 'submitted_at', 'is_late', 'final_score', 'feedback', 'graded_at'];
    protected $casts = ['submitted_at' => 'datetime', 'graded_at' => 'datetime', 'is_late' => 'boolean'];

    public function assignment() { return $this->belongsTo(Assignment::class); }
    public function student() { return $this->belongsTo(User::class, 'student_id'); }
    public function scores() { return $this->hasMany(AssignmentScore::class, 'submission_id'); }

    public function getStatusAttribute(): string { return $this->graded_at ? 'dinilai' : ($this->is_late ? 'terlambat' : 'terkumpul'); }
    public function getStatusLabelAttribute(): string { return self::LABELS[$this->status]; }
    public function getStatusColorAttribute(): string { return self::COLORS[$this->status]; }
    public function getFileUrlAttribute(): string
    {
        return str_starts_with($this->file_path, 'seed/') ? asset('images/' . $this->file_path) : asset('storage/' . $this->file_path);
    }
    public function getIsImageAttribute(): bool { return (bool) preg_match('/\.(jpe?g|png|webp)$/i', $this->file_path); }
}
