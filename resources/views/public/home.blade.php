@extends('layouts.public')

@section('title', $profile->localized('name').' | '.__('Official Portfolio'))

@section('content')
    @php
        $heroImage = $profile->hero_image ? asset('storage/'.$profile->hero_image) : 'https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?auto=format&fit=crop&w=1800&q=80';
        $songCover = $featuredSong?->cover_image ? asset('storage/'.$featuredSong->cover_image) : 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=900&q=80';
    @endphp

    <section class="relative min-h-[calc(100vh-76px)] overflow-hidden bg-black">
        <img src="{{ $heroImage }}" alt="{{ $profile->localized('name') }} performance" class="absolute inset-0 h-full w-full object-cover opacity-55">
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(0,0,0,.88),rgba(0,0,0,.45),rgba(0,0,0,.1))]"></div>
        <div class="relative mx-auto flex min-h-[calc(100vh-76px)] max-w-7xl items-center px-4 py-16 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <p class="mb-5 inline-flex rounded-full bg-lime-300 px-4 py-2 text-sm font-black uppercase text-neutral-950">{{ $profile->localized('artistic_identity') }}</p>
                <h1 class="text-5xl font-black uppercase leading-none text-white sm:text-7xl lg:text-8xl">{{ $profile->localized('name') }}</h1>
                <p class="mt-6 max-w-2xl text-lg font-medium leading-8 text-white/80 sm:text-xl">{{ $profile->localized('intro') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('music') }}" class="rounded-full bg-fuchsia-500 px-6 py-3 text-sm font-black uppercase text-white shadow-lg shadow-fuchsia-950/40 transition hover:bg-fuchsia-400">{{ __('Listen Now') }}</a>
                    <a href="{{ route('contact') }}" class="rounded-full bg-lime-300 px-6 py-3 text-sm font-black uppercase text-neutral-950 transition hover:bg-lime-200">{{ __('Book Artist') }}</a>
                    <a href="{{ route('contact') }}" class="rounded-full border border-white/30 px-6 py-3 text-sm font-black uppercase text-white transition hover:bg-white hover:text-neutral-950">{{ __('Contact') }}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-neutral-950 px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[.9fr_1.1fr] lg:items-stretch">
            <div class="overflow-hidden rounded-lg border border-white/10 bg-white/5">
                <img src="{{ $songCover }}" alt="{{ $featuredSong?->localized('title') ?? __('Featured Song') }}" class="h-80 w-full object-cover">
                <div class="p-6">
                    <p class="text-sm font-black uppercase text-lime-300">{{ __('Featured Song') }}</p>
                    <h2 class="mt-2 text-3xl font-black text-white">{{ $featuredSong?->localized('title') ?? 'LAGAGAMIZIK' }}</h2>
                    <p class="mt-2 text-white/60">{{ $featuredSong?->year }} {{ $featuredSong?->localized('description') }}</p>
                    @if ($featuredSong)
                        <div class="mt-5 flex flex-wrap gap-2">
                            @foreach ([['YouTube', $featuredSong->youtube_link], ['Spotify', $featuredSong->spotify_link], ['Apple Music', $featuredSong->apple_music_link], ['Shazam', $featuredSong->shazam_link]] as [$label, $url])
                                @if ($url)
                                    <a href="{{ $url }}" target="_blank" rel="noopener" class="rounded-full bg-white px-4 py-2 text-sm font-bold text-neutral-950">{{ $label }}</a>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="rounded-lg border border-white/10 bg-white/5 p-4">
                <div class="mb-4 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-black uppercase text-fuchsia-300">{{ __('Featured Video') }}</p>
                        <h2 class="text-2xl font-black text-white">{{ $featuredVideo?->localized('title') ?? $profile->localized('name') }}</h2>
                    </div>
                    <a href="{{ route('videos') }}" class="text-sm font-black uppercase text-lime-300">{{ __('More Videos') }}</a>
                </div>
                @if ($featuredVideo?->embed_url)
                    <iframe class="aspect-video w-full rounded-md" src="{{ $featuredVideo->embed_url }}" title="{{ $featuredVideo->localized('title') }}" allowfullscreen></iframe>
                @else
                    <div class="grid aspect-video place-items-center rounded-md bg-neutral-900 text-white/50">{{ __('Video coming soon') }}</div>
                @endif
            </div>
        </div>
    </section>

    <section class="bg-white px-4 py-16 text-neutral-950 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-3">
            <div>
                <p class="text-sm font-black uppercase text-fuchsia-600">{{ __('Latest News') }}</p>
                <h2 class="mt-2 text-3xl font-black">{{ __('Studio, stage, and screen') }}</h2>
            </div>
            <div class="grid gap-4 lg:col-span-2">
                @forelse ($latestNews as $post)
                    <a href="{{ route('news.show', $post) }}" class="rounded-lg border border-neutral-200 p-5 transition hover:border-fuchsia-400 hover:shadow-lg">
                        <p class="text-xs font-black uppercase text-neutral-500">{{ $post->published_at?->translatedFormat('M d, Y') }}</p>
                        <h3 class="mt-2 text-xl font-black">{{ $post->localized('title') }}</h3>
                    </a>
                @empty
                    <p class="rounded-lg border border-neutral-200 p-5 text-neutral-500">{{ __('News updates will appear here.') }}</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection