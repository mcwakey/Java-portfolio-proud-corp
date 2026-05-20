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
            'name_fr' => 'Java Cristal Gaga',
            'artistic_identity' => 'LAGAGAMIZIK',
            'artistic_identity_fr' => 'LAGAGAMIZIK',
            'intro' => 'Cameroonian singer, actress, and performer known for LAGAGAMIZIK.',
            'intro_fr' => 'Chanteuse, actrice et performeuse camerounaise connue pour LAGAGAMIZIK.',
            'biography' => 'Java Cristal Gaga is a Cameroonian singer, actress, and performer whose creative world blends music, screen presence, fashion, and stage energy. Her work carries the identity of LAGAGAMIZIK: an expressive, colorful signature built for movement, confidence, and connection.',
            'biography_fr' => "Java Cristal Gaga est une chanteuse, actrice et performeuse camerounaise dont l'univers créatif mêle musique, présence à l'écran, mode et énergie scénique. Son travail porte l'identité de LAGAGAMIZIK : une signature expressive et colorée pensée pour le mouvement, la confiance et la connexion.",
            'origin' => 'Originally from Cameroon, Java Cristal Gaga brings Central African rhythm, street energy, and performance culture into a modern artistic language.',
            'origin_fr' => "Originaire du Cameroun, Java Cristal Gaga apporte le rythme d'Afrique centrale, l'énergie de la rue et la culture de la performance dans un langage artistique moderne.",
            'career_journey' => 'Her journey moves between music releases, live performance, and film productions, building a public identity that connects Gaga Africa with LAGAGAMIZIK.',
            'career_journey_fr' => "Son parcours traverse les sorties musicales, les prestations live et les productions cinématographiques, construisant une identité publique qui relie Gaga Africa à LAGAGAMIZIK.",
            'artistic_style' => 'Afrobeat, rumba, soukous, urban music',
            'artistic_style_fr' => 'Afrobeat, rumba, soukous, musique urbaine',
            'visual_identity' => 'Gaga Africa and LAGAGAMIZIK',
            'visual_identity_fr' => 'Gaga Africa et LAGAGAMIZIK',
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
                'description_fr' => 'Fait partie du catalogue LAGAGAMIZIK de Java Cristal Gaga.',
                'status' => 'active',
                'is_featured' => false,
            ], $song));
        }

        Song::where('title', '<>', 'Laissez Les Parler')->update(['is_featured' => false]);

        foreach ($this->films() as $film) {
            Filmography::updateOrCreate(['title' => $film['title']], $film);
        }

        Video::updateOrCreate(['title' => 'LAGAGAMIZIK Featured Video'], [
            'title_fr' => 'Vidéo phare LAGAGAMIZIK',
            'description' => 'Featured Java Cristal Gaga performance video.',
            'description_fr' => 'Vidéo de performance phare de Java Cristal Gaga.',
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'category' => 'Music',
            'category_fr' => 'Musique',
            'status' => 'active',
        ]);

        NewsPost::updateOrCreate(['slug' => 'welcome-to-lagagamizik'], [
            'title' => 'Welcome to LAGAGAMIZIK',
            'title_fr' => 'Bienvenue dans LAGAGAMIZIK',
            'content' => 'Follow Java Cristal Gaga for new music, videos, film projects, events, and creative updates from the LAGAGAMIZIK universe.',
            'content_fr' => "Suivez Java Cristal Gaga pour découvrir de nouvelles musiques, vidéos, projets de film, événements et actualités créatives de l'univers LAGAGAMIZIK.",
            'status' => 'published',
            'published_at' => now(),
        ]);

        Event::updateOrCreate(['title' => 'LAGAGAMIZIK Live Showcase'], [
            'title_fr' => 'Showcase live LAGAGAMIZIK',
            'date' => now()->addMonth()->toDateString(),
            'location' => 'Douala, Cameroon',
            'location_fr' => 'Douala, Cameroun',
            'description' => 'A live showcase celebrating Java Cristal Gaga music, dance, fashion, and performance.',
            'description_fr' => 'Un showcase live célébrant la musique, la danse, la mode et la performance de Java Cristal Gaga.',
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
            ['title' => 'Vilaine fille mauvais garçon', 'title_fr' => 'Vilaine fille mauvais garçon'],
            ['title' => 'Le Parrain', 'title_fr' => 'Le Parrain'],
            ['title' => 'The Last Don', 'title_fr' => 'The Last Don'],
            ['title' => "L'Étranger", 'title_fr' => "L'Étranger"],
            ['title' => 'La fille la mère le menteur', 'title_fr' => 'La fille la mère le menteur'],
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
