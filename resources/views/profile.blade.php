@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl rounded-[2rem] bg-white/90 p-8 shadow-[0_30px_60px_-40px_rgba(15,23,42,0.25)]">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-teal-600">Profile</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Your account</h1>
        </div>
        <x-button href="{{ route('dashboard') }}" variant="secondary">Back to dashboard</x-button>
    </div>

    <div class="mt-8 grid gap-6 sm:grid-cols-2">
        <div class="rounded-[1.75rem] bg-slate-50 p-6">
            <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Name</p>
            <p class="mt-3 text-lg font-semibold text-slate-900">{{ auth()->user()->name }}</p>
        </div>
        <div class="rounded-[1.75rem] bg-slate-50 p-6">
            <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Email</p>
            <p class="mt-3 text-lg font-semibold text-slate-900">{{ auth()->user()->email }}</p>
        </div>
    </div>

    <div class="mt-8 rounded-[1.75rem] bg-slate-50 p-6">
        <h2 class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">About Simplicity</h2>
        <p class="mt-3 text-slate-600">This is your clean task workspace. Use the sidebar to filter by category or priority, and keep your task list focused.</p>
    </div>
</div>
@endsection
