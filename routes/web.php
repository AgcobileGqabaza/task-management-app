<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');

    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    });

    Route::view('/register', 'auth.register')->name('register');

    Route::post('/register', function (Request $request) {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    });
});

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->middleware('auth')->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $tasks = session('tasks', []);
        $total = count($tasks);
        $completed = count(array_filter($tasks, fn($t) => ($t['status'] ?? '') === 'Completed'));
        $pending = count(array_filter($tasks, fn($t) => ($t['status'] ?? '') === 'Pending'));
        $inprogress = count(array_filter($tasks, fn($t) => ($t['status'] ?? '') === 'In Progress'));

        $recentTasks = array_slice(array_reverse($tasks), 0, 3);

        return view('dashboard', compact('recentTasks', 'total', 'completed', 'pending', 'inprogress'));
    })->name('dashboard');

    Route::view('/profile', 'profile')->name('profile');

    Route::get('/tasks', function (Request $request) {
        $all = session('tasks', []);
        $status = $request->query('status');
        $tasks = $all;
        if ($status) {
            $tasks = array_values(array_filter($all, fn($t) => ($t['status'] ?? '') === $status));
        }

        return view('tasks.index', compact('tasks'));
    })->name('tasks.index');

    Route::get('/tasks/search', function (Request $request) {
        $q = trim((string) $request->query('q', ''));

        if ($q === '') {
            return redirect()->back();
        }

        $tasks = session('tasks', []);

        // numeric id match
        if (is_numeric($q)) {
            foreach ($tasks as $task) {
                if ((string) ($task['id'] ?? '') === (string) $q) {
                    return redirect()->route('tasks.show', ['id' => $task['id']]);
                }
            }
        }

        // title substring match (case-insensitive)
        foreach ($tasks as $task) {
            if (!empty($task['title']) && stripos($task['title'], $q) !== false) {
                return redirect()->route('tasks.show', ['id' => $task['id']]);
            }
        }

        return redirect()->back()->with('status', 'No matching task found.');
    })->name('tasks.search');

    Route::get('/tasks/create', function () {
        return view('tasks.form', ['mode' => 'create']);
    })->name('tasks.create');

    Route::post('/tasks', function (Request $request) {
        $data = $request->validate([
            'title' => ['nullable','string','max:255'],
            'description' => ['nullable','string'],
            'category' => ['nullable','string'],
            'priority' => ['nullable','string'],
            'due' => ['nullable','date'],
            'status' => ['nullable','string'],
        ]);

        $tasks = session('tasks', []);
        $next = session('next_task_id', 1);

        $task = array_merge(['id' => $next, 'title' => $data['title'] ?? '', 'description' => $data['description'] ?? '', 'category' => $data['category'] ?? '', 'priority' => $data['priority'] ?? 'Low', 'due' => $data['due'] ?? '', 'status' => $data['status'] ?? 'Pending'], []);

        $tasks[] = $task;
        session(['tasks' => $tasks, 'next_task_id' => $next + 1]);

        return redirect()->route('tasks.index');
    })->name('tasks.store');

    Route::get('/tasks/{id}/edit', function ($id) {
        $tasks = session('tasks', []);
        $task = null;
        foreach ($tasks as $t) { if (($t['id'] ?? null) == $id) { $task = $t; break; } }
        if (!$task) abort(404);

        return view('tasks.form', ['mode' => 'edit', 'task' => $task]);
    })->name('tasks.edit');

    Route::put('/tasks/{id}', function (Request $request, $id) {
        $data = $request->validate([
            'title' => ['nullable','string','max:255'],
            'description' => ['nullable','string'],
            'category' => ['nullable','string'],
            'priority' => ['nullable','string'],
            'due' => ['nullable','date'],
            'status' => ['nullable','string'],
        ]);

        $tasks = session('tasks', []);
        foreach ($tasks as &$t) {
            if (($t['id'] ?? null) == $id) {
                $t['title'] = $data['title'] ?? $t['title'];
                $t['description'] = $data['description'] ?? $t['description'];
                $t['category'] = $data['category'] ?? $t['category'];
                $t['priority'] = $data['priority'] ?? $t['priority'];
                $t['due'] = $data['due'] ?? $t['due'];
                $t['status'] = $data['status'] ?? $t['status'];
                break;
            }
        }
        unset($t);
        session(['tasks' => $tasks]);

        return redirect()->route('tasks.index');
    })->name('tasks.update');

    Route::post('/tasks/{id}/delete', function ($id) {
        $tasks = session('tasks', []);
        $tasks = array_values(array_filter($tasks, fn($t) => ($t['id'] ?? null) != $id));
        session(['tasks' => $tasks]);
        return redirect()->route('tasks.index');
    })->name('tasks.destroy');

    Route::get('/tasks/{id}', function ($id) {
        $tasks = session('tasks', []);
        $task = null;
        foreach ($tasks as $t) { if (($t['id'] ?? null) == $id) { $task = $t; break; } }
        if (!$task) abort(404);

        return view('tasks.show', compact('task'));
    })->name('tasks.show');
});