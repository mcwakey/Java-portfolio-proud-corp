@extends('layouts.public')

@section('title', __('Music').' | '.$profile->localized('name'))

@section('content')
    <section class="bg-white px-4 py-14 text-neutral-950 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-black uppercase text-fuchsia-600">{{ __('Music') }}</p>
                    <h1 class="mt-2 text-4xl font-black uppercase sm:text-6xl">{{ __('Songs and Projects') }}</h1>
                </div>
                <form class="flex flex-col gap-3 sm:flex-row" method="GET">
                    <input name="search" value="{{ request('search') }}" class="rounded-full border border-neutral-300 px-4 py-3 text-sm font-semibold" placeholder="{{ __('Search title') }}">
                    <select name="type" class="rounded-full border border-neutral-300 px-4 py-3 text-sm font-semibold">
                        <option value="">{{ __('All types') }}</option>
                        @foreach (['song' => __('Songs'), 'album' => __('Albums'), 'project' => __('Projects')] as $value => $label)
                            <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-full bg-neutral-950 px-5 py-3 text-sm font-black uppercase text-white">{{ __('Filter') }}</button>
                </form>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($songs as $song)
                    @php $cover = $song->cover_image ? asset('storage/'.$song->cover_image) : 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=700&q=80'; @endphp
                    <article class="overflow-hidden rounded-lg border border-neutral-200 bg-white shadow-sm">
                        <img src="{{ $cover }}" alt="{{ $song->localized('title') }}" class="h-60 w-full object-cover">
                        <div class="p-5">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-xs font-black uppercase text-neutral-500">{{ __(ucfirst($song->type)) }} {{ $song->year }}</p>
                                @if ($song->is_featured)
                                    <span class="rounded-full bg-lime-300 px-3 py-1 text-xs font-black text-neutral-950">{{ __('Featured') }}</span>
                                @endif
                            </div>
                            <h2 class="mt-3 text-2xl font-black">{{ $song->localized('title') }}</h2>
                            <p class="mt-3 line-clamp-3 text-sm leading-6 text-neutral-600">{{ $song->localized('description') }}</p>
                            <div class="mt-5 flex flex-wrap gap-2">
                                @foreach ([['YouTube', $song->youtube_link], ['Spotify', $song->spotify_link], ['Apple', $song->apple_music_link], ['Shazam', $song->shazam_link]] as [$label, $url])
                                    @if ($url)
                                        <a href="{{ $url }}" target="_blank" rel="noopener" class="rounded-full border border-neutral-300 px-3 py-2 text-xs font-black uppercase hover:border-fuchsia-500">{{ $label }}</a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="rounded-lg border border-neutral-200 p-6 text-neutral-500">{{ __('Music will appear here soon.') }}</p>
                @endforelse
            </div>

            <div class="mt-10">{{ $songs->links() }}</div>
        </div>
    </section>
@endsection