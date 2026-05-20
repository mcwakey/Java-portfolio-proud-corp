<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GalleryImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $imageRules = $this->isMethod('post') ? ['required', 'image', 'max:4096'] : ['nullable', 'image', 'max:4096'];

        return [
            'image' => $imageRules,
            'caption' => ['nullable', 'string', 'max:190'],
            'caption_fr' => ['nullable', 'string', 'max:190'],
            'category' => ['nullable', 'string', 'max:120'],
            'category_fr' => ['nullable', 'string', 'max:120'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}