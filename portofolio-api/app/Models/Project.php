<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'category',
        'image',
        'tech_stack',
        'demo_url',
        'repo_url',
        'year',
    ];

    protected function casts(): array
    {
        return ['tech_stack' => 'array'];
    }
}
