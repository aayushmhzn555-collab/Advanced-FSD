<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Course extends Model
{
    protected $fillable = [
        'title',
        'code',
        'description',
        'duration_weeks'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}