<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Superadmin Panel')</title>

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

<div class="flex">

    {{-- Sidebar --}}
    @include('partials.superadmin.sidebar')

    {{-- Area kanan --}}
    <div class="flex-1 min-h-screen">

        {{-- Topbar --}}
        @include('partials.superadmin.topbar')

        @include('partials.global.system-alerts')
        @include('partials.global.notification-center')
        @include('partials.global.role-assistant-bar')

        {{-- Content --}}
        <main class="p-6">
            @yield('content')
        </main>

        {{-- Footer --}}
        @include('partials.global.footer')

    </div>

</div>

<script>
    function resetSuperadminUiState() {
        document.body.classList.remove('cursor-wait', 'overflow-y-hidden');

        document.querySelectorAll('aside a').forEach(function (link) {
            link.classList.remove('opacity-60', 'pointer-events-none');
        });

        document.querySelectorAll('[id$="-modal"].fixed.inset-0').forEach(function (modal) {
            modal.classList.add('hidden');
        });
    }

    window.addEventListener('pageshow', resetSuperadminUiState);
    document.addEventListener('DOMContentLoaded', resetSuperadminUiState);

    document.addEventListener('click', function (event) {
        var modal = event.target.closest('[id$="-modal"].fixed.inset-0');

        if (modal && event.target === modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-y-hidden');
        }
    });
</script>

@yield('scripts')

</body>
</html>
