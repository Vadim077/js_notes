<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = [
        'title',
        'content',
        'category',
        'priority',
        'is_pinned',
        'is_completed',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'is_completed' => 'boolean',
        ];
    }
}
