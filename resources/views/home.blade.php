<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>School Match - Rencontres Universitaires</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 min-h-screen text-white">

    <nav class="flex justify-between items-center p-6 max-w-7xl mx-auto">
        <div class="text-2xl font-black tracking-tighter italic">SCHOOL MATCH</div>
        <div class="space-x-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/discover') }}" class="font-semibold hover:text-pink-200">Découvrir</a>
                @else
                    <a href="{{ route('login') }}" class="font-semibold hover:text-pink-200 text-sm">Connexion</a>
                    <a href="{{ route('register') }}" class="bg-white text-indigo-600 px-4 py-2 rounded-full font-bold text-sm shadow-lg hover:bg-gray-100">S'inscrire</a>
                @endauth
            @endif
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 pt-16 pb-24 text-center">
        <div class="animate-fade-in-up">
            <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight">
                Trouve ton Match <br> <span class="text-pink-300 italic">à l'Université.</span>
            </h1>
            <p class="text-lg md:text-xl mb-10 text-indigo-100 max-w-2xl mx-auto">
                La plateforme exclusive pour les étudiants du Togo. Rencontre des personnes de ta filière, échange et crée des liens durables.
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('register') }}" class="bg-pink-500 hover:bg-pink-600 text-white text-lg font-bold px-10 py-4 rounded-2xl shadow-2xl transition-all transform hover:scale-105">
                    Commencer gratuitement
                </a>
            </div>
        </div>

        <div class="mt-24 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white/10 backdrop-blur-md p-8 rounded-3xl border border-white/20">
                <div class="text-3xl mb-2">🎓</div>
                <h3 class="font-bold text-xl">Profils vérifiés</h3>
                <p class="text-indigo-100 text-sm">Uniquement pour les étudiants des facultés et grandes écoles.</p>
            </div>
            <div class="bg-white/10 backdrop-blur-md p-8 rounded-3xl border border-white/20">
                <div class="text-3xl mb-2">💬</div>
                <h3 class="font-bold text-xl">Lien WhatsApp</h3>
                <p class="text-indigo-100 text-sm">Pas de perte de temps, discutez directement après un match réciproque.</p>
            </div>
            <div class="bg-white/10 backdrop-blur-md p-8 rounded-3xl border border-white/20">
                <div class="text-3xl mb-2">🔒</div>
                <h3 class="font-bold text-xl">Sécurisé</h3>
                <p class="text-indigo-100 text-sm">Tu contrôles qui peut voir ton numéro grâce au système de Like.</p>
            </div>
        </div>
    </main>

    <footer class="mt-10 pb-10 text-center text-indigo-200 text-sm">
        &copy; 2024 School Match Togo. Tous droits réservés.
    </footer>

</body>
</html>