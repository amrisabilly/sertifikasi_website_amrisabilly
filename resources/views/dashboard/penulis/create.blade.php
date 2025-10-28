@extends('dashboard.layout.app', [
    'title' => 'Tambah Penulis',
])

@section('style')
@endsection

@section('content')
    <section class="flex w-full pt-10">
        <div class="flex flex-col w-full">
            <div class="w-full">
                <div class="mb-6 flex justify-between items-start flex-shrink-0">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Tambah Penulis</h1>
                        <p class="mt-1 text-base text-gray-500">Tambah penulis baru untuk artikel coding dan framework
                        </p>
                    </div>
                </div>
                <div class="bg-white py-6 px-8 rounded-lg shadow-sm">
                    <form id="formPenulis" action="{{ route('dashboard.penulis.store') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-1 gap-6 max-w-lg mx-auto">

                            <!-- Preview Foto Profil -->
                            <div class="text-center">
                                <div class="mb-4">
                                    <img id="previewImage"
                                        src="https://ui-avatars.com/api/?name=User&background=4F46E5&color=fff&size=120"
                                        alt="Preview Foto"
                                        class="h-24 w-24 mx-auto rounded-full object-cover border-4 border-gray-200">
                                </div>
                            </div>

                            <!-- Nama Lengkap -->
                            <div>
                                <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="nama" name="nama_penulis" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:border-transparent text-base"
                                    placeholder="Masukkan nama lengkap penulis" value="{{ old('nama') }}">
                                @error('nama')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Foto Profil -->
                            <div>
                                <label for="foto" class="block text-sm font-medium text-gray-700 mb-2">
                                    Foto Profil
                                </label>
                                <input type="file" id="foto" name="foto_penulis" accept="image/*"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:border-transparent text-base">
                                <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, maksimal 500KB. Jika tidak diupload,
                                    akan menggunakan avatar otomatis.</p>
                                @error('foto')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Tombol Action -->
                        <div class="flex justify-center gap-4 mt-8 pt-6 border-t border-gray-200">
                            <a href="{{ route('dashboard.penulis.index') }}"
                                class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors duration-200 text-base font-medium">
                                <i class="bx bx-x mr-2"></i>
                                Batal
                            </a>
                            <button type="submit"
                                class="px-6 py-3 bg-[#4F46E5] text-white rounded-lg hover:bg-[#4338CA] focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:ring-offset-2 transition-colors duration-200 text-base font-medium">
                                <i class="bx bx-check mr-2"></i>
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script>
        // Preview foto yang diupload
        document.getElementById('foto').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('previewImage');

            if (file) {
                // Validasi ukuran file (500MB = 2 * 1024 * 1024 bytes)
                if (file.size > 500 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ukuran file terlalu besar!',
                        text: 'Maksimal 500KB.',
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

        // Update preview avatar berdasarkan nama
        document.getElementById('nama').addEventListener('input', function() {
            if (!document.getElementById('foto').files[0]) {
                updateAvatarPreview();
            }
        });

        function updateAvatarPreview() {
            const nama = document.getElementById('nama').value.trim();
            const preview = document.getElementById('previewImage');

            if (nama) {
                const encodedName = encodeURIComponent(nama);
                preview.src = `https://ui-avatars.com/api/?name=${encodedName}&background=4F46E5&color=fff&size=120`;
            } else {
                preview.src = 'https://ui-avatars.com/api/?name=User&background=4F46E5&color=fff&size=120';
            }
        }

        // Form validation
        document.getElementById('formPenulis').addEventListener('submit', function(e) {
            const nama = document.getElementById('nama').value.trim();
            const foto = document.getElementById('foto').files[0];

            if (!nama) {
                e.preventDefault();
                document.getElementById('nama').classList.add('border-red-500');
                document.getElementById('nama').focus();
                Swal.fire({
                    icon: 'error',
                    title: 'Nama lengkap wajib diisi!',
                    toast: true,
                    position: 'top-end',
                    timer: 2000,
                    showConfirmButton: false
                });
                return;
            }

            if (!foto) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Foto profil wajib diupload!',
                    toast: true,
                    position: 'top-end',
                    timer: 2000,
                    showConfirmButton: false
                });
                return;
            }

            document.getElementById('nama').classList.remove('border-red-500');
        });

        // Remove error styling when user types
        document.getElementById('nama').addEventListener('input', function() {
            this.classList.remove('border-red-500');
        });

        // SweetAlert success notification after create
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

        // Error notification for duplicate penulis
        @if ($errors->has('nama_penulis'))
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Nama penulis sudah terdaftar!',
                    text: '{{ $errors->first('nama_penulis') }}',
                    timer: 2000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
            });
        @endif
    </script>
@endsection
