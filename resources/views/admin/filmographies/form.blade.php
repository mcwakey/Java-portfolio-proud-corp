@extends('layouts.admin')

@php $isEdit = $filmography->exists; @endphp
@section('title', $isEdit ? 'Edit Film' : 'Add Film')
@section('header', $isEdit ? 'Edit Film' : 'Add Film')

@section('content')
    <form method="POST" action="{{ $isEdit ? route('admin.filmographies.update', $filmography) : route('admin.filmographies.store') }}" enctype="multipart/form-data" class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-neutral-200">
        @csrf
        @if ($isEdit) @method('PUT') @endif
        <div class="grid gap-5 lg:grid-cols-2">
            <label class="grid gap-2 text-sm font-bold">Title<input name="title" value="{{ old('title', $filmography->title) }}" class="rounded-lg border border-neutral-300 px-4 py-3" required></label>
            <label class="grid gap-2 text-sm font-bold">Title (French)<input name="title_fr" value="{{ old('title_fr', $filmography->title_fr) }}" class="rounded-lg border border-neutral-300 px-4 py-3"></label>
            <label class="grid gap-2 text-sm font-bold">Year<input type="number" name="year" value="{{ old('year', $filmography->year) }}" class="rounded-lg border border-neutral-300 px-4 py-3"></label>
            <label class="grid gap-2 text-sm font-bold">Role<input name="role" value="{{ old('role', $filmography->role) }}" class="rounded-lg border border-neutral-300 px-4 py-3"></label>
            <label class="grid gap-2 text-sm font-bold">Role (French)<input name="role_fr" value="{{ old('role_fr', $filmography->role_fr) }}" class="rounded-lg border border-neutral-300 px-4 py-3"></label>
            <label class="grid gap-2 text-sm font-bold">Status<select name="status" class="rounded-lg border border-neutral-300 px-4 py-3"><option value="active" @selected(old('status', $filmography->status) === 'active')>Active</option><option value="inactive" @selected(old('status', $filmography->status) === 'inactive')>Inactive</option></select></label>
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">Poster image<input type="file" name="poster_image" class="rounded-lg border border-neutral-300 px-4 py-3"></label>
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">Description<textarea name="description" rows="6" class="rounded-lg border border-neutral-300 px-4 py-3">{{ old('description', $filmography->description) }}</textarea></label>
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">Description (French)<textarea name="description_fr" rows="6" class="rounded-lg border border-neutral-300 px-4 py-3">{{ old('description_fr', $filmography->description_fr) }}</textarea></label>
        </div>
        <button class="mt-6 rounded-full bg-neutral-950 px-6 py-3 text-sm font-black uppercase text-white">Save Film</button>
    </form>
@endsection