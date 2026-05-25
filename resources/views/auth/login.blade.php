<x-guest-layout>
    <div class="text-center mb-10">
        <h2 class="text-3xl font-black text-slate-800">Bon retour</h2>
        <p class="text-slate-400 text-sm mt-2">Identifiez-vous pour accéder à vos dossiers</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Adresse Email Professionnelle" class="text-slate-500 font-bold ml-1" />
            <x-text-input id="email" class="block mt-1 w-full bg-slate-50 border-transparent focus:bg-white" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Mot de passe" class="text-slate-500 font-bold ml-1" />
            <x-text-input id="password" class="block mt-1 w-full bg-slate-50 border-transparent focus:bg-white" type="password" name="password" required />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded-lg border-slate-300 text-teal-600 shadow-sm focus:ring-teal-500" name="remember">
                <span class="ms-2 text-sm text-slate-500">{{ __('Se souvenir de moi') }}</span>
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm text-teal-600 hover:text-teal-700 font-bold" href="{{ route('password.request') }}">
                    Oublié ?
                </a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center py-4 bg-teal-600 hover:bg-teal-700 shadow-lg shadow-teal-100 rounded-2xl text-lg">
            {{ __('Se connecter') }}
        </x-primary-button>
        
        <div class="text-center mt-6">
            <p class="text-sm text-slate-500">
                Pas encore de compte ? 
                <a href="{{ route('register') }}" class="text-teal-600 font-black hover:underline">Créer un compte</a>
            </p>
        </div>
    </form>
</x-guest-layout>