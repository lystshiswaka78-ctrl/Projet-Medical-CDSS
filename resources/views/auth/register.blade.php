<x-guest-layout>
    <div class="text-center mb-10">
        <h2 class="text-3xl font-black text-slate-800">Inscription</h2>
        <p class="text-slate-400 text-sm mt-2">Rejoignez la communauté des praticiens</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <x-text-input id="name" class="block w-full bg-slate-50 border-transparent focus:bg-white" type="text" name="name" :value="old('name')" placeholder="Nom complet" required />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div>
            <x-text-input id="email" class="block w-full bg-slate-50 border-transparent focus:bg-white" type="email" name="email" placeholder="Email professionnel" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-text-input id="password" class="block w-full bg-slate-50 border-transparent focus:bg-white" type="password" name="password" placeholder="Mot de passe" required />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-text-input id="password_confirmation" class="block w-full bg-slate-50 border-transparent focus:bg-white" type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" required />
        </div>

        <x-primary-button class="w-full justify-center py-4 bg-teal-600 hover:bg-teal-700 shadow-lg shadow-teal-100 rounded-2xl text-lg mt-4">
            {{ __('Créer mon compte') }}
        </x-primary-button>

        <p class="text-center text-sm text-slate-500 mt-6">
            Déjà inscrit ? <a href="{{ route('login') }}" class="text-teal-600 font-black">Se connecter</a>
        </p>
    </form>
</x-guest-layout>