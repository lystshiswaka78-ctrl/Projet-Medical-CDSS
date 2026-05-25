<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-light text-2xl text-slate-700 leading-tight">
                Assistant Virtuel <span class="font-bold text-teal-600">CDSS</span>
            </h2>
            <a href="{{ route('dashboard') }}" class="px-4 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-full text-xs font-bold transition border border-slate-200">
                Tableau de bord
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50/50">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden flex flex-col h-[calc(100vh-250px)] min-h-[500px]">
                
                <div class="px-8 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold text-lg shadow-sm shadow-teal-100">
                            AI
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-700">Système d'Aide à la Décision</h3>
                            <p class="text-[11px] text-emerald-500 flex items-center gap-1 font-medium">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block animate-pulse"></span> Assistant en ligne
                            </p>
                        </div>
                    </div>
                </div>

                <div id="chat-box" class="flex-grow p-8 overflow-y-auto space-y-6 bg-slate-50/30">
                    
                    <div class="flex gap-4 max-w-xl">
                        <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center text-xs shrink-0 font-bold border border-teal-100">AI</div>
                        <div class="bg-white p-4 rounded-3xl rounded-tl-none border border-slate-100 shadow-sm">
                            <p class="text-sm text-slate-700 leading-relaxed">
                                Bonjour Dr. {{ Auth::user()->name }}. Je suis votre assistant clinique intelligent. Décrivez-moi les symptômes d'un patient ou un tableau clinique pour analyser les options thérapeutiques correspondantes.
                            </p>
                        </div>
                    </div>

                    @foreach($historique as $chat)
                        <div class="flex gap-4 max-w-xl ml-auto flex-row-reverse">
                            <div class="w-8 h-8 rounded-lg bg-slate-800 text-white flex items-center justify-center text-xs shrink-0 font-bold">DR</div>
                            <div class="bg-slate-800 p-4 rounded-3xl rounded-tr-none text-white shadow-sm">
                                <p class="text-sm leading-relaxed">{{ $chat->message_medecin }}</p>
                                <span class="text-[9px] text-slate-400 block mt-1 text-right">{{ $chat->created_at->format('H:i') }}</span>
                            </div>
                        </div>

                        <div class="flex gap-4 max-w-xl">
                            <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center text-xs shrink-0 font-bold border border-teal-100">AI</div>
                            <div class="bg-white p-4 rounded-3xl rounded-tl-none border border-slate-100 shadow-sm">
                                <p class="text-sm text-slate-700 leading-relaxed">{{ $chat->reponse_assistant }}</p>
                                <span class="text-[9px] text-slate-400 block mt-1">{{ $chat->created_at->format('H:i') }}</span>
                            </div>
                        </div>
                    @endforeach

                </div>

                <div class="p-6 bg-white border-t border-slate-100">
                    <form method="POST" action="{{ route('chatbot.envoyer') }}" class="flex gap-3 items-center">
                        @csrf
                        <input type="text" name="message" required placeholder="Décrivez la situation clinique ici..." autocomplete="off"
                            class="flex-grow bg-slate-50 border-transparent focus:border-teal-500 focus:bg-white focus:ring-0 rounded-2xl px-5 py-4 text-sm text-slate-700 transition">
                        
                        <button type="submit" 
                            class="px-6 py-4 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-2xl shadow-md shadow-teal-100 transition duration-300 shrink-0 flex items-center gap-2">
                            <span>Envoyer</span>
                            <svg class="w-4 h-4 transform rotate-45" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </button>
                    </form>
                </div>

            </div>

        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const chatBox = document.getElementById('chat-box');
            if (chatBox) {
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        });
    </script>
</x-app-layout>