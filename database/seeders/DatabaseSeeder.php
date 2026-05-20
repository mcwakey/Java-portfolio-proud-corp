<?php

namespace Database\Seeders;

use App\Models\ArtistProfile;
use App\Models\Event;
use App\Models\Filmography;
use App\Models\NewsPost;
use App\Models\Song;
use App\Models\User;
use App\Models\Video;
use App\Models\WebsiteSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@javacristalgaga.com',
        ], [
            'name' => 'Java Cristal Gaga Admin',
            'password' => 'password',
        ]);

        ArtistProfile::query()->updateOrCreate(['id' => 1], [
            'name' => 'Java Cristal Gaga',
            'artistic_identity' => 'LAGAGAMIZIK',
            'intro' => 'Cameroonian singer, actress, and performer known for LAGAGAMIZIK.',
            'biography' => 'Java Cristal Gaga is a Cameroonian singer, actress, and performer whose creative world blends music, screen presence, fashion, and stage energy. Her work carries the identity of LAGAGAMIZIK: an expressive, colorful signature built for movement, confidence, and connection.',
            'origin' => 'Originally from Cameroon, Java Cristal Gaga brings Central African rhythm, street energy, and performance culture into a modern artistic language.',
            'career_journey' => 'Her journey moves between music releases, live performance, and film productions, building a public identity that connects Gaga Africa with LAGAGAMIZIK.',
            'artistic_style' => 'Afrobeat, rumba, soukous, urban music',
            'visual_identity' => 'Gaga Africa and LAGAGAMIZIK',
            'booking_email' => 'booking@javacristalgaga.com',
            'contact_email' => 'hello@javacristalgaga.com',
            'whatsapp_link' => 'https://wa.me/237600000000',
            'facebook_url' => 'https://facebook.com/',
            'instagram_url' => 'https://instagram.com/',
            'youtube_url' => 'https://youtube.com/',
            'spotify_url' => 'https://open.spotify.com/',
            'apple_music_url' => 'https://music.apple.com/',
            'shazam_url' => 'https://www.shazam.com/',
        ]);

        foreach ($this->songs() as $song) {
            Song::updateOrCreate(['title' => $song['title'], 'year' => $song['year']], array_merge([
                'type' => 'song',
                'description' => 'Part of the Java Cristal Gaga LAGAGAMIZIK catalog.',
                'status' => 'active',
                'is_featured' => false,
            ], $song));
        }

        Song::where('title', '<>', 'Laissez Les Parler')->update(['is_featured' => false]);

        foreach ($this->films() as $film) {
            Filmography::updateOrCreate(['title' => $film['title']], $film);
        }

        Video::updateOrCreate(['title' => 'LAGAGAMIZIK Featured Video'], [
            'description' => 'Featured Java Cristal Gaga performance video.',
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'category' => 'Music',
            'status' => 'active',
        ]);

        NewsPost::updateOrCreate(['slug' => 'welcome-to-lagagamizik'], [
            'title' => 'Welcome to LAGAGAMIZIK',
            'content' => 'Follow Java Cristal Gaga for new music, videos, film projects, events, and creative updates from the LAGAGAMIZIK universe.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        Event::updateOrCreate(['title' => 'LAGAGAMIZIK Live Showcase'], [
            'date' => now()->addMonth()->toDateString(),
            'location' => 'Douala, Cameroon',
            'description' => 'A live showcase celebrating Java Cristal Gaga music, dance, fashion, and performance.',
            'ticket_link' => 'https://example.com/tickets',
            'status' => 'upcoming',
        ]);

        foreach ($this->settings() as $key => $setting) {
            WebsiteSetting::updateOrCreate(['key' => $key], $setting);
        }
    }

    private function songs(): array
    {
        return [
            ['year' => 2017, 'title' => 'Oh Mama feat Docteur Micky'],
            ['year' => 2018, 'title' => 'C’est pas gratuit'],
            ['year' => 2018, 'title' => 'Le Chéquier'],
            ['year' => 2019, 'title' => 'C’est ça la meuf'],
            ['year' => 2021, 'title' => 'Suffer'],
            ['year' => 2023, 'title' => 'Toi et Moi'],
            ['year' => 2023, 'title' => 'One Love / Peace and Love'],
            ['year' => 2024, 'title' => 'Incha’Allah'],
            ['year' => 2025, 'title' => 'Sans Toi'],
            ['year' => 2025, 'title' => 'Joyeux Anniversaire'],
            ['year' => 2026, 'title' => 'Laissez Les Parler', 'is_featured' => true],
        ];
    }

    private function films(): array
    {
        return [
            ['title' => 'Vilaine fille mauvais garçon'],
            ['title' => 'Le Parrain'],
            ['title' => 'The Last Don'],
            ['title' => "L'Étranger"],
            ['title' => 'La fille la mère le menteur'],
        ];
    }

    private function settings(): array
    {
        return [
            'site_title' => ['label' => 'Site title', 'group' => 'general', 'type' => 'text', 'value' => 'Java Cristal Gaga'],
            'booking_email' => ['label' => 'Booking email', 'group' => 'contact', 'type' => 'email', 'value' => 'booking@javacristalgaga.com'],
            'whatsapp_link' => ['label' => 'WhatsApp link', 'group' => 'contact', 'type' => 'url', 'value' => 'https://wa.me/237600000000'],
            'facebook_url' => ['label' => 'Facebook URL', 'group' => 'social', 'type' => 'url', 'value' => 'https://facebook.com/'],
            'instagram_url' => ['label' => 'Instagram URL', 'group' => 'social', 'type' => 'url', 'value' => 'https://instagram.com/'],
            'youtube_url' => ['label' => 'YouTube URL', 'group' => 'social', 'type' => 'url', 'value' => 'https://youtube.com/'],
            'spotify_url' => ['label' => 'Spotify URL', 'group' => 'music', 'type' => 'url', 'value' => 'https://open.spotify.com/'],
            'apple_music_url' => ['label' => 'Apple Music URL', 'group' => 'music', 'type' => 'url', 'value' => 'https://music.apple.com/'],
            'shazam_url' => ['label' => 'Shazam URL', 'group' => 'music', 'type' => 'url', 'value' => 'https://www.shazam.com/'],
        ];
    }

}
