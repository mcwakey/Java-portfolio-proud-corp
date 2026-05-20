<?php

namespace App\Support;

class YouTube
{
    public static function embedUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $host = parse_url($url, PHP_URL_HOST) ?: '';
        $path = trim(parse_url($url, PHP_URL_PATH) ?: '', '/');
        $query = [];
        parse_str(parse_url($url, PHP_URL_QUERY) ?: '', $query);

        $videoId = $query['v'] ?? null;

        if (! $videoId && str_contains($host, 'youtu.be')) {
            $videoId = $path;
        }

        if (! $videoId && str_contains($path, 'embed/')) {
            $videoId = str($path)->after('embed/')->before('/')->toString();
        }

        if (! $videoId) {
            return $url;
        }

        return 'https://www.youtube.com/embed/'.e($videoId);
    }
}