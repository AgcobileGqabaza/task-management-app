<header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/95 backdrop-blur-sm shadow-sm">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-xl font-semibold tracking-tight text-slate-900">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-3xl bg-gradient-to-br from-purple-500 to-indigo-500 text-white shadow-lg">S</span>
                <span class="hidden sm:inline">Simplicity</span>
            </a>
        </div>

        @auth
        <div class="hidden flex-1 items-center gap-3 sm:flex">
            <form action="{{ route('tasks.search') }}" method="GET" class="relative flex-1 max-w-3xl">
                <input name="q" type="search" placeholder="Search tasks, categories..." class="w-full rounded-full border border-slate-200 bg-slate-100 py-3 pl-4 pr-12 text-sm text-slate-700 outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100" />
                <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 inline-flex h-8 w-8 items-center justify-center rounded-full bg-transparent text-slate-600 hover:text-slate-800">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
        @endauth

        <div class="flex items-center gap-2">
            {{-- notifications removed as requested --}}

            @guest
                <a href="{{ route('login') }}" class="inline-flex h-11 items-center justify-center rounded-full border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 hover:bg-slate-100">Sign in</a>
                <a href="{{ route('register') }}" class="inline-flex h-11 items-center justify-center rounded-full bg-purple-600 px-4 text-sm font-semibold text-white shadow-sm hover:bg-purple-700">Register</a>
            @else
                <form method="POST" action="{{ route('logout') }}" class="inline-flex">
                    @csrf
                    <button type="submit" class="inline-flex h-11 items-center justify-center rounded-full border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 hover:bg-slate-100">Logout</button>
                </form>
            @endguest
        </div>
    </div>
</header>
