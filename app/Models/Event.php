<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasLocalizedAttributes, SoftDeletes;

    protected $fillable = [
        'title',
        'title_fr',
        'date',
        'location',
        'location_fr',
        'description',
        'description_fr',
        'ticket_link',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('status', 'upcoming');
    }

    public function scopePast(Builder $query): Builder
    {
        return $query->where('status', 'past');
    }
}