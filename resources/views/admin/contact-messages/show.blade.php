@extends('layouts.admin')

@section('title', 'Message from '.$contactMessage->name)
@section('header', 'Contact Message')

@section('content')
    <article class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-neutral-200">
        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div><p class="text-sm font-black uppercase text-neutral-500">{{ $contactMessage->created_at->format('M d, Y H:i') }}</p><h2 class="mt-2 text-3xl font-black">{{ $contactMessage->subject ?: 'Message' }}</h2><p class="mt-2 text-neutral-600">{{ $contactMessage->name }} · <a class="font-bold text-fuchsia-700" href="mailto:{{ $contactMessage->email }}">{{ $contactMessage->email }}</a> {{ $contactMessage->phone ? '· '.$contactMessage->phone : '' }}</p></div>
            <form method="POST" action="{{ route('admin.contact-messages.update', $contactMessage) }}" class="flex gap-2">@csrf @method('PUT')<select name="status" class="rounded-lg border border-neutral-300 px-4 py-2 text-sm"><option value="read" @selected($contactMessage->status === 'read')>Read</option><option value="unread" @selected($contactMessage->status === 'unread')>Unread</option></select><button class="rounded-lg bg-neutral-950 px-4 py-2 text-sm font-black uppercase text-white">Save</button></form>
        </div>
        <p class="mt-8 whitespace-pre-line leading-8 text-neutral-700">{{ $contactMessage->message }}</p>
        <form method="POST" action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" class="mt-8" onsubmit="return confirm('Delete this message?')">@csrf @method('DELETE')<button class="rounded-full bg-red-600 px-5 py-3 text-sm font-black uppercase text-white">Delete Message</button></form>
    </article>
@endsection