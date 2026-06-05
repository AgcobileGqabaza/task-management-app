@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl space-y-8">
    <div class="rounded-[2rem] bg-white/90 p-8 shadow-[0_30px_60px_-40px_rgba(15,23,42,0.25)]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-teal-600">Dashboard</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <x-button href="{{ route('tasks.create') }}">Create task</x-button>
            </div>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-4">
            <div class="rounded-[1.75rem] bg-teal-50 p-6">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-teal-700">Total tasks</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $total ?? 0 }}</p>
            </div>
            <div class="rounded-[1.75rem] bg-emerald-50 p-6">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-700">Completed</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $completed ?? 0 }}</p>
            </div>
            <div class="rounded-[1.75rem] bg-blue-50 p-6">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-blue-700">In Progress</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $inprogress ?? 0 }}</p>
            </div>
            <div class="rounded-[1.75rem] bg-amber-50 p-6">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">Pending</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $pending ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
