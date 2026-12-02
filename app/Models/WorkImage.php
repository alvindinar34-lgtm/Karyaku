<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class WorkImage extends Model
{
    protected $fillable = ['work_id', 'path'];
    public function getUrlAttribute(): string
    {
        return str_starts_with($this->path, 'seed/') ? asset('images/' . $this->path) : asset('storage/' . $this->path);
    }
}
