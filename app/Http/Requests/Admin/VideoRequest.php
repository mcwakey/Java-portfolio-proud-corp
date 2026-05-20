<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VideoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:190'],
            'title_fr' => ['nullable', 'string', 'max:190'],
            'description' => ['nullable', 'string'],
            'description_fr' => ['nullable', 'string'],
            'youtube_url' => ['required', 'url', 'max:500'],
            'category' => ['nullable', 'string', 'max:120'],
            'category_fr' => ['nullable', 'string', 'max:120'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}