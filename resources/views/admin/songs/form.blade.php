@extends('layouts.admin')

@php $isEdit = $song->exists; @endphp
@section('title', $isEdit ? 'Edit Music' : 'Add Music')
@section('header', $isEdit ? 'Edit Music' : 'Add Music')

@section('content')
    <form method="POST" action="{{ $isEdit ? route('admin.songs.update', $song) : route('admin.songs.store') }}" enctype="multipart/form-data" class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-neutral-200">
        @csrf
        @if ($isEdit) @method('PUT') @endif
        <div class="grid gap-5 lg:grid-cols-2">
            <label class="grid gap-2 text-sm font-bold">Title
                <input name="title" value="{{ old('title', $song->title) }}" class="rounded-lg border border-neutral-300 px-4 py-3" required>
                @error('title') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-bold">Title (French)
                <input name="title_fr" value="{{ old('title_fr', $song->title_fr) }}" class="rounded-lg border border-neutral-300 px-4 py-3">
                @error('title_fr') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-bold">Year
                <input type="number" name="year" value="{{ old('year', $song->year) }}" class="rounded-lg border border-neutral-300 px-4 py-3">
                @error('year') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-bold">Type
                <select name="type" class="rounded-lg border border-neutral-300 px-4 py-3">
                    @foreach (['song', 'album', 'project'] as $type)
                        <option value="{{ $type }}" @selected(old('type', $song->type) === $type)>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="grid gap-2 text-sm font-bold">Status
                <select name="status" class="rounded-lg border border-neutral-300 px-4 py-3">
                    @foreach (['active', 'inactive'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $song->status) === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">Description
                <textarea name="description" rows="5" class="rounded-lg border border-neutral-300 px-4 py-3">{{ old('description', $song->description) }}</textarea>
            </label>
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">Description (French)
                <textarea name="description_fr" rows="5" class="rounded-lg border border-neutral-300 px-4 py-3">{{ old('description_fr', $song->description_fr) }}</textarea>
                @error('description_fr') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            @foreach ([['youtube_link', 'YouTube link'], ['spotify_link', 'Spotify link'], ['apple_music_link', 'Apple Music link'], ['shazam_link', 'Shazam link']] as [$field, $label])
                <label class="grid gap-2 text-sm font-bold">{{ $label }}
                    <input name="{{ $field }}" value="{{ old($field, $song->{$field}) }}" class="rounded-lg border border-neutral-300 px-4 py-3">
                    @error($field) <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
            @endforeach
            <label class="grid gap-2 text-sm font-bold">Cover image
                <input type="file" name="cover_image" class="rounded-lg border border-neutral-300 px-4 py-3">
                @error('cover_image') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="flex items-center gap-3 pt-8 text-sm font-bold">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $song->is_featured)) class="rounded border-neutral-300">
                Featured song
            </label>
        </div>
        <button class="mt-6 rounded-full bg-neutral-950 px-6 py-3 text-sm font-black uppercase text-white">Save Music</button>
    </form>
@endsection