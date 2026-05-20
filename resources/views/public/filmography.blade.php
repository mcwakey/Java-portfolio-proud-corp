@extends('layouts.public')

@section('title', __('Filmography').' | '.$profile->localized('name'))

@section('content')
    <section class="bg-neutral-950 px-4 py-14 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <p class="text-sm font-black uppercase text-lime-300">{{ __('Filmography') }}</p>
            <h1 class="mt-2 text-4xl font-black uppercase sm:text-6xl">{{ __('Screen Work') }}</h1>
            <div class="mt-10 grid gap-5">
                @forelse ($films as $film)
                    <article class="grid gap-5 rounded-lg border border-white/10 bg-white/5 p-5 md:grid-cols-[160px_1fr]">
                        @php $poster = $film->poster_image ? asset('storage/'.$film->poster_image) : 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=500&q=80'; @endphp
                        <img src="{{ $poster }}" alt="{{ $film->localized('title') }}" class="h-56 w-full rounded-md object-cover md:h-44">
                        <div>
                            <p class="text-xs font-black uppercase text-fuchsia-300">{{ $film->year }} {{ $film->localized('role') }}</p>
                            <h2 class="mt-2 text-2xl font-black text-white">{{ $film->localized('title') }}</h2>
                            <p class="mt-3 text-sm leading-6 text-white/60">{{ $film->localized('description') }}</p>
                        </div>
                    </article>
                @empty
                    <p class="rounded-lg border border-white/10 p-6 text-white/55">{{ __('Filmography entries will appear here soon.') }}</p>
                @endforelse
            </div>
            <div class="mt-10">{{ $films->links() }}</div>
        </div>
    </section>
@endsection