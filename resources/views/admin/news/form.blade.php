@extends('layouts.admin')

@php $isEdit = $newsPost->exists; @endphp
@section('title', $isEdit ? 'Edit News' : 'Add News')
@section('header', $isEdit ? 'Edit News' : 'Add News')

@section('content')
    <form method="POST" action="{{ $isEdit ? route('admin.news.update', $newsPost) : route('admin.news.store') }}" enctype="multipart/form-data" class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-neutral-200">
        @csrf
        @if ($isEdit) @method('PUT') @endif
        <div class="grid gap-5 lg:grid-cols-2">
            <label class="grid gap-2 text-sm font-bold">Title
                <input name="title" value="{{ old('title', $newsPost->title) }}" class="rounded-lg border border-neutral-300 px-4 py-3" required>
                @error('title') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-bold">Title (French)
                <input name="title_fr" value="{{ old('title_fr', $newsPost->title_fr) }}" class="rounded-lg border border-neutral-300 px-4 py-3">
                @error('title_fr') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-bold">Slug
                <input name="slug" value="{{ old('slug', $newsPost->slug) }}" class="rounded-lg border border-neutral-300 px-4 py-3">
                @error('slug') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-bold">Status
                <select name="status" class="rounded-lg border border-neutral-300 px-4 py-3"><option value="draft" @selected(old('status', $newsPost->status) === 'draft')>Draft</option><option value="published" @selected(old('status', $newsPost->status) === 'published')>Published</option></select>
            </label>
            <label class="grid gap-2 text-sm font-bold">Published date
                <input type="datetime-local" name="published_at" value="{{ old('published_at', $newsPost->published_at?->format('Y-m-d\TH:i')) }}" class="rounded-lg border border-neutral-300 px-4 py-3">
            </label>
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">Featured image
                <input type="file" name="featured_image" class="rounded-lg border border-neutral-300 px-4 py-3">
                @error('featured_image') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">Content
                <textarea name="content" rows="14" class="rounded-lg border border-neutral-300 px-4 py-3" required>{{ old('content', $newsPost->content) }}</textarea>
                @error('content') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">Content (French)
                <textarea name="content_fr" rows="14" class="rounded-lg border border-neutral-300 px-4 py-3">{{ old('content_fr', $newsPost->content_fr) }}</textarea>
                @error('content_fr') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
        </div>
        <button class="mt-6 rounded-full bg-neutral-950 px-6 py-3 text-sm font-black uppercase text-white">Save Post</button>
    </form>
@endsection