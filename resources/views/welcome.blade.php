@extends('layouts.landing')

@section('content')
<div class="rounded-[2rem] bg-white p-12 shadow-[0_28px_80px_-50px_rgba(15,23,42,0.18)] text-center">
    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-purple-600">Simplicity</p>
    <h1 class="mt-6 text-5xl font-bold tracking-tight text-slate-900 sm:text-6xl">Welcome to Simplicity</h1>
    <p class="mx-auto mt-6 max-w-2xl text-xl leading-8 text-slate-600">Organize your life, one task at a time.</p>

    <div class="mt-10 flex flex-col items-center justify-center gap-6 sm:flex-row">
        <!-- Sign In Circle Button -->
        <a href="{{ route('login') }}" 
           class="circle-btn bg-purple-600 text-white shadow-lg transition hover:bg-purple-700">
           Sign In
        </a>

        <!-- Register Circle Button -->
        <a href="{{ route('register') }}" 
           class="circle-btn border border-slate-200 bg-white text-slate-900 shadow-lg transition hover:border-purple-300 hover:text-purple-700">
           Register
        </a>
    </div>
</div>
@endsection
