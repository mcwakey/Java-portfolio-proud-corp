<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArtistProfile extends Model
{
    protected $fillable = [
        'name',
        'artistic_identity',
        'intro',
        'biography',
        'origin',
        'career_journey',
        'artistic_style',
        'visual_identity',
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