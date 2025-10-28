@extends('dashboard.layout.app', [
    'title' => 'Data Penulis',
])

@section('style')
    <style>
        /* Bungkus container length dan search */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 20px;
        }

        /* Styling dropdown "Show entries" */
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 6px 6px;
            background-color: #f9fafb;
            color: #374151;
        }

        /* Styling input "Search" */
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 6px 10px;
            background-color: #f9fafb;
            color: #374151;
            transition: 0.2s;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            outline: none;
        }

        /* Posisi kiri-kanan */
        .dataTables_wrapper .dataTables_length {
            float: left;
        }

        .dataTables_wrapper .dataTables_filter {
            float: right;
        }

        /* Responsive rapi di layar kecil */
        @media (max-width: 640px) {

            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter {
                float: none;
                text-align: center;
            }
        }
    </style>
@endsection

@section('content')
    <section class="flex w-full pt-10">
        <div class="flex flex-col w-full">
            <div class="w-full ">
                <div class="mb-6 flex  justify-between items-start flex-shrink-0">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Data Penulis</h1>
                        <p class="mt-1 text-base text-gray-500">Kelola data penulis artikel coding dan framework</p>
                    </div>
                    <div class="flex gap-3">
                        {{-- Tambah Penulis Button --}}
                        <a href="{{ route('dashboard.penulis.create') }}"
                            class="bg-[#4F46E5] hover:bg-[#4338CA] text-white px-4 py-2
                            rounded-lg flex items-center gap-2 font-medium transition-colors shadow-sm text-sm">
                            <i class="bx bx-plus text-lg"></i>
                            Tambah Penulis
                        </a>
                    </div>
                </div>
                <div class="bg-white py-4 md:py-7 px-4 md:px-8 xl:px-10 rounded-md">
                    <div class="mt-4 overflow-x-auto">
                        <table id="example" class="display" style="overflow-x: scroll;">
                            <thead>
                                <tr>
                                    <th style="text-align: center">No</th>
                                    <th style="text-align: center">Profil</th>
                                    <th style="text-align: center">Nama Penulis</th>
                                    <th style="text-align: center">Jumlah Artikel</th>
                                    <th style="text-align: center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($penulis as $key => $item)
                                    <tr>
                                        <td class="text-center">{{ $key + 1 }}</td>
                                        <td class="text-center">
                                            <div class="flex justify-center">
                                                <img class="h-12 w-12 rounded-full object-cover"
                                                    src="{{ $item->foto_penulis
                                                        ? asset('storage/penulis/' . $item->foto_penulis)
                                                        : 'https://ui-avatars.com/api/?name=' . urlencode($item->nama_penulis) . '&background=4F46E5&color=fff' }}"
                                                    alt="{{ $item->nama_penulis }}">
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="text-sm font-medium text-gray-900">{{ $item->nama_penulis }}</div>
                                        </td>
                                        <td class="text-center">
                                            <span
                                                class="text-lg font-bold text-gray-900">{{ $item->artikel()->count() }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="flex justify-center gap-2">
                                                <a href="{{ route('dashboard.penulis.edit', $item->id) }}"
                                                    class="inline-flex items-center justify-center rounded bg-yellow-500 p-2 hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2">
                                                    <i class="bx bx-edit text-white text-sm"></i>
                                                </a>
                                                <button type="button" onclick="openDeleteModal({{ $item->id }})"
                                                    class="focus:ring-2 focus:ring-offset-2 inline-flex items-center justify-center p-2 bg-red-500 hover:bg-red-600 focus:outline-none rounded">
                                                    <i class="bx bx-trash-alt text-white text-sm"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Modal Konfirmasi Hapus -->
                        <div id="deleteModal"
                            class="fixed inset-0 z-10 hidden items-center justify-center bg-black bg-opacity-50 flex">
                            <div class="w-full max-w-md rounded-lg bg-white p-6 text-center">
                                <div class="mb-4 flex justify-center">
                                    <i class="bx bx-error-circle text-[#4F46E5] text-6xl"></i>
                                </div>
                                <h3 class="mb-2 text-lg font-medium leading-6 text-gray-900" id="modal-title">Konfirmasi
                                    Hapus</h3>
                                <p class="mb-6 text-base text-gray-500">Apakah Anda yakin ingin menghapus data penulis ini?
                                    Semua
                                    artikel terkait juga akan dihapus.</p>
                                <div class="flex w-full justify-center gap-4">
                                    <form id="deleteForm" method="POST" class="w-1/2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="rounded-lg bg-[#4F46E5] w-full px-6 py-2 text-white text-center hover:bg-[#4F46E5] focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:ring-offset-2">Hapus</button>
                                    </form>
                                    <button type="button"
                                        class="rounded-lg border border-gray-300 w-1/2 px-6 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2"
                                        onclick="closeDeleteModal()">Batal</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script>
        let deleteModal = document.getElementById('deleteModal');
        let deleteForm = document.getElementById('deleteForm');

        function openDeleteModal(authorId) {
            deleteForm.action = "{{ url('dashboard/penulis') }}/" + authorId;
            deleteModal.classList.remove('hidden');
        }

        function closeDeleteModal() {
            deleteModal.classList.add('hidden');
        }

        // SweetAlert success notification after delete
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
@endsection
