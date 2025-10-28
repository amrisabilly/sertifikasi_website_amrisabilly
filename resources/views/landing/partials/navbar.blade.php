@php
    $routeName = Route::currentRouteName();
@endphp
<nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('landing.index') }}" class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-[#4F46E5] rounded-lg flex items-center justify-center">
                        <i class="bx bx-code-alt text-white text-lg"></i>
                    </div>
                    <span class="text-xl font-bold text-gray-900">Pojok<span class="text-[#4F46E5]">Coding</span></span>
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('landing.index') }}"
                    class="px-3 py-2 text-base font-medium transition-colors
                        {{ $routeName === 'landing.index' ? 'bg-[#4F46E5] text-white rounded-lg' : 'text-gray-700 hover:text-[#4F46E5]' }}">
                    Beranda
                </a>
                <a href="{{ route('landing.artikel.index') }}"
                    class="px-3 py-2 text-base font-medium transition-colors
                        {{ $routeName === 'landing.artikel.index' ? 'bg-[#4F46E5] text-white rounded-lg' : 'text-gray-700 hover:text-[#4F46E5]' }}">
                    Artikel
                </a>
                <a href="{{ route('landing.index') }}#tentang"
                    class="px-3 py-2 text-base font-medium transition-colors
                        {{ request()->getRequestUri() === '/#tentang' ? 'bg-[#4F46E5] text-white rounded-lg' : 'text-gray-700 hover:text-[#4F46E5]' }}">
                    Tentang
                </a>
                <a href="{{ route('auth.login') }}"
                    class="bg-[#4F46E5] text-white px-4 py-2 rounded-lg text-base font-medium hover:bg-[#4338CA] transition-colors
                        {{ $routeName === 'auth.login' ? 'ring-2 ring-[#4F46E5]' : '' }}">
                    Login
                </a>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button id="mobile-menu-btn" class="text-gray-700 hover:text-[#4F46E5] p-2">
                    <i class="bx bx-menu text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-4">
            <div class="space-y-2">
                <a href="{{ route('landing.index') }}"
                    class="block px-3 py-2 text-base font-medium
                        {{ $routeName === 'landing.index' ? 'bg-[#4F46E5] text-white rounded-lg' : 'text-gray-700 hover:text-[#4F46E5]' }}">
                    Beranda
                </a>
                <a href="{{ route('landing.artikel.index') }}"
                    class="block px-3 py-2 text-base font-medium
                        {{ $routeName === 'landing.artikel.index' ? 'bg-[#4F46E5] text-white rounded-lg' : 'text-gray-700 hover:text-[#4F46E5]' }}">
                    Artikel
                </a>
                <a href="{{ route('landing.index') }}#tentang"
                    class="block px-3 py-2 text-base font-medium
                        {{ request()->getRequestUri() === '/#tentang' ? 'bg-[#4F46E5] text-white rounded-lg' : 'text-gray-700 hover:text-[#4F46E5]' }}">
                    Tentang
                </a>
                <a href="{{ route('auth.login') }}"
                    class="block bg-[#4F46E5] text-white px-4 py-2 rounded-lg text-base font-medium hover:bg-[#4338CA] transition-colors w-fit
                        {{ $routeName === 'auth.login' ? 'ring-2 ring-[#4F46E5]' : '' }}">
                    Login
                </a>
            </div>
        </div>
    </div>
</nav>
