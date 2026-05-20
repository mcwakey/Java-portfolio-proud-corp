<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewsPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $newsPost = $this->route('newsPost');

        return [
            'title' => ['required', 'string', 'max:190'],
            'title_fr' => ['nullable', 'string', 'max:190'],
            'slug' => [
                'nullable',
                'string',
                'max:190',
                'alpha_dash',
                Rule::unique('news_posts', 'slug')->ignore($newsPost?->id),
            ],
            'featured_image' => ['nullable', 'image', 'max:4096'],
            'content' => ['required', 'string'],
            'content_fr' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['published', 'draft'])],
            'published_at' => ['nullable', 'date'],
        ];
    }
}