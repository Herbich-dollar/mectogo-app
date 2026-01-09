<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __('Mes Matchs ❤️') }}
        </h2>
    </x-slot>

    <div class="py-12 px-4">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="space-y-4">
                @forelse($matches as $match)
                    <div class="bg-white p-4 rounded-3xl shadow-sm border border-gray-100 flex items-center justify-between transition-all duration-300 hover:shadow-xl hover:scale-[1.02] hover:border-pink-200 animate-fadeIn group">
                        <div class="flex items-center">
                            <div class="h-14 w-14 shrink-0 relative">
                                @if($match->photo)
                                    <img src="{{ asset('storage/' . $match->photo) }}" 
                                         alt="{{ $match->name }}" 
                                         class="h-full w-full object-cover rounded-2xl border-2 border-green-100 shadow-sm transition-all duration-300 group-hover:border-green-300 group-hover:shadow-md group-hover:scale-105">
                                @else
                                    <div class="h-full w-full bg-gradient-to-br from-pink-100 to-pink-50 text-pink-500 rounded-2xl flex items-center justify-center font-bold border-2 border-pink-50 transition-all duration-300 group-hover:from-pink-200 group-hover:to-pink-100 group-hover:scale-105 group-hover:rotate-3">
                                        {{ substr($match->name, 0, 1) }}
                                    </div>
                                @endif
                                <div class="absolute -top-1 -right-1 w-3 h-3 bg-green-400 rounded-full border-2 border-white shadow-sm animate-pulse"></div>
                            </div>

                            <div class="ml-4">
                                <h4 class="font-extrabold text-gray-900 leading-tight transition-colors duration-300 group-hover:text-pink-600">{{ $match->name }}</h4>
                                <p class="text-xs text-green-600 font-semibold uppercase tracking-wide transition-all duration-300 group-hover:tracking-wider">{{ $match->filiere }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-2">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $match->whatsapp) }}" 
                               target="_blank" 
                               class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white p-3 rounded-2xl transition-all duration-300 shadow-lg hover:shadow-xl active:scale-90 flex items-center gap-2 hover:scale-110 animate-bounce-subtle"
                               title="Discuter sur WhatsApp">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transition-transform duration-300 group-hover:rotate-12" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.438 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884 0 2.225.569 3.808 1.693 5.67l-.999 3.65 3.795-.994z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="bg-gradient-to-br from-white to-pink-50 p-12 rounded-3xl text-center border-2 border-dashed border-gray-200 transition-all duration-500 hover:border-pink-300 hover:shadow-lg animate-fadeIn">
                        <div class="text-6xl mb-4 animate-float">💌</div>
                        <p class="text-gray-700 font-bold text-lg mb-1 animate-slideUp">Pas encore de match...</p>
                        <p class="text-sm text-gray-500 mt-2 mb-6 animate-slideUp animation-delay-100">Ne perdez pas espoir ! Les meilleures rencontres prennent du temps.</p>
                        <a href="{{ route('discover') }}" class="inline-block bg-gradient-to-r from-indigo-600 to-pink-600 text-white px-8 py-3 rounded-2xl font-bold hover:from-indigo-700 hover:to-pink-700 transition-all duration-300 shadow-lg hover:shadow-2xl hover:scale-105 active:scale-95 animate-slideUp animation-delay-200">
                            Continuer à chercher
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-10px) rotate(5deg);
            }
        }

        @keyframes bounce-subtle {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-2px);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out forwards;
        }

        .animate-slideUp {
            animation: slideUp 0.6s ease-out forwards;
        }

        .animation-delay-100 {
            animation-delay: 0.1s;
            opacity: 0;
        }

        .animation-delay-200 {
            animation-delay: 0.2s;
            opacity: 0;
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        .animate-bounce-subtle {
            animation: bounce-subtle 2s ease-in-out infinite;
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .animate-float {
                animation: float 2.5s ease-in-out infinite;
            }
        }
    </style>
</x-app-layout>