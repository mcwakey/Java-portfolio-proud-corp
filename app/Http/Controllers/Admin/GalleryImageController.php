<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryImageRequest;
use App\Models\GalleryImage;
use App\Support\HandlesUploads;
use Illuminate\Http\Request;

class GalleryImageController extends Controller
{
    use HandlesUploads;

    public function index(Request $request)
    {
        $images = GalleryImage::query()
            ->when($request->filled('search'), fn ($query) => $query->where('caption', 'like', '%'.$request->string('search')->toString().'%'))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')->toString()))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.gallery.index', compact('images'));
    }

    public function create()
    {
        return view('admin.gallery.form', ['image' => new GalleryImage(['status' => 'active'])]);
    }

    public function store(GalleryImageRequest $request)
    {
        $data = $request->validated();
        $data['image'] = $this->storeUpload($request, 'image', 'gallery');

        GalleryImage::create($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image added.');
    }

    public function edit(GalleryImage $gallery)
    {
        return view('admin.gallery.form', ['image' => $gallery]);
    }

    public function update(GalleryImageRequest $request, GalleryImage $gallery)
    {
        $data = $request->validated();
        $data['image'] = $this->storeUpload($request, 'image', 'gallery', $gallery->image);
        $gallery->update($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image updated.');
    }

    public function destroy(GalleryImage $gallery)
    {
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image moved to trash.');
    }
}