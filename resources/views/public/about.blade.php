@extends('layouts.public')

@section('title', __('About').' | '.$profile->localized('name'))

@section('content')
    @php
        $portrait = $profile->portrait_image ? asset('storage/'.$profile->portrait_image) : 'https://images.unsplash.com/photo-1521334884684-d80222895322?auto=format&fit=crop&w=1000&q=80';
    @endphp
    <section class="bg-white px-4 py-16 text-neutral-950 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-[.9fr_1.1fr] lg:items-center">
            <img src="{{ $portrait }}" alt="{{ $profile->localized('name') }} portrait" class="h-[520px] w-full rounded-lg object-cover">
            <div>
                <p class="text-sm font-black uppercase text-fuchsia-600">{{ __('About') }}</p>
                <h1 class="mt-3 text-4xl font-black uppercase sm:text-6xl">{{ $profile->localized('name') }}</h1>
                <p class="mt-6 text-lg leading-8 text-neutral-700">{{ $profile->localized('biography') }}</p>
            </div>
        </div>
    </section>

    <section class="bg-neutral-950 px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-7xl gap-6 md:grid-cols-2">
            <article class="rounded-lg border border-white/10 bg-white/5 p-6">
                <p class="text-sm font-black uppercase text-lime-300">{{ __('Origin') }}</p>
                <p class="mt-4 leading-7 text-white/75">{{ $profile->localized('origin') }}</p>
            </article>
            <article class="rounded-lg border border-white/10 bg-white/5 p-6">
                <p class="text-sm font-black uppercase text-fuchsia-300">{{ __('Career Journey') }}</p>
                <p class="mt-4 leading-7 text-white/75">{{ $profile->localized('career_journey') }}</p>
            </article>
            <article class="rounded-lg border border-white/10 bg-white/5 p-6">
                <p class="text-sm font-black uppercase text-amber-300">{{ __('Artistic Style') }}</p>
                <p class="mt-4 text-2xl font-black text-white">{{ $profile->localized('artistic_style') }}</p>
            </article>
            <article class="rounded-lg border border-white/10 bg-white/5 p-6">
                <p class="text-sm font-black uppercase text-cyan-300">{{ __('Visual Identity') }}</p>
                <p class="mt-4 text-2xl font-black text-white">{{ $profile->localized('visual_identity') }}</p>
            </article>
        </div>
    </section>
@endsection