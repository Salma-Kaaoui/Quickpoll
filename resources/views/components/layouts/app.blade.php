<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-layouts.head />
</head>
<body class="min-h-screen flex flex-col font-sans">
    <nav class="sticky top-0 z-50 bg-surface/80 dark:bg-surface/90 backdrop-blur-xl border-b border-border/60 transition-colors duration-300">
        <div class="page-container">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-sm shadow-md shadow-primary/25 group-hover:scale-105 transition-transform">
                        <i class="fas fa-poll"></i>
                    </div>
                    <span class="text-lg font-bold gradient-text hidden sm:block">QuickPoll</span>
                </a>

                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'nav-link-active' : '' }}">
                        <i class="fas fa-house mr-1.5 text-xs"></i>Accueil
                    </a>
                    <a href="{{ route('polls.index') }}" class="nav-link {{ request()->routeIs('polls.index') ? 'nav-link-active' : '' }}">
                        <i class="fas fa-compass mr-1.5 text-xs"></i>Explorer
                    </a>
                    <a href="{{ route('polls.create') }}" class="nav-link {{ request()->routeIs('polls.create') ? 'nav-link-active' : '' }}">
                        <i class="fas fa-plus mr-1.5 text-xs"></i>Créer
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}">
                            <i class="fas fa-gauge-high mr-1.5 text-xs"></i>Dashboard
                        </a>
                    @endauth
                </div>

                <div class="flex items-center gap-2">
                    <x-theme-toggle />

                    <a href="{{ route('polls.create') }}" class="btn btn-primary btn-sm md:hidden">
                        <i class="fas fa-plus"></i>
                    </a>

                    @auth
                        <div class="relative" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open" type="button" class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-xl border border-border hover:border-primary/30 hover:bg-surface-alt transition-all">
                                <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="text-sm font-medium text-text hidden sm:block max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down text-[10px] text-text-muted"></i>
                            </button>
                            <div x-show="open" x-cloak x-transition class="absolute right-0 mt-2 w-52 bg-surface rounded-xl shadow-xl border border-border py-1.5 z-50">
                                <div class="px-4 py-2 border-b border-border">
                                    <p class="text-sm font-semibold text-text truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-text-muted truncate">{{ auth()->user()->email }}</p>
                                </div>
                                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-text-light hover:bg-surface-alt hover:text-text transition-colors">
                                    <i class="fas fa-gauge-high w-4 text-center text-xs"></i>Tableau de bord
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-danger hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors">
                                        <i class="fas fa-right-from-bracket w-4 text-center text-xs"></i>Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-ghost btn-sm hidden sm:inline-flex">Connexion</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">S'inscrire</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1 page-container py-8 sm:py-10">
        @if(session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif

        @if(session('error'))
            <x-alert type="error">{{ session('error') }}</x-alert>
        @endif

        {{ $slot }}
    </main>

    <footer class="border-t border-border bg-surface/60 dark:bg-surface/40 mt-auto transition-colors duration-300">
        <div class="page-container py-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-xs">
                        <i class="fas fa-poll"></i>
                    </div>
                    <span class="text-sm font-semibold text-text">QuickPoll</span>
                    <span class="text-sm text-text-muted hidden sm:inline">— Créez, votez, analysez.</span>
                </div>
                <div class="flex items-center gap-4 text-sm text-text-muted">
                    <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Accueil</a>
                    <a href="{{ route('polls.index') }}" class="hover:text-primary transition-colors">Sondages</a>
                    <a href="{{ route('polls.create') }}" class="hover:text-primary transition-colors">Créer</a>
                </div>
            </div>
            <p class="text-center sm:text-left text-xs text-text-muted mt-4">&copy; {{ date('Y') }} QuickPoll. Tous droits réservés.</p>
        </div>
    </footer>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireScripts
</body>
</html>
