<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AssignmentTarget extends Model
{
    public $timestamps = false;
    protected $fillable = ['assignment_id', 'kelas', 'user_id'];
}
