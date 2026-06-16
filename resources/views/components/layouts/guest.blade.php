<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'QuickPoll' }} — Connexion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        (function () {
            const stored = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (stored === 'dark' || (!stored && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen font-sans flex transition-colors duration-300">
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-primary via-secondary to-accent p-12 flex-col justify-between">
        <div class="absolute inset-0 opacity-10">
            <div class="orb orb-1 !opacity-30"></div>
            <div class="orb orb-2 !opacity-20"></div>
        </div>
        <div class="relative flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur flex items-center justify-center text-white">
                    <i class="fas fa-poll"></i>
                </div>
                <span class="text-xl font-bold text-white">QuickPoll</span>
            </a>
            <x-theme-toggle class="!border-white/20 !text-white/80 hover:!text-white hover:!bg-white/10" />
        </div>
        <div class="relative space-y-6">
            <h2 class="text-4xl font-bold text-white leading-tight text-balance">
                La plateforme moderne pour vos sondages
            </h2>
            <p class="text-white/80 text-lg max-w-md">
                Créez des sondages en quelques secondes, collectez les votes en temps réel et visualisez les résultats instantanément.
            </p>
            <div class="flex flex-wrap gap-3">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 text-white text-sm backdrop-blur">
                    <i class="fas fa-bolt text-xs"></i> Temps réel
                </span>
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 text-white text-sm backdrop-blur">
                    <i class="fas fa-chart-pie text-xs"></i> Analytics
                </span>
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 text-white text-sm backdrop-blur">
                    <i class="fas fa-shield-halved text-xs"></i> Sécurisé
                </span>
            </div>
        </div>
        <p class="relative text-white/50 text-sm">&copy; {{ date('Y') }} QuickPoll</p>
    </div>

    <div class="flex-1 flex flex-col bg-background">
        <div class="lg:hidden flex items-center justify-between p-4 border-b border-border">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white shadow-lg shadow-primary/25">
                    <i class="fas fa-poll"></i>
                </div>
                <span class="text-lg font-bold gradient-text">QuickPoll</span>
            </a>
            <x-theme-toggle />
        </div>

        <div class="flex-1 flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-md animate-fade-in">
                <div class="card shadow-lg shadow-primary/5 dark:shadow-none">
                    <div class="card-body sm:p-8">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireScripts
</body>
</html>
