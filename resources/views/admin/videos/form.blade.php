@extends('layouts.admin')

@php $isEdit = $video->exists; @endphp
@section('title', $isEdit ? 'Edit Video' : 'Add Video')
@section('header', $isEdit ? 'Edit Video' : 'Add Video')

@section('content')
    <form method="POST" action="{{ $isEdit ? route('admin.videos.update', $video) : route('admin.videos.store') }}" class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-neutral-200">
        @csrf
        @if ($isEdit) @method('PUT') @endif
        <div class="grid gap-5 lg:grid-cols-2">
            <label class="grid gap-2 text-sm font-bold">Title
                <input name="title" value="{{ old('title', $video->title) }}" class="rounded-lg border border-neutral-300 px-4 py-3" required>
                @error('title') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-bold">Category
                <input name="category" value="{{ old('category', $video->category) }}" class="rounded-lg border border-neutral-300 px-4 py-3">
                @error('category') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">YouTube URL
                <input name="youtube_url" value="{{ old('youtube_url', $video->youtube_url) }}" class="rounded-lg border border-neutral-300 px-4 py-3" required>
                @error('youtube_url') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-bold">Status
                <select name="status" class="rounded-lg border border-neutral-300 px-4 py-3">
                    @foreach (['active', 'inactive'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $video->status) === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">Description
                <textarea name="description" rows="6" class="rounded-lg border border-neutral-300 px-4 py-3">{{ old('description', $video->description) }}</textarea>
            </label>
        </div>
        <button class="mt-6 rounded-full bg-neutral-950 px-6 py-3 text-sm font-black uppercase text-white">Save Video</button>
    </form>
@endsection