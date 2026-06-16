<x-layouts.app>
<div class="animate-fade-in max-w-4xl mx-auto">
    <x-page-header
        title="Résultats du sondage"
        :subtitle="$poll->question"
        icon="fa-chart-pie"
    >
        <x-slot:actions>
            <span class="badge badge-primary">{{ $totalVotes }} votes au total</span>
        </x-slot:actions>
    </x-page-header>

    <div class="card animate-slide-up mb-5">
        <div class="card-body">
            <div class="space-y-5">
                @foreach($poll->options->sortByDesc('votes_count') as $option)
                    @php
                        $pct = $totalVotes > 0 ? ($option->votes_count / $totalVotes) * 100 : 0;
                        $gradients = ['from-primary to-secondary', 'from-accent to-primary', 'from-warm to-secondary', 'from-secondary to-accent'];
                        $gradient = $gradients[$loop->index % count($gradients)];
                    @endphp
                    <div class="animate-slide-up" style="animation-delay: {{ $loop->index * 0.06 }}s">
                        <div class="flex items-center justify-between mb-2 gap-4">
                            <div class="flex items-center gap-3 min-w-0 flex-1">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br {{ $gradient }} flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                    {{ $loop->iteration }}
                                </div>
                                <span class="font-semibold text-text text-sm sm:text-base truncate">{{ $option->text }}</span>
                            </div>
                            <div class="flex items-center gap-3 flex-shrink-0">
                                <div class="text-right">
                                    <p class="text-lg font-bold text-text">{{ $option->votes_count }}</p>
                                    <p class="text-[10px] text-text-muted">votes</p>
                                </div>
                                <span class="text-sm font-bold text-primary w-12 text-right">{{ round($pct, 1) }}%</span>
                            </div>
                        </div>
                        <div class="w-full bg-surface-alt rounded-full h-2.5 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r {{ $gradient }} transition-all duration-700"
                                 style="width: {{ min(100, $pct) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($totalVotes === 0)
                <div class="text-center py-12">
                    <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-bar text-2xl text-primary/30"></i>
                    </div>
                    <p class="text-text-muted text-sm">Aucun vote pour l'instant. Soyez le premier !</p>
                </div>
            @endif
        </div>
    </div>

    <div class="card animate-slide-up mb-6">
        <div class="card-body">
            <h3 class="section-title mb-4">Résumé</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="p-4 rounded-xl bg-surface-alt border border-border">
                    <p class="text-xs text-text-muted mb-1">Créé le</p>
                    <p class="font-semibold text-text text-sm">{{ $poll->created_at->format('d M Y') }}</p>
                </div>
                <div class="p-4 rounded-xl bg-surface-alt border border-border">
                    <p class="text-xs text-text-muted mb-1">Statut</p>
                    <span class="badge {{ $poll->is_active ? 'badge-success' : 'badge-danger' }}">
                        {{ $poll->is_active ? 'Actif' : 'Fermé' }}
                    </span>
                </div>
                <div class="p-4 rounded-xl bg-surface-alt border border-border">
                    <p class="text-xs text-text-muted mb-1">Options</p>
                    <p class="font-semibold text-text text-sm">{{ $poll->options->count() }}</p>
                </div>
                <div class="p-4 rounded-xl bg-surface-alt border border-border">
                    <p class="text-xs text-text-muted mb-1">Total votes</p>
                    <p class="font-semibold text-text text-sm">{{ $totalVotes }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-center">
        <a href="{{ route('polls.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Retour aux sondages
        </a>
    </div>
</div>
</x-layouts.app>
