@props([
    'label',
    'value',
    'icon' => 'fa-chart-line',
    'color' => 'primary',
])

@php
    $gradients = [
        'primary' => 'from-primary to-secondary',
        'accent' => 'from-accent to-primary',
        'warm' => 'from-warm to-secondary',
        'success' => 'from-success to-accent',
    ];
    $gradient = $gradients[$color] ?? $gradients['primary'];
@endphp

<div {{ $attributes->merge(['class' => 'card card-hover']) }}>
    <div class="card-body">
        <div class="flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br {{ $gradient }} flex items-center justify-center text-white shadow-md flex-shrink-0">
                <i class="fas {{ $icon }} text-sm"></i>
            </div>
            <div class="min-w-0">
                <p class="stat-label">{{ $label }}</p>
                <p class="stat-value">{{ $value }}</p>
            </div>
        </div>
    </div>
</div>
