@extends('layouts.public')

@section('title', __('Gallery').' | '.$profile->localized('name'))

@section('content')
    <section class="bg-white px-4 py-14 text-neutral-950 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-black uppercase text-fuchsia-600">{{ __('Gallery') }}</p>
                    <h1 class="mt-2 text-4xl font-black uppercase sm:text-6xl">{{ __('Images') }}</h1>
                </div>
                <form method="GET" class="flex gap-3">
                    <select name="category" class="rounded-full border border-neutral-300 px-4 py-3 text-sm font-semibold">
                        <option value="">{{ __('All categories') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->category }}" @selected(request('category') === $category->category)>{{ $category->localized('category') }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-full bg-neutral-950 px-5 py-3 text-sm font-black uppercase text-white">{{ __('Filter') }}</button>
                </form>
            </div>
            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($images as $image)
                    <figure class="overflow-hidden rounded-lg bg-neutral-100">
                        <img src="{{ str_starts_with($image->image, 'http') ? $image->image : asset('storage/'.$image->image) }}" alt="{{ $image->localized('caption') }}" class="h-80 w-full object-cover transition duration-300 hover:scale-105">
                        <figcaption class="p-4">
                            <p class="text-xs font-black uppercase text-fuchsia-600">{{ $image->localized('category') }}</p>
                            <p class="mt-1 font-bold">{{ $image->localized('caption') }}</p>
                        </figcaption>
                    </figure>
                @empty
                    <p class="rounded-lg border border-neutral-200 p-6 text-neutral-500">{{ __('Gallery images will appear here soon.') }}</p>
                @endforelse
            </div>
            <div class="mt-10">{{ $images->links() }}</div>
        </div>
    </section>
@endsection