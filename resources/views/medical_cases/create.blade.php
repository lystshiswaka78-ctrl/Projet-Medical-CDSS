<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-light text-2xl text-slate-700 leading-tight">
                Partager un <span class="font-bold text-teal-600">Nouveau Cas Clinique</span>
            </h2>
            <a href="{{ route('dashboard') }}" class="px-4 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-full text-xs font-bold transition border border-slate-200">
                Retour
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50/50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                
                <div class="px-8 py-5 bg-slate-50 border-b border-slate-100 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center text-sm shadow-sm">
                        📋
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-700">Protocole Médical anonymisé</h3>
                        <p class="text-xs text-slate-400">Assurez-vous de ne pas mentionner le nom du patient.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('medical-cases.store') }}" class="p-8 space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="diagnostic" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Diagnostic principal</label>
                            <input type="text" id="diagnostic" name="diagnostic" required placeholder="Ex: Paludisme grave, Hypertension..." 
                                class="w-full bg-slate-50 border-transparent focus:border-teal-500 focus:bg-white focus:ring-0 rounded-2xl p-4 text-sm text-slate-700 transition">
                            <x-input-error :messages="$errors->get('diagnostic')" class="mt-2" />
                        </div>

                        <div>
                            <label for="tranche_age" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Tranche d'âge du patient</label>
                            <select id="tranche_age" name="tranche_age" required 
                                class="w-full bg-slate-50 border-transparent focus:border-teal-500 focus:bg-white focus:ring-0 rounded-2xl p-4 text-sm text-slate-700 transition">
                                <option value="" disabled selected>Sélectionner l'âge</option>
                                <option value="Nouveau-né">Nouveau-né (0-28 jours)</option>
                                <option value="Nourrisson">Nourrisson (28 jours - 2 ans)</option>
                                <option value="Enfant">Enfant (2-12 ans)</option>
                                <option value="Adolescent">Adolescent (12-18 ans)</option>
                                <option value="Adulte">Adulte (18-65 ans)</option>
                                <option value="Senior">Senior (+65 ans)</option>
                            </select>
                            <x-input-error :messages="$errors->get('tranche_age')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <label for="symptomes" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Symptômes & Observations cliniques</label>
                        <textarea id="symptomes" name="symptomes" rows="3" placeholder="Description des signes cliniques observés..." 
                            class="w-full bg-slate-50 border-transparent focus:border-teal-500 focus:bg-white focus:ring-0 rounded-2xl p-4 text-sm text-slate-700 transition resize-none"></textarea>
                        <x-input-error :messages="$errors->get('symptomes')" class="mt-2" />
                    </div>

                    <div class="border-t border-slate-100 my-6 pt-6">
                        <h4 class="text-xs font-black text-teal-600 uppercase tracking-widest mb-4">Traitement administré</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nom_molecule" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Molécule / Médicament</label>
                            <input type="text" id="nom_molecule" name="nom_molecule" required placeholder="Ex: Artésunate, Paracétamol..." 
                                class="w-full bg-slate-50 border-transparent focus:border-teal-500 focus:bg-white focus:ring-0 rounded-2xl p-4 text-sm text-slate-700 transition">
                            <x-input-error :messages="$errors->get('nom_molecule')" class="mt-2" />
                        </div>

                        <div>
                            <label for="efficacite" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Niveau d'efficacité observé</label>
                            <select id="efficacite" name="efficacite" required 
                                class="w-full bg-slate-50 border-transparent focus:border-teal-500 focus:bg-white focus:ring-0 rounded-2xl p-4 text-sm text-slate-700 transition">
                                <option value="" disabled selected>Évaluer le traitement</option>
                                <option value="5">5/5 - Guérison complète et rapide</option>
                                <option value="4">4/5 - Très efficace</option>
                                <option value="3">3/5 - Efficacité modérée</option>
                                <option value="2">2/5 - Faible efficacité</option>
                                <option value="1">1/5 - Échec thérapeutique / Inefficace</option>
                            </select>
                            <x-input-error :messages="$errors->get('efficacite')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <label for="posologie" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Posologie & Durée</label>
                        <input type="text" id="posologie" name="posologie" placeholder="Ex: 20mg/kg par jour pendant 5 jours" 
                            class="w-full bg-slate-50 border-transparent focus:border-teal-500 focus:bg-white focus:ring-0 rounded-2xl p-4 text-sm text-slate-700 transition">
                        <x-input-error :messages="$errors->get('posologie')" class="mt-2" />
                    </div>

                    <div class="pt-4">
                        <button type="submit" 
                            class="w-full py-4 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-2xl shadow-lg shadow-teal-100 transition duration-300">
                            Enregistrer et partager le protocole
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>