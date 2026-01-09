<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12 px-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-2 gap-4 mb-8">
                <div class="bg-indigo-600 p-6 rounded-3xl text-white shadow-lg transition transform hover:scale-105">
                    <p class="text-sm opacity-80 uppercase font-bold tracking-wider">Mes Matchs</p>
                    <p class="text-4xl font-black mt-1">{{ $totalMatches }}</p>
                </div>
                <div class="bg-pink-500 p-6 rounded-3xl text-white shadow-lg transition transform hover:scale-105">
                    <p class="text-sm opacity-80 uppercase font-bold tracking-wider">Nouveaux Likes</p>
                    <p class="text-4xl font-black mt-1">{{ $whoLikedMe->count() }}</p>
                </div>
            </div>

            <h3 class="text-lg font-bold text-gray-700 mb-4 flex items-center gap-2">
                Ils ont flashé sur vous 😍
            </h3>
            
            <div class="space-y-4">
                @forelse($whoLikedMe as $admirer)
                    <div class="bg-white p-4 rounded-2xl shadow-sm flex items-center justify-between border border-pink-100 transition hover:shadow-md">
                        <div class="flex items-center">
                            <div class="h-14 w-14 shrink-0">
                                @if($admirer->photo)
                                    <img src="{{ asset('storage/' . $admirer->photo) }}" 
                                         alt="{{ $admirer->name }}" 
                                         class="h-full w-full object-cover rounded-full border-2 border-pink-200 shadow-sm">
                                @else
                                    <div class="h-full w-full bg-pink-100 rounded-full flex items-center justify-center text-pink-500 font-bold border-2 border-pink-200">
                                        {{ substr($admirer->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>

                            <div class="ml-4">
                                <p class="font-bold text-gray-900 leading-tight">{{ $admirer->name }}</p>
                                <p class="text-xs text-indigo-600 font-semibold uppercase">{{ $admirer->filiere }}</p>
                            </div>
                        </div>

                        <a href="{{ route('discover') }}" class="inline-flex items-center px-4 py-2 bg-pink-500 text-white text-xs font-bold rounded-xl hover:bg-pink-600 transition active:scale-95 shadow-sm">
                            Voir
                        </a>
                    </div>
                @empty
                    <div class="bg-white p-10 rounded-3xl text-center border-2 border-dashed border-gray-200">
                        <div class="text-4xl mb-3">🤫</div>
                        <p class="text-gray-500 font-medium text-lg">C'est un peu calme ici...</p>
                        <p class="text-sm text-gray-400 mt-1">
                            Allez dans "Découvrir" pour booster votre profil et recevoir des likes !
                        </p>
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                <a href="{{ route('discover') }}" class="flex items-center justify-center gap-2 w-full text-center bg-indigo-600 text-white font-bold py-5 rounded-2xl shadow-xl transition-all hover:bg-indigo-700 hover:shadow-indigo-200 active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Continuer à découvrir
                </a>
            </div>

        </div>
    </div>
</x-app-layout>