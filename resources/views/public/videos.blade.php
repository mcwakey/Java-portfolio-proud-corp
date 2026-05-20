@extends('layouts.public')

@section('title', __('Videos').' | '.$profile->localized('name'))

@section('content')
    <section class="bg-neutral-950 px-4 py-14 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-black uppercase text-lime-300">{{ __('Videos') }}</p>
                    <h1 class="mt-2 text-4xl font-black uppercase sm:text-6xl">{{ __('Watch') }}</h1>
                </div>
                <form method="GET" class="flex gap-3">
                    <select name="category" class="rounded-full border border-white/20 bg-white px-4 py-3 text-sm font-semibold text-neutral-950">
                        <option value="">{{ __('All categories') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->category }}" @selected(request('category') === $category->category)>{{ $category->localized('category') }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-full bg-lime-300 px-5 py-3 text-sm font-black uppercase text-neutral-950">{{ __('Filter') }}</button>
                </form>
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-2">
                @forelse ($videos as $video)
                    <article class="rounded-lg border border-white/10 bg-white/5 p-4">
                        <iframe class="aspect-video w-full rounded-md" src="{{ $video->embed_url }}" title="{{ $video->localized('title') }}" allowfullscreen></iframe>
                        <div class="p-2 pt-5">
                            <p class="text-xs font-black uppercase text-fuchsia-300">{{ $video->localized('category') }}</p>
                            <h2 class="mt-2 text-2xl font-black text-white">{{ $video->localized('title') }}</h2>
                            <p class="mt-3 text-sm leading-6 text-white/60">{{ $video->localized('description') }}</p>
                        </div>
                    </article>
                @empty
                    <p class="rounded-lg border border-white/10 p-6 text-white/55">{{ __('Videos will appear here soon.') }}</p>
                @endforelse
            </div>

            <div class="mt-10">{{ $videos->links() }}</div>
        </div>
    </section>
@endsection