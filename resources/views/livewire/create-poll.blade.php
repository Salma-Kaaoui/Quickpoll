<div>
    <div class="max-w-xl mx-auto">
        <h1 class="text-3xl font-bold tracking-tight mb-2">Créer un sondage</h1>
        <p class="text-zinc-500 dark:text-zinc-400 mb-10">Posez votre question et ajoutez les options.</p>

        <form wire:submit.prevent="submit" class="space-y-8">
            <div>
                <label for="question" class="block text-sm font-medium mb-2">Votre question</label>
                <input type="text"
                       wire:model="question"
                       id="question"
                       placeholder="Quel est votre framework préféré ?"
                       class="w-full px-5 py-4 text-lg rounded-xl border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900 dark:focus:ring-white focus:border-transparent transition placeholder:text-zinc-400">
                @error('question')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-3">
                    <label class="block text-sm font-medium">Options</label>
                    <span class="text-xs text-zinc-400">{{ count($options) }}/10</span>
                </div>

                <div class="space-y-3">
                    @foreach ($options as $index => $option)
                        <div class="flex items-center gap-3 group">
                            <span class="flex-shrink-0 w-8 h-8 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-sm font-medium text-zinc-500">
                                {{ $index + 1 }}
                            </span>
                            <input type="text"
                                   wire:model="options.{{ $index }}"
                                   placeholder="Option {{ $index + 1 }}"
                                   class="flex-1 px-4 py-3 rounded-xl border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900 dark:focus:ring-white focus:border-transparent transition placeholder:text-zinc-400">
                            @if (count($options) > 2)
                                <button type="button"
                                        wire:click="removeOption({{ $index }})"
                                        class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center text-zinc-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-950 opacity-0 group-hover:opacity-100 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            @endif
                        </div>
                        @error('options.'.$index)
                            <p class="text-sm text-red-500 ml-11">{{ $message }}</p>
                        @enderror
                    @endforeach
                </div>

                @if (count($options) < 10)
                    <button type="button"
                            wire:click="addOption"
                            class="mt-4 flex items-center gap-2 text-sm text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Ajouter une option
                    </button>
                @endif
            </div>

            <button type="submit"
                    class="w-full bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 py-4 rounded-xl text-base font-semibold hover:scale-[1.02] active:scale-[0.98] transition-transform disabled:opacity-50 disabled:cursor-not-allowed"
                    wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="submit">Créer le sondage</span>
                <span wire:loading wire:target="submit" class="flex items-center justify-center gap-2">
                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    Création...
                </span>
            </button>
        </form>
    </div>
</div>
