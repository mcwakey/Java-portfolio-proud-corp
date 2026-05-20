<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Filmography extends Model
{
    use HasLocalizedAttributes, SoftDeletes;

    protected $fillable = [
        'title',
        'title_fr',
        'year',
        'role',
        'role_fr',
        'description',
        'description_fr',
        'poster_image',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }
}