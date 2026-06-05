<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Simplicity') }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[color:var(--color-background)] text-slate-900 antialiased">
        <div class="min-h-screen flex flex-col">
            @include('partials.navbar')

            <div class="flex flex-1 flex-col lg:flex-row">
                @auth
                    @include('partials.sidebar')
                @endauth

                <main class="flex-1 p-4 sm:p-6 lg:p-8">
                    @yield('content')
                </main>
            </div>

            @include('partials.footer')
        </div>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </body>
</html>
