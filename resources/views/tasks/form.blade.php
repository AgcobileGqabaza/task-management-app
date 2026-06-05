@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl rounded-[2rem] bg-white/90 p-8 shadow-[0_30px_60px_-40px_rgba(15,23,42,0.25)]">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">Task {{ ucfirst($mode) }}</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">{{ $mode === 'edit' ? 'Edit task' : 'Create a new task' }}</h1>
            <x-button href="{{ route('tasks.index') }}" variant="secondary" class="mt-4 pl-4">Back to list</x-button>
        </div>
    </div>

    @if($mode === 'create')
        <form action="{{ route('tasks.store') }}" method="POST" class="mt-8 space-y-6">
            @csrf
    @else
        <form action="{{ route('tasks.update', ['id' => $task['id']]) }}" method="POST" class="mt-8 space-y-6">
            @csrf
            @method('PUT')
    @endif
        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="title" class="block text-sm font-medium text-slate-700">Task title</label>
                <input id="title" name="title" type="text" required value="{{ $task['title'] ?? '' }}" class="mt-2 w-full rounded-[1.5rem] border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-slate-900" />
            </div>
            @if($mode !== 'edit')
            <div>
                <label for="category" class="block text-sm font-medium text-slate-700">Category</label>
                <select id="category" name="category" class="mt-2 w-full rounded-[1.5rem] border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-slate-900">
                    @foreach (['Development', 'Marketing', 'Design'] as $category)
                        <option value="{{ $category }}" {{ (isset($task['category']) && $task['category'] === $category) ? 'selected' : '' }}>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            @endif
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
            <textarea id="description" name="description" rows="5" class="mt-2 w-full rounded-[1.5rem] border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-slate-900">{{ $task['description'] ?? '' }}</textarea>
        </div>

        <div class="grid gap-6 sm:grid-cols-3">
            <div>
                <label for="due" class="block text-sm font-medium text-slate-700">Due date</label>
                <input id="due" name="due" type="date" value="{{ $task['due'] ?? '' }}" class="mt-2 w-full rounded-[1.5rem] border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-slate-900" />
            </div>
            <div>
                <label for="priority" class="block text-sm font-medium text-slate-700">Priority</label>
                <select id="priority" name="priority" class="mt-2 w-full rounded-[1.5rem] border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-slate-900">
                    @foreach (['Low', 'Medium', 'High'] as $priority)
                        <option value="{{ $priority }}" {{ (isset($task['priority']) && $task['priority'] === $priority) ? 'selected' : '' }}>{{ $priority }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
                <select id="status" name="status" class="mt-2 w-full rounded-[1.5rem] border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-slate-900">
                    @foreach (['Pending', 'In Progress', 'Completed'] as $status)
                        <option value="{{ $status }}" {{ (isset($task['status']) && $task['status'] === $status) ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
            <x-button href="{{ route('tasks.index') }}" variant="secondary" class="px-3 py-2 text-sm">Cancel</x-button>
            <x-button type="submit">{{ $mode === 'edit' ? 'Update task' : 'Done' }}</x-button>
        </div>
    </form>
</div>
@endsection
