<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-light text-2xl text-slate-700 leading-tight">
                Gestionnaire <span class="font-bold text-teal-600">Santé</span>
            </h2>
            <div class="px-4 py-1 bg-teal-50 text-teal-700 rounded-full text-xs font-medium border border-teal-100">
                Mode Praticien Connecté
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-10">
                <h1 class="text-3xl font-extrabold text-slate-800">Bonjour, Dr. {{ Auth::user()->name }}</h1>
                <p class="text-slate-500 mt-2">Voici l'état actuel de votre réseau d'assistance médicale et des admissions.</p>
            </div>

            @if(session('success'))
                <div data-alert-success class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-2xl flex items-center justify-between shadow-sm shadow-emerald-100/50 transform transition-all duration-500">
                    <div class="flex items-center gap-3">
                        <span class="p-1.5 bg-emerald-500 text-white rounded-xl text-xs">✓</span>
                        <p class="text-sm font-semibold">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-600 text-xs font-bold px-2">
                        Passer
                    </button>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Vos Contributions</p>
                        <p class="text-3xl font-black text-slate-800 mt-1">{{ $nombreCas }}</p>
                    </div>
                    <div class="p-3 bg-teal-50 text-teal-600 rounded-2xl text-xl">📊</div>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Patients Admis</p>
                        <p class="text-3xl font-black text-slate-800 mt-1">{{ $receptions->count() ?? 0 }}</p>
                    </div>
                    <div class="p-3 bg-orange-50 text-orange-600 rounded-2xl text-xl">👤</div>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Heure Système</p>
                        <p class="text-3xl font-black text-slate-700 mt-1">{{ now()->format('H:i') }}</p>
                    </div>
                    <div class="p-3 bg-slate-50 text-slate-500 rounded-2xl text-xl">🕒</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 space-y-8">
                    
                    <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">
                        <h3 class="text-lg font-bold text-slate-800 mb-4">Outils de gestion et décision</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                            <a href="{{ route('recherche.traitement') }}" class="group p-4 rounded-2xl bg-teal-50/60 border border-teal-100 hover:bg-teal-600 transition-all duration-300">
                                <h4 class="font-bold text-teal-700 group-hover:text-white">Rechercher</h4>
                                <p class="text-xs text-teal-600/80 group-hover:text-teal-50 mt-1">Consulter les protocoles</p>
                            </a>
                            <a href="{{ route('medical-cases.create') }}" class="group p-4 rounded-2xl bg-slate-50 border border-slate-200/60 hover:bg-slate-800 transition-all duration-300">
                                <h4 class="font-bold text-slate-700 group-hover:text-white">Partager</h4>
                                <p class="text-xs text-slate-500 group-hover:text-slate-300 mt-1">Enregistrer un cas</p>
                            </a>
                            <a href="{{ route('reception.create') }}" class="group p-4 rounded-2xl bg-orange-50/60 border border-orange-100 hover:bg-orange-500 transition-all duration-300">
                                <h4 class="font-bold text-orange-700 group-hover:text-white">Admission</h4>
                                <p class="text-xs text-orange-600/80 group-hover:text-orange-50 mt-1">Réceptionner un patient</p>
                            </a>
                            <a href="{{ route('chatbot.index') }}" class="group p-4 rounded-2xl bg-purple-50 border border-purple-100 hover:bg-purple-600 transition-all duration-300">
                                <h4 class="font-bold text-purple-700 group-hover:text-white">Assistant IA</h4>
                                <p class="text-xs text-purple-600/80 group-hover:text-purple-50 mt-1">Analyse clinique virtuelle</p>
                            </a>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-slate-800">File d'attente des admissions (Réception)</h3>
                            <span class="px-2.5 py-0.5 bg-orange-50 text-orange-700 rounded-full text-xs font-bold border border-orange-100">Accueil</span>
                        </div>
                        <div class="bg-white shadow-sm border border-slate-100 rounded-2xl overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-slate-50 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500">
                                            <th class="p-4 font-semibold">Patient</th>
                                            <th class="p-4 font-semibold">Âge/Genre</th>
                                            <th class="p-4 font-semibold">Constantes Vitales</th>
                                            <th class="p-4 font-semibold">Motif de consultation</th>
                                            <th class="p-4 font-semibold">Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-sm divide-y divide-slate-100">
                                        @forelse($receptions as $fiche)
                                            <tr class="hover:bg-slate-50/50 transition">
                                                <td class="p-4 font-bold text-slate-800">{{ $fiche->nom_patient }} {{ $fiche->prenom_patient }}</td>
                                                <td class="p-4 text-slate-600">{{ $fiche->age }} ans / {{ substr($fiche->genre, 0, 1) }}</td>
                                                <td class="p-4">
                                                    <div class="text-xs space-y-0.5 font-medium text-slate-600">
                                                        <p>🌡️ <span class="font-bold">{{ $fiche->temperature ?? '--' }}°C</span></p>
                                                        <p>💓 <span class="font-bold">{{ $fiche->tension_arterielle ?? '--' }}</span></p>
                                                    </div>
                                                </td>
                                                <td class="p-4 text-slate-500 max-w-xs truncate">{{ $fiche->motif_consultation }}</td>
                                                <td class="p-4">
                                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-orange-50 text-orange-600 border border-orange-100">
                                                        {{ $fiche->statut }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="p-8 text-center text-slate-400 italic">
                                                    Aucun patient en attente à la réception.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-slate-800 mb-4">Vos activités récentes</h3>
                        <div class="space-y-2">
                            @forelse($derniersCas as $cas)
                                <div class="p-4 bg-white rounded-xl border border-slate-100 shadow-sm flex justify-between items-center">
                                    <div>
                                        <span class="font-bold text-teal-600">{{ $cas->diagnostic }}</span> 
                                        <span class="text-slate-500 text-sm ml-2">({{ $cas->tranche_age }})</span>
                                    </div>
                                    <span class="text-slate-400 text-xs">{{ $cas->created_at->diffForHumans() }}</span>
                                </div>
                            @empty
                                <p class="text-slate-400 italic text-sm pl-2">Aucun cas partagé récemment.</p>
                            @endforelse
                        </div>
                    </div>   

                </div>

                <div class="space-y-6">
                    <div class="bg-slate-900 rounded-3xl p-6 shadow-xl text-white">
                        <h3 class="text-base font-bold mb-4">Veille Médicale</h3>
                        <div class="space-y-4 text-xs">
                            <div class="border-l-2 border-teal-500 pl-3">
                                <p class="text-[10px] text-slate-400 uppercase tracking-wider">Pharmacopée</p>
                                <p class="font-medium mt-0.5">Nouvelles recommandations sur les antipaludiques de synthèse.</p>
                            </div>
                            <div class="border-l-2 border-orange-500 pl-3">
                                <p class="text-[10px] text-slate-400 uppercase tracking-wider">Alerte</p>
                                <p class="font-medium mt-0.5">Augmentation des cas de grippe saisonnière dans la zone Sud.</p>
                            </div>
                        </div>
                        <button class="w-full mt-6 py-2.5 bg-slate-800 rounded-xl text-xs font-bold border border-slate-700 hover:bg-slate-700 transition duration-200">
                            Voir tout le fil
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>