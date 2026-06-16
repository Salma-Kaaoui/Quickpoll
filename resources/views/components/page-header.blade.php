@props([
    'title' => null,
    'icon' => 'fa-poll',
    'subtitle' => null,
    'badge' => null,
])

<div {{ $attributes->merge(['class' => 'mb-8 animate-slide-up']) }}>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-start gap-4">
            @if($icon)
                <div class="hidden sm:flex w-12 h-12 rounded-2xl bg-gradient-to-br from-primary to-secondary items-center justify-center text-white shadow-lg shadow-primary/25 flex-shrink-0">
                    <i class="fas {{ $icon }} text-lg"></i>
                </div>
            @endif
            <div>
                @if(isset($badge))
                    <span class="badge badge-primary mb-2">{{ $badge }}</span>
                @endif
                <h1 class="page-title text-balance">{{ $title ?? $slot }}</h1>
                @if($subtitle)
                    <p class="page-subtitle">{{ $subtitle }}</p>
                @endif
            </div>
        </div>
        @if(isset($actions))
            <div class="flex items-center gap-2 flex-shrink-0">
                {{ $actions }}
            </div>
        @endif
    </div>
</div>
