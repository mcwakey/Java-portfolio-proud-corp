@extends('layouts.admin')

@section('title', 'Artist Profile')
@section('header', 'Artist Profile')

@section('content')
    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-neutral-200">
        @csrf
        @method('PUT')
        <div class="grid gap-5 lg:grid-cols-2">
            @foreach ([['name', 'Artist name'], ['artistic_identity', 'Artistic identity'], ['artistic_style', 'Artistic style'], ['visual_identity', 'Visual identity'], ['booking_email', 'Booking email'], ['contact_email', 'Contact email'], ['whatsapp_link', 'WhatsApp link'], ['facebook_url', 'Facebook URL'], ['instagram_url', 'Instagram URL'], ['youtube_url', 'YouTube URL'], ['spotify_url', 'Spotify URL'], ['apple_music_url', 'Apple Music URL'], ['shazam_url', 'Shazam URL']] as [$field, $label])
                <label class="grid gap-2 text-sm font-bold">{{ $label }}
                    <input name="{{ $field }}" value="{{ old($field, $profile->{$field}) }}" class="rounded-lg border border-neutral-300 px-4 py-3">
                    @error($field) <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
            @endforeach
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">Short intro
                <textarea name="intro" rows="3" class="rounded-lg border border-neutral-300 px-4 py-3">{{ old('intro', $profile->intro) }}</textarea>
                @error('intro') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            @foreach ([['biography', 'Biography'], ['origin', 'Origin'], ['career_journey', 'Career journey']] as [$field, $label])
                <label class="grid gap-2 text-sm font-bold lg:col-span-2">{{ $label }}
                    <textarea name="{{ $field }}" rows="6" class="rounded-lg border border-neutral-300 px-4 py-3">{{ old($field, $profile->{$field}) }}</textarea>
                    @error($field) <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
            @endforeach
            <div class="border-t border-neutral-200 pt-5 lg:col-span-2">
                <h2 class="text-lg font-black">French translations</h2>
                <p class="mt-1 text-sm text-neutral-500">Leave a French field empty to show the English value.</p>
            </div>
            @foreach ([['name_fr', 'Artist name (French)'], ['artistic_identity_fr', 'Artistic identity (French)'], ['artistic_style_fr', 'Artistic style (French)'], ['visual_identity_fr', 'Visual identity (French)']] as [$field, $label])
                <label class="grid gap-2 text-sm font-bold">{{ $label }}
                    <input name="{{ $field }}" value="{{ old($field, $profile->{$field}) }}" class="rounded-lg border border-neutral-300 px-4 py-3">
                    @error($field) <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
            @endforeach
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">Short intro (French)
                <textarea name="intro_fr" rows="3" class="rounded-lg border border-neutral-300 px-4 py-3">{{ old('intro_fr', $profile->intro_fr) }}</textarea>
                @error('intro_fr') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            @foreach ([['biography_fr', 'Biography (French)'], ['origin_fr', 'Origin (French)'], ['career_journey_fr', 'Career journey (French)']] as [$field, $label])
                <label class="grid gap-2 text-sm font-bold lg:col-span-2">{{ $label }}
                    <textarea name="{{ $field }}" rows="6" class="rounded-lg border border-neutral-300 px-4 py-3">{{ old($field, $profile->{$field}) }}</textarea>
                    @error($field) <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
            @endforeach
            <label class="grid gap-2 text-sm font-bold">Hero image
                <input type="file" name="hero_image" class="rounded-lg border border-neutral-300 px-4 py-3">
                @error('hero_image') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-bold">Portrait image
                <input type="file" name="portrait_image" class="rounded-lg border border-neutral-300 px-4 py-3">
                @error('portrait_image') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
        </div>
        <button class="mt-6 rounded-full bg-neutral-950 px-6 py-3 text-sm font-black uppercase text-white">Save Profile</button>
    </form>
@endsection