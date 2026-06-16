<x-layouts.app>
<div class="animate-fade-in">
    <x-page-header
        title="Tableau de bord entreprise"
        subtitle="Gérez les sondages de votre organisation"
        icon="fa-building"
    >
        <x-slot:actions>
            <a href="{{ route('polls.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Créer
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <x-stat-card label="Sondages" :value="$pollsCount ?? 0" icon="fa-poll" color="primary" />
        <x-stat-card label="Réponses totales" :value="$totalVotes ?? 0" icon="fa-users" color="accent" />
        <x-stat-card label="Sondages actifs" :value="$activePollsCount ?? 0" icon="fa-bolt" color="warm" />
    </div>

    <div class="card">
        <div class="card-body">
            <h3 class="section-title mb-4">Vos sondages</h3>

            @if(isset($userPolls) && $userPolls->count() > 0)
                <div class="space-y-2">
                    @foreach($userPolls as $poll)
                        <div class="flex items-center justify-between p-4 rounded-xl border border-border hover:border-primary/30 hover:bg-primary/[0.02] transition-all gap-4">
                            <div class="min-w-0 flex-1">
                                <h4 class="font-medium text-text text-sm truncate">{{ $poll->question }}</h4>
                                <div class="flex items-center gap-3 mt-1.5 text-xs text-text-muted">
                                    <span>{{ $poll->options->count() }} options</span>
                                    <span>{{ $poll->options->sum('votes_count') }} votes</span>
                                    <span class="badge {{ $poll->is_active ? 'badge-success' : 'badge-danger' }} text-[10px]">
                                        {{ $poll->is_active ? 'Actif' : 'Fermé' }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <a href="{{ route('polls.show', $poll) }}" class="btn btn-ghost btn-sm">Voir</a>
                                <a href="{{ route('polls.results', $poll) }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-chart-bar"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10">
                    <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-poll text-2xl text-primary/30"></i>
                    </div>
                    <p class="text-text-muted text-sm mb-4">Aucun sondage créé pour l'instant</p>
                    <a href="{{ route('polls.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Créer un sondage
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
</x-layouts.app>
