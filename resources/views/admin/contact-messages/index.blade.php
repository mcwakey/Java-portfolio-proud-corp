@extends('layouts.admin')

@section('title', 'Contact Messages')
@section('header', 'Contact Messages')

@section('content')
    <div class="mb-6"><form method="GET" class="flex flex-wrap gap-3"><input name="search" value="{{ request('search') }}" placeholder="Search messages" class="rounded-lg border border-neutral-300 px-4 py-3 text-sm"><select name="status" class="rounded-lg border border-neutral-300 px-4 py-3 text-sm"><option value="">All status</option><option value="unread" @selected(request('status') === 'unread')>Unread</option><option value="read" @selected(request('status') === 'read')>Read</option></select><button class="rounded-lg bg-neutral-950 px-5 py-3 text-sm font-black uppercase text-white">Filter</button></form></div>
    <div class="grid gap-4">
        @foreach ($messages as $message)
            <a href="{{ route('admin.contact-messages.show', $message) }}" class="rounded-lg bg-white p-5 shadow-sm ring-1 ring-neutral-200 hover:ring-fuchsia-400">
                <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between"><div><p class="font-black">{{ $message->name }}</p><p class="text-sm text-neutral-500">{{ $message->email }} · {{ $message->subject ?: 'No subject' }}</p></div><span class="rounded-full px-3 py-1 text-xs font-black {{ $message->status === 'unread' ? 'bg-lime-200 text-lime-950' : 'bg-neutral-200 text-neutral-700' }}">{{ ucfirst($message->status) }}</span></div>
            </a>
        @endforeach
    </div>
    <div class="mt-6">{{ $messages->links() }}</div>
@endsection