@extends('layouts.auth')

@section('content')
<div class="rounded-[2rem] bg-white p-8 shadow-[0_30px_60px_-40px_rgba(15,23,42,0.25)]">
    <div class="mb-8 text-center">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-purple-600">Simplicity</p>
        <h1 class="mt-4 text-3xl font-bold text-slate-900">Create your Simplicity account</h1>
        <p class="mt-2 text-sm text-slate-600">Register and start managing tasks in a clean, calm workspace.</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-[1.5rem] bg-rose-50 p-4 text-sm text-rose-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700">Full Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required class="mt-2 w-full rounded-[1.5rem] border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100" />
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-[1.5rem] border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
            <input id="password" name="password" type="password" required class="mt-2 w-full rounded-[1.5rem] border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-2 w-full rounded-[1.5rem] border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100" />
        </div>

        <button type="submit" class="w-full rounded-full bg-purple-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-purple-700">Done</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">Already registered? <a href="{{ route('login') }}" class="font-semibold text-purple-600 hover:underline">Login here</a>.</p>
</div>
@endsection
