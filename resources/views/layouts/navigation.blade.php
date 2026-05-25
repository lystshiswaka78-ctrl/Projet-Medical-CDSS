<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <div class="shrink-0 flex items-center">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
        <div class="p-2 bg-teal-600 rounded-xl shadow-lg shadow-teal-200 group-hover:bg-teal-500 transition-all duration-300">
            <svg class="h-7 w-7 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11v4m0 0l-2-2m2 2l2-2" />
            </svg>
        </div>
        
        <div class="flex flex-col">
            <span class="text-[10px] uppercase font-bold text-teal-600 tracking-widest">Assistant Médical</span>
        </div>
    </a>
</div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-sm font-medium transition-colors">
                        {{ __('Tableau de bord') }}
                    </x-nav-link>

                    <x-nav-link :href="route('recherche.traitement')" :active="request()->routeIs('recherche.traitement')" class="text-sm font-medium transition-colors">
                        {{ __('Rechercher un traitement') }}
                    </x-nav-link>

                    <x-nav-link :href="route('medical-cases.create')" :active="request()->routeIs('medical-cases.create')" class="text-sm font-medium transition-colors">
                        {{ __('Partager un cas') }}
                    </x-nav-link>
                    <x-nav-link :href="route('reception.create')" :active="request()->routeIs('reception.*')">
                    {{ __('Réception & Admission') }}
                     </x-nav-link>

                    <x-nav-link :href="route('chatbot.index')" :active="request()->routeIs('chatbot.*')">
                    <span class="flex items-center gap-1">
                    {{ __('Assistant IA') }}
                    <span class="px-1.5 py-0.5 text-[9px] font-bold bg-purple-100 text-purple-700 rounded-md">New</span>
                    </span>
                    </x-nav-link>

                    @if(Auth::user()->isAdmin())
                    <x-nav-link :href="route('admin.index')" :active="request()->routeIs('admin.*')" class="text-red-600 font-bold hover:text-red-700">
                    {{ __(' Administration CDSS') }}
                    </x-nav-link>
                    @endif

                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-slate-100 text-sm leading-4 font-semibold rounded-xl text-slate-600 bg-slate-50 hover:bg-teal-50 hover:text-teal-700 focus:outline-none transition duration-200 shadow-sm">
                            <div class="flex items-center">
                                <span class="mr-2">Dr. {{ Auth::user()->name }}</span>
                                <svg class="fill-current h-4 w-4 opacity-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="text-sm font-medium">
                            {{ __('Mon Profil') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    class="text-sm font-medium text-red-600 hover:bg-red-50"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Déconnexion') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-slate-500 hover:bg-slate-100 focus:outline-none transition duration-150">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-slate-100">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="rounded-lg">
                {{ __('Tableau de bord') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('recherche.traitement')" :active="request()->routeIs('recherche.traitement')" class="rounded-lg">
                {{ __('Rechercher un traitement') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('medical-cases.create')" :active="request()->routeIs('medical-cases.create')" class="rounded-lg">
                {{ __('Partager un cas') }}
            </x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-1 border-t border-slate-100">
            <div class="px-6 py-3 bg-slate-50 rounded-2xl mx-4 mb-4">
                <div class="font-bold text-base text-slate-800">Dr. {{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-slate-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1 px-4 pb-4">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Mon Profil') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            class="text-red-600 font-bold"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Déconnexion') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>