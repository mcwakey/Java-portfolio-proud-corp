@extends('layouts.admin')

@section('title', 'Website Settings')
@section('header', 'Website Settings')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" class="grid gap-6">
        @csrf
        @method('PUT')
        @foreach ($settings as $group => $items)
            <section class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-neutral-200">
                <h2 class="text-xl font-black capitalize">{{ $group }}</h2>
                <div class="mt-5 grid gap-4 lg:grid-cols-2">
                    @foreach ($items as $setting)
                        <label class="grid gap-2 text-sm font-bold">{{ $setting->label }}
                            <input type="{{ in_array($setting->type, ['email', 'url']) ? $setting->type : 'text' }}" name="settings[{{ $setting->key }}]" value="{{ old('settings.'.$setting->key, $setting->value) }}" class="rounded-lg border border-neutral-300 px-4 py-3">
                        </label>
                    @endforeach
                </div>
            </section>
        @endforeach
        <button class="w-fit rounded-full bg-neutral-950 px-6 py-3 text-sm font-black uppercase text-white">Save Settings</button>
    </form>
@endsection