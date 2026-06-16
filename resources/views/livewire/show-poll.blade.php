<div wire:poll.2s="refreshCounts">
    <div class="max-w-xl mx-auto">
        <a href="{{ route('polls.index') }}"
           class="inline-flex items-center gap-1.5 text-sm text-zinc-500 hover:text-zinc-900 dark:hover:text-white mb-8 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Retour
        </a>

        <h1 class="text-3xl font-bold tracking-tight mb-2">{{ $poll->question }}</h1>
        <p class="text-zinc-500 dark:text-zinc-400 mb-10">
            {{ $totalVotes }} {{ Str::plural('vote', $totalVotes) }}
            @if (!$poll->is_active)
                <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                    Fermé
                </span>
            @endif
        </p>

        <div class="space-y-3">
            @foreach ($poll->options as $option)
                @php
                    $percentage = $this->getPercentage($option->id);
                    $isSelected = $selectedOption === $option->id;
                @endphp

                @if ($showResults)
                    <div class="relative overflow-hidden rounded-xl border {{ $isSelected ? 'border-zinc-900 dark:border-white' : 'border-zinc-200 dark:border-zinc-800' }} transition-all duration-300">
                        <div class="absolute inset-0 bg-zinc-900 dark:bg-white transition-all duration-700 ease-out"
                             style="width: {{ $percentage }}%"></div>
                        <div class="relative flex items-center justify-between px-5 py-4">
                            <div class="flex items-center gap-3">
                                @if ($isSelected)
                                    <svg class="w-5 h-5 text-white dark:text-zinc-900" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                                <span class="font-medium {{ $percentage > 50 ? 'text-white dark:text-zinc-900' : 'text-zinc-900 dark:text-white' }}">
                                    {{ $option->text }}
                                </span>
                            </div>
                            <span class="font-bold tabular-nums {{ $percentage > 50 ? 'text-white dark:text-zinc-900' : 'text-zinc-900 dark:text-white' }}">
                                {{ $percentage }}%
                            </span>
                        </div>
                    </div>
                @else
                    <button wire:click="vote({{ $option->id }})"
                            @if ($hasVoted || !$poll->is_active) disabled @endif
                            class="w-full text-left px-5 py-4 rounded-xl border border-zinc-200 dark:border-zinc-800 hover:border-zinc-900 dark:hover:border-white hover:bg-zinc-50 dark:hover:bg-zinc-900 transition-all duration-200 font-medium disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:border-zinc-200 dark:disabled:hover:border-zinc-800 active:scale-[0.98]">
                        {{ $option->text }}
                    </button>
                @endif
            @endforeach
        </div>

        @if ($hasVoted)
            <p class="mt-6 text-center text-sm text-zinc-400">
                Merci pour votre vote !
            </p>
        @endif
    </div>
</div>
