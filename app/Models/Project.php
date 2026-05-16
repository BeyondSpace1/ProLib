<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'student_name',
        'student_contact',
        'github_url',
        'demo_url',
        'tech_stack',
        'image_url',
    ];

    /**
     * Get the user that owns the project.
     */
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected $casts = [
        'tech_stack' => 'array',
    ];
}
