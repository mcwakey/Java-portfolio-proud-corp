@extends('layouts.admin')

@section('title', 'News')
@section('header', 'News')

@section('content')
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <form method="GET" class="flex flex-wrap gap-3">
            <input name="search" value="{{ request('search') }}" placeholder="Search title" class="rounded-lg border border-neutral-300 px-4 py-3 text-sm">
            <select name="status" class="rounded-lg border border-neutral-300 px-4 py-3 text-sm"><option value="">All status</option><option value="published" @selected(request('status') === 'published')>Published</option><option value="draft" @selected(request('status') === 'draft')>Draft</option></select>
            <button class="rounded-lg bg-neutral-950 px-5 py-3 text-sm font-black uppercase text-white">Filter</button>
        </form>
        <a href="{{ route('admin.news.create') }}" class="rounded-lg bg-fuchsia-600 px-5 py-3 text-sm font-black uppercase text-white">Add Post</a>
    </div>
    <div class="overflow-x-auto rounded-lg bg-white shadow-sm ring-1 ring-neutral-200">
        <table class="min-w-full divide-y divide-neutral-200 text-sm">
            <thead class="bg-neutral-50 text-left text-xs font-black uppercase text-neutral-500"><tr><th class="px-4 py-3">Title</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Published</th><th class="px-4 py-3"></th></tr></thead>
            <tbody class="divide-y divide-neutral-100">
                @foreach ($posts as $post)
                    <tr>
                        <td class="px-4 py-4 font-bold">{{ $post->title }}</td>
                        <td class="px-4 py-4">{{ ucfirst($post->status) }}</td>
                        <td class="px-4 py-4">{{ $post->published_at?->format('M d, Y') }}</td>
                        <td class="px-4 py-4 text-right"><a href="{{ route('admin.news.edit', $post) }}" class="font-black text-fuchsia-700">Edit</a><form method="POST" action="{{ route('admin.news.destroy', $post) }}" class="ml-4 inline" onsubmit="return confirm('Delete this post?')">@csrf @method('DELETE')<button class="font-black text-red-600">Delete</button></form></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $posts->links() }}</div>
@endsection