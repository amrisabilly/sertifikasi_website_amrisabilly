<footer class="bg-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Logo & Description -->
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-8 h-8 bg-[#4F46E5] rounded-lg flex items-center justify-center">
                        <i class="bx bx-code-alt text-white text-lg"></i>
                    </div>
                    <span class="text-xl font-bold">Pojok<span class="text-[#4F46E5]">Coding</span></span>
                </div>
                <p class="text-gray-300 mb-4 max-w-md">
                    Platform pembelajaran coding dan framework terbaik. Dapatkan artikel berkualitas, tutorial, dan tips
                    dari para ahli di bidang programming.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-300 hover:text-[#4F46E5] transition-colors">
                        <i class="bx bxl-facebook text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-300 hover:text-[#4F46E5] transition-colors">
                        <i class="bx bxl-twitter text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-300 hover:text-[#4F46E5] transition-colors">
                        <i class="bx bxl-instagram text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-300 hover:text-[#4F46E5] transition-colors">
                        <i class="bx bxl-github text-xl"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('landing.index') }}"
                            class="text-gray-300 hover:text-[#4F46E5] transition-colors">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('landing.artikel.index') }}"
                            class="text-gray-300 hover:text-[#4F46E5] transition-colors">
                            Artikel
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('landing.index') }}#tentang"
                            class="text-gray-300 hover:text-[#4F46E5] transition-colors">
                            Tentang
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('auth.login') }}"
                            class="text-gray-300 hover:text-[#4F46E5] transition-colors">
                            Login
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-lg font-semibold mb-4">Kontak</h3>
                <ul class="space-y-2">
                    <li class="flex items-center text-gray-300">
                        <i class="bx bx-envelope mr-2"></i>
                        info@pojokcoding.com
                    </li>
                    <li class="flex items-center text-gray-300">
                        <i class="bx bx-phone mr-2"></i>
                        +62 812-3456-7890
                    </li>
                    <li class="flex items-center text-gray-300">
                        <i class="bx bx-map mr-2"></i>
                        Jakarta, Indonesia
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-700 mt-8 pt-8 text-center">
            <p class="text-gray-300">
                &copy; {{ date('Y') }} PojokCoding. All rights reserved.
            </p>
        </div>
    </div>
</footer>
