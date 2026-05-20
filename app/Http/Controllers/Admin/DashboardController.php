<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\Filmography;
use App\Models\GalleryImage;
use App\Models\NewsPost;
use App\Models\Song;
use App\Models\Video;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'counts' => [
                'songs' => Song::count(),
                'videos' => Video::count(),
                'gallery' => GalleryImage::count(),
                'news' => NewsPost::count(),
                'filmography' => Filmography::count(),
                'events' => Event::count(),
                'unread' => ContactMessage::unread()->count(),
            ],
            'latestMessages' => ContactMessage::latest()->take(5)->get(),
            'upcomingEvents' => Event::upcoming()->orderBy('date')->take(5)->get(),
        ]);
    }
}