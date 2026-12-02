<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    public $timestamps = false;
    protected $fillable = ['work_id', 'user_id'];
}
