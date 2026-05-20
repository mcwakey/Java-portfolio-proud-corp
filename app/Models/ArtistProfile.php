<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Model;

class ArtistProfile extends Model
{
    use HasLocalizedAttributes;

    protected $fillable = [
        'name',
        'name_fr',
        'artistic_identity',
        'artistic_identity_fr',
        'intro',
        'intro_fr',
        'biography',
        'biography_fr',
        'origin',
        'origin_fr',
        'career_journey',
        'career_journey_fr',
        'artistic_style',
        'artistic_style_fr',
        'visual_identity',
        'visual_identity_fr',
        'hero_image',
        'portrait_image',
        'booking_email',
        'contact_email',
        'whatsapp_link',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'spotify_url',
        'apple_music_url',
        'shazam_url',
    ];

    public static function current(): self
    {
        $profile = static::query()->first();

        if ($profile) {
            return $profile;
        }

        return static::query()->create([
            'name' => 'Java Cristal Gaga',
            'artistic_identity' => 'LAGAGAMIZIK',
            'intro' => 'Cameroonian singer, actress, and performer known for LAGAGAMIZIK.',
            'artistic_style' => 'Afrobeat, rumba, soukous, urban music',
            'visual_identity' => 'Gaga Africa and LAGAGAMIZIK',
        ]);
    }
}