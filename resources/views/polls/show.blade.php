<x-layouts.app>
<div class="animate-fade-in max-w-3xl mx-auto">
    <x-page-header
        :title="$poll->question"
        :subtitle="'Créé ' . $poll->created_at->diffForHumans()"
        icon="fa-poll"
    >
        <x-slot:actions>
            <span class="badge badge-accent">{{ $totalVotes }} {{ $totalVotes === 1 ? 'vote' : 'votes' }}</span>
        </x-slot:actions>
    </x-page-header>

    @if(!$poll->is_active)
        <x-alert type="warning">Ce sondage n'est plus actif.</x-alert>
    @endif

    <div class="card animate-slide-up mb-5">
        <div class="card-body">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-accent to-primary flex items-center justify-center text-white text-sm">
                    <i class="fas fa-vote-yea"></i>
                </div>
                <div>
                    <h3 class="section-title">Choisissez votre réponse</h3>
                    <p class="text-xs text-text-muted">Sélectionnez une option ci-dessous</p>
                </div>
            </div>

            @if($hasVoted)
                <x-alert type="success">Vous avez déjà voté pour ce sondage.</x-alert>
            @endif

            @if(!$poll->is_active && !$hasVoted)
                <x-alert type="error">Les votes sont fermés pour ce sondage.</x-alert>
            @endif

            <form method="POST" action="{{ route('polls.vote', $poll) }}">
                @csrf

                <div class="space-y-2.5">
                    @foreach($poll->options as $option)
                        <label class="poll-option">
                            <div class="flex items-center gap-4">
                                <input type="radio" name="option_id" value="{{ $option->id }}" class="w-4 h-4 text-primary border-border focus:ring-primary/30" required
                                    @if($hasVoted || !$poll->is_active) disabled @endif>
                                <div class="flex-1 min-w-0">
                                    <p class="font-medium text-text text-sm">{{ $option->text }}</p>
                                    <p class="text-xs text-text-muted mt-0.5">
                                        {{ $option->votes_count }} vote{{ $option->votes_count !== 1 ? 's' : '' }}
                                        — {{ $totalVotes > 0 ? round(($option->votes_count / $totalVotes) * 100, 1) : 0 }}%
                                    </p>
                                </div>
                                <div class="w-20 flex-shrink-0 hidden sm:block">
                                    <div class="w-full bg-surface-alt rounded-full h-1.5 overflow-hidden">
                                        <div class="h-full rounded-full bg-gradient-to-r from-primary to-secondary transition-all duration-500"
                                             style="width: {{ $totalVotes > 0 ? min(100, ($option->votes_count / $totalVotes) * 100) : 0 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="mt-6 pt-5 border-t border-border">
                    @if($poll->is_active && !$hasVoted)
                        <button type="submit" class="btn btn-primary w-full btn-lg">
                            <i class="fas fa-check-circle"></i>
                            Soumettre mon vote
                        </button>
                    @else
                        <a href="{{ route('polls.results', $poll) }}" class="btn btn-gradient w-full btn-lg">
                            <i class="fas fa-chart-bar"></i>
                            Voir les résultats complets
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card animate-slide-up">
        <div class="card-body">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-warm to-secondary flex items-center justify-center text-white text-sm">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <div>
                    <h3 class="section-title">Résultats en direct</h3>
                    <p class="text-xs text-text-muted">Répartition des votes en temps réel</p>
                </div>
            </div>

            <div class="space-y-4">
                @foreach($poll->options->sortByDesc('votes_count') as $option)
                    @php $pct = $totalVotes > 0 ? ($option->votes_count / $totalVotes) * 100 : 0; @endphp
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-6 h-6 rounded-md bg-primary/10 flex items-center justify-center text-xs font-bold text-primary flex-shrink-0">{{ $loop->iteration }}</span>
                                <span class="text-sm font-medium text-text truncate">{{ $option->text }}</span>
                            </div>
                            <span class="text-sm font-semibold text-text ml-3 flex-shrink-0">{{ round($pct, 1) }}%</span>
                        </div>
                        <div class="w-full bg-surface-alt rounded-full h-2 overflow-hidden">
                            <div class="poll-bar-fill h-full rounded-full bg-gradient-to-r from-primary via-secondary to-accent"
                                 data-width="{{ min(100, $pct) }}"
                                 style="width: 0%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
</x-layouts.app>
