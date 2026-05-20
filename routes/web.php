<?php

use App\Http\Controllers\Admin\ArtistProfileController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\FilmographyController;
use App\Http\Controllers\Admin\GalleryImageController;
use App\Http\Controllers\Admin\NewsPostController;
use App\Http\Controllers\Admin\SongController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');

Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'fr'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/music', [PublicController::class, 'music'])->name('music');
Route::get('/videos', [PublicController::class, 'videos'])->name('videos');
Route::get('/gallery', [PublicController::class, 'gallery'])->name('gallery');
Route::get('/news', [PublicController::class, 'news'])->name('news.index');
Route::get('/news/{post}', [PublicController::class, 'newsShow'])->name('news.show');
Route::get('/filmography', [PublicController::class, 'filmography'])->name('filmography');
Route::get('/events', [PublicController::class, 'events'])->name('events');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'storeContact'])->name('contact.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('admin.guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    });

    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/profile', [ArtistProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ArtistProfileController::class, 'update'])->name('profile.update');
        Route::resource('songs', SongController::class)->except(['show']);
        Route::resource('videos', VideoController::class)->except(['show']);
        Route::resource('gallery', GalleryImageController::class)->parameters(['gallery' => 'gallery'])->except(['show']);
        Route::resource('news', NewsPostController::class)->parameters(['news' => 'newsPost'])->except(['show']);
        Route::resource('filmographies', FilmographyController::class)->except(['show']);
        Route::resource('events', EventController::class)->except(['show']);
        Route::resource('contact-messages', ContactMessageController::class)
            ->parameters(['contact-messages' => 'contactMessage'])
            ->only(['index', 'show', 'update', 'destroy']);
        Route::get('/settings', [WebsiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [WebsiteSettingController::class, 'update'])->name('settings.update');
    });
});
