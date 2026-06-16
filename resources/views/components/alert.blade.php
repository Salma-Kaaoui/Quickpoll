@props(['type' => 'info'])

@php
    $classes = match($type) {
        'success' => 'alert-success',
        'error', 'danger' => 'alert-error',
        'warning' => 'alert-warning',
        default => 'alert-info',
    };
    $icons = match($type) {
        'success' => 'fa-check-circle',
        'error', 'danger' => 'fa-exclamation-circle',
        'warning' => 'fa-triangle-exclamation',
        default => 'fa-circle-info',
    };
@endphp

@if($slot->isNotEmpty())
    <div {{ $attributes->merge(['class' => $classes . ' mb-6 animate-slide-up']) }}>
        <i class="fas {{ $icons }} mt-0.5 flex-shrink-0"></i>
        <div class="flex-1 font-medium">{{ $slot }}</div>
    </div>
@endif
