<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Java Cristal Gaga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-neutral-950 px-4 text-white antialiased">
    <form method="POST" action="{{ route('admin.login.store') }}" class="w-full max-w-md rounded-lg border border-white/10 bg-white p-8 text-neutral-950 shadow-2xl">
        @csrf
        <p class="text-sm font-black uppercase text-fuchsia-600">Admin Dashboard</p>
        <h1 class="mt-2 text-3xl font-black">Java Cristal Gaga</h1>
        <label class="mt-8 grid gap-2 text-sm font-bold">Email
            <input type="email" name="email" value="{{ old('email') }}" class="rounded-lg border border-neutral-300 px-4 py-3" required autofocus>
            @error('email') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </label>
        <label class="mt-4 grid gap-2 text-sm font-bold">Password
            <input type="password" name="password" class="rounded-lg border border-neutral-300 px-4 py-3" required>
            @error('password') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </label>
        <label class="mt-4 flex items-center gap-2 text-sm font-bold">
            <input type="checkbox" name="remember" value="1" class="rounded border-neutral-300">
            Remember me
        </label>
        <button class="mt-6 w-full rounded-full bg-neutral-950 px-5 py-3 text-sm font-black uppercase text-white">Login</button>
    </form>
</body>
</html>