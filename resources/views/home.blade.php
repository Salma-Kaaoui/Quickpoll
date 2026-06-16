<x-layouts.app>
    {{-- Hero full-bleed --}}
    <section class="hero-section relative overflow-hidden -mt-8 sm:-mt-10 mb-16 sm:mb-20">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/10 via-secondary/5 to-accent/10 dark:from-primary/20 dark:via-secondary/10 dark:to-accent/10"></div>
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>

        <div class="relative page-container py-16 sm:py-24 lg:py-28">
            <div class="max-w-3xl mx-auto text-center">
                <div class="hero-animate inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-surface/80 dark:bg-surface/60 backdrop-blur border border-border text-xs font-semibold text-text-light mb-6 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-success animate-pulse-dot"></span>
                    Plateforme de sondages en temps réel
                </div>

                <h1 class="hero-animate text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-text text-balance leading-[1.1] mb-6">
                    Collectez des opinions.
                    <span class="gradient-text">Instantanément.</span>
                </h1>

                <p class="hero-animate text-base sm:text-lg text-text-light max-w-2xl mx-auto text-balance mb-10">
                    Créez des sondages en quelques clics, partagez-les à votre audience et visualisez les résultats en direct avec une interface moderne et intuitive.
                </p>

                <div class="hero-animate flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="{{ route('polls.create') }}" class="btn btn-primary btn-lg group w-full sm:w-auto">
                        <i class="fas fa-plus"></i>
                        Créer un sondage
                        <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="{{ route('polls.index') }}" class="btn btn-secondary btn-lg w-full sm:w-auto">
                        <i class="fas fa-compass"></i>
                        Explorer les sondages
                    </a>
                </div>
            </div>

            {{-- Stats animées --}}
            <div class="hero-animate grid grid-cols-3 gap-4 sm:gap-6 max-w-2xl mx-auto mt-14 sm:mt-16">
                <div class="stat-counter card text-center py-5 sm:py-6">
                    <p class="stat-value text-primary" data-count="{{ $stats['polls'] }}">0</p>
                    <p class="stat-label mt-1">Sondages</p>
                </div>
                <div class="stat-counter card text-center py-5 sm:py-6">
                    <p class="stat-value text-secondary" data-count="{{ $stats['votes'] }}">0</p>
                    <p class="stat-label mt-1">Votes</p>
                </div>
                <div class="stat-counter card text-center py-5 sm:py-6">
                    <p class="stat-value text-accent" data-count="{{ $stats['users'] }}">0</p>
                    <p class="stat-label mt-1">Membres</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="mb-16 sm:mb-20">
        <div class="text-center mb-10 reveal-up">
            <h2 class="text-2xl sm:text-3xl font-bold text-text text-balance">Tout ce dont vous avez besoin</h2>
            <p class="text-text-light mt-2 text-sm sm:text-base">Une expérience complète, du sondage aux analytics</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
            @foreach([
                ['icon' => 'fa-bolt', 'color' => 'from-warm to-secondary', 'title' => 'Votes en temps réel', 'desc' => 'Les résultats se mettent à jour instantanément à chaque vote.'],
                ['icon' => 'fa-chart-pie', 'color' => 'from-accent to-primary', 'title' => 'Analytics visuels', 'desc' => 'Barres de progression, pourcentages et classements clairs.'],
                ['icon' => 'fa-shield-halved', 'color' => 'from-primary to-secondary', 'title' => 'Sécurisé', 'desc' => 'Un vote par utilisateur, protection CSRF et validation Laravel.'],
                ['icon' => 'fa-mobile-screen', 'color' => 'from-secondary to-accent', 'title' => '100% responsive', 'desc' => 'Interface optimisée mobile, tablette et desktop.'],
                ['icon' => 'fa-users', 'color' => 'from-success to-accent', 'title' => 'Multi-rôles', 'desc' => 'Comptes étudiant, entreprise et admin avec dashboards dédiés.'],
                ['icon' => 'fa-wand-magic-sparkles', 'color' => 'from-warm to-accent', 'title' => 'Création rapide', 'desc' => 'Posez votre question, ajoutez vos options, publiez en 30 secondes.'],
            ] as $feature)
                <div class="reveal-up feature-card card card-hover group">
                    <div class="card-body">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br {{ $feature['color'] }} flex items-center justify-center text-white mb-4 shadow-md group-hover:scale-110 transition-transform duration-300">
                            <i class="fas {{ $feature['icon'] }} text-sm"></i>
                        </div>
                        <h3 class="font-semibold text-text mb-2">{{ $feature['title'] }}</h3>
                        <p class="text-sm text-text-light leading-relaxed">{{ $feature['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Sondages populaires --}}
    @if($featuredPolls->isNotEmpty())
        <section class="mb-16 sm:mb-20">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8 reveal-up">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-text">Sondages récents</h2>
                    <p class="text-text-light mt-1 text-sm">Rejoignez la conversation dès maintenant</p>
                </div>
                <a href="{{ route('polls.index') }}" class="btn btn-secondary btn-sm self-start">
                    Voir tout <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                @foreach($featuredPolls as $poll)
                    @php $votes = $poll->options->sum('votes_count'); @endphp
                    <article class="reveal-up poll-preview card card-hover flex flex-col">
                        <div class="card-body flex flex-col flex-1">
                            <div class="flex items-center justify-between mb-3">
                                <span class="badge badge-primary text-[10px]">{{ $poll->options->count() }} options</span>
                                <span class="text-xs text-text-muted">{{ $poll->created_at->diffForHumans() }}</span>
                            </div>
                            <h3 class="font-semibold text-text text-sm sm:text-base leading-snug line-clamp-2 mb-4 flex-1">{{ $poll->question }}</h3>
                            <div class="flex items-center justify-between text-xs text-text-muted mb-4">
                                <span><i class="fas fa-vote-yea text-primary mr-1"></i>{{ $votes }} votes</span>
                            </div>
                            <a href="{{ route('polls.show', $poll) }}" class="btn btn-primary w-full btn-sm">
                                Voter maintenant
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- CTA --}}
    <section class="reveal-up">
        <div class="cta-banner relative overflow-hidden rounded-3xl p-8 sm:p-12 text-center">
            <div class="absolute inset-0 bg-gradient-to-br from-primary via-secondary to-accent opacity-90"></div>
            <div class="absolute inset-0 opacity-20 dark:opacity-10" style="background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.15) 1px, transparent 0); background-size: 24px 24px;"></div>
            <div class="relative">
                <h2 class="text-2xl sm:text-3xl font-bold text-white mb-3 text-balance">Prêt à lancer votre premier sondage ?</h2>
                <p class="text-white/80 mb-8 max-w-lg mx-auto text-sm sm:text-base">Rejoignez des milliers d'utilisateurs qui collectent des avis chaque jour.</p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    @auth
                        <a href="{{ route('polls.create') }}" class="btn bg-white text-primary hover:bg-white/90 shadow-xl btn-lg w-full sm:w-auto">
                            <i class="fas fa-plus"></i> Créer un sondage
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn bg-white text-primary hover:bg-white/90 shadow-xl btn-lg w-full sm:w-auto">
                            <i class="fas fa-user-plus"></i> Commencer gratuitement
                        </a>
                        <a href="{{ route('login') }}" class="btn border-2 border-white/40 text-white hover:bg-white/10 btn-lg w-full sm:w-auto">
                            Se connecter
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
