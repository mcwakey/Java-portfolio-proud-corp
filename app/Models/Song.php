<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Song extends Model
{
    use HasLocalizedAttributes, SoftDeletes;

    protected $fillable = [
        'type',
        'title',
        'title_fr',
        'year',
        'cover_image',
        'description',
        'description_fr',
        'youtube_link',
        'spotify_link',
        'apple_music_link',
        'shazam_link',
        'is_featured',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'year' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }
}