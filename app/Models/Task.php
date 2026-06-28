<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'deadline_at',
        'user_id'
    ];

    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    public function user()
    {
        return $this->belongsTo(TaskUser::class, 'user_id');
    }
}
