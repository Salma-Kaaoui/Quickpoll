<x-layouts.app>
<div class="animate-fade-in">
    <x-page-header
        :title="'Bonjour, ' . auth()->user()->name . ' !'"
        subtitle="Gérez vos sondages et suivez votre activité"
        icon="fa-gauge-high"
    />

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <x-stat-card label="Vos sondages" value="0" icon="fa-poll" color="primary" />
        <x-stat-card label="Total votes" value="0" icon="fa-users" color="accent" />
        <x-stat-card label="Favoris" value="0" icon="fa-star" color="warm" />
    </div>

    <div class="card">
        <div class="card-body">
            <h3 class="section-title mb-4">Actions rapides</h3>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('polls.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Créer un sondage
                </a>
                <a href="{{ route('polls.index') }}" class="btn btn-secondary">
                    <i class="fas fa-compass"></i>
                    Explorer les sondages
                </a>
            </div>
        </div>
    </div>
</div>
</x-layouts.app>
