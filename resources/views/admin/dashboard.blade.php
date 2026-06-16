<x-layouts.app>
<div class="animate-fade-in">
    <x-page-header
        title="Administration"
        subtitle="Vue d'ensemble de la plateforme"
        icon="fa-shield-halved"
    />

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <x-stat-card label="Utilisateurs" :value="$totalUsers ?? 0" icon="fa-users" color="primary" />
        <x-stat-card label="Sondages" :value="$totalPolls ?? 0" icon="fa-poll" color="accent" />
        <x-stat-card label="Votes totaux" :value="$totalVotes ?? 0" icon="fa-chart-bar" color="warm" />
        <x-stat-card label="Actifs" :value="$activePolls ?? 0" icon="fa-bolt" color="success" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="card">
            <div class="card-body">
                <h3 class="section-title mb-4">Utilisateurs récents</h3>
                @if(isset($recentUsers) && $recentUsers->count() > 0)
                    <div class="space-y-2">
                        @foreach($recentUsers as $user)
                            <div class="flex items-center justify-between p-3 rounded-xl border border-border gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                        {{ strtoupper($user->name[0]) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-medium text-text text-sm truncate">{{ $user->name }}</p>
                                        <p class="text-xs text-text-muted truncate">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    <span class="badge badge-primary text-[10px]">{{ $user->role }}</span>
                                    <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }} text-[10px]">
                                        {{ $user->is_active ? 'Actif' : 'Inactif' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-text-muted text-sm text-center py-8">Aucun utilisateur</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h3 class="section-title mb-4">Sondages récents</h3>
                @if(isset($recentPolls) && $recentPolls->count() > 0)
                    <div class="space-y-2">
                        @foreach($recentPolls as $poll)
                            <div class="flex items-center justify-between p-3 rounded-xl border border-border gap-3">
                                <div class="min-w-0 flex-1">
                                    <p class="font-medium text-text text-sm truncate">{{ $poll->question }}</p>
                                    <p class="text-xs text-text-muted">par {{ $poll->user->name ?? 'Inconnu' }}</p>
                                </div>
                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <span class="badge {{ $poll->is_active ? 'badge-success' : 'badge-danger' }} text-[10px]">
                                        {{ $poll->is_active ? 'Actif' : 'Fermé' }}
                                    </span>
                                    <span class="text-xs text-text-muted font-medium">{{ $poll->options->sum('votes_count') }} votes</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-text-muted text-sm text-center py-8">Aucun sondage</p>
                @endif
            </div>
        </div>
    </div>
</div>
</x-layouts.app>
