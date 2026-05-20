<?php

/**
 * PHP built-in server router for Laravel development.
 * Serves static files from public/ directly; routes everything else through Laravel.
 */

$publicPath = __DIR__ . '/public';
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');

$staticFile = $publicPath . $uri;

if ($uri !== '/' && file_exists($staticFile) && !is_dir($staticFile)) {
    $mimeTypes = [
        'css'   => 'text/css',
        'js'    => 'application/javascript',
        'mjs'   => 'application/javascript',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'gif'   => 'image/gif',
        'svg'   => 'image/svg+xml',
        'ico'   => 'image/x-icon',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
        'otf'   => 'font/otf',
        'html'  => 'text/html',
        'txt'   => 'text/plain',
        'json'  => 'application/json',
        'xml'   => 'application/xml',
        'pdf'   => 'application/pdf',
        'zip'   => 'application/zip',
        'webp'  => 'image/webp',
        'mp4'   => 'video/mp4',
        'mp3'   => 'audio/mpeg',
    ];

    $ext = strtolower(pathinfo($staticFile, PATHINFO_EXTENSION));

    if (isset($mimeTypes[$ext])) {
        header('Content-Type: ' . $mimeTypes[$ext]);
    }

    header('Content-Length: ' . filesize($staticFile));
    readfile($staticFile);
    return;
}

require_once $publicPath . '/index.php';
