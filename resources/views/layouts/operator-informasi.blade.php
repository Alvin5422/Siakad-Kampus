<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Operator Informasi')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 dark:bg-slate-950">
    <div class="flex min-h-screen">
        @include('partials.operator_informasi.sidebar')
        <div class="flex-1">
            @include('partials.global.system-alerts')
            @include('partials.global.role-assistant-bar')
            <main class="p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
