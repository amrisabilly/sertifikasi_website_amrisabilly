@extends('dashboard.layout.app', [
    'title' => 'Dashboard',
])

@section('content')
    <section class="h-full flex flex-col max-h-[95vh] w-full py-5 pt-10">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                Dashboard <span class="text-blue-600">
                    Pojok Coding
                </span>
            </h1>
            <p class="mt-2 text-gray-500 text-base">
                Portal artikel coding, framework, dan teknologi terkini untuk para developer.
            </p>
        </div>

        <!-- Card Section -->
        <div class="mb-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-2">
            <!-- Card Artikel -->
            <div class="flex h-[150px] flex-col justify-between rounded-xl bg-white p-4 shadow">
                <span class="text-left text-[18px] font-semibold text-gray-800">
                    Total Artikel
                </span>
                <div class="mt-auto flex items-center justify-between">
                    <span class="text-[33px] font-bold">
                        {{ $totalArtikel }}
                    </span>
                    <div class="flex h-[64px] w-[64px] items-center justify-center rounded-xl bg-[#4F46E5]/10">
                        <i class='bx bx-file-blank text-3xl text-[#4F46E5]'></i>
                    </div>
                </div>
            </div>

            <!-- Card Penulis -->
            <div class="flex h-[150px] flex-col justify-between rounded-xl bg-white p-4 shadow">
                <span class="text-left text-[20px] font-semibold text-gray-800">
                    Total Penulis
                </span>
                <div class="mt-auto flex items-center justify-between">
                    <span class="text-[33px] font-bold">
                        {{ $totalPenulis }}
                    </span>
                    <div class="flex h-[64px] w-[64px] items-center justify-center rounded-xl bg-[#059669]/10">
                        <i class='bx bx-user-circle text-3xl text-[#059669]'></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="flex flex-1 flex-col rounded-lg bg-white shadow p-5">
            {{-- Header dengan Judul dan Dropdown Tahun --}}
            <div class="mb-2 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Statistik Publikasi Artikel Bulanan</h3>
                <select id="yearSelector"
                    class="rounded-lg border text-xs focus:outline-none focus:ring focus:ring-blue-300">
                    <option value="2026">2026</option>
                    <option value="2025" selected>2025</option>
                    <option value="2024">2024</option>
                </select>
            </div>

            {{-- Canvas untuk Grafik --}}
            <div class="flex-1">
                <canvas id="myChart"></canvas>
            </div>
        </div>

        {{-- Data statistik akan ditampilkan di sini ketika sudah tersedia --}}
        {{-- <pre>
            {{ json_encode($statistikArtikel, JSON_PRETTY_PRINT) }}
        </pre> --}}
    </section>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Data statistik dari controller (jumlah artikel per bulan)
        const statistikArtikel = @json($statistikArtikel);
        const tahun = @json($tahun);

        const labels = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober',
            'November', 'Desember'
        ];

        // Siapkan data artikel per bulan (isi 0 jika tidak ada)
        const artikelPerBulan = [];
        for (let i = 1; i <= 12; i++) {
            artikelPerBulan.push(statistikArtikel[i] ?? 0);
        }

        const ctx = document.getElementById('myChart').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Artikel',
                    data: artikelPerBulan,
                    backgroundColor: 'rgba(79, 70, 229, 0.6)',
                    borderColor: 'rgba(79, 70, 229, 1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Laporan Bulanan Pojok Coding ' + tahun,
                        font: {
                            size: 18,
                            weight: 'bold'
                        },
                        color: '#374151'
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: '#e5e7eb',
                        borderWidth: 1
                    },
                    legend: {
                        display: false
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah',
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Bulan',
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    },
                },
            },
        });
    </script>

    {{-- SweetAlert for login success --}}
    @if (session('login_success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Login Berhasil',
                    text: '{{ session('login_success') }}',
                    timer: 2000,
                    showConfirmButton: false,
                    timerProgressBar: true,
                });
            });
        </script>
    @endif
@endsection
