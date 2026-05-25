<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-light text-2xl text-slate-700 leading-tight">
                Admission & <span class="font-bold text-teal-600">Réception Patient</span>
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
                        👤
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-700">Fiche d'Admission Initiale</h3>
                        <p class="text-xs text-slate-400">Preise des constantes et informations d'accueil.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('reception.store') }}" class="p-8 space-y-6">
                    @csrf

                    <div class="border-b border-slate-100 pb-4">
                        <h4 class="text-xs font-black text-teal-600 uppercase tracking-widest">1. Identité du Patient</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nom_patient" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Nom</label>
                            <input type="text" id="nom_patient" name="nom_patient" required placeholder="Ex: Kamara" 
                                class="w-full bg-slate-50 border-transparent focus:border-teal-500 focus:bg-white focus:ring-0 rounded-2xl p-4 text-sm text-slate-700 transition">
                        </div>
                        <div>
                            <label for="prenom_patient" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Prénom</label>
                            <input type="text" id="prenom_patient" name="prenom_patient" required placeholder="Ex: Jean" 
                                class="w-full bg-slate-50 border-transparent focus:border-teal-500 focus:bg-white focus:ring-0 rounded-2xl p-4 text-sm text-slate-700 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="genre" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Genre</label>
                            <select id="genre" name="genre" required 
                                class="w-full bg-slate-50 border-transparent focus:border-teal-500 focus:bg-white focus:ring-0 rounded-2xl p-4 text-sm text-slate-700 transition">
                                <option value="" disabled selected>Sélectionner le genre</option>
                                <option value="Masculin">Masculin</option>
                                <option value="Féminin">Féminin</option>
                            </select>
                        </div>
                        <div>
                            <label for="age" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Âge (en années)</label>
                            <input type="number" id="age" name="age" required placeholder="Ex: 34" 
                                class="w-full bg-slate-50 border-transparent focus:border-teal-500 focus:bg-white focus:ring-0 rounded-2xl p-4 text-sm text-slate-700 transition">
                        </div>
                    </div>

                    <div class="border-b border-slate-100 pt-4 pb-4">
                        <h4 class="text-xs font-black text-teal-600 uppercase tracking-widest">2. Constantes Vitales</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="temperature" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Température (°C)</label>
                            <input type="number" step="0.1" id="temperature" name="temperature" placeholder="Ex: 37.5" 
                                class="w-full bg-slate-50 border-transparent focus:border-teal-500 focus:bg-white focus:ring-0 rounded-2xl p-4 text-sm text-slate-700 transition">
                        </div>
                        <div>
                            <label for="tension_arterielle" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Tension (PA)</label>
                            <input type="text" id="tension_arterielle" name="tension_arterielle" placeholder="Ex: 12/8" 
                                class="w-full bg-slate-50 border-transparent focus:border-teal-500 focus:bg-white focus:ring-0 rounded-2xl p-4 text-sm text-slate-700 transition">
                        </div>
                        <div>
                            <label for="poids" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Poids (kg)</label>
                            <input type="number" id="poids" name="poids" placeholder="Ex: 72" 
                                class="w-full bg-slate-50 border-transparent focus:border-teal-500 focus:bg-white focus:ring-0 rounded-2xl p-4 text-sm text-slate-700 transition">
                        </div>
                    </div>

                    <div class="border-b border-slate-100 pt-4 pb-4">
                        <h4 class="text-xs font-black text-teal-600 uppercase tracking-widest">3. Consultation</h4>
                    </div>

                    <div>
                        <label for="motif_consultation" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Motif principal de la visite</label>
                        <textarea id="motif_consultation" name="motif_consultation" rows="4" required placeholder="Symptômes décrits par le patient à l'accueil, antécédents immédiats..." 
                            class="w-full bg-slate-50 border-transparent focus:border-teal-500 focus:bg-white focus:ring-0 rounded-2xl p-4 text-sm text-slate-700 transition resize-none"></textarea>
                    </div>

                    <div class="pt-4">
                        <button type="submit" 
                            class="w-full py-4 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-2xl shadow-lg shadow-teal-100 transition duration-300">
                            Enregistrer l'admission du patient
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>