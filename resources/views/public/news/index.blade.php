@extends('layouts.public')

@section('title', __('News').' | '.$profile->localized('name'))

@section('content')
    <section class="bg-white px-4 py-14 text-neutral-950 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-black uppercase text-fuchsia-600">{{ __('News') }}</p>
                    <h1 class="mt-2 text-4xl font-black uppercase sm:text-6xl">{{ __('Updates') }}</h1>
                </div>
                <form method="GET" class="flex gap-3">
                    <input name="search" value="{{ request('search') }}" class="rounded-full border border-neutral-300 px-4 py-3 text-sm font-semibold" placeholder="{{ __('Search news') }}">
                    <button class="rounded-full bg-neutral-950 px-5 py-3 text-sm font-black uppercase text-white">{{ __('Search') }}</button>
                </form>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($posts as $post)
                    @php $image = $post->featured_image ? asset('storage/'.$post->featured_image) : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=800&q=80'; @endphp
                    <article class="overflow-hidden rounded-lg border border-neutral-200 bg-white shadow-sm">
                        <img src="{{ $image }}" alt="{{ $post->localized('title') }}" class="h-56 w-full object-cover">
                        <div class="p-5">
                            <p class="text-xs font-black uppercase text-neutral-500">{{ $post->published_at?->translatedFormat('M d, Y') }}</p>
                            <h2 class="mt-2 text-2xl font-black">{{ $post->localized('title') }}</h2>
                            <p class="mt-3 line-clamp-3 text-sm leading-6 text-neutral-600">{{ Str::limit(strip_tags($post->localized('content')), 140) }}</p>
                            <a href="{{ route('news.show', $post) }}" class="mt-5 inline-flex rounded-full bg-fuchsia-600 px-4 py-2 text-sm font-black uppercase text-white">{{ __('Read More') }}</a>
                        </div>
                    </article>
                @empty
                    <p class="rounded-lg border border-neutral-200 p-6 text-neutral-500">{{ __('News posts will appear here soon.') }}</p>
                @endforelse
            </div>
            <div class="mt-10">{{ $posts->links() }}</div>
        </div>
    </section>
@endsection