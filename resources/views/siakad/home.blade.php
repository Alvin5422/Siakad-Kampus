<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gateway SIAKAD STIKS-TAM</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-white">

    @include('siakad.partials.layout.navbar')

    @include('siakad.partials.sections.hero')

    @include('siakad.partials.sections.fitur')

    @include('siakad.partials.sections.portal-role')

    @include('siakad.partials.sections.cta-login')

    @include('siakad.partials.layout.footer')

</body>
</html>