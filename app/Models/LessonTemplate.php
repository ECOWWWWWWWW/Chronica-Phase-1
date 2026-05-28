<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class LessonTemplate extends Model
{
    protected $fillable = [
        'name',
        'description',
        'file_path',
        'file_name',
        'file_type',
        'is_default',
        'uploaded_by',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}