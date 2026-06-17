<header
    class="sticky top-0 z-50 bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl border-b border-gray-200/50 dark:border-gray-800/50 shadow-sm hover:shadow-md transition-shadow duration-300">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 md:h-20">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center space-x-3 group flex-shrink-0">
                <div class="relative">
                    <img src="{{ asset('images/logo/logo.png') }}" alt="ToolNester"
                        class="w-40 h-40 md:w-48 md:h-48 object-contain group-hover:scale-105 transition-transform duration-300"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">

                    {{-- Fallback --}}
                    <div
                        class="hidden items-center justify-center w-40 h-40 md:w-48 md:h-48 
                    bg-gradient-to-br from-purple-600 via-purple-500 to-indigo-600 
                    rounded-xl shadow-lg">
                        <i class="fas fa-toolbox text-white text-5xl"></i>
                    </div>

                    <span
                        class="absolute -top-2 -right-2 w-5 h-5 bg-green-400 rounded-full border-2 border-white animate-pulse">
                    </span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden lg:flex items-center space-x-1">
                <a href="{{ route('home') }}"
                    class="px-4 py-2 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 transition-all duration-200 {{ request()->routeIs('home') ? 'text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/20' : '' }}">
                    <i class="fas fa-home mr-2"></i>Home
                </a>

                <a href="{{ route('blog.index') }}"
                    class="px-4 py-2 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 transition-all duration-200 {{ request()->routeIs('blog.*') ? 'text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/20' : '' }}">
                    <i class="fas fa-blog mr-2"></i>Blog
                </a>
                <a href="{{ route('about') }}"
                    class="px-4 py-2 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 transition-all duration-200">
                    <i class="fas fa-info-circle mr-2"></i>About
                </a>
            </nav>

            {{-- Right Actions --}}
            <div class="flex items-center gap-2 md:gap-3">
                {{-- Search Button --}}
                <button id="searchToggle"
                    class="touch-target p-2.5 text-gray-500 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded-xl transition-all duration-200">
                    <i class="fas fa-search text-lg md:text-xl"></i>
                </button>

                {{-- Dark Mode Toggle --}}
                <button id="darkModeToggle"
                    class="touch-target p-2.5 text-gray-500 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded-xl transition-all duration-200">
                    <i class="fas fa-moon dark:hidden text-lg md:text-xl"></i>
                    <i class="fas fa-sun hidden dark:block text-lg md:text-xl text-yellow-400"></i>
                </button>

                {{-- Auth Buttons --}}
                <div class="hidden md:flex items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="px-4 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded-xl transition-all duration-200">
                            <i class="fas fa-user mr-2"></i>Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-4 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded-xl transition-all duration-200">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                            class="relative overflow-hidden group px-5 py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-xl font-semibold shadow-md hover:shadow-lg transition-all duration-300 hover:scale-105 transform">
                            <span class="relative z-10">Sign Up</span>
                            <span
                                class="absolute inset-0 bg-gradient-to-r from-purple-700 to-indigo-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                        </a>
                    @endauth
                </div>

                {{-- Mobile Menu Button --}}
                <button id="mobileMenuToggle"
                    class="lg:hidden touch-target p-2.5 text-gray-500 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded-xl transition-all duration-200">
                    <i class="fas fa-bars text-xl md:text-2xl"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Search Bar --}}
    <div id="searchBar"
        class="hidden border-t border-gray-200/50 dark:border-gray-800/50 bg-white/95 dark:bg-gray-900/95 backdrop-blur-xl px-4 py-3">
        <div class="max-w-7xl mx-auto">
            <div class="relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500"></i>
                <input type="text" id="searchInput" placeholder="Search tools, categories, articles..."
                    class="w-full pl-12 pr-4 py-3 bg-gray-100 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300 text-gray-800 dark:text-white placeholder-gray-500 dark:placeholder-gray-400">
                <button id="searchClose"
                    class="absolute right-3 top-1/2 -translate-y-1/2 p-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobileMenu" class="hidden lg:hidden fixed inset-0 z-50 bg-white dark:bg-gray-900">
        <div class="flex flex-col h-full">
            {{-- Mobile Menu Header --}}
            <div class="flex justify-between items-center p-4 border-b border-gray-200 dark:border-gray-800">
                <a href="{{ route('home') }}" class="flex items-center space-x-2.5">
                    <img src="{{ asset('images/logo/logo.png') }}" alt="ToolNester"
                        class="w-9 h-9 object-contain rounded-xl"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                    <div
                        class="hidden items-center justify-center w-9 h-9 bg-gradient-to-br from-purple-600 to-indigo-600 rounded-xl shadow-lg">
                        <i class="fas fa-toolbox text-white text-lg"></i>
                    </div>
                    <span class="text-lg font-bold text-gray-800 dark:text-white">ToolNester</span>
                </a>
                <button id="closeMobileMenu"
                    class="touch-target p-2 text-gray-500 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded-xl transition-all duration-200">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            {{-- Mobile Search --}}
            <div class="p-4 border-b border-gray-200 dark:border-gray-800">
                <div class="relative">
                    <i
                        class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500"></i>
                    <input type="text" placeholder="Search tools..."
                        class="w-full pl-10 pr-4 py-3 bg-gray-100 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300 text-gray-800 dark:text-white">
                </div>
            </div>

            {{-- Mobile Navigation --}}
            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                <a href="{{ route('home') }}"
                    class="flex items-center gap-4 p-3 rounded-xl text-gray-700 dark:text-gray-300 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 transition-all duration-200 {{ request()->routeIs('home') ? 'text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/20' : '' }}">
                    <i class="fas fa-home w-6 text-xl"></i>
                    <span class="text-base font-medium">Home</span>
                </a>


                <a href="{{ route('blog.index') }}"
                    class="flex items-center gap-4 p-3 rounded-xl text-gray-700 dark:text-gray-300 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 transition-all duration-200 {{ request()->routeIs('blog.*') ? 'text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/20' : '' }}">
                    <i class="fas fa-blog w-6 text-xl"></i>
                    <span class="text-base font-medium">Blog</span>
                </a>

                <a href="{{ route('about') }}"
                    class="flex items-center gap-4 p-3 rounded-xl text-gray-700 dark:text-gray-300 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20 transition-all duration-200">
                    <i class="fas fa-info-circle w-6 text-xl"></i>
                    <span class="text-base font-medium">About</span>
                </a>
            </nav>

            {{-- Mobile Menu Footer --}}
            <div class="p-4 border-t border-gray-200 dark:border-gray-800 space-y-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center justify-center gap-3 w-full py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-xl font-semibold hover:shadow-lg transition-all duration-300">
                        <i class="fas fa-user"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="flex items-center justify-center gap-3 w-full py-3 border-2 border-gray-300 dark:border-gray-700 text-gray-800 dark:text-white rounded-xl font-semibold hover:border-purple-500 dark:hover:border-purple-500 hover:bg-purple-50 dark:hover:bg-purple-900/20 transition-all duration-200">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="{{ route('register') }}"
                        class="flex items-center justify-center gap-3 w-full py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-xl font-semibold hover:shadow-lg transition-all duration-300 hover:scale-105 transform">
                        <i class="fas fa-user-plus"></i> Create Account
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>

{{-- Mobile Menu Overlay --}}
<div id="mobileOverlay" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-40 lg:hidden"></div>
