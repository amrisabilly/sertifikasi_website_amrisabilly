@extends('landing.layout.app', [
    'title' => 'Artikel - PojokCoding',
])

@section('content')
    <!-- Header Section -->
    <section class="bg-gradient-to-r from-[#4F46E5] to-[#6366F1] text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-3xl md:text-4xl font-bold mb-4">
                    Artikel & Tutorial Coding
                </h1>
                <p class="text-lg md:text-xl text-blue-100 max-w-2xl mx-auto">
                    Temukan artikel terbaru tentang programming, framework, dan teknologi
                </p>
            </div>
        </div>
    </section>

    <!-- Search & Filter Section -->
    <section class="py-8 bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('landing.artikel.index') }}" class="flex flex-col md:flex-row gap-4">
                <!-- Search Box -->
                <div class="flex-1">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari artikel..."
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:border-transparent">
                        <i class="bx bx-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="md:w-64">
                    <select name="kategori"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:border-transparent">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}" {{ request('kategori') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kategori }} ({{ $item->artikel_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Search Button -->
                <button type="submit"
                    class="bg-[#4F46E5] text-white px-6 py-3 rounded-lg hover:bg-[#4338CA] transition-colors font-medium">
                    <i class="bx bx-search mr-2"></i>
                    Cari
                </button>

                <!-- Reset Button -->
                @if (request('search') || request('kategori'))
                    <a href="{{ route('landing.artikel.index') }}"
                        class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition-colors font-medium text-center">
                        <i class="bx bx-x mr-2"></i>
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </section>

    <!-- Articles Grid -->
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Results Info -->
            <div class="mb-8">
                <p class="text-gray-600">
                    @if (request('search') || request('kategori'))
                        Menampilkan {{ $artikel->total() }} artikel
                        @if (request('search'))
                            untuk "<strong>{{ request('search') }}</strong>"
                        @endif
                        @if (request('kategori'))
                            @php
                                $selectedKategori = $kategori->where('id', request('kategori'))->first();
                            @endphp
                            dalam kategori "<strong>{{ $selectedKategori->nama_kategori ?? '' }}</strong>"
                        @endif
                    @else
                        Menampilkan {{ $artikel->total() }} artikel
                    @endif
                </p>
            </div>

            @if ($artikel->count() > 0)
                <!-- Articles Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($artikel as $item)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                            <!-- Thumbnail -->
                            @if ($item->sampul)
                                <img src="{{ asset('storage/artikel/' . $item->sampul) }}" alt="{{ $item->judul }}"
                                    class="h-48 w-full object-cover">
                            @else
                                <div
                                    class="h-48 bg-gradient-to-r from-[#4F46E5] to-[#6366F1] flex items-center justify-center">
                                    <i class="bx bx-image text-white text-4xl"></i>
                                </div>
                            @endif

                            <!-- Content -->
                            <div class="p-6">
                                <!-- Meta Info -->
                                <div class="flex items-center mb-3">
                                    @if ($item->kategori)
                                        <span class="bg-[#4F46E5] text-white px-2 py-1 rounded text-xs font-medium">
                                            {{ $item->kategori->nama_kategori }}
                                        </span>
                                    @endif
                                    <span class="text-gray-500 text-sm ml-2">
                                        {{ $item->tanggal_diposting ? $item->tanggal_diposting->diffForHumans() : 'Belum dipublikasi' }}
                                    </span>
                                </div>

                                <!-- Title -->
                                <h3 class="text-xl font-semibold text-gray-900 mb-2 line-clamp-2">
                                    {{ $item->judul }}
                                </h3>

                                <!-- Excerpt -->
                                <p class="text-gray-600 mb-4 text-sm line-clamp-3">
                                    {{ Str::limit($item->ringkasan, 120) }}
                                </p>

                                <!-- Author & Read More -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        @if ($item->penulis && $item->penulis->foto_penulis)
                                            <img src="{{ asset('storage/penulis/' . $item->penulis->foto_penulis) }}"
                                                alt="{{ $item->penulis->nama_penulis }}"
                                                class="w-8 h-8 rounded-full object-cover mr-2">
                                        @else
                                            <div
                                                class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center mr-2">
                                                <i class="bx bx-user text-gray-600 text-sm"></i>
                                            </div>
                                        @endif
                                        <span class="text-xs text-gray-500">
                                            {{ $item->penulis->nama_penulis ?? 'Anonymous' }}
                                        </span>
                                    </div>
                                    <a href="{{ route('landing.artikel.detail', $item->slug) }}"
                                        class="text-[#4F46E5] font-medium hover:text-[#4338CA] transition-colors text-sm">
                                        Baca →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-12">
                    {{ $artikel->appends(request()->query())->links('pagination::tailwind') }}
                </div>
            @else
                <!-- No Results -->
                <div class="text-center py-16">
                    <i class="bx bx-search-alt text-gray-400 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">Artikel Tidak Ditemukan</h3>
                    <p class="text-gray-500 mb-6">
                        @if (request('search') || request('kategori'))
                            Coba ubah kata kunci pencarian atau filter kategori
                        @else
                            Belum ada artikel yang dipublikasi
                        @endif
                    </p>
                    @if (request('search') || request('kategori'))
                        <a href="{{ route('landing.artikel.index') }}"
                            class="bg-[#4F46E5] text-white px-6 py-3 rounded-lg hover:bg-[#4338CA] transition-colors font-medium">
                            Lihat Semua Artikel
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </section>

    @if ($errors->has('sampul'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Upload Gagal',
                    text: '{{ $errors->first('sampul') }}',
                    timer: 2500,
                    showConfirmButton: false,
                    timerProgressBar: true,
                });
            });
        </script>
    @endif
@endsection

@section('script')
@endsection

@section('style')
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endsection
