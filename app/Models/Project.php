<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'student_name',
        'student_contact',
        'github_url',
        'demo_url',
        'tech_stack',
        'image_url',
    ];

    protected $casts = [
        'tech_stack' => 'array',
    ];
}
