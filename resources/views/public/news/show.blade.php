@extends('layouts.public')

@section('title', $post->localized('title').' | '.$profile->localized('name'))

@section('content')
    @php $image = $post->featured_image ? asset('storage/'.$post->featured_image) : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=1600&q=80'; @endphp
    <article class="bg-white text-neutral-950">
        <header class="relative min-h-[460px] overflow-hidden bg-black">
            <img src="{{ $image }}" alt="{{ $post->localized('title') }}" class="absolute inset-0 h-full w-full object-cover opacity-60">
            <div class="absolute inset-0 bg-black/50"></div>
            <div class="relative mx-auto flex min-h-[460px] max-w-5xl items-end px-4 pb-14 sm:px-6 lg:px-8">
                <div>
                    <p class="text-sm font-black uppercase text-lime-300">{{ $post->published_at?->translatedFormat('M d, Y') }}</p>
                    <h1 class="mt-3 text-4xl font-black uppercase text-white sm:text-6xl">{{ $post->localized('title') }}</h1>
                </div>
            </div>
        </header>
        <div class="mx-auto max-w-3xl px-4 py-14 text-lg leading-8 text-neutral-700 sm:px-6 lg:px-8">
            {!! nl2br(e($post->localized('content'))) !!}
        </div>
    </article>
@endsection