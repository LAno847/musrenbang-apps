@extends('layouts.main.dashboard')
@section('title', 'Dashboard')

@section('page-content')
    <div class="w-full h-full">
        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Dashboard Sistem Usulan E-Musrenbang</h1>
            <p class="text-gray-500">Kelola dan pantau sistem pelayanan e-musrenbang Kota Batu</p>
        </div>

        {{-- Statistik Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
            {{-- Card: Usulan Masuk --}}
            <div class="relative bg-white rounded-xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition">
                <div class="absolute inset-x-0 -top-px h-1 bg-gradient-to-r from-blue-500 to-blue-300 rounded-t-xl"></div>
                <div class="absolute top-4 right-4 w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center">
                    <i class="ti ti-inbox text-blue-500 text-xl"></i>
                </div>
                <h3 class="text-sm font-medium text-gray-500">Usulan Masuk</h3>
                <div class="mt-2">
                    <p class="text-3xl font-extrabold text-gray-800">{{ $totalUsulanLast30 }}</p>
                    <p class="text-sm text-gray-500">30 hari terakhir</p>
                </div>
            </div>

            {{-- Card: Proses Diverifikasi --}}
            <div class="relative bg-white rounded-xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition">
                <div class="absolute inset-x-0 -top-px h-1 bg-gradient-to-r from-rose-500 to-rose-300 rounded-t-xl"></div>
                <div class="absolute top-4 right-4 w-9 h-9 rounded-xl bg-rose-50 flex items-center justify-center">
                    <i class="ti ti-alert-triangle text-rose-500 text-xl"></i>
                </div>
                <h3 class="text-sm font-medium text-gray-500">Proses Diverifikasi</h3>
                <div class="mt-2">
                    <p class="text-3xl font-extrabold text-gray-800">{{ $prosesVerifikasiLast30 }}</p>
                    <p class="text-sm text-gray-500">Memerlukan tindakan</p>
                </div>
            </div>

            {{-- Card: Sudah Direview --}}
            <div class="relative bg-white rounded-xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition">
                <div class="absolute inset-x-0 -top-px h-1 bg-gradient-to-r from-emerald-500 to-emerald-300 rounded-t-xl">
                </div>
                <div class="absolute top-4 right-4 w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center">
                    <i class="ti ti-circle-check text-emerald-500 text-xl"></i>
                </div>
                <h3 class="text-sm font-medium text-gray-500">Sudah Direview</h3>
                <div class="mt-2">
                    <p class="text-3xl font-extrabold text-gray-800">{{ $sudahDireviewLast30 }}</p>
                    <p class="text-sm text-gray-500">Tanggapan diberikan</p>
                </div>
            </div>

            {{-- Card: Progress --}}
            <div class="relative bg-white rounded-xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition">
                <div class="absolute inset-x-0 -top-px h-1 bg-gradient-to-r from-purple-500 to-purple-300 rounded-t-xl">
                </div>
                <div class="absolute top-4 right-4 w-9 h-9 rounded-xl bg-purple-50 flex items-center justify-center">
                    <i class="ti ti-timeline text-purple-500 text-xl"></i>
                </div>
                <h3 class="text-sm font-medium text-gray-500">Progress</h3>
                <div class="mt-2">
                    <p class="text-3xl font-extrabold text-gray-800">{{ $progressPercent }}%</p>
                    <p class="text-sm text-gray-500">Tingkat penyelesaian</p>
                </div>
                <div class="mt-3">
                    <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-purple-500 to-purple-300 rounded-full"
                            style="width: {{ $progressPercent }}%;"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Section 1 --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
            <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-semibold text-gray-700">
                        Trend Usulan (30 Hari Terakhir)
                    </h3>
                </div>

                <div class="w-full">
                    <canvas id="dailyLineChart" height="140"></canvas>
                </div>

                {{-- Progress verifikasi vs disetujui --}}
                <div class="mt-6">
                    <div class="flex items-center justify-between text-sm text-gray-600 mb-2">
                        <span>Proses Verifikasi: {{ $progressData['verified'] }}</span>
                        <span>Disetujui: {{ $progressData['approved'] }}</span>
                    </div>
                    <div class="w-full h-3 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full flex">
                            <div class="bg-amber-400" style="width: {{ $progressData['verified_percent'] }}%"></div>
                            <div class="bg-emerald-500" style="width: {{ $progressData['approved_percent'] }}%"></div>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center gap-4 text-xs text-gray-500">
                        <div class="flex items-center gap-2">
                            <span class="inline-block w-3 h-3 rounded-sm bg-amber-400"></span>
                            <span>Proses Verifikasi ({{ $progressData['verified_percent'] }}%)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="inline-block w-3 h-3 rounded-sm bg-emerald-500"></span>
                            <span>Disetujui ({{ $progressData['approved_percent'] }}%)</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Donut Chart: Distribusi Status Usulan --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-semibold text-gray-700">Distribusi Status Usulan</h3>
                </div>
                <div class="w-full flex justify-center">
                    <div class="w-full max-w-lg">
                        <canvas id="statusDonutChart" class="w-full h-full"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Section 2: Type & Kecamatan --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
            {{-- Bar: Type --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-semibold text-gray-700">Jumlah Usulan per Tipe</h3>
                </div>
                <div class="w-full">
                    <canvas id="typeBarChart" height="140"></canvas>
                </div>
            </div>

            {{-- Column: Kecamatan --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-semibold text-gray-700">Jumlah Usulan per Kecamatan</h3>
                </div>
                <div class="w-full">
                    <canvas id="kecamatanColumnChart" height="140"></canvas>
                </div>
            </div>
        </div>

        {{-- Tabel: 5 Usulan Terbaru --}}
        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6 mt-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-gray-700">5 Usulan Terbaru</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            <th class="px-4 py-2">Judul</th>
                            <th class="px-4 py-2">Kecamatan</th>
                            <th class="px-4 py-2">Kelurahan</th>
                            <th class="px-4 py-2">Tipe</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Tanggal</th>
                            <th class="px-4 py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($latestUsulans as $u)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 text-sm text-gray-800 font-medium">{{ $u->judul }}</td>
                                <td class="px-4 py-2 text-sm text-gray-700">{{ $u->kecamatan?->name ?? '-' }}</td>
                                <td class="px-4 py-2 text-sm text-gray-700">{{ $u->kelurahan?->name ?? '-' }}</td>
                                <td class="px-4 py-2 text-sm text-gray-700">{{ $u->type }}</td>
                                <td class="px-4 py-2 text-sm">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs bg-gray-100 text-gray-700">
                                        {{ $u->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-sm text-gray-600">{{ $u->created_at?->setTimezone('Asia/Jakarta')?->format('d M Y, H:i') }}</td>
                                <td class="px-4 py-2 text-sm">
                                    <a href="{{ url('dashboard/usulan/'.$u->id) }}" class="text-blue-600 hover:underline">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-4 text-center text-sm text-gray-500">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Chart.js + Init --}}
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            const lineLabels = @json($labels);
            const lineValues = @json($lineData);

            // Line Chart (30 hari terakhir)
            const lineCtx = document.getElementById('dailyLineChart').getContext('2d');
            new Chart(lineCtx, {
                type: 'line',
                data: {
                    labels: lineLabels,
                    datasets: [{
                        label: 'Usulan Masuk',
                        data: lineValues,
                        borderColor: '#3B82F6',
                        backgroundColor: '#3B82F6',
                        fill: false,
                        tension: 0.3,
                        pointRadius: 3,
                    }]
                },
                options: {
                    responsive: true,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: { labels: { color: '#374151' } },
                        tooltip: { mode: 'index', intersect: false }
                    },
                    scales: {
                        x: { ticks: { color: '#6B7280' } },
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, color: '#6B7280' }
                        }
                    }
                }
            });

            // Donut Chart: Status Usulan
            const statusLabels = @json($donutData['labels']);
            const statusValues = @json($donutData['values']);
            const statusColors = ['#3B82F6', '#F59E0B', '#A855F7', '#10B981', '#EF4444'];

            const donutCtx = document.getElementById('statusDonutChart').getContext('2d');
            new Chart(donutCtx, {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusValues,
                        backgroundColor: statusColors.slice(0, statusLabels.length),
                        borderWidth: 0,
                        radius: '85%',
                        cutout: '70%',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: 8 },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: '#374151' }
                        }
                    }
                }
            });

            // Bar: Type
            const typeLabels = @json($typeChart['labels']);
            const typeValues = @json($typeChart['values']);
            const typeCtx = document.getElementById('typeBarChart').getContext('2d');
            new Chart(typeCtx, {
                type: 'bar',
                data: {
                    labels: typeLabels,
                    datasets: [{
                        label: 'Jumlah',
                        data: typeValues,
                        backgroundColor: ['#10B981', '#3B82F6'],
                        borderRadius: 4,
                        borderSkipped: 'bottom',
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { ticks: { color: '#6B7280' } },
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, color: '#6B7280' }
                        }
                    }
                }
            });

            // Column: Kecamatan
            const kecLabels = @json($kecamatanChart['labels']);
            const kecValues = @json($kecamatanChart['values']);
            const kecCtx = document.getElementById('kecamatanColumnChart').getContext('2d');

            // palette untuk banyak kecamatan
            const palette = ['#3B82F6','#10B981','#F59E0B','#A855F7','#EF4444','#06B6D4','#84CC16','#F97316','#EC4899','#22C55E'];
            const kecColors = kecLabels.map((_, i) => palette[i % palette.length]);

            new Chart(kecCtx, {
                type: 'bar',
                data: {
                    labels: kecLabels,
                    datasets: [{
                        label: 'Jumlah',
                        data: kecValues,
                        backgroundColor: kecColors,
                        borderRadius: 4,
                        borderSkipped: 'bottom',
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { ticks: { color: '#6B7280' } },
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, color: '#6B7280' }
                        }
                    }
                }
            });
        </script>
    </div>
@endsection
