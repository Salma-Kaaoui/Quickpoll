<x-layouts.guest>
<div>
    <div class="text-center mb-8">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-xl mx-auto mb-4 shadow-lg shadow-primary/25">
            <i class="fas fa-user"></i>
        </div>
        <h2 class="text-2xl font-bold text-text">Bon retour !</h2>
        <p class="text-sm text-text-light mt-1">Connectez-vous à votre compte</p>
    </div>

    @if ($errors->any())
        <x-alert type="error" class="mb-5">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </x-alert>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="space-y-4">
            <div>
                <label for="email" class="label">Adresse e-mail</label>
                <div class="relative">
                    <i class="fas fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-text-muted text-sm"></i>
                    <input type="email" id="email" name="email" required
                        class="input pl-10" placeholder="vous@exemple.com" value="{{ old('email') }}">
                </div>
            </div>

            <div>
                <label for="password" class="label">Mot de passe</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-text-muted text-sm"></i>
                    <input type="password" id="password" name="password" required
                        class="input pl-10" placeholder="Votre mot de passe">
                </div>
            </div>

            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-border text-primary focus:ring-primary/30">
                <span class="text-sm text-text-light">Se souvenir de moi</span>
            </label>

            <button type="submit" class="btn btn-primary w-full btn-lg mt-2">
                <i class="fas fa-right-to-bracket"></i>
                Se connecter
            </button>
        </div>
    </form>

    <p class="text-center text-sm text-text-muted mt-6">
        Pas encore de compte ?
        <a href="{{ route('register') }}" class="font-semibold text-primary hover:text-primary-dark transition-colors">Créer un compte</a>
    </p>
</div>
</x-layouts.guest>
