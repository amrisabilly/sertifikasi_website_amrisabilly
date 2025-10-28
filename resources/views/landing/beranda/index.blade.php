@extends('landing.layout.app', [
    'title' => 'PojokCoding - Platform Pembelajaran Coding Terbaik',
])

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-[#4F46E5] to-[#6366F1] text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    Belajar Coding <br>
                    <span class="text-yellow-300">Jadi Lebih Mudah</span>
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-blue-100">
                    Dapatkan artikel berkualitas, tutorial step-by-step, dan tips dari para ahli programming
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('landing.artikel.index') }}"
                        class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-[#4F46E5] transition-colors text-base">
                        Lihat Artikel
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Mengapa Memilih PojokCoding?
                </h2>
                <p class="text-base text-gray-600 max-w-2xl mx-auto">
                    Kami menyediakan pembelajaran coding yang komprehensif dan mudah dipahami
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="text-center p-6 rounded-lg border border-gray-200 hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-[#4F46E5] rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="bx bx-code-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Artikel Berkualitas</h3>
                    <p class="text-base text-gray-600">Tutorial dan artikel yang ditulis oleh para ahli di bidang
                        programming</p>
                </div>

                <!-- Feature 2 -->
                <div class="text-center p-6 rounded-lg border border-gray-200 hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-[#4F46E5] rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="bx bx-book-reader text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Mudah Dipahami</h3>
                    <p class="text-base text-gray-600">Materi dijelaskan dengan bahasa sederhana dan contoh praktis</p>
                </div>

                <!-- Feature 3 -->
                <div class="text-center p-6 rounded-lg border border-gray-200 hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-[#4F46E5] rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="bx bx-group text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Komunitas Aktif</h3>
                    <p class="text-base text-gray-600">Bergabung dengan komunitas developer Indonesia yang solid</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div>
                    <div class="mb-6">
                        <span class="text-[#4F46E5] font-semibold text-base uppercase tracking-wide">Tentang Kami</span>
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2 mb-6">
                            Misi Kami Membangun
                            <span class="text-[#4F46E5]">Developer Indonesia</span>
                        </h2>
                    </div>

                    <p class="text-base text-gray-600 mb-6 leading-relaxed">
                        PojokCoding hadir untuk membantu para programmer Indonesia dalam mengembangkan skill coding melalui
                        artikel berkualitas, tutorial praktis, dan pembahasan teknologi terkini.
                    </p>

                    <p class="text-base text-gray-600 mb-8 leading-relaxed">
                        Kami percaya bahwa setiap orang memiliki potensi untuk menjadi developer hebat. Dengan materi yang
                        mudah dipahami dan komunitas yang supportif, kami berkomitmen untuk menjadi teman perjalanan
                        coding Anda.
                    </p>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6 mb-8">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-[#4F46E5] mb-1">
                                {{ \App\Models\Artikel::where('status', 'published')->count() }}+
                            </div>
                            <div class="text-base text-gray-600">Artikel</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-[#4F46E5] mb-1">
                                {{ \App\Models\Kategori::count() }}+
                            </div>
                            <div class="text-base text-gray-600">Kategori</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-[#4F46E5] mb-1">
                                {{ \App\Models\Penulis::count() }}+
                            </div>
                            <div class="text-base text-gray-600">Penulis Expert</div>
                        </div>
                    </div>

                    <!-- Values -->
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div
                                class="w-6 h-6 bg-[#4F46E5] rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                                <i class="bx bx-check text-white text-sm"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1 text-base">Konten Berkualitas</h4>
                                <p class="text-gray-600 text-base">Artikel dan tutorial yang telah dikurasi dan diverifikasi
                                    oleh expert</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div
                                class="w-6 h-6 bg-[#4F46E5] rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                                <i class="bx bx-check text-white text-sm"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1 text-base">Update Teknologi Terbaru</h4>
                                <p class="text-gray-600 text-base">Selalu update dengan framework dan teknologi programming
                                    terkini</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div
                                class="w-6 h-6 bg-[#4F46E5] rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                                <i class="bx bx-check text-white text-sm"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1 text-base">Komunitas Developer</h4>
                                <p class="text-gray-600 text-base">Bergabung dengan komunitas developer Indonesia yang solid
                                    dan supportif</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Content -->
                <div class="relative">
                    <!-- Main Image -->
                    <div class="relative z-10">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            alt="Team coding" class="rounded-lg shadow-xl w-full">
                    </div>

                    <!-- Floating Card 1 -->
                    <div class="absolute -top-6 -left-6 bg-white p-4 rounded-lg shadow-lg z-20 hidden md:block">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="bx bx-code-alt text-white"></i>
                            </div>
                            <div>
                                <div class="text-base font-semibold text-gray-900">Clean Code</div>
                                <div class="text-sm text-gray-500">Best Practices</div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Card 2 -->
                    <div class="absolute -bottom-6 -right-6 bg-white p-4 rounded-lg shadow-lg z-20 hidden md:block">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-[#4F46E5] rounded-lg flex items-center justify-center mr-3">
                                <i class="bx bx-trending-up text-white"></i>
                            </div>
                            <div>
                                <div class="text-base font-semibold text-gray-900">Skill Level Up</div>
                                <div class="text-sm text-gray-500">Continuous Learning</div>
                            </div>
                        </div>
                    </div>

                    <!-- Background Decoration -->
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-[#4F46E5] to-[#6366F1] rounded-lg transform rotate-3 scale-105 opacity-10">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Tim Expert Kami
                </h2>
                <p class="text-base text-gray-600 max-w-2xl mx-auto">
                    Artikel dan tutorial ditulis oleh programmer berpengalaman dengan track record yang proven
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($penulis as $author)
                    <div class="text-center group">
                        <div class="relative mx-auto w-32 h-32 mb-4">
                            @if ($author->foto_penulis)
                                <img src="{{ asset('storage/penulis/' . $author->foto_penulis) }}"
                                    alt="{{ $author->nama_penulis }}"
                                    class="w-full h-full object-cover rounded-full border-4 border-white shadow-lg group-hover:scale-105 transition-transform">
                            @else
                                <div
                                    class="w-full h-full bg-gradient-to-r from-[#4F46E5] to-[#6366F1] rounded-full border-4 border-white shadow-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                                    <i class="bx bx-user text-white text-4xl"></i>
                                </div>
                            @endif
                            <div
                                class="absolute -bottom-2 -right-2 w-8 h-8 bg-green-500 rounded-full border-2 border-white flex items-center justify-center">
                                <i class="bx bx-check text-white text-sm"></i>
                            </div>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-1 text-base">{{ $author->nama_penulis }}</h3>
                        <p class="text-gray-600 text-base mb-2">Expert Developer</p>
                        <div class="flex justify-center space-x-2">
                            <span class="bg-[#4F46E5] text-white px-2 py-1 rounded text-sm">
                                {{ $author->artikel_count }} artikel
                            </span>
                            @if ($author->artikel_count > 5)
                                <span class="bg-yellow-500 text-white px-2 py-1 rounded text-sm">
                                    Expert
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-8">
                        <i class="bx bx-user-circle text-gray-400 text-6xl mb-4"></i>
                        <p class="text-gray-500 text-base">Tim expert sedang dalam proses recruitment</p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    <!-- Vision Mission -->
    <section class="py-16 bg-[#4F46E5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Vision -->
                <div class="text-center lg:text-left">
                    <div
                        class="w-16 h-16 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mx-auto lg:mx-0 mb-4">
                        <i class="bx bx-low-vision text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Visi Kami</h3>
                    <p class="text-blue-100 leading-relaxed text-base">
                        Menjadi platform pembelajaran coding terdepan di Indonesia yang menghasilkan developer-developer
                        berkualitas tinggi dan mampu berkompetisi di tingkat global.
                    </p>
                </div>

                <!-- Mission -->
                <div class="text-center lg:text-left">
                    <div
                        class="w-16 h-16 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mx-auto lg:mx-0 mb-4">
                        <i class="bx bx-target-lock text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Misi Kami</h3>
                    <p class="text-blue-100 leading-relaxed text-base">
                        Menyediakan konten pembelajaran coding berkualitas tinggi, mudah dipahami, dan selalu update dengan
                        teknologi terbaru untuk membantu setiap programmer mencapai potensi terbaiknya.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Articles Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Artikel Terbaru
                </h2>
                <p class="text-base text-gray-600">
                    Baca artikel-artikel terbaru tentang programming dan teknologi
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($artikelTerbaru as $artikel)
                    <!-- Article Card -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                        @if ($artikel->sampul)
                            <img src="{{ asset('storage/artikel/' . $artikel->sampul) }}" alt="{{ $artikel->judul }}"
                                class="h-48 w-full object-cover">
                        @else
                            <div
                                class="h-48 bg-gradient-to-r from-[#4F46E5] to-[#6366F1] flex items-center justify-center">
                                <i class="bx bx-image text-white text-4xl"></i>
                            </div>
                        @endif

                        <div class="p-6">
                            <div class="flex items-center mb-2">
                                @if ($artikel->kategori)
                                    <span class="bg-[#4F46E5] text-white px-2 py-1 rounded text-sm font-medium">
                                        {{ $artikel->kategori->nama_kategori }}
                                    </span>
                                @endif
                                <span class="text-gray-500 text-base ml-2">
                                    {{ $artikel->tanggal_diposting ? $artikel->tanggal_diposting->diffForHumans() : 'Belum dipublikasi' }}
                                </span>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">
                                {{ Str::limit($artikel->judul, 50) }}
                            </h3>
                            <p class="text-gray-600 mb-4 text-base">
                                {{ Str::limit($artikel->ringkasan, 100) }}
                            </p>
                            <div class="flex items-center justify-between">
                                <a href="{{ route('landing.artikel.detail', $artikel->slug) }}"
                                    class="text-[#4F46E5] font-medium hover:text-[#4338CA] transition-colors text-base">
                                    Baca Selengkapnya →
                                </a>
                                @if ($artikel->penulis)
                                    <span class="text-sm text-gray-500">
                                        oleh {{ $artikel->penulis->nama_penulis }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- No Articles -->
                    <div class="col-span-3 text-center py-12">
                        <i class="bx bx-file text-gray-400 text-6xl mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum Ada Artikel</h3>
                        <p class="text-gray-500 text-base">Artikel akan segera hadir, stay tuned!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-[#4F46E5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                Siap Memulai Journey Coding Anda?
            </h2>
            <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
                Bergabunglah dengan ribuan developer Indonesia yang sudah merasakan manfaatnya
            </p>
            <a href="{{ route('auth.registrasi') }}"
                class="bg-white text-[#4F46E5] px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors text-base">
                Mulai Sekarang
            </a>
        </div>
    </section>
@endsection
