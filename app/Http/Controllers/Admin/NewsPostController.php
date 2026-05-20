<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsPostRequest;
use App\Models\NewsPost;
use App\Support\HandlesUploads;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsPostController extends Controller
{
    use HandlesUploads;

    public function index(Request $request)
    {
        $posts = NewsPost::query()
            ->when($request->filled('search'), fn ($query) => $query->where('title', 'like', '%'.$request->string('search')->toString().'%'))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest('published_at')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.news.form', ['newsPost' => new NewsPost(['status' => 'draft'])]);
    }

    public function store(NewsPostRequest $request)
    {
        $data = $this->preparedData($request);
        $data['featured_image'] = $this->storeUpload($request, 'featured_image', 'news');

        NewsPost::create($data);

        return redirect()->route('admin.news.index')->with('success', 'News post created.');
    }

    public function edit(NewsPost $newsPost)
    {
        return view('admin.news.form', compact('newsPost'));
    }

    public function update(NewsPostRequest $request, NewsPost $newsPost)
    {
        $data = $this->preparedData($request, $newsPost);
        $data['featured_image'] = $this->storeUpload($request, 'featured_image', 'news', $newsPost->featured_image);
        $newsPost->update($data);

        return redirect()->route('admin.news.index')->with('success', 'News post updated.');
    }

    public function destroy(NewsPost $newsPost)
    {
        $newsPost->delete();

        return redirect()->route('admin.news.index')->with('success', 'News post moved to trash.');
    }

    private function preparedData(NewsPostRequest $request, ?NewsPost $newsPost = null): array
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title'], $newsPost);

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return $data;
    }

    private function uniqueSlug(string $value, ?NewsPost $newsPost = null): string
    {
        $base = Str::slug($value) ?: 'news-post';
        $slug = $base;
        $counter = 2;

        while (NewsPost::withTrashed()
            ->where('slug', $slug)
            ->when($newsPost, fn ($query) => $query->whereKeyNot($newsPost->id))
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}