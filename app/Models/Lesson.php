<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Lesson extends Model
{
    protected $fillable = [
        'teacher_id',
        'title',
        'subject',
        'section',
        'grade_level',
        'term',

        // ONLYOFFICE fields
        'file_path',
        'file_name',
        'file_type',
        'document_key',

        'status',
        'remarks',
        'has_revision_changes',
        'is_revision_resubmitted',
        'submitted_at',
        'approved_at',

        // Approval fields
        'approved_by',
        'e_signature',
    ];

    protected $casts = [
        'has_revision_changes' => 'boolean',
        'is_revision_resubmitted' => 'boolean',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
