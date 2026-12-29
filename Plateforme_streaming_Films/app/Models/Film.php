<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'titre',
    'description',
    'date_sortie',
    'duree',
    'classification_age',
    'poster',
    'video',
    'status'
])]

class Film extends Model
{
     use HasFactory;

    protected function casts(): array
    {
        return [
            'date_sortie' => 'datetime',
            'classification_age' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }
}
