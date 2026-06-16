<div>
    @if ($polls->isEmpty())
        <div class="text-center py-20">
            <svg class="w-16 h-16 mx-auto text-zinc-300 dark:text-zinc-700 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <h2 class="text-2xl font-semibold mb-2">Aucun sondage pour l'instant</h2>
            <p class="text-zinc-500 dark:text-zinc-400 mb-8">Soyez le premier à créer un sondage !</p>
            <a href="{{ route('polls.create') }}"
               class="inline-flex items-center gap-2 bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 px-6 py-3 rounded-full text-sm font-medium hover:scale-105 active:scale-95 transition-transform">
                Créer un sondage
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($polls as $poll)
                <a href="{{ route('polls.show', $poll) }}"
                   class="block p-6 border border-zinc-200 dark:border-zinc-800 rounded-2xl hover:border-zinc-400 dark:hover:border-zinc-600 hover:shadow-lg transition-all duration-200 group">
                    <h3 class="text-lg font-medium mb-3 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                        {{ $poll->question }}
                    </h3>
                    <div class="flex items-center gap-4 text-sm text-zinc-500 dark:text-zinc-400">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/>
                            </svg>
                            {{ $poll->total_votes }} {{ Str::plural('vote', $poll->total_votes) }}
                        </span>
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                            </svg>
                            {{ $poll->options->count() }} options
                        </span>
                        <span class="text-xs text-zinc-400 dark:text-zinc-500">
                            {{ $poll->created_at->diffForHumans() }}
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
