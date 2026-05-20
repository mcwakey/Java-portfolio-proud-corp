<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ArtistProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:190'],
            'name_fr' => ['nullable', 'string', 'max:190'],
            'artistic_identity' => ['nullable', 'string', 'max:190'],
            'artistic_identity_fr' => ['nullable', 'string', 'max:190'],
            'intro' => ['nullable', 'string', 'max:500'],
            'intro_fr' => ['nullable', 'string', 'max:500'],
            'biography' => ['nullable', 'string'],
            'biography_fr' => ['nullable', 'string'],
            'origin' => ['nullable', 'string'],
            'origin_fr' => ['nullable', 'string'],
            'career_journey' => ['nullable', 'string'],
            'career_journey_fr' => ['nullable', 'string'],
            'artistic_style' => ['nullable', 'string', 'max:255'],
            'artistic_style_fr' => ['nullable', 'string', 'max:255'],
            'visual_identity' => ['nullable', 'string', 'max:255'],
            'visual_identity_fr' => ['nullable', 'string', 'max:255'],
            'hero_image' => ['nullable', 'image', 'max:4096'],
            'portrait_image' => ['nullable', 'image', 'max:4096'],
            'booking_email' => ['nullable', 'email', 'max:190'],
            'contact_email' => ['nullable', 'email', 'max:190'],
            'whatsapp_link' => ['nullable', 'url', 'max:500'],
            'facebook_url' => ['nullable', 'url', 'max:500'],
            'instagram_url' => ['nullable', 'url', 'max:500'],
            'youtube_url' => ['nullable', 'url', 'max:500'],
            'spotify_url' => ['nullable', 'url', 'max:500'],
            'apple_music_url' => ['nullable', 'url', 'max:500'],
            'shazam_url' => ['nullable', 'url', 'max:500'],
        ];
    }
}