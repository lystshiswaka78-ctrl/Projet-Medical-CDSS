<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. Animation de décompte pour l'heure système en temps réel ---
    const clockElement = document.querySelector('.text-orange-500');
    if (clockElement) {
        setInterval(() => {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            clockElement.textContent = `${hours}:${minutes}`;
        }, 30000); // Met à jour toutes les 30 secondes
    }

    // --- 2. Disparition en fondu (Fade-out) des messages de succès ---
    const alertMessage = document.querySelector('[data-alert-success]');
    if (alertMessage) {
        setTimeout(() => {
            alertMessage.style.transition = "all 0.5s ease";
            alertMessage.style.opacity = "0";
            alertMessage.style.transform = "translateY(-10px)";
            setTimeout(() => alertMessage.remove(), 500);
        }, 4000); // Le message disparaît proprement après 4 secondes
    }

    // --- 3. Raccourci Clavier pour la recherche rapide ---
    // Appuyer sur la touche "/" focalise directement le champ de recherche s'il est présent
    document.addEventListener('keydown', (e) => {
        if (e.key === '/' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
            e.preventDefault();
            const searchInput = document.getElementById('diagnostic');
            if (searchInput) searchInput.focus();
        }
    });
});
        </script>
    </body>
</html>
