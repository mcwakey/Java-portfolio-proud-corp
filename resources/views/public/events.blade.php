@extends('layouts.public')

@section('title', __('Events').' | '.$profile->localized('name'))

@section('content')
    <section class="bg-white px-4 py-14 text-neutral-950 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <p class="text-sm font-black uppercase text-fuchsia-600">{{ __('Events') }}</p>
            <h1 class="mt-2 text-4xl font-black uppercase sm:text-6xl">{{ __('Live Dates') }}</h1>
            <h2 class="mt-10 text-2xl font-black">{{ __('Upcoming') }}</h2>
            <div class="mt-5 grid gap-5 md:grid-cols-2">
                @forelse ($upcomingEvents as $event)
                    <article class="rounded-lg border border-neutral-200 p-6">
                        <p class="text-xs font-black uppercase text-fuchsia-600">{{ $event->date?->translatedFormat('M d, Y') }}</p>
                        <h3 class="mt-2 text-2xl font-black">{{ $event->localized('title') }}</h3>
                        <p class="mt-1 font-semibold text-neutral-500">{{ $event->localized('location') }}</p>
                        <p class="mt-4 text-sm leading-6 text-neutral-600">{{ $event->localized('description') }}</p>
                        @if ($event->ticket_link)
                            <a href="{{ $event->ticket_link }}" target="_blank" rel="noopener" class="mt-5 inline-flex rounded-full bg-neutral-950 px-4 py-2 text-sm font-black uppercase text-white">{{ __('Tickets') }}</a>
                        @endif
                    </article>
                @empty
                    <p class="rounded-lg border border-neutral-200 p-6 text-neutral-500">{{ __('Upcoming events will appear here soon.') }}</p>
                @endforelse
            </div>
            <div class="mt-8">{{ $upcomingEvents->links() }}</div>

            <h2 class="mt-14 text-2xl font-black">{{ __('Past') }}</h2>
            <div class="mt-5 grid gap-5 md:grid-cols-2">
                @forelse ($pastEvents as $event)
                    <article class="rounded-lg border border-neutral-200 bg-neutral-50 p-6">
                        <p class="text-xs font-black uppercase text-neutral-500">{{ $event->date?->translatedFormat('M d, Y') }}</p>
                        <h3 class="mt-2 text-xl font-black">{{ $event->localized('title') }}</h3>
                        <p class="mt-1 font-semibold text-neutral-500">{{ $event->localized('location') }}</p>
                    </article>
                @empty
                    <p class="rounded-lg border border-neutral-200 p-6 text-neutral-500">{{ __('Past events will appear here soon.') }}</p>
                @endforelse
            </div>
            <div class="mt-8">{{ $pastEvents->links() }}</div>
        </div>
    </section>
@endsection