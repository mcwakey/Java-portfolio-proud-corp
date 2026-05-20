<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SongRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['song', 'album', 'project'])],
            'title' => ['required', 'string', 'max:190'],
            'title_fr' => ['nullable', 'string', 'max:190'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'description' => ['nullable', 'string'],
            'description_fr' => ['nullable', 'string'],
            'youtube_link' => ['nullable', 'url', 'max:500'],
            'spotify_link' => ['nullable', 'url', 'max:500'],
            'apple_music_link' => ['nullable', 'url', 'max:500'],
            'shazam_link' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}