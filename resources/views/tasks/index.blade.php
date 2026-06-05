@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl space-y-8">
    <div class="flex flex-col gap-4 rounded-[2rem] bg-white/90 p-6 shadow-[0_30px_60px_-40px_rgba(15,23,42,0.25)] sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-orange-500">Task List</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Manage your tasks</h1>
        </div>
        <x-button href="{{ route('tasks.create') }}">Create Task</x-button>
    </div>

    <div class="rounded-[2rem] bg-white/90 p-6 shadow-[0_30px_60px_-40px_rgba(15,23,42,0.25)]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3 flex-wrap">
                <span class="text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">Filter by priority</span>
                <button data-filter="all" class="filter-btn rounded-full border border-slate-200 px-4 py-2 text-sm">All</button>
                <button data-filter="High" class="filter-btn rounded-full border px-4 py-2 text-sm" style="background:#FFECEC;color:#C40000;border-color:#FFC7C7">High</button>
                <button data-filter="Medium" class="filter-btn rounded-full border px-4 py-2 text-sm" style="background:#FFF4E6;color:#FF6600;border-color:#FFE6CC">Medium</button>
                <button data-filter="Low" class="filter-btn rounded-full border px-4 py-2 text-sm" style="background:#ECFFF0;color:#0A9B3B;border-color:#DFF8E6">Low</button>
            </div>
        </div>

        <div class="mt-4 mb-4 flex items-center justify-start">
            <a href="{{ route('tasks.create') }}" class="inline-flex items-center justify-center rounded-full bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-700">Create Task</a>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3" id="tasks-grid">
            @foreach ($tasks as $task)
                <div class="rounded-[1.5rem] bg-white p-6 shadow-sm" data-priority="{{ $task['priority'] }}" data-status="{{ $task['status'] }}">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">{{ $task['title'] }}</h2>
                            <p class="mt-1 text-sm text-slate-500">{{ $task['category'] }}</p>
                        </div>
                        <div>
                            @if($task['priority'] === 'High')
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold" style="background:#FFECEC;color:#C40000">High</span>
                            @elseif($task['priority'] === 'Medium')
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold" style="background:#FFF4E6;color:#FF6600">Medium</span>
                            @else
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold" style="background:#ECFFF0;color:#0A9B3B">Low</span>
                            @endif
                        </div>
                    </div>

                    <div class="mt-5 space-y-3 text-sm text-slate-600">
                        <div><span class="font-semibold uppercase text-xs text-slate-500">Status</span> <span>{{ $task['status'] }}</span></div>
                        <div><span class="font-semibold uppercase text-xs text-slate-500">Deadline</span> <span class="text-slate-900">{{ $task['due'] }}</span></div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('tasks.show', ['id' => $task['id']]) }}" class="inline-flex items-center justify-center rounded-full bg-purple-600 px-4 py-2 text-sm font-semibold text-white">Details</a>
                        <a href="{{ route('tasks.edit', ['id' => $task['id']]) }}" class="inline-flex items-center justify-center rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Edit</a>
                        <form action="{{ route('tasks.destroy', ['id' => $task['id']]) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center rounded-full border border-red-300 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buttons = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('#tasks-grid [data-priority]');
        const urlParams = new URLSearchParams(window.location.search);
        const statusFilter = urlParams.get('status');

        function setActive(btn) {
            buttons.forEach(b => b.classList.remove('ring-2','ring-purple-200'));
            btn.classList.add('ring-2','ring-purple-200');
        }

        function filterCards(priorityFilter, statusFilter) {
            cards.forEach(card => {
                const matchPriority = priorityFilter === 'all' || card.getAttribute('data-priority') === priorityFilter;
                const matchStatus = !statusFilter || card.getAttribute('data-status') === statusFilter;
                card.style.display = matchPriority && matchStatus ? '' : 'none';
            });
        }

        buttons.forEach(btn => {
            btn.addEventListener('click', function () {
                const filter = btn.getAttribute('data-filter');
                setActive(btn);
                filterCards(filter, statusFilter);
            });
        });

        // If status filter from URL, show all priorities but filter by status
        if (statusFilter) {
            filterCards('all', statusFilter);
            const first = document.querySelector('.filter-btn[data-filter="all"]');
            if (first) setActive(first);
        } else {
            const first = document.querySelector('.filter-btn[data-filter="all"]');
            if (first) setActive(first);
        }
    });
</script>
@endsection