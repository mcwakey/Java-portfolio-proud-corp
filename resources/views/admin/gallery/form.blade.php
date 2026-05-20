@extends('layouts.admin')

@php $isEdit = $image->exists; @endphp
@section('title', $isEdit ? 'Edit Image' : 'Add Image')
@section('header', $isEdit ? 'Edit Image' : 'Add Image')

@section('content')
    <form method="POST" action="{{ $isEdit ? route('admin.gallery.update', $image) : route('admin.gallery.store') }}" enctype="multipart/form-data" class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-neutral-200">
        @csrf
        @if ($isEdit) @method('PUT') @endif
        <div class="grid gap-5 lg:grid-cols-2">
            <label class="grid gap-2 text-sm font-bold">Image
                <input type="file" name="image" class="rounded-lg border border-neutral-300 px-4 py-3" @required(! $isEdit)>
                @error('image') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-bold">Category
                <input name="category" value="{{ old('category', $image->category) }}" class="rounded-lg border border-neutral-300 px-4 py-3">
            </label>
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">Caption
                <input name="caption" value="{{ old('caption', $image->caption) }}" class="rounded-lg border border-neutral-300 px-4 py-3">
            </label>
            <label class="grid gap-2 text-sm font-bold">Status
                <select name="status" class="rounded-lg border border-neutral-300 px-4 py-3"><option value="active" @selected(old('status', $image->status) === 'active')>Active</option><option value="inactive" @selected(old('status', $image->status) === 'inactive')>Inactive</option></select>
            </label>
        </div>
        <button class="mt-6 rounded-full bg-neutral-950 px-6 py-3 text-sm font-black uppercase text-white">Save Image</button>
    </form>
@endsection