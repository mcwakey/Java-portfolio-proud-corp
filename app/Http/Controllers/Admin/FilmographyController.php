<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FilmographyRequest;
use App\Models\Filmography;
use App\Support\HandlesUploads;
use Illuminate\Http\Request;

class FilmographyController extends Controller
{
    use HandlesUploads;

    public function index(Request $request)
    {
        $films = Filmography::query()
            ->when($request->filled('search'), fn ($query) => $query->where('title', 'like', '%'.$request->string('search')->toString().'%'))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->orderByDesc('year')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.filmographies.index', compact('films'));
    }

    public function create()
    {
        return view('admin.filmographies.form', ['filmography' => new Filmography(['status' => 'active'])]);
    }

    public function store(FilmographyRequest $request)
    {
        $data = $request->validated();
        $data['poster_image'] = $this->storeUpload($request, 'poster_image', 'filmography');
        Filmography::create($data);

        return redirect()->route('admin.filmographies.index')->with('success', 'Filmography entry created.');
    }

    public function edit(Filmography $filmography)
    {
        return view('admin.filmographies.form', compact('filmography'));
    }

    public function update(FilmographyRequest $request, Filmography $filmography)
    {
        $data = $request->validated();
        $data['poster_image'] = $this->storeUpload($request, 'poster_image', 'filmography', $filmography->poster_image);
        $filmography->update($data);

        return redirect()->route('admin.filmographies.index')->with('success', 'Filmography entry updated.');
    }

    public function destroy(Filmography $filmography)
    {
        $filmography->delete();

        return redirect()->route('admin.filmographies.index')->with('success', 'Filmography entry moved to trash.');
    }
}