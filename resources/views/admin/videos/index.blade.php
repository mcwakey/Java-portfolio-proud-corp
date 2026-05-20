@extends('layouts.admin')

@section('title', 'Videos')
@section('header', 'Videos')

@section('content')
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <form method="GET" class="flex flex-wrap gap-3">
            <input name="search" value="{{ request('search') }}" placeholder="Search title" class="rounded-lg border border-neutral-300 px-4 py-3 text-sm">
            <input name="category" value="{{ request('category') }}" placeholder="Category" class="rounded-lg border border-neutral-300 px-4 py-3 text-sm">
            <select name="status" class="rounded-lg border border-neutral-300 px-4 py-3 text-sm">
                <option value="">All status</option>
                @foreach (['active', 'inactive'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-neutral-950 px-5 py-3 text-sm font-black uppercase text-white">Filter</button>
        </form>
        <a href="{{ route('admin.videos.create') }}" class="rounded-lg bg-fuchsia-600 px-5 py-3 text-sm font-black uppercase text-white">Add Video</a>
    </div>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm ring-1 ring-neutral-200">
        <table class="min-w-full divide-y divide-neutral-200 text-sm">
            <thead class="bg-neutral-50 text-left text-xs font-black uppercase text-neutral-500"><tr><th class="px-4 py-3">Title</th><th class="px-4 py-3">Category</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr></thead>
            <tbody class="divide-y divide-neutral-100">
                @foreach ($videos as $video)
                    <tr>
                        <td class="px-4 py-4 font-bold">{{ $video->title }}</td>
                        <td class="px-4 py-4">{{ $video->category }}</td>
                        <td class="px-4 py-4">{{ ucfirst($video->status) }}</td>
                        <td class="px-4 py-4 text-right">
                            <a href="{{ route('admin.videos.edit', $video) }}" class="font-black text-fuchsia-700">Edit</a>
                            <form method="POST" action="{{ route('admin.videos.destroy', $video) }}" class="ml-4 inline" onsubmit="return confirm('Delete this video?')">
                                @csrf @method('DELETE')
                                <button class="font-black text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $videos->links() }}</div>
@endsection