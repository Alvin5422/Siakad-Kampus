<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $campusName }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-800">

    @include('kampus.partials.layout.navbar')

    @include('kampus.partials.sections.hero')

    @include('kampus.partials.sections.tentang')

    @include('kampus.partials.sections.program-studi')

    @include('kampus.partials.sections.statistik')

    @include('kampus.partials.sections.pengumuman')

    @include('kampus.partials.sections.berita')

    @include('kampus.partials.sections.galeri')

    @include('kampus.partials.sections.cta-siakad')

    @include('kampus.partials.layout.footer')

</body>
</html>
