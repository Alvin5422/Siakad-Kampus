<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BAAK Panel')</title>

    <script>
        if (
            localStorage.getItem('theme') === 'dark' ||
            (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)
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

    {{-- Sidebar BAAK --}}
    @include('partials.baak.sidebar')

    {{-- Area kanan --}}
    <div class="flex-1 min-h-screen flex flex-col">

        {{-- Topbar BAAK --}}
        @include('partials.baak.topbar')

        @include('partials.global.system-alerts')
        @include('partials.global.notification-center')
        @include('partials.global.role-assistant-bar')

        {{-- Content --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>

        {{-- Footer --}}
        @include('partials.global.footer')

    </div>

</div>

@yield('scripts')

</body>
</html>
