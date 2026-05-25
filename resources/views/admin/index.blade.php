<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-light text-2xl text-slate-700 leading-tight">
                Supervision <span class="font-bold text-teal-600">Configuration CDSS</span>
            </h2>
            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition duration-200">
                Retour au Tableau de Bord
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Praticiens Connectés</p>
                        <p class="text-3xl font-black text-slate-800 mt-1">{{ $totalMedecins }}</p>
                    </div>
                    <div class="p-3 bg-teal-50 text-teal-600 rounded-2xl text-xl">🩺</div>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Requêtes Envoyées à l'IA</p>
                        <p class="text-3xl font-black text-slate-800 mt-1">{{ $totalMessages }}</p>
                    </div>
                    <div class="p-3 bg-purple-50 text-purple-600 rounded-2xl text-xl">🤖</div>
                </div>
            </div>

            <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-slate-800">Registre d'analyse et de traçabilité</h3>
                    <p class="text-xs text-slate-400 mt-1">Vérification des propositions thérapeutiques générées par Gemini pour chaque médecin.</p>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500">
                                <th class="p-4 font-semibold">Praticien</th>
                                <th class="p-4 font-semibold">Cas Clinique Soumis</th>
                                <th class="p-4 font-semibold">Proposition de l'Assistant</th>
                                <th class="p-4 font-semibold">Date / Heure</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-slate-100">
                            @forelse($audits as $log)
                                <tr class="hover:bg-slate-50/40 transition duration-150">
                                    <td class="p-4 font-bold text-slate-700 whitespace-nowrap">
                                        Dr. {{ $log->user->name ?? 'Utilisateur inconnu' }}
                                    </td>
                                    <td class="p-4 text-slate-600 max-w-xs truncate" title="{{ $log->message_medecin }}">
                                        {{ $log->message_medecin }}
                                    </td>
                                    <td class="p-4 text-slate-500 max-w-md truncate" title="{{ $log->reponse_assistant }}">
                                        {{ $log->reponse_assistant }}
                                    </td>
                                    <td class="p-4 text-slate-400 text-xs whitespace-nowrap">
                                        {{ $log->created_at->format('d/m/Y à H:i') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-8 text-center text-slate-400 italic">
                                        Aucun échange clinique enregistré dans le système.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $audits->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>