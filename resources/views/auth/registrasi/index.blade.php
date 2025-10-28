@extends('auth.layout.main', [
    'title' => 'Registrasi',
    'active' => 'Registrasi',
])

@section('content')
    <div class="h-screen flex justify-center items-center overflow-hidden">
        <div class="bg-white rounded-xl shadow-lg px-8 md:px-20 py-8 w-full max-w-md mx-4">
            {{-- Header --}}
            <div class="text-center mb-6">
                <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <img src="assets/images/landing/logo-pojok-koding.png" alt="">
                </div>
                <h2 class="text-xl font-bold text-gray-900">Daftar Akun</h2>
                <p class="text-gray-600 mt-1 text-sm">Bergabunglah dengan Pojok Koding</p>
            </div>

            {{-- Registration Form --}}
            <form action="{{ route('auth.registrasi.store') }}" method="POST" class="space-y-4">
                @csrf

                {{-- Username Field --}}
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
                        Username
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="bx bx-user text-gray-400"></i>
                        </div>
                        <input type="text" id="username" name="username" required
                            class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#879FFF] focus:border-transparent transition-colors text-sm"
                            placeholder="Masukkan username" value="{{ old('username') }}">
                    </div>
                    @error('username')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email Field --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                        Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="bx bx-envelope text-gray-400"></i>
                        </div>
                        <input type="email" id="email" name="email" required
                            class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#879FFF] focus:border-transparent transition-colors text-sm"
                            placeholder="Masukkan email" value="{{ old('email') }}">
                    </div>
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Field --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                        Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="bx bx-lock-alt text-gray-400"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                            class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#879FFF] focus:border-transparent transition-colors text-sm"
                            placeholder="Masukkan password">
                    </div>
                    <div class="mt-1 text-xs text-gray-500">
                        Password minimal 8 karakter
                    </div>
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit Button --}}
                <button type="submit"
                    class="w-full bg-[#4F46E5] hover:bg-[#4338CA] text-white font-semibold py-2.5 px-4 rounded-lg transition-colors duration-200 flex items-center justify-center gap-2 text-sm">
                    <span>Daftar Sekarang</span>
                    <i class="bx bx-right-arrow-alt text-lg"></i>
                </button>
            </form>

            {{-- Login Link --}}
            <div class="mt-4 text-center">
                <p class="text-xs text-gray-600">
                    Sudah punya akun?
                    <a href="{{ route('auth.login') }}" class="text-[#4F46E5] hover:underline font-medium">
                        Masuk di sini
                    </a>
                </p>
            </div>

            {{-- Footer --}}
            <div class="mt-4 text-center">
                <p class="text-xs text-gray-600">
                    © 2024 Pojok Koding. Semua hak dilindungi.
                </p>
            </div>
        </div>
    </div>
@endsection

@section('style')
    <style>
        body,
        html {
            overflow: hidden;
            height: 100%;
        }
    </style>
@endsection
