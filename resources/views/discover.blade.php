<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __('Découvrir du monde') }}
        </h2>
    </x-slot>

    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            25% { transform: scale(1.1); }
            50% { transform: scale(1); }
        }

        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .card-enter {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .match-notification {
            animation: slideInRight 0.5s ease-out;
        }

        .heart-pulse:hover svg {
            animation: heartbeat 0.6s ease-in-out;
        }

        .image-container {
            position: relative;
            overflow: hidden;
        }

        .image-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .image-container:hover::before {
            left: 100%;
        }

        .tag-hover {
            transition: all 0.3s ease;
        }

        .tag-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .btn-like {
            position: relative;
            overflow: hidden;
        }

        .btn-like::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-like:hover::before {
            width: 300px;
            height: 300px;
        }

        .gradient-border {
            position: relative;
            background: linear-gradient(white, white) padding-box,
                        linear-gradient(135deg, #ec4899, #8b5cf6) border-box;
            border: 2px solid transparent;
        }

        .empty-state {
            animation: float 3s ease-in-out infinite;
        }

        .skeleton-loader {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 1000px 100%;
            animation: shimmer 2s infinite;
        }
    </style>

    <div class="py-8 sm:py-12 bg-gradient-to-b from-gray-50 to-white min-h-screen">
        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('match'))
                <div class="match-notification bg-gradient-to-r from-pink-500 via-purple-600 to-pink-500 text-white p-6 rounded-2xl mb-6 shadow-2xl">
                    <div class="flex items-center justify-center gap-3">
                        <svg class="w-8 h-8 animate-spin" style="animation-duration: 2s;" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                        <div class="text-center">
                            <p class="text-2xl font-bold mb-1">🎉 C'est un Match ! 🎉</p>
                            <p class="text-sm opacity-90">{{ session('match') }}</p>
                        </div>
                        <svg class="w-8 h-8 animate-spin" style="animation-duration: 2s; animation-direction: reverse;" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                    </div>
                </div>
            @endif

            <div class="space-y-6">
                @forelse($users as $index => $user)
                    <div class="card-enter gradient-border bg-white overflow-hidden shadow-xl rounded-3xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1" style="animation-delay: {{ $index * 0.1 }}s;">
                        <div class="p-6">
                            <div class="flex flex-col items-center text-center">
                                
                                <!-- Photo Section -->
                                <div class="w-full mb-6 image-container rounded-2xl overflow-hidden">
                                    @if($user->photo)
                                        <img src="{{ asset('storage/' . $user->photo) }}" 
                                             alt="{{ $user->name }}" 
                                             class="h-80 w-full object-cover transition-transform duration-500 hover:scale-105">
                                    @else
                                        <div class="h-80 w-full bg-gradient-to-br from-indigo-400 via-purple-400 to-pink-400 flex items-center justify-center text-white text-6xl font-black shadow-inner">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Name Section -->
                                <h3 class="text-3xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent mb-3">
                                    {{ $user->name }}
                                </h3>
                                
                                <!-- Filiere Badge -->
                                <div class="mb-4">
                                    <span class="tag-hover inline-block px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-full text-sm font-bold uppercase tracking-wider shadow-md">
                                        {{ $user->filiere }}
                                    </span>
                                </div>
                                
                                <!-- Bio Section -->
                                <div class="relative mb-6 px-4">
                                    <svg class="absolute -left-2 -top-2 w-6 h-6 text-pink-300 opacity-50" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M6 17h3l2-4V7H5v6h3zm8 0h3l2-4V7h-6v6h3z"/>
                                    </svg>
                                    <p class="text-gray-600 italic text-base leading-relaxed">
                                        {{ $user->bio }}
                                    </p>
                                    <svg class="absolute -right-2 -bottom-2 w-6 h-6 text-pink-300 opacity-50 transform rotate-180" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M6 17h3l2-4V7H5v6h3zm8 0h3l2-4V7h-6v6h3z"/>
                                    </svg>
                                </div>
                                
                                <!-- Like Button -->
                                <form action="{{ route('like', $user->id) }}" method="POST" class="w-full">
                                    @csrf
                                    <button type="submit" class="btn-like heart-pulse w-full bg-gradient-to-r from-pink-500 to-rose-500 hover:from-pink-600 hover:to-rose-600 text-white font-bold py-4 px-6 rounded-2xl transition-all duration-300 active:scale-95 shadow-lg hover:shadow-2xl flex items-center justify-center gap-3 group relative">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 relative z-10" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                        </svg>
                                        <span class="relative z-10 text-lg">J'aime</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state bg-white p-12 rounded-3xl shadow-lg text-center border-2 border-dashed border-gray-300">
                        <div class="text-7xl mb-6">🌅</div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Vous avez tout exploré !</h3>
                        <p class="text-gray-500 text-lg mb-2">Plus personne à découvrir pour le moment.</p>
                        <p class="text-sm text-gray-400 mb-8">Revenez plus tard pour rencontrer de nouveaux étudiants de Lomé.</p>
                        <a href="{{ route('matches') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-4 rounded-xl font-bold hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-1">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                            </svg>
                            Voir mes matchs
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>