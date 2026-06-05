@props([
    'title',
    'category' => null,
    'priority' => null,
    'status' => null,
    'due' => null,
    'detailsHref' => null,
    'editHref' => null,
    'deleteHref' => null,
])

@php
    $statusColors = [
        'Completed' => 'bg-emerald-100 text-emerald-700',
        'In Progress' => 'bg-amber-100 text-amber-700',
        'Pending' => 'bg-slate-100 text-slate-700',
    ];

    $priorityColors = [
        'High' => 'bg-rose-100 text-rose-700',
        'Medium' => 'bg-amber-100 text-amber-700',
        'Low' => 'bg-slate-100 text-slate-700',
    ];

    $statusClass = $statusColors[$status] ?? 'bg-slate-100 text-slate-700';
    $priorityClass = $priorityColors[$priority] ?? 'bg-slate-100 text-slate-700';
@endphp

<article class="rounded-[2rem] bg-white/90 p-6 shadow-[0_18px_40px_-30px_rgba(15,23,42,0.25)]">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h3 class="text-xl font-semibold text-slate-900">{{ $title }}</h3>
            <p class="mt-2 text-sm text-slate-500">{{ $category }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">{{ $status }}</span>
            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $priorityClass }}">{{ $priority }}</span>
        </div>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <div class="rounded-[1.75rem] bg-slate-50 p-4">
            <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Deadline</p>
            <p class="mt-2 text-sm font-semibold text-slate-900">{{ $due }}</p>
        </div>
        <div class="rounded-[1.75rem] bg-slate-50 p-4">
            <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Action</p>
            <div class="mt-3 flex flex-wrap gap-3">
                @if ($editHref)
                    <x-button href="{{ $editHref }}" variant="secondary" class="px-4 py-2 text-xs">Edit</x-button>
                @endif
                @if ($deleteHref)
                    <x-button href="{{ $deleteHref }}" variant="danger" class="px-4 py-2 text-xs">Delete</x-button>
                @endif
                @if ($detailsHref)
                    <x-button href="{{ $detailsHref }}" variant="secondary" class="px-4 py-2 text-xs">Details</x-button>
                @endif
            </div>
        </div>
    </div>
</article>
