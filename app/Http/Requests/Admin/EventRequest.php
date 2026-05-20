<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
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
            'date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:190'],
            'location_fr' => ['nullable', 'string', 'max:190'],
            'description' => ['nullable', 'string'],
            'description_fr' => ['nullable', 'string'],
            'ticket_link' => ['nullable', 'url', 'max:500'],
            'status' => ['required', Rule::in(['upcoming', 'past'])],
        ];
    }
}