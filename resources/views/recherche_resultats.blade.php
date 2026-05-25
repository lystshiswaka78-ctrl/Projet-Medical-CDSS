<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-light text-2xl text-slate-700 leading-tight">
                Résultats de recherche pour : <span class="font-bold text-teal-600">{{ request('diagnostic') }}</span>
            </h2>
            <a href="{{ route('recherche.traitement') }}" class="px-4 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-full text-xs font-bold transition flex items-center gap-1.5 border border-slate-200">
                🔍 Nouvelle recherche
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if($resultats->isEmpty())
                <div class="bg-white p-12 rounded-[2rem] shadow-sm text-center border border-slate-100 max-w-xl mx-auto mt-10">
                    <div class="w-16 h-16 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-orange-100 text-2xl">
                        🔍
                    </div>
                    <h3 class="text-xl font-black text-slate-800">Aucun protocole trouvé</h3>
                    <p class="text-slate-500 mt-2 text-sm leading-relaxed">
                        Il n'y a pas encore de cas clinique correspondant à ce diagnostic. Vérifiez l'orthographe ou essayez un autre terme.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($resultats as $cas)
                        <div class="bg-white overflow-hidden shadow-sm rounded-[2rem] border border-slate-100 hover:shadow-md transition duration-300 flex flex-col justify-between">
                            
                            <div class="px-6 py-4 bg-slate-50/80 border-b border-slate-100 flex justify-between items-center">
                                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Cas Clinique #{{ $cas->id }}</span>
                                <span class="px-3 py-1 text-xs font-bold bg-teal-50 text-teal-700 rounded-full border border-teal-100">
                                    {{ $cas->tranche_age }} ans
                                </span>
                            </div>

                            <div class="p-6 flex-grow">
                                <h3 class="text-xl font-black text-slate-800 mb-2">{{ $cas->diagnostic }}</h3>
                                <p class="text-sm text-slate-500 mb-6 italic leading-relaxed">"{{ $cas->symptomes }}"</p>

                                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Traitement validé</h4>
                                
                                <div class="p-4 rounded-2xl {{ $cas->efficacite >= 4 ? 'bg-teal-50/60 border border-teal-100' : 'bg-orange-50/60 border border-orange-100' }}">
                                    <div class="flex justify-between items-start gap-4">
                                        <span class="font-bold text-slate-800 text-base leading-tight">{{ $cas->nom_molecule }}</span>
                                        <span class="text-[11px] font-black px-2 py-0.5 rounded-md whitespace-nowrap {{ $cas->efficacite >= 4 ? 'bg-teal-600 text-white' : 'bg-orange-500 text-white' }}">
                                            Note : {{ $cas->efficacite }}/5
                                        </span>
                                    </div>
                                    <p class="text-xs mt-2 text-slate-600 font-medium">
                                        <span class="text-slate-400 font-normal">Posologie :</span> {{ $cas->posologie ?? 'Non précisée' }}
                                    </p>
                                </div>
                            </div>

                            <div class="px-6 py-3 bg-slate-50/40 border-t border-slate-100/60 flex justify-between items-center text-[11px] text-slate-400">
                                <span class="font-medium italic">Partagé par un confrère</span>
                                <span class="font-bold text-slate-500">{{ $cas->created_at->format('d/m/Y') }}</span>
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>