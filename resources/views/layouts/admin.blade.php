<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | Java Cristal Gaga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-neutral-100 text-neutral-950 antialiased" x-data="{ sidebar: false }">
    @php
        $navItems = [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard'],
            ['label' => 'Artist Profile', 'route' => 'admin.profile.edit'],
            ['label' => 'Music', 'route' => 'admin.songs.index'],
            ['label' => 'Videos', 'route' => 'admin.videos.index'],
            ['label' => 'Gallery', 'route' => 'admin.gallery.index'],
            ['label' => 'News', 'route' => 'admin.news.index'],
            ['label' => 'Filmography', 'route' => 'admin.filmographies.index'],
            ['label' => 'Events', 'route' => 'admin.events.index'],
            ['label' => 'Messages', 'route' => 'admin.contact-messages.index'],
            ['label' => 'Settings', 'route' => 'admin.settings.edit'],
        ];
    @endphp

    <div class="min-h-screen lg:flex">
        <aside class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full bg-neutral-950 text-white transition lg:static lg:translate-x-0" :class="sidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <div class="flex h-full flex-col">
                <div class="border-b border-white/10 p-6">
                    <p class="text-xl font-black uppercase">Java Cristal Gaga</p>
                    <p class="mt-1 text-xs font-bold uppercase text-fuchsia-300">Admin Dashboard</p>
                </div>
                <nav class="grid gap-1 p-4">
                    @foreach ($navItems as $item)
                        <a href="{{ route($item['route']) }}" class="rounded-lg px-4 py-3 text-sm font-bold transition {{ request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route'])) ? 'bg-lime-300 text-neutral-950' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
                <div class="mt-auto border-t border-white/10 p-4">
                    <a href="{{ route('home') }}" class="block rounded-lg px-4 py-3 text-sm font-bold text-white/70 hover:bg-white/10 hover:text-white">View Website</a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="mt-2">
                        @csrf
                        <button class="w-full rounded-lg px-4 py-3 text-left text-sm font-bold text-white/70 hover:bg-white/10 hover:text-white">Logout</button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-30 border-b border-neutral-200 bg-white/90 backdrop-blur">
                <div class="flex items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    <div>
                        <p class="text-xs font-black uppercase text-neutral-500">Admin</p>
                        <h1 class="text-2xl font-black">@yield('header', 'Dashboard')</h1>
                    </div>
                    <button class="rounded-full border border-neutral-300 px-4 py-2 text-sm font-black lg:hidden" x-on:click="sidebar = ! sidebar">Menu</button>
                </div>
            </header>

            <main class="px-4 py-8 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-6 rounded-lg bg-lime-100 p-4 text-sm font-bold text-lime-900">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-6 rounded-lg bg-red-50 p-4 text-sm font-bold text-red-700">Please review the highlighted fields.</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>