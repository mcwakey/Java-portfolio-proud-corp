<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilmographyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:190'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'role' => ['nullable', 'string', 'max:190'],
            'description' => ['nullable', 'string'],
            'poster_image' => ['nullable', 'image', 'max:4096'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}