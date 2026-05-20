<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SongRequest;
use App\Models\Song;
use App\Support\HandlesUploads;
use Illuminate\Http\Request;

class SongController extends Controller
{
    use HandlesUploads;

    public function index(Request $request)
    {
        $songs = Song::query()
            ->when($request->filled('search'), fn ($query) => $query->where('title', 'like', '%'.$request->string('search')->toString().'%'))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')->toString()))
            ->orderByDesc('is_featured')
            ->orderByDesc('year')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.songs.index', compact('songs'));
    }

    public function create()
    {
        return view('admin.songs.form', ['song' => new Song(['type' => 'song', 'status' => 'active'])]);
    }

    public function store(SongRequest $request)
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured');
        $data['cover_image'] = $this->storeUpload($request, 'cover_image', 'songs');

        if ($data['is_featured']) {
            Song::query()->update(['is_featured' => false]);
        }

        Song::create($data);

        return redirect()->route('admin.songs.index')->with('success', 'Music entry created.');
    }

    public function edit(Song $song)
    {
        return view('admin.songs.form', compact('song'));
    }

    public function update(SongRequest $request, Song $song)
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured');
        $data['cover_image'] = $this->storeUpload($request, 'cover_image', 'songs', $song->cover_image);

        if ($data['is_featured']) {
            Song::query()->whereKeyNot($song->id)->update(['is_featured' => false]);
        }

        $song->update($data);

        return redirect()->route('admin.songs.index')->with('success', 'Music entry updated.');
    }

    public function destroy(Song $song)
    {
        $song->delete();

        return redirect()->route('admin.songs.index')->with('success', 'Music entry moved to trash.');
    }
}