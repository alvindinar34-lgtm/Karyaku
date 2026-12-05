<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AssignmentScore extends Model
{
    public $timestamps = false;
    protected $fillable = ['submission_id', 'criterion_id', 'score'];
}
