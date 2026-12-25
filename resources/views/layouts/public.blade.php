<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Resmi Politeknik Negeri Banjarmasin')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Politeknik Negeri Banjarmasin (Poliban): profil kampus, program studi vokasi, fasilitas, berita, mitra industri, dan lowongan magang.')">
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
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:px-gutter-md focus:py-2 focus:rounded-full focus:bg-primary focus:text-on-primary focus:font-label focus:text-label-lg">
        Lewati ke konten utama
    </a>

    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -top-24 right-1/4 w-96 h-96 rounded-full bg-primary/10 blur-3xl"></div>
        <div class="absolute bottom-1/4 -left-24 w-80 h-80 rounded-full bg-secondary/15 blur-3xl"></div>
    </div>

    <div class="relative z-10 min-h-screen flex flex-col">
        <x-public.navbar />

        @if (session('status'))
            <div class="max-w-7xl w-full mx-auto px-page-margin pt-gutter-md">
                <div class="p-gutter-md rounded-lg bg-success/10 border border-success/20 text-success font-body text-body-md flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                    {{ session('status') }}
                </div>
            </div>
        @endif

        <main id="konten" class="flex-1 max-w-7xl w-full mx-auto px-page-margin py-gutter-xl flex flex-col gap-section">
            @yield('content')
        </main>

        <x-public.footer />
    </div>
</body>
</html>
