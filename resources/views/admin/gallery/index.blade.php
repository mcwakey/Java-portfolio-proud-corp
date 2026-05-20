@extends('layouts.admin')

@section('title', 'Gallery')
@section('header', 'Gallery')

@section('content')
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <form method="GET" class="flex flex-wrap gap-3">
            <input name="search" value="{{ request('search') }}" placeholder="Search caption" class="rounded-lg border border-neutral-300 px-4 py-3 text-sm">
            <input name="category" value="{{ request('category') }}" placeholder="Category" class="rounded-lg border border-neutral-300 px-4 py-3 text-sm">
            <select name="status" class="rounded-lg border border-neutral-300 px-4 py-3 text-sm"><option value="">All status</option><option value="active" @selected(request('status') === 'active')>Active</option><option value="inactive" @selected(request('status') === 'inactive')>Inactive</option></select>
            <button class="rounded-lg bg-neutral-950 px-5 py-3 text-sm font-black uppercase text-white">Filter</button>
        </form>
        <a href="{{ route('admin.gallery.create') }}" class="rounded-lg bg-fuchsia-600 px-5 py-3 text-sm font-black uppercase text-white">Add Image</a>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($images as $image)
            <article class="overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-neutral-200">
                <img src="{{ str_starts_with($image->image, 'http') ? $image->image : asset('storage/'.$image->image) }}" alt="{{ $image->caption }}" class="h-56 w-full object-cover">
                <div class="p-5">
                    <p class="text-xs font-black uppercase text-neutral-500">{{ $image->category }} · {{ ucfirst($image->status) }}</p>
                    <h2 class="mt-2 font-black">{{ $image->caption ?: 'Untitled image' }}</h2>
                    <div class="mt-4 flex gap-4">
                        <a href="{{ route('admin.gallery.edit', $image) }}" class="font-black text-fuchsia-700">Edit</a>
                        <form method="POST" action="{{ route('admin.gallery.destroy', $image) }}" onsubmit="return confirm('Delete this image?')">
                            @csrf @method('DELETE')
                            <button class="font-black text-red-600">Delete</button>
                        </form>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-6">{{ $images->links() }}</div>
@endsection