<x-layouts.app>
<div class="animate-fade-in">
    <x-page-header
        title="Explorer les sondages"
        subtitle="Découvrez et votez sur des sujets qui vous intéressent"
        icon="fa-compass"
        :badge="($polls->total() ?? $polls->count()) . ' sondages'"
    >
        <x-slot:actions>
            <a href="{{ route('polls.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Nouveau sondage
            </a>
        </x-slot:actions>
    </x-page-header>

    @if($polls->isEmpty())
        <div class="card text-center py-16 sm:py-20 animate-slide-up">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary/10 to-secondary/10 flex items-center justify-center mx-auto mb-5">
                <i class="fas fa-poll text-3xl text-primary/40"></i>
            </div>
            <h3 class="text-xl font-bold text-text mb-2">Aucun sondage pour l'instant</h3>
            <p class="text-text-light mb-6 max-w-sm mx-auto text-sm">Soyez le premier à créer un sondage et commencez à collecter des opinions !</p>
            <a href="{{ route('polls.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Créer le premier sondage
            </a>
        </div>
    @else
        <div class="grid gap-4 sm:gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($polls as $poll)
                <article class="card card-hover flex flex-col animate-slide-up" style="animation-delay: {{ $loop->index * 0.04 }}s">
                    <div class="card-body flex flex-col flex-1">
                        <div class="flex items-start justify-between gap-3 mb-4">
                            <h3 class="text-base font-semibold text-text leading-snug line-clamp-2 flex-1">{{ $poll->question }}</h3>
                            <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-poll text-xs text-primary"></i>
                            </div>
                        </div>

                        <p class="text-xs text-text-muted flex items-center gap-1.5 mb-4">
                            <i class="far fa-clock"></i>
                            {{ $poll->created_at->diffForHumans() }}
                        </p>

                        <div class="mb-4">
                            <div class="flex justify-between text-xs text-text-muted mb-1.5">
                                <span>{{ $poll->options->count() }} options</span>
                                <span class="font-medium text-text">{{ $poll->options->sum('votes_count') }} votes</span>
                            </div>
                            <div class="w-full bg-surface-alt rounded-full h-1.5 overflow-hidden">
                                @php $maxVotes = $poll->options->max('votes_count') ?? 0; @endphp
                                <div class="h-full rounded-full bg-gradient-to-r from-primary to-secondary transition-all duration-500"
                                     style="width: {{ $maxVotes > 0 ? min(100, ($poll->options->first()->votes_count / $maxVotes) * 100) : 0 }}%"></div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-1.5 mb-5">
                            @foreach($poll->options->take(3) as $option)
                                <span class="badge badge-primary text-[10px]">
                                    {{ \Illuminate\Support\Str::limit($option->text, 18) }}
                                </span>
                            @endforeach
                            @if($poll->options->count() > 3)
                                <span class="badge bg-surface-alt text-text-muted text-[10px]">+{{ $poll->options->count() - 3 }}</span>
                            @endif
                        </div>

                        <a href="{{ route('polls.show', $poll) }}" class="btn btn-primary w-full mt-auto">
                            Voter
                            <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        @if($polls->hasPages())
            <div class="mt-8 flex justify-center">
                {{ $polls->links() }}
            </div>
        @endif
    @endif
</div>
</x-layouts.app>
