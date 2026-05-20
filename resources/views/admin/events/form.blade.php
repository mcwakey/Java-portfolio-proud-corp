@extends('layouts.admin')

@php $isEdit = $event->exists; @endphp
@section('title', $isEdit ? 'Edit Event' : 'Add Event')
@section('header', $isEdit ? 'Edit Event' : 'Add Event')

@section('content')
    <form method="POST" action="{{ $isEdit ? route('admin.events.update', $event) : route('admin.events.store') }}" class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-neutral-200">
        @csrf
        @if ($isEdit) @method('PUT') @endif
        <div class="grid gap-5 lg:grid-cols-2">
            <label class="grid gap-2 text-sm font-bold">Title<input name="title" value="{{ old('title', $event->title) }}" class="rounded-lg border border-neutral-300 px-4 py-3" required></label>
            <label class="grid gap-2 text-sm font-bold">Title (French)<input name="title_fr" value="{{ old('title_fr', $event->title_fr) }}" class="rounded-lg border border-neutral-300 px-4 py-3"></label>
            <label class="grid gap-2 text-sm font-bold">Date<input type="date" name="date" value="{{ old('date', $event->date?->format('Y-m-d')) }}" class="rounded-lg border border-neutral-300 px-4 py-3"></label>
            <label class="grid gap-2 text-sm font-bold">Location<input name="location" value="{{ old('location', $event->location) }}" class="rounded-lg border border-neutral-300 px-4 py-3"></label>
            <label class="grid gap-2 text-sm font-bold">Location (French)<input name="location_fr" value="{{ old('location_fr', $event->location_fr) }}" class="rounded-lg border border-neutral-300 px-4 py-3"></label>
            <label class="grid gap-2 text-sm font-bold">Status<select name="status" class="rounded-lg border border-neutral-300 px-4 py-3"><option value="upcoming" @selected(old('status', $event->status) === 'upcoming')>Upcoming</option><option value="past" @selected(old('status', $event->status) === 'past')>Past</option></select></label>
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">Ticket link<input name="ticket_link" value="{{ old('ticket_link', $event->ticket_link) }}" class="rounded-lg border border-neutral-300 px-4 py-3"></label>
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">Description<textarea name="description" rows="6" class="rounded-lg border border-neutral-300 px-4 py-3">{{ old('description', $event->description) }}</textarea></label>
            <label class="grid gap-2 text-sm font-bold lg:col-span-2">Description (French)<textarea name="description_fr" rows="6" class="rounded-lg border border-neutral-300 px-4 py-3">{{ old('description_fr', $event->description_fr) }}</textarea></label>
        </div>
        <button class="mt-6 rounded-full bg-neutral-950 px-6 py-3 text-sm font-black uppercase text-white">Save Event</button>
    </form>
@endsection