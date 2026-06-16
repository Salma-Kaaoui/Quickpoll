<button
    type="button"
    x-data
    @click="$store.theme.toggle()"
    {{ $attributes->merge(['class' => 'relative w-9 h-9 rounded-xl border border-border hover:border-primary/30 hover:bg-surface-alt transition-all flex items-center justify-center text-text-light hover:text-primary flex-shrink-0']) }}
    :aria-label="$store.theme.dark ? 'Activer le mode clair' : 'Activer le mode sombre'"
    title="Changer de thème"
>
    <i class="fas fa-sun text-sm transition-all duration-300" x-show="!$store.theme.dark" x-cloak></i>
    <i class="fas fa-moon text-sm transition-all duration-300" x-show="$store.theme.dark" x-cloak></i>
</button>
