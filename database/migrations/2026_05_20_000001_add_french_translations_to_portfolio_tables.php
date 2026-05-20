<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('artist_profiles', function (Blueprint $table) {
            $table->string('name_fr')->nullable();
            $table->string('artistic_identity_fr')->nullable();
            $table->string('intro_fr', 500)->nullable();
            $table->longText('biography_fr')->nullable();
            $table->text('origin_fr')->nullable();
            $table->longText('career_journey_fr')->nullable();
            $table->string('artistic_style_fr')->nullable();
            $table->string('visual_identity_fr')->nullable();
        });

        Schema::table('songs', function (Blueprint $table) {
            $table->string('title_fr')->nullable();
            $table->text('description_fr')->nullable();
        });

        Schema::table('videos', function (Blueprint $table) {
            $table->string('title_fr')->nullable();
            $table->text('description_fr')->nullable();
            $table->string('category_fr')->nullable();
        });

        Schema::table('gallery_images', function (Blueprint $table) {
            $table->string('caption_fr')->nullable();
            $table->string('category_fr')->nullable();
        });

        Schema::table('news_posts', function (Blueprint $table) {
            $table->string('title_fr')->nullable();
            $table->longText('content_fr')->nullable();
        });

        Schema::table('filmographies', function (Blueprint $table) {
            $table->string('title_fr')->nullable();
            $table->string('role_fr')->nullable();
            $table->text('description_fr')->nullable();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->string('title_fr')->nullable();
            $table->string('location_fr')->nullable();
            $table->text('description_fr')->nullable();
        });

        $this->seedFrenchContent();
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['title_fr', 'location_fr', 'description_fr']);
        });

        Schema::table('filmographies', function (Blueprint $table) {
            $table->dropColumn(['title_fr', 'role_fr', 'description_fr']);
        });

        Schema::table('news_posts', function (Blueprint $table) {
            $table->dropColumn(['title_fr', 'content_fr']);
        });

        Schema::table('gallery_images', function (Blueprint $table) {
            $table->dropColumn(['caption_fr', 'category_fr']);
        });

        Schema::table('videos', function (Blueprint $table) {
            $table->dropColumn(['title_fr', 'description_fr', 'category_fr']);
        });

        Schema::table('songs', function (Blueprint $table) {
            $table->dropColumn(['title_fr', 'description_fr']);
        });

        Schema::table('artist_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'name_fr',
                'artistic_identity_fr',
                'intro_fr',
                'biography_fr',
                'origin_fr',
                'career_journey_fr',
                'artistic_style_fr',
                'visual_identity_fr',
            ]);
        });
    }

    private function seedFrenchContent(): void
    {
        DB::table('artist_profiles')->where('id', 1)->update([
            'name_fr' => 'Java Cristal Gaga',
            'artistic_identity_fr' => 'LAGAGAMIZIK',
            'intro_fr' => 'Chanteuse, actrice et performeuse camerounaise connue pour LAGAGAMIZIK.',
            'biography_fr' => "Java Cristal Gaga est une chanteuse, actrice et performeuse camerounaise dont l'univers créatif mêle musique, présence à l'écran, mode et énergie scénique. Son travail porte l'identité de LAGAGAMIZIK : une signature expressive et colorée pensée pour le mouvement, la confiance et la connexion.",
            'origin_fr' => "Originaire du Cameroun, Java Cristal Gaga apporte le rythme d'Afrique centrale, l'énergie de la rue et la culture de la performance dans un langage artistique moderne.",
            'career_journey_fr' => "Son parcours traverse les sorties musicales, les prestations live et les productions cinématographiques, construisant une identité publique qui relie Gaga Africa à LAGAGAMIZIK.",
            'artistic_style_fr' => 'Afrobeat, rumba, soukous, musique urbaine',
            'visual_identity_fr' => 'Gaga Africa et LAGAGAMIZIK',
        ]);

        DB::table('songs')->update([
            'description_fr' => 'Fait partie du catalogue LAGAGAMIZIK de Java Cristal Gaga.',
        ]);

        DB::table('songs')->where('title', 'Laissez Les Parler')->update([
            'title_fr' => 'Laissez Les Parler',
        ]);

        DB::table('videos')->where('title', 'LAGAGAMIZIK Featured Video')->update([
            'title_fr' => 'Vidéo phare LAGAGAMIZIK',
            'description_fr' => 'Vidéo de performance phare de Java Cristal Gaga.',
            'category_fr' => 'Musique',
        ]);

        DB::table('news_posts')->where('slug', 'welcome-to-lagagamizik')->update([
            'title_fr' => 'Bienvenue dans LAGAGAMIZIK',
            'content_fr' => "Suivez Java Cristal Gaga pour découvrir de nouvelles musiques, vidéos, projets de film, événements et actualités créatives de l'univers LAGAGAMIZIK.",
        ]);

        DB::table('events')->where('title', 'LAGAGAMIZIK Live Showcase')->update([
            'title_fr' => 'Showcase live LAGAGAMIZIK',
            'location_fr' => 'Douala, Cameroun',
            'description_fr' => 'Un showcase live célébrant la musique, la danse, la mode et la performance de Java Cristal Gaga.',
        ]);

        foreach (['Vilaine fille mauvais garçon', 'Le Parrain', 'The Last Don', "L'Étranger", 'La fille la mère le menteur'] as $title) {
            DB::table('filmographies')->where('title', $title)->update(['title_fr' => $title]);
        }
    }
};