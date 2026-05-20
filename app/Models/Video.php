<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use App\Support\YouTube;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Video extends Model
{
    use HasLocalizedAttributes, SoftDeletes;

    protected $fillable = [
        'title',
        'title_fr',
        'description',
        'description_fr',
        'youtube_url',
        'category',
        'category_fr',
        'status',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function getEmbedUrlAttribute(): ?string
    {
        return YouTube::embedUrl($this->youtube_url);
    }
}