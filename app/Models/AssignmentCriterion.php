<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AssignmentCriterion extends Model
{
    protected $table = 'assignment_criteria';
    public $timestamps = false;
    protected $fillable = ['assignment_id', 'name', 'weight'];
}
