<x-layouts.guest>
<div>
    <div class="text-center mb-8">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-xl mx-auto mb-4 shadow-lg shadow-primary/25">
            <i class="fas fa-user-plus"></i>
        </div>
        <h2 class="text-2xl font-bold text-text">Créer un compte</h2>
        <p class="text-sm text-text-light mt-1">Rejoignez QuickPoll gratuitement</p>
    </div>

    @if ($errors->any())
        <x-alert type="error" class="mb-5">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </x-alert>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="space-y-4">
            <div>
                <label for="name" class="label">Nom complet</label>
                <div class="relative">
                    <i class="fas fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-text-muted text-sm"></i>
                    <input type="text" id="name" name="name" required
                        class="input pl-10" placeholder="Jean Dupont" value="{{ old('name') }}">
                </div>
            </div>

            <div>
                <label for="email" class="label">Adresse e-mail</label>
                <div class="relative">
                    <i class="fas fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-text-muted text-sm"></i>
                    <input type="email" id="email" name="email" required
                        class="input pl-10" placeholder="vous@exemple.com" value="{{ old('email') }}">
                </div>
            </div>

            <div>
                <label for="role" class="label">Type de compte</label>
                <div class="relative">
                    <i class="fas fa-user-tag absolute left-3.5 top-1/2 -translate-y-1/2 text-text-muted text-sm"></i>
                    <select id="role" name="role" required class="input pl-10 appearance-none">
                        <option value="student" @selected(old('role') === 'student')>Étudiant</option>
                        <option value="company" @selected(old('role') === 'company')>Entreprise</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-3.5 top-1/2 -translate-y-1/2 text-text-muted text-xs pointer-events-none"></i>
                </div>
            </div>

            <div>
                <label for="password" class="label">Mot de passe</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-text-muted text-sm"></i>
                    <input type="password" id="password" name="password" required
                        class="input pl-10" placeholder="Minimum 8 caractères">
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="label">Confirmer le mot de passe</label>
                <div class="relative">
                    <i class="fas fa-shield absolute left-3.5 top-1/2 -translate-y-1/2 text-text-muted text-sm"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="input pl-10" placeholder="Confirmez votre mot de passe">
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-full btn-lg mt-2">
                <i class="fas fa-user-plus"></i>
                Créer mon compte
            </button>
        </div>
    </form>

    <p class="text-center text-sm text-text-muted mt-6">
        Déjà un compte ?
        <a href="{{ route('login') }}" class="font-semibold text-primary hover:text-primary-dark transition-colors">Se connecter</a>
    </p>
</div>
</x-layouts.guest>
