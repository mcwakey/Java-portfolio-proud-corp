<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $profile->localized('name').' | '.$profile->localized('artistic_identity'))</title>
    <meta name="description" content="{{ $profile->localized('intro') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-neutral-950 text-white antialiased">
    @php
        $navItems = [
            ['label' => __('Home'), 'route' => 'home'],
            ['label' => __('About'), 'route' => 'about'],
            ['label' => __('Music'), 'route' => 'music'],
            ['label' => __('Videos'), 'route' => 'videos'],
            ['label' => __('Gallery'), 'route' => 'gallery'],
            ['label' => __('News'), 'route' => 'news.index'],
            ['label' => __('Filmography'), 'route' => 'filmography'],
            ['label' => __('Events'), 'route' => 'events'],
            ['label' => __('Contact'), 'route' => 'contact'],
        ];
        $setting = fn (string $key, ?string $fallback = null) => $settings->get($key) ?: data_get($profile, $key) ?: $fallback;
    @endphp

    <header class="sticky top-0 z-40 border-b border-white/10 bg-neutral-950/90 backdrop-blur" x-data="{ open: false }">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="grid size-11 place-items-center rounded-full bg-lime-300 text-lg font-black text-neutral-950">JG</span>
                <span>
                    <span class="block text-sm font-black uppercase tracking-wide text-white">{{ $profile->localized('name') }}</span>
                    <span class="block text-xs font-semibold uppercase text-fuchsia-300">{{ $profile->localized('artistic_identity') }}</span>
                </span>
            </a>
            <button type="button" class="rounded-full border border-white/15 px-3 py-2 text-sm font-bold text-white lg:hidden" x-on:click="open = ! open" aria-label="{{ __('Menu') }}">
                {{ __('Menu') }}
            </button>
            <nav class="hidden items-center gap-1 lg:flex">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="rounded-full px-4 py-2 text-sm font-bold transition {{ request()->routeIs($item['route']) ? 'bg-white text-neutral-950' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <div class="ml-2 flex items-center gap-1 border-l border-white/15 pl-3">
                    <a href="{{ route('lang.switch', 'en') }}" class="rounded-full px-3 py-1.5 text-xs font-black uppercase transition {{ app()->getLocale() === 'en' ? 'bg-white text-neutral-950' : 'text-white/55 hover:text-white' }}">EN</a>
                    <a href="{{ route('lang.switch', 'fr') }}" class="rounded-full px-3 py-1.5 text-xs font-black uppercase transition {{ app()->getLocale() === 'fr' ? 'bg-white text-neutral-950' : 'text-white/55 hover:text-white' }}">FR</a>
                </div>
            </nav>
        </div>
        <nav class="grid gap-2 border-t border-white/10 px-4 py-4 lg:hidden" x-show="open" x-transition>
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}" class="rounded-xl px-4 py-3 text-sm font-bold {{ request()->routeIs($item['route']) ? 'bg-white text-neutral-950' : 'bg-white/5 text-white' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <div class="flex gap-2 pt-1">
                <a href="{{ route('lang.switch', 'en') }}" class="rounded-full px-4 py-2 text-sm font-black uppercase {{ app()->getLocale() === 'en' ? 'bg-white text-neutral-950' : 'bg-white/5 text-white' }}">EN</a>
                <a href="{{ route('lang.switch', 'fr') }}" class="rounded-full px-4 py-2 text-sm font-black uppercase {{ app()->getLocale() === 'fr' ? 'bg-white text-neutral-950' : 'bg-white/5 text-white' }}">FR</a>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-white/10 bg-black">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 lg:grid-cols-[1.2fr_1fr] lg:px-8">
            <div>
                <p class="text-2xl font-black uppercase text-white">{{ $profile->localized('name') }}</p>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-white/65">{{ $profile->localized('intro') }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 lg:justify-end">
                @foreach ([['Instagram', $setting('instagram_url')], ['YouTube', $setting('youtube_url')], ['Spotify', $setting('spotify_url')], ['Apple Music', $setting('apple_music_url')], ['Facebook', $setting('facebook_url')]] as [$label, $url])
                    @if ($url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" class="rounded-full border border-white/15 px-4 py-2 text-sm font-bold text-white/80 transition hover:border-lime-300 hover:text-lime-200">{{ $label }}</a>
                    @endif
                @endforeach
            </div>
        </div>
        <div class="border-t border-white/10 px-4 py-5 text-center text-xs font-semibold uppercase text-white/45">
            &copy; {{ date('Y') }} {{ $profile->localized('name') }}. {{ $profile->localized('artistic_identity') }}.
        </div>
    </footer>
</body>
</html>