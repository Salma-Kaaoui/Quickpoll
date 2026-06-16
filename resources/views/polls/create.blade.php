<x-layouts.app>
<div class="animate-fade-in max-w-3xl mx-auto">
    <x-page-header
        title="Créer un sondage"
        subtitle="Posez votre question et laissez le monde voter"
        icon="fa-plus-circle"
    />

    <form method="POST" action="{{ route('polls.store') }}" class="space-y-5">
        @csrf

        @if ($errors->any())
            <x-alert type="error">
                <ul class="space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <div class="card animate-slide-up">
            <div class="card-body">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-sm">
                        <i class="fas fa-question"></i>
                    </div>
                    <div>
                        <h3 class="section-title">Question du sondage</h3>
                        <p class="text-xs text-text-muted">Soyez clair et précis</p>
                    </div>
                </div>

                <label for="question" class="label">Votre question</label>
                <textarea id="question" name="question" rows="3" class="input" placeholder="Ex : Quel est votre langage de programmation préféré ?" maxlength="500" required>{{ old('question') }}</textarea>
                <div class="flex justify-between items-center mt-2">
                    <p class="text-xs text-text-muted"><i class="fas fa-info-circle text-accent mr-1"></i>Maximum 500 caractères</p>
                    <span class="text-xs text-text-muted" id="char-count">0 / 500</span>
                </div>
            </div>
        </div>

        <div class="card animate-slide-up">
            <div class="card-body">
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-accent to-primary flex items-center justify-center text-white text-sm">
                            <i class="fas fa-list"></i>
                        </div>
                        <div>
                            <h3 class="section-title">Options de réponse</h3>
                            <p class="text-xs text-text-muted">Minimum 2 options requises</p>
                        </div>
                    </div>
                    <span class="badge badge-primary" id="option-count">1 / 10</span>
                </div>

                <div id="options-container" class="space-y-3">
                    <div class="flex gap-2 option-item">
                        <div class="flex-1 relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-[10px] font-bold">1</span>
                            <input type="text" name="options[]" class="input pl-11" placeholder="Saisir une option..." maxlength="255" required>
                        </div>
                        <button type="button" class="btn btn-secondary !px-3" onclick="removeOption(this)" title="Supprimer">
                            <i class="fas fa-trash text-danger text-xs"></i>
                        </button>
                    </div>
                </div>

                <button type="button" class="btn btn-ghost w-full mt-4 border border-dashed border-border hover:border-primary/40 hover:bg-primary/5" onclick="addOption()">
                    <i class="fas fa-plus text-primary"></i>
                    Ajouter une option
                </button>

                <div class="mt-4 p-4 rounded-xl bg-indigo-50 dark:bg-indigo-950/30 border border-indigo-100 dark:border-indigo-800 flex items-start gap-3">
                    <i class="fas fa-lightbulb text-primary mt-0.5"></i>
                    <p class="text-xs text-text-light">
                        Chaque option doit être <strong class="text-text">unique</strong>. Vous pouvez ajouter jusqu'à 10 options.
                    </p>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between gap-3 pt-2">
            <a href="{{ route('polls.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Annuler
            </a>
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-sparkles"></i>
                Créer le sondage
            </button>
        </div>
    </form>
</div>

<script>
    let optionCount = 1;

    function addOption() {
        if (optionCount >= 10) return;
        optionCount++;
        const container = document.getElementById('options-container');
        const div = document.createElement('div');
        div.className = 'flex gap-2 option-item animate-slide-up';
        div.innerHTML = `
            <div class="flex-1 relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-[10px] font-bold">${optionCount}</span>
                <input type="text" name="options[]" class="input pl-11" placeholder="Saisir une option..." maxlength="255" required>
            </div>
            <button type="button" class="btn btn-secondary !px-3" onclick="removeOption(this)">
                <i class="fas fa-trash text-danger text-xs"></i>
            </button>
        `;
        container.appendChild(div);
        div.querySelector('input').focus();
        updateOptionCount();
    }

    function removeOption(btn) {
        if (document.querySelectorAll('.option-item').length <= 1) return;
        btn.closest('.option-item').remove();
        renumberOptions();
        updateOptionCount();
    }

    function renumberOptions() {
        document.querySelectorAll('.option-item').forEach((item, i) => {
            const badge = item.querySelector('.rounded-full');
            if (badge) badge.textContent = i + 1;
        });
        optionCount = document.querySelectorAll('.option-item').length;
    }

    function updateOptionCount() {
        const count = document.querySelectorAll('.option-item').length;
        document.getElementById('option-count').textContent = `${count} / 10`;
    }

    document.getElementById('question')?.addEventListener('input', function() {
        document.getElementById('char-count').textContent = `${this.value.length} / 500`;
    });
</script>
</x-layouts.app>
