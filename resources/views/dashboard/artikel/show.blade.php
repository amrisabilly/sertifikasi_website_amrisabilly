@extends('dashboard.layout.app', [
    'title' => 'Detail Artikel',
])

@section('style')
    <style>
        .artikel-thumbnail {
            max-width: 350px;
            max-height: 220px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #e5e7eb;
        }

        .badge {
            display: inline-block;
            padding: 0.25em 0.75em;
            border-radius: 9999px;
            font-size: 0.85em;
            font-weight: 600;
        }

        .badge-edukasi {
            background: #3B82F6;
            color: #fff;
        }

        .badge-pendidikan {
            background: #EC4899;
            color: #fff;
        }

        .badge-teknologi {
            background: #10B981;
            color: #fff;
        }

        .badge-framework {
            background: #8B5CF6;
            color: #fff;
        }

        .badge-programming {
            background: #F59E0B;
            color: #fff;
        }
    </style>
@endsection

@section('content')
    <section class="flex w-full pt-10">
        <div class="flex flex-col w-full">
            <div class="w-full max-w-4xl mx-auto">
                <div class="mb-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-1">{{ $artikel->judul }}</h1>
                        <div class="flex flex-wrap gap-2 items-center text-sm text-gray-500">
                            <span>
                                <i class="bx bx-calendar"></i>
                                {{ $artikel->tanggal_diposting ? \Carbon\Carbon::parse($artikel->tanggal_diposting)->format('d M Y') : '-' }}
                            </span>
                            <span>
                                <i class="bx bx-user"></i>
                                {{ $artikel->penulis->nama_penulis ?? '-' }}
                            </span>
                            <span>
                                <i class="bx bx-category"></i>
                                <span class="badge badge-{{ strtolower($artikel->kategori->nama_kategori ?? 'default') }}">
                                    {{ $artikel->kategori->nama_kategori ?? '-' }}
                                </span>
                            </span>
                            <span>
                                <i class="bx bx-purchase-tag"></i>
                                {{ $artikel->tags ?? '-' }}
                            </span>
                            <span>
                                <i class="bx bx-check-circle"></i>
                                <span class="capitalize">{{ $artikel->status }}</span>
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('dashboard.artikel.index') }}"
                        class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors duration-200 text-base font-medium">
                        <i class="bx bx-arrow-back mr-2"></i>
                        Kembali
                    </a>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-8">
                    @if ($artikel->sampul)
                        <div class="mb-6 text-center">
                            <img src="{{ asset('storage/artikel/' . $artikel->sampul) }}" alt="Thumbnail"
                                class="artikel-thumbnail mx-auto">
                        </div>
                    @endif
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold mb-2 text-gray-800">Ringkasan</h2>
                        <p class="text-gray-700">{{ $artikel->ringkasan }}</p>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold mb-2 text-gray-800">Konten</h2>
                        <div class="prose max-w-none">
                            {!! $artikel->content !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
