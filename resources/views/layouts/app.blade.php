<!DOCTYPE html>
<html lang="uk" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Celebrity Voting')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    
    <style>
        .glass {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #8b5cf6, #ec4899, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #000;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #8b5cf6, #3b82f6);
            border-radius: 9999px;
        }
        
        .bg-gradient-radial {
            background: radial-gradient(ellipse at center, rgba(139, 92, 246, 0.08) 0%, transparent 70%);
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-black text-white font-['Inter'] antialiased overflow-x-hidden min-h-screen">
    <!-- Фонові ефекти -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-[-50%] left-[-50%] w-[200%] h-[200%] bg-gradient-radial animate-pulse"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-purple-600/5 rounded-full blur-3xl animate-float"></div>
    </div>

    <!-- НАВІГАЦІЯ -->
    <nav x-data="{ mobileMenuOpen: false }" class="fixed top-0 left-0 right-0 z-50 bg-black/90 backdrop-blur-sm border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Логотип -->
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-purple-500 to-blue-500 flex items-center justify-center">
                        <i class="fas fa-crown text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold">
                        <span class="text-gradient">Celebrity</span>
                        <span class="text-white">Vote</span>
                    </span>
                </div>

                <!-- Desktop меню -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="/{{ session('locale', 'uk') }}" class="text-gray-300 hover:text-white transition-colors {{ request()->routeIs('home') ? 'text-white' : '' }}">
                        <i class="fas fa-hand-peace mr-2"></i>{{ __t('vote') }}
                    </a>
                    <a href="/{{ session('locale', 'uk') }}/rating" class="text-gray-300 hover:text-white transition-colors {{ request()->routeIs('rating') ? 'text-white' : '' }}">
                        <i class="fas fa-chart-simple mr-2"></i>{{ __t('rating') }}
                    </a>
                    
                    <!-- Перемикач мов -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 text-gray-300 hover:text-white transition-colors">
                            <i class="fas fa-globe"></i>
                            <span class="uppercase text-sm">{{ session('locale', 'uk') }}</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" 
                             class="absolute right-0 mt-2 glass rounded-xl overflow-hidden min-w-[140px] z-50 border border-white/10">
                            <a href="/uk" class="flex items-center gap-2 px-4 py-3 hover:bg-white/10 transition-colors text-sm {{ session('locale') == 'uk' ? 'text-purple-400' : 'text-gray-300' }}">
                                🇺🇦 Українська
                            </a>
                            <a href="/ru" class="flex items-center gap-2 px-4 py-3 hover:bg-white/10 transition-colors text-sm {{ session('locale') == 'ru' ? 'text-purple-400' : 'text-gray-300' }}">
                                🇷🇺 Русский
                            </a>
                            <a href="/en" class="flex items-center gap-2 px-4 py-3 hover:bg-white/10 transition-colors text-sm {{ session('locale') == 'en' ? 'text-purple-400' : 'text-gray-300' }}">
                                🇬🇧 English
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Mobile меню кнопка -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-300 hover:text-white">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <!-- Mobile меню -->
            <div x-show="mobileMenuOpen" x-transition:enter.duration.300ms.opacity class="md:hidden bg-black/95 rounded-xl p-4 mt-2 border border-white/5">
                <a href="/{{ session('locale', 'uk') }}" class="block py-2 text-gray-300 hover:text-white transition-colors">
                    <i class="fas fa-hand-peace mr-2"></i>{{ __t('vote') }}
                </a>
                <a href="/{{ session('locale', 'uk') }}/rating" class="block py-2 text-gray-300 hover:text-white transition-colors">
                    <i class="fas fa-chart-simple mr-2"></i>{{ __t('rating') }}
                </a>
                
                <div class="border-t border-white/5 my-2 pt-3">
                    <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">Мова / Language</div>
                    <a href="/uk" class="flex items-center gap-2 py-2 text-sm {{ session('locale') == 'uk' ? 'text-purple-400' : 'text-gray-400' }}">
                        🇺🇦 Українська
                    </a>
                    <a href="/ru" class="flex items-center gap-2 py-2 text-sm {{ session('locale') == 'ru' ? 'text-purple-400' : 'text-gray-400' }}">
                        🇷🇺 Русский
                    </a>
                    <a href="/en" class="flex items-center gap-2 py-2 text-sm {{ session('locale') == 'en' ? 'text-purple-400' : 'text-gray-400' }}">
                        🇬🇧 English
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="pt-16">
        @yield('content')
    </main>

    <footer class="border-t border-white/5 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <p class="text-center text-gray-500 text-sm">
                <i class="fas fa-crown mr-2"></i>Celebrity Voting
            </p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>