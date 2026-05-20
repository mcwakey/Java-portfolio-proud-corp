@extends('layouts.public')

@section('title', __('Contact').' | '.$profile->localized('name'))

@section('content')
    <section class="bg-neutral-950 px-4 py-14 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-[.85fr_1.15fr]">
            <div>
                <p class="text-sm font-black uppercase text-lime-300">{{ __('Contact') }}</p>
                <h1 class="mt-2 text-4xl font-black uppercase sm:text-6xl">{{ __('Booking and Messages') }}</h1>
                <div class="mt-8 grid gap-4 text-white/75">
                    @if ($profile->booking_email)
                        <a href="mailto:{{ $profile->booking_email }}" class="rounded-lg border border-white/10 bg-white/5 p-5 font-bold transition hover:border-lime-300">{{ $profile->booking_email }}</a>
                    @endif
                    @if ($profile->whatsapp_link)
                        <a href="{{ $profile->whatsapp_link }}" target="_blank" rel="noopener" class="rounded-lg border border-white/10 bg-white/5 p-5 font-bold transition hover:border-lime-300">{{ __('WhatsApp') }}</a>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('contact.store') }}" class="rounded-lg border border-white/10 bg-white p-6 text-neutral-950 shadow-xl">
                @csrf
                @if (session('success'))
                    <div class="mb-5 rounded-lg bg-lime-100 p-4 text-sm font-bold text-lime-900">{{ session('success') }}</div>
                @endif
                <div class="grid gap-4 md:grid-cols-2">
                    <label class="grid gap-2 text-sm font-bold">{{ __('Name') }}
                        <input name="name" value="{{ old('name') }}" class="rounded-lg border border-neutral-300 px-4 py-3" required>
                        @error('name') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </label>
                    <label class="grid gap-2 text-sm font-bold">{{ __('Email') }}
                        <input type="email" name="email" value="{{ old('email') }}" class="rounded-lg border border-neutral-300 px-4 py-3" required>
                        @error('email') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </label>
                    <label class="grid gap-2 text-sm font-bold">{{ __('Phone') }}
                        <input name="phone" value="{{ old('phone') }}" class="rounded-lg border border-neutral-300 px-4 py-3">
                        @error('phone') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </label>
                    <label class="grid gap-2 text-sm font-bold">{{ __('Subject') }}
                        <input name="subject" value="{{ old('subject') }}" class="rounded-lg border border-neutral-300 px-4 py-3">
                        @error('subject') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </label>
                </div>
                <label class="mt-4 grid gap-2 text-sm font-bold">{{ __('Message') }}
                    <textarea name="message" rows="7" class="rounded-lg border border-neutral-300 px-4 py-3" required>{{ old('message') }}</textarea>
                    @error('message') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <button class="mt-5 rounded-full bg-fuchsia-600 px-6 py-3 text-sm font-black uppercase text-white">{{ __('Send Message') }}</button>
            </form>
        </div>
    </section>
@endsection