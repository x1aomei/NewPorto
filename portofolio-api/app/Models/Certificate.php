<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = ['title', 'issuer', 'type', 'issued_at', 'image'];

    protected function casts(): array
    {
        return ['issued_at' => 'date:Y-m-d'];
    }
}
