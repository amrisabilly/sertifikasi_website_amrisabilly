@extends('landing.layout.app', [
    'title' => $artikel->judul . ' - PojokCoding',
])

@section('content')
    <!-- Breadcrumb -->
    <section class="bg-gray-50 py-4">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-4">
                    <li>
                        <a href="{{ route('landing.index') }}"
                            class="text-gray-500 hover:text-[#4F46E5] transition-colors text-base">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <span class="text-gray-400 text-base">/</span>
                    </li>
                    <li>
                        <span class="text-gray-700 font-medium text-base">{{ $artikel->judul }}</span>
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Article Content -->
    <article class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Article Header -->
            <header class="mb-8">
                <div class="flex items-center gap-2 mb-4">
                    @if ($artikel->kategori)
                        <span class="bg-[#4F46E5] text-white px-3 py-1 rounded-full text-base font-medium">
                            {{ $artikel->kategori->nama_kategori }}
                        </span>
                    @endif
                    <span class="text-gray-500 text-base">
                        {{ $artikel->tanggal_diposting ? $artikel->tanggal_diposting->format('d M Y') : 'Belum dipublikasi' }}
                    </span>
                </div>

                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    {{ $artikel->judul }}
                </h1>

                <p class="text-xl text-gray-600 mb-6">
                    {{ $artikel->ringkasan }}
                </p>

                @if ($artikel->penulis)
                    <div class="flex items-center gap-3 pb-6 border-b border-gray-200">
                        @if ($artikel->penulis->foto)
                            <img src="{{ asset('storage/penulis/' . $artikel->penulis->foto) }}"
                                alt="{{ $artikel->penulis->nama_penulis }}" class="w-12 h-12 rounded-full object-cover">
                        @else
                            <div class="w-12 h-12 bg-[#4F46E5] rounded-full flex items-center justify-center">
                                <i class="bx bx-user text-white text-xl"></i>
                            </div>
                        @endif
                        <div>
                            <p class="font-medium text-gray-900 text-base">{{ $artikel->penulis->nama_penulis }}</p>
                            <p class="text-base text-gray-500">Penulis</p>
                        </div>
                    </div>
                @endif
            </header>

            <!-- Featured Image -->
            @if ($artikel->sampul)
                <div class="mb-8">
                    <img src="{{ asset('storage/artikel/' . $artikel->sampul) }}" alt="{{ $artikel->judul }}"
                        class="w-full h-64 md:h-96 object-cover rounded-lg shadow-lg">
                </div>
            @endif

            <!-- Article Body -->
            <div class="prose prose-lg max-w-none">
                {!! $artikel->content !!}
            </div>

            <!-- Tags -->
            @if ($artikel->tags)
                <div class="mt-8 pt-8 border-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Tags:</h3>
                    <div class="flex flex-wrap gap-2">
                        @php
                            $tags = explode(',', $artikel->tags);
                        @endphp
                        @foreach ($tags as $tag)
                            <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-base">
                                {{ trim($tag) }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Share Buttons -->
            <div class="mt-8 pt-8 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Bagikan Artikel:</h3>
                <div class="flex gap-4">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
                        target="_blank"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors text-base">
                        <i class="bx bxl-facebook mr-2"></i>Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($artikel->judul) }}"
                        target="_blank"
                        class="bg-blue-400 text-white px-4 py-2 rounded-lg hover:bg-blue-500 transition-colors text-base">
                        <i class="bx bxl-twitter mr-2"></i>Twitter
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($artikel->judul . ' - ' . request()->fullUrl()) }}"
                        target="_blank"
                        class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors text-base">
                        <i class="bx bxl-whatsapp mr-2"></i>WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </article>

    <!-- Related Articles -->
    @if ($artikelTerkait->count() > 0)
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-8 text-center">
                    Artikel Terkait
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach ($artikelTerkait as $related)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                            @if ($related->sampul)
                                <img src="{{ asset('storage/artikel/' . $related->sampul) }}" alt="{{ $related->judul }}"
                                    class="h-48 w-full object-cover">
                            @else
                                <div
                                    class="h-48 bg-gradient-to-r from-[#4F46E5] to-[#6366F1] flex items-center justify-center">
                                    <i class="bx bx-image text-white text-4xl"></i>
                                </div>
                            @endif

                            <div class="p-6">
                                <div class="flex items-center mb-2">
                                    @if ($related->kategori)
                                        <span class="bg-[#4F46E5] text-white px-2 py-1 rounded text-base font-medium">
                                            {{ $related->kategori->nama_kategori }}
                                        </span>
                                    @endif
                                    <span class="text-gray-500 text-base ml-2">
                                        {{ $related->tanggal_diposting ? $related->tanggal_diposting->diffForHumans() : 'Belum dipublikasi' }}
                                    </span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                    {{ Str::limit($related->judul, 60) }}
                                </h3>
                                <p class="text-gray-600 mb-4 text-base">
                                    {{ Str::limit($related->ringkasan, 80) }}
                                </p>
                                <a href="{{ route('landing.artikel.detail', $related->slug) }}"
                                    class="text-[#4F46E5] font-medium hover:text-[#4338CA] transition-colors text-base">
                                    Baca Selengkapnya →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
