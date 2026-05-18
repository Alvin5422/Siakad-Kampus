<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Dosen')</title>

    {{-- Theme loader --}}
    <script>
        if (
            localStorage.getItem('theme') === 'dark' ||
            (!localStorage.getItem('theme') &&
                window.matchMedia('(prefers-color-scheme: dark)').matches)
        ) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 dark:bg-slate-950 min-h-screen transition-colors duration-300">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    @include('partials.dosen.sidebar')

    {{-- Area kanan --}}
    <div class="flex-1 min-h-screen flex flex-col min-w-0">

        {{-- Topbar --}}
        @include('partials.dosen.topbar')

        @include('partials.global.system-alerts')
        @include('partials.global.notification-center')
        @include('partials.global.role-assistant-bar')

        {{-- Content --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>

        {{-- Footer --}}
        @include('partials.dosen.footer')

    </div>

</div>

{{-- Scripts --}}
@include('partials.dosen.scripts')

@stack('scripts')

</body>
</html>
