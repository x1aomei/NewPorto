<?php

namespace App\Models;

use Database\Factories\ProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    /** @use HasFactory<ProfileFactory> */
    use HasFactory;

    protected $fillable = [
        'full_name',
        'major',
        'tagline',
        'bio',
        'birth_place',
        'birth_date',
        'education',
        'interest',
        'talent',
        'ambition',
        'photo',
        'email',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date:Y-m-d',
            'education' => 'array',
        ];
    }
}
