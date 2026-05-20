<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ArtistProfile;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\Filmography;
use App\Models\GalleryImage;
use App\Models\NewsPost;
use App\Models\Song;
use App\Models\Video;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $featuredSong = Song::active()
            ->where('is_featured', true)
            ->orderByDesc('year')
            ->first() ?? Song::active()->orderByDesc('year')->first();

        return view('public.home', $this->withShared([
            'featuredSong' => $featuredSong,
            'featuredVideo' => Video::active()->latest()->first(),
            'latestNews' => NewsPost::published()->latest('published_at')->take(3)->get(),
            'upcomingEvents' => Event::upcoming()->orderBy('date')->take(3)->get(),
        ]));
    }

    public function about()
    {
        return view('public.about', $this->withShared());
    }

    public function music(Request $request)
    {
        $search = $request->string('search')->toString();

        $songs = Song::active()
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('title', 'like', '%'.$search.'%')
                    ->orWhere('title_fr', 'like', '%'.$search.'%');
            }))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')->toString()))
            ->orderByDesc('is_featured')
            ->orderByDesc('year')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('public.music', $this->withShared([
            'songs' => $songs,
        ]));
    }

    public function videos(Request $request)
    {
        $videos = Video::active()
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')->toString()))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('public.videos', $this->withShared([
            'videos' => $videos,
            'categories' => Video::active()->whereNotNull('category')->orderBy('category')->get(['category', 'category_fr'])->unique('category')->values(),
        ]));
    }

    public function gallery(Request $request)
    {
        $images = GalleryImage::active()
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')->toString()))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('public.gallery', $this->withShared([
            'images' => $images,
            'categories' => GalleryImage::active()->whereNotNull('category')->orderBy('category')->get(['category', 'category_fr'])->unique('category')->values(),
        ]));
    }

    public function news(Request $request)
    {
        $search = $request->string('search')->toString();

        $posts = NewsPost::published()
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('title', 'like', '%'.$search.'%')
                    ->orWhere('title_fr', 'like', '%'.$search.'%');
            }))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.news.index', $this->withShared([
            'posts' => $posts,
        ]));
    }

    public function newsShow(NewsPost $post)
    {
        abort_unless($post->status === 'published' && $post->published_at?->isPast(), 404);

        return view('public.news.show', $this->withShared([
            'post' => $post,
            'morePosts' => NewsPost::published()->whereKeyNot($post->id)->latest('published_at')->take(3)->get(),
        ]));
    }

    public function filmography()
    {
        return view('public.filmography', $this->withShared([
            'films' => Filmography::active()->orderByDesc('year')->orderBy('title')->paginate(10),
        ]));
    }

    public function events()
    {
        return view('public.events', $this->withShared([
            'upcomingEvents' => Event::upcoming()->orderBy('date')->paginate(6, ['*'], 'upcoming_page'),
            'pastEvents' => Event::past()->orderByDesc('date')->paginate(6, ['*'], 'past_page'),
        ]));
    }

    public function contact()
    {
        return view('public.contact', $this->withShared());
    }

    public function storeContact(StoreContactMessageRequest $request)
    {
        ContactMessage::create($request->validated());

        return redirect()->route('contact')->with('success', __('Thank you. Your message has been sent.'));
    }

    private function withShared(array $data = []): array
    {
        return array_merge([
            'profile' => ArtistProfile::current(),
            'settings' => WebsiteSetting::map(),
        ], $data);
    }
}