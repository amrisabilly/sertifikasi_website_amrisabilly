@extends('dashboard.layout.app', [
    'title' => 'Edit Penulis',
])

@section('style')
@endsection

@section('content')
    <section class="flex w-full pt-10">
        <div class="flex flex-col w-full">
            <div class="w-full">
                <div class="mb-6 flex justify-between items-start flex-shrink-0">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Edit Penulis</h1>
                        <p class="mt-1 text-base text-gray-500">Edit data penulis artikel coding dan framework</p>
                    </div>
                </div>
                <div class="bg-white py-6 px-8 rounded-lg shadow-sm">
                    <form id="formPenulis" action="{{ route('dashboard.penulis.update', $penulis->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 gap-6 max-w-lg mx-auto">

                            <!-- Preview Foto Profil -->
                            <div class="text-center">
                                <div class="mb-4">
                                    <img id="previewImage"
                                        src="{{ $penulis->foto_penulis
                                            ? asset('storage/penulis/' . $penulis->foto_penulis)
                                            : 'https://ui-avatars.com/api/?name=' . urlencode($penulis->nama_penulis) . '&background=4F46E5&color=fff&size=120' }}"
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
                                    placeholder="Masukkan nama lengkap penulis"
                                    value="{{ old('nama_penulis', $penulis->nama_penulis) }}">
                                @error('nama_penulis')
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
                                <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, maksimal 2MB. Kosongkan jika tidak
                                    ingin mengubah foto.</p>
                                @if ($penulis->foto_penulis)
                                    <p class="mt-1 text-xs text-blue-600">Foto saat ini: {{ $penulis->foto_penulis }}</p>
                                @endif
                                @error('foto_penulis')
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
    <script>
        // Preview foto yang diupload
        document.getElementById('foto').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('previewImage');
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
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

        // Form validation (hanya nama yang required)
        document.getElementById('formPenulis').addEventListener('submit', function(e) {
            const nama = document.getElementById('nama').value.trim();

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

            document.getElementById('nama').classList.remove('border-red-500');
        });

        document.getElementById('nama').addEventListener('input', function() {
            this.classList.remove('border-red-500');
        });

        // SweetAlert success notification after update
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
