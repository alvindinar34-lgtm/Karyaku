<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    public const STATUS = ['draft' => 'Draft', 'pending' => 'Menunggu Review', 'revision' => 'Perlu Revisi', 'published' => 'Published', 'rejected' => 'Ditolak'];
    protected $fillable = ['user_id', 'category_id', 'title', 'description', 'software', 'image', 'status', 'views', 'feedback', 'reviewed_by', 'reviewed_at', 'published_at'];
    protected $casts = ['reviewed_at' => 'datetime', 'published_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by'); }
    public function likes() { return $this->hasMany(Like::class); }
    public function comments() { return $this->hasMany(Comment::class); }
    public function images() { return $this->hasMany(WorkImage::class)->orderBy('id'); }
    public function tags() { return $this->belongsToMany(Tag::class, 'tag_work'); }
    public function scopePublished($q) { return $q->where('status', 'published'); }

    public function getImageUrlAttribute(): string
    {
        return str_starts_with($this->image, 'seed/') ? asset('images/' . $this->image) : asset('storage/' . $this->image);
    }
    public function getViewsShortAttribute(): string { return $this->views >= 1000 ? rtrim(rtrim(number_format($this->views / 1000, 1), '0'), '.') . 'K' : (string) $this->views; }
    public function getStatusLabelAttribute(): string { return self::STATUS[$this->status] ?? $this->status; }
}
