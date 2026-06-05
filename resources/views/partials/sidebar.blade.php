<aside class="hidden w-72 shrink-0 bg-white/90 p-6 shadow-soft lg:block">
    <?php $active = Route::currentRouteName(); ?>
    <div class="space-y-8">
        <div class="space-y-4">
            <div class="text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">Workspace</div>
            <a href="{{ route('dashboard') }}" class="block rounded-3xl px-4 py-3 text-sm font-semibold {{ $active === 'dashboard' ? 'bg-purple-600 text-white' : 'text-slate-700 bg-slate-50 hover:bg-slate-100' }}"> <i class="fas fa-chart-pie mr-3"></i> Dashboard</a>
            <a href="{{ route('tasks.index') }}" class="block rounded-3xl px-4 py-3 text-sm font-semibold {{ $active === 'tasks.index' ? 'bg-purple-600 text-white' : 'text-slate-700 bg-slate-50 hover:bg-slate-100' }}"> <i class="fas fa-clipboard-list mr-3"></i> Tasks</a>
            @if (Route::has('categories'))
                <a href="{{ route('categories') }}" class="block rounded-3xl px-4 py-3 text-sm font-semibold {{ $active === 'categories' ? 'bg-purple-600 text-white' : 'text-slate-700 bg-slate-50 hover:bg-slate-100' }}"> <i class="fas fa-tags mr-3"></i> Categories</a>
            @endif
            @if (Route::has('calendar'))
                <a href="{{ route('calendar') }}" class="block rounded-3xl px-4 py-3 text-sm font-semibold {{ $active === 'calendar' ? 'bg-purple-600 text-white' : 'text-slate-700 bg-slate-50 hover:bg-slate-100' }}"> <i class="fas fa-calendar-alt mr-3"></i> Calendar</a>
            @endif
            <a href="{{ route('profile') }}" class="block rounded-3xl px-4 py-3 text-sm font-semibold {{ $active === 'profile' ? 'bg-purple-600 text-white' : 'text-slate-700 bg-slate-50 hover:bg-slate-100' }}"> <i class="fas fa-user mr-3"></i> Profile</a>
            @if (Route::has('settings'))
                <a href="{{ route('settings') }}" class="block rounded-3xl px-4 py-3 text-sm font-semibold {{ $active === 'settings' ? 'bg-purple-600 text-white' : 'text-slate-700 bg-slate-50 hover:bg-slate-100' }}"> <i class="fas fa-cog mr-3"></i> Settings</a>
            @endif
        </div>

        <div class="rounded-3xl bg-slate-50 p-4">
            <div class="text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">Status</div>
            <div class="mt-4 flex flex-col gap-2">
                <a href="{{ route('tasks.index', ['status' => 'Completed']) }}" class="block rounded-2xl bg-white px-3 py-3 text-sm font-semibold text-slate-700 shadow-sm hover:bg-emerald-50 hover:text-emerald-700 transition">
                    <i class="fas fa-check-circle mr-2 text-emerald-600"></i>Completed
                </a>
                <a href="{{ route('tasks.index', ['status' => 'In Progress']) }}" class="block rounded-2xl bg-white px-3 py-3 text-sm font-semibold text-slate-700 shadow-sm hover:bg-blue-50 hover:text-blue-700 transition">
                    <i class="fas fa-spinner mr-2 text-blue-600"></i>In Progress
                </a>
                <a href="{{ route('tasks.index', ['status' => 'Pending']) }}" class="block rounded-2xl bg-white px-3 py-3 text-sm font-semibold text-slate-700 shadow-sm hover:bg-amber-50 hover:text-amber-700 transition">
                    <i class="fas fa-clock mr-2 text-amber-600"></i>Pending
                </a>
            </div>
        </div>
    </div>
</aside>
