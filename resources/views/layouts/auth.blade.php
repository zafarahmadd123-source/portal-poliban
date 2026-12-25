<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Admin — Politeknik Negeri Banjarmasin')</title>
    <meta name="description" content="Portal admin Politeknik Negeri Banjarmasin.">
    <link rel="icon" href="{{ asset('images/poliban-logo.jpg') }}" type="image/jpeg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-linear-to-br from-canvas-start via-surface-container-low to-canvas-end text-on-surface font-body antialiased relative overflow-x-hidden">
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -top-24 right-1/4 w-96 h-96 rounded-full bg-primary/10 blur-3xl"></div>
        <div class="absolute bottom-1/4 -left-24 w-80 h-80 rounded-full bg-secondary/15 blur-3xl"></div>
    </div>

    <main class="relative z-10 min-h-screen flex items-center justify-center px-page-margin py-gutter-xl">
        @yield('content')
    </main>
</body>
</html>
