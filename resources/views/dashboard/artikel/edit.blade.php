@extends('dashboard.layout.app', [
    'title' => 'Edit Artikel',
])

@section('style')
    <style>
        .tox-tinymce {
            border: 1px solid #d1d5db !important;
            border-radius: 8px !important;
        }

        .tox .tox-editor-header {
            border-radius: 8px 8px 0 0 !important;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .thumbnail-preview {
            max-width: 200px;
            max-height: 200px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e5e7eb;
        }
    </style>
@endsection

@section('content')
    <section class="flex w-full pt-10">
        <div class="flex flex-col w-full">
            <div class="w-full">
                <div class="mb-6 flex justify-between items-start flex-shrink-0">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Edit Artikel</h1>
                        <p class="mt-1 text-base text-gray-500">Perbarui artikel tentang coding dan framework</p>
                    </div>
                </div>
                <div class="bg-white py-6 px-8 rounded-lg shadow-sm">
                    <form id="formArtikel" action="{{ route('dashboard.artikel.update', $artikel->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                            <!-- Kolom Kiri - Form Fields -->
                            <div class="lg:col-span-2 space-y-6">

                                <!-- Judul Artikel -->
                                <div class="form-group">
                                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-2">
                                        Judul Artikel <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="judul" name="judul" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:border-transparent text-base"
                                        placeholder="Masukkan judul artikel yang menarik..."
                                        value="{{ old('judul', $artikel->judul) }}">
                                </div>

                                <!-- Slug (Auto Generated) -->
                                <div class="form-group">
                                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                                        Slug URL
                                    </label>
                                    <input type="text" id="slug" name="slug" readonly
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 text-base"
                                        placeholder="Slug akan dibuat otomatis..."
                                        value="{{ old('slug', $artikel->slug) }}">
                                    <p class="mt-1 text-xs text-gray-500">Slug akan dibuat otomatis berdasarkan judul</p>
                                </div>

                                <!-- Excerpt/Ringkasan -->
                                <div class="form-group">
                                    <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-2">
                                        Ringkasan Artikel <span class="text-red-500">*</span>
                                    </label>
                                    <textarea id="excerpt" name="excerpt" rows="3" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:border-transparent text-base resize-none"
                                        placeholder="Tulis ringkasan singkat artikel (maksimal 255 karakter)...">{{ old('excerpt', $artikel->ringkasan) }}</textarea>
                                    <div class="flex justify-between mt-1">
                                        <p class="text-xs text-gray-500">Ringkasan ini akan muncul di halaman utama</p>
                                        <span id="excerptCount"
                                            class="text-xs text-gray-400">{{ strlen(old('excerpt', $artikel->ringkasan)) }}/255</span>
                                    </div>
                                    @error('excerpt')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Konten Artikel dengan TinyMCE -->
                                <div class="form-group">
                                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                                        Konten Artikel <span class="text-red-500">*</span>
                                    </label>
                                    <textarea id="content" name="content" rows="15">{{ old('content', $artikel->content) }}</textarea>
                                    @error('content')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>

                            <!-- Kolom Kanan - Metadata -->
                            <div class="space-y-6">

                                <!-- Thumbnail Preview -->
                                <div class="form-group">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Preview Thumbnail
                                    </label>
                                    <div class="text-center">
                                        <img id="thumbnailPreview"
                                            src="{{ $artikel->sampul ? asset('storage/artikel/' . $artikel->sampul) : 'https://via.placeholder.com/200x150/4F46E5/ffffff?text=No+Image' }}"
                                            alt="Thumbnail Preview" class="thumbnail-preview mx-auto mb-3">
                                    </div>
                                </div>

                                <!-- Upload Thumbnail -->
                                <div class="form-group">
                                    <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-2">
                                        Thumbnail Artikel
                                    </label>
                                    <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:border-transparent text-base">
                                    <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, maksimal 500KB. Kosongkan jika
                                        tidak ingin mengubah thumbnail.</p>
                                    @error('thumbnail')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Kategori -->
                                <div class="form-group">
                                    <label for="kategori_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        Kategori <span class="text-red-500">*</span>
                                    </label>
                                    <select id="kategori_id" name="kategori_id" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:border-transparent text-base">
                                        <option value="">Pilih Kategori</option>
                                        @foreach ($kategori as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('kategori_id', $artikel->kategori_id) == $item->id ? 'selected' : '' }}>
                                                {{ $item->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kategori_id')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Penulis -->
                                <div class="form-group">
                                    <label for="penulis_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        Penulis <span class="text-red-500">*</span>
                                    </label>
                                    <select id="penulis_id" name="penulis_id" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:border-transparent text-base">
                                        <option value="">Pilih Penulis</option>
                                        @foreach ($penulis as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('penulis_id', $artikel->penulis_id) == $item->id ? 'selected' : '' }}>
                                                {{ $item->nama_penulis }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('penulis_id')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Status Publikasi -->
                                <div class="form-group">
                                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                        Status Publikasi <span class="text-red-500">*</span>
                                    </label>
                                    <select id="status" name="status" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:border-transparent text-base">
                                        <option value="draft"
                                            {{ old('status', $artikel->status) == 'draft' ? 'selected' : '' }}>Draft
                                        </option>
                                        <option value="published"
                                            {{ old('status', $artikel->status) == 'published' ? 'selected' : '' }}>
                                            Terbitkan</option>
                                        <option value="scheduled"
                                            {{ old('status', $artikel->status) == 'scheduled' ? 'selected' : '' }}>
                                            Jadwalkan</option>
                                    </select>
                                    @error('status')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Tags -->
                                <div class="form-group">
                                    <label for="tags" class="block text-sm font-medium text-gray-700 mb-2">
                                        Tags
                                    </label>
                                    <input type="text" id="tags" name="tags"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:border-transparent text-base"
                                        placeholder="laravel, php, coding..." value="{{ old('tags', $artikel->tags) }}">
                                    <p class="mt-1 text-xs text-gray-500">Pisahkan dengan koma (,)</p>
                                    @error('tags')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        <!-- Tombol Action -->
                        <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-gray-200">
                            <a href="{{ route('dashboard.artikel.index') }}"
                                class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors duration-200 text-base font-medium">
                                <i class="bx bx-x mr-2"></i>
                                Batal
                            </a>
                            <button type="submit"
                                class="px-6 py-3 bg-[#4F46E5] text-white rounded-lg hover:bg-[#4338CA] focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:ring-offset-2 transition-colors duration-200 text-base font-medium">
                                <i class="bx bx-check mr-2"></i>
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <!-- TinyMCE CDN -->
    <script src="https://cdn.tiny.cloud/1/yrmuc0jz7kxvah94dsho2uqa8sepcj2m0v3rkrqzulm1ib7f/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
    <script>
        // Initialize TinyMCE
        tinymce.init({
            selector: '#content',
            height: 500,
            menubar: false,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount', 'codesample'
            ],
            toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | code codesample | link image | fullscreen preview',
            content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px; line-height: 1.6; }',
            branding: false,
            promotion: false,
            codesample_languages: [{
                    text: 'HTML/XML',
                    value: 'markup'
                },
                {
                    text: 'JavaScript',
                    value: 'javascript'
                },
                {
                    text: 'CSS',
                    value: 'css'
                },
                {
                    text: 'PHP',
                    value: 'php'
                },
                {
                    text: 'Python',
                    value: 'python'
                },
                {
                    text: 'Java',
                    value: 'java'
                },
                {
                    text: 'C++',
                    value: 'cpp'
                },
                {
                    text: 'SQL',
                    value: 'sql'
                },
                {
                    text: 'JSON',
                    value: 'json'
                }
            ],
            setup: function(editor) {
                editor.on('change', function() {
                    editor.save();
                });
            }
        });

        // Auto-generate slug from title
        document.getElementById('judul').addEventListener('input', function() {
            const title = this.value;
            const slug = title.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '') // Remove special characters
                .replace(/\s+/g, '-') // Replace spaces with hyphens
                .replace(/-+/g, '-') // Replace multiple hyphens with single hyphen
                .trim('-'); // Remove leading/trailing hyphens

            document.getElementById('slug').value = slug;
        });

        // Character counter for excerpt
        const excerptTextarea = document.getElementById('excerpt');
        const excerptCounter = document.getElementById('excerptCount');

        excerptTextarea.addEventListener('input', function() {
            const currentLength = this.value.length;
            excerptCounter.textContent = `${currentLength}/255`;

            if (currentLength > 255) {
                excerptCounter.classList.add('text-red-500');
                excerptCounter.classList.remove('text-gray-400');
            } else {
                excerptCounter.classList.remove('text-red-500');
                excerptCounter.classList.add('text-gray-400');
            }
        });

        // Thumbnail preview
        document.getElementById('thumbnail').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('thumbnailPreview');

            if (file) {
                // Validasi ukuran file (2MB)
                if (file.size > 500 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ukuran file terlalu besar!',
                        text: 'Maksimal 2MB.',
                        toast: true,
                        position: 'top-end',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    e.target.value = '';
                    return;
                }

                // Validasi tipe file
                if (!file.type.startsWith('image/')) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File harus berupa gambar!',
                        toast: true,
                        position: 'top-end',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    e.target.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        // Form validation
        document.getElementById('formArtikel').addEventListener('submit', function(e) {
            const requiredFields = ['judul', 'excerpt', 'kategori_id', 'penulis_id', 'status'];
            let isValid = true;

            // Validate required fields
            requiredFields.forEach(field => {
                const input = document.getElementById(field);
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('border-red-500');
                    input.focus();
                } else {
                    input.classList.remove('border-red-500');
                }
            });

            // Validate TinyMCE content
            const content = tinymce.get('content').getContent();
            if (!content.trim()) {
                isValid = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Konten artikel tidak boleh kosong!',
                    toast: true,
                    position: 'top-end',
                    timer: 2000,
                    showConfirmButton: false
                });
                tinymce.get('content').focus();
            }

            // Validate excerpt length
            const excerpt = document.getElementById('excerpt').value;
            if (excerpt.length > 255) {
                isValid = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Ringkasan artikel maksimal 255 karakter!',
                    toast: true,
                    position: 'top-end',
                    timer: 2000,
                    showConfirmButton: false
                });
                document.getElementById('excerpt').focus();
            }

            if (!isValid) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Mohon lengkapi semua field yang wajib diisi!',
                    toast: true,
                    position: 'top-end',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        });

        // Remove error styling when user types
        document.querySelectorAll('input, select, textarea').forEach(input => {
            input.addEventListener('input', function() {
                this.classList.remove('border-red-500');
            });
        });

        @if (session('success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        @endif
    </script>
    @if ($errors->has('judul'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Judul artikel sudah digunakan!',
                    text: '{{ $errors->first('judul') }}',
                    timer: 2000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
            });
        </script>
    @endif
@endsection
