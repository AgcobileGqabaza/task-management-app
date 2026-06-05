@extends('layouts.app')

@section('content')
@php
    $statusHeading = match ($task['status']) {
        'Completed' => 'text-emerald-700',
        'In Progress' => 'text-amber-700',
        default => 'text-slate-900',
    };
@endphp

<div class="mx-auto max-w-4xl space-y-8">
    <div class="rounded-[2rem] bg-white/90 p-8 shadow-[0_30px_60px_-40px_rgba(15,23,42,0.25)]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">Task details</p>
                <h1 class="mt-2 text-3xl font-semibold {{ $statusHeading }}">{{ $task['title'] }}</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <span class="rounded-full bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-700">{{ $task['category'] }}</span>
                <span class="rounded-full bg-rose-100 px-3 py-2 text-sm font-semibold text-rose-700">{{ $task['priority'] }}</span>
                <span class="rounded-full bg-emerald-100 px-3 py-2 text-sm font-semibold text-emerald-700">{{ $task['status'] }}</span>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <div class="rounded-[1.75rem] bg-slate-50 p-6">
                <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Deadline</p>
                <p class="mt-3 text-lg font-semibold text-slate-900">{{ $task['due'] }}</p>
            </div>
            <div class="rounded-[1.75rem] bg-slate-50 p-6">
                <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Category</p>
                <p class="mt-3 text-lg font-semibold text-slate-900">{{ $task['category'] }}</p>
            </div>
            <div class="rounded-[1.75rem] bg-slate-50 p-6">
                <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Priority</p>
                <p class="mt-3 text-lg font-semibold text-slate-900">{{ $task['priority'] }}</p>
            </div>
        </div>

        <div class="mt-8 rounded-[1.75rem] bg-slate-50 p-6">
            <h2 class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">Description</h2>
            <p class="mt-3 text-slate-600">{{ $task['description'] ?? 'No description available for this task.' }}</p>
        </div>

        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-end">
            <x-button href="{{ route('tasks.edit', ['id' => $task['id']]) }}" variant="secondary">Edit task</x-button>
            <x-button href="{{ route('tasks.index') }}">Back to tasks</x-button>
        </div>
    </div>
</div>
@endsection
