@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($counts as $label => $count)
            <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-neutral-200">
                <p class="text-xs font-black uppercase text-neutral-500">{{ str($label)->replace('_', ' ')->title() }}</p>
                <p class="mt-3 text-4xl font-black">{{ $count }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-2">
        <section class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-neutral-200">
            <h2 class="text-xl font-black">Latest Messages</h2>
            <div class="mt-5 grid gap-3">
                @forelse ($latestMessages as $message)
                    <a href="{{ route('admin.contact-messages.show', $message) }}" class="rounded-lg border border-neutral-200 p-4 hover:border-fuchsia-400">
                        <p class="font-black">{{ $message->name }}</p>
                        <p class="text-sm text-neutral-500">{{ $message->subject ?: $message->email }}</p>
                    </a>
                @empty
                    <p class="text-neutral-500">No messages yet.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-neutral-200">
            <h2 class="text-xl font-black">Upcoming Events</h2>
            <div class="mt-5 grid gap-3">
                @forelse ($upcomingEvents as $event)
                    <a href="{{ route('admin.events.edit', $event) }}" class="rounded-lg border border-neutral-200 p-4 hover:border-lime-400">
                        <p class="font-black">{{ $event->title }}</p>
                        <p class="text-sm text-neutral-500">{{ $event->date?->format('M d, Y') }} · {{ $event->location }}</p>
                    </a>
                @empty
                    <p class="text-neutral-500">No upcoming events yet.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection