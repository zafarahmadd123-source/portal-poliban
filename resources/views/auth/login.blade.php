@extends('layouts.auth')

@section('title', 'Masuk — Portal Admin Politeknik Negeri Banjarmasin')

@section('content')
    <div class="w-full max-w-md flex flex-col gap-gutter-md">
        <div class="flex items-center justify-center gap-gutter-sm">
            <img src="{{ asset('images/poliban-logo.jpg') }}" alt="Logo Politeknik Negeri Banjarmasin" class="w-12 h-12 rounded-full object-contain bg-surface-glass p-0.5 shadow-sm border border-surface-glass">
            <div class="flex flex-col">
                <span class="font-headline text-title-lg text-primary leading-tight">Politenkin Negeri Banjarmasin</span>
                <span class="font-label text-label-md text-on-surface-variant">Portal Admin Terpadu</span>
            </div>
        </div>

        <div class="p-gutter-xl rounded-xl bg-surface-glass/80 backdrop-blur-xl border border-surface-glass shadow-xl flex flex-col gap-gutter-lg">
            <header class="flex flex-col gap-gutter-xs">
                <span class="self-start inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container border border-secondary/30 font-label text-label-sm">
                    <span class="material-symbols-outlined text-label-md" aria-hidden="true">lock</span>
                    Akses Terbatas
                </span>
                <h1 class="font-headline text-headline-lg text-primary">Masuk ke Portal Admin</h1>
                <p class="font-body text-body-md text-on-surface-variant">Gunakan akun admin atau editor yang telah terdaftar untuk mengelola konten portal.</p>
            </header>

            @isset($throttleMessage)
                <div role="alert" class="p-gutter-md rounded-md bg-error/10 border border-error/30 text-error font-body text-body-md flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-lg mt-0.5" aria-hidden="true">error</span>
                    <span>{{ $throttleMessage }}</span>
                </div>
            @endisset

            @if ($errors->any())
                <div role="alert" class="p-gutter-md rounded-md bg-error/10 border border-error/30 text-error font-body text-body-md flex items-start gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-lg mt-0.5" aria-hidden="true">error</span>
                    <ul class="flex flex-col gap-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-gutter-md">
                @csrf

                <div class="flex flex-col gap-gutter-xs">
                    <label for="email" class="font-label text-label-md text-on-surface-variant">Email</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline text-title-lg" aria-hidden="true">mail</span>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nama@poliban.ac.id"
                            class="w-full pl-12 pr-gutter-md py-3 rounded-md bg-surface-glass/85 border border-surface-glass focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 font-body text-body-md text-on-surface placeholder:text-outline"
                        >
                    </div>
                </div>

                <div class="flex flex-col gap-gutter-xs">
                    <label for="password" class="font-label text-label-md text-on-surface-variant">Password</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline text-title-lg" aria-hidden="true">key</span>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full pl-12 pr-gutter-md py-3 rounded-md bg-surface-glass/85 border border-surface-glass focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 font-body text-body-md text-on-surface placeholder:text-outline"
                        >
                    </div>
                </div>

                <label for="remember" class="inline-flex items-center gap-gutter-sm font-body text-body-md text-on-surface-variant">
                    <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember')) class="w-4 h-4 rounded-sm border-outline-variant text-primary focus:ring-primary/30">
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-primary text-on-primary shadow-md hover:bg-primary-hover active:scale-95 transition-transform duration-150">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                    <span class="font-label text-label-lg">Masuk ke Portal</span>
                </button>
            </form>

            <p class="font-body text-body-md text-on-surface-variant text-center">
                Tidak ada registrasi publik. Akun dikelola oleh administrator.
            </p>
        </div>

        <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-gutter-xs font-label text-label-md text-primary hover:underline">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            Kembali ke beranda
        </a>
    </div>
@endsection
