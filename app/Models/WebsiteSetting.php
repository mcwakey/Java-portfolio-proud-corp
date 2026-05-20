<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'key',
        'label',
        'group',
        'type',
        'value',
    ];

    public static function value(string $key, ?string $default = null): ?string
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }

    /** @return Collection<string, string|null> */
    public static function map(): Collection
    {
        return static::query()->pluck('value', 'key');
    }
}