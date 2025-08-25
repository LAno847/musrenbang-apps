@extends('layouts.main.landingpage')

@section('page-content')
    @php
        $statusMap = [
            'Diajukan' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-700'],
            'Disetujui Desa / Kelurahan' => ['bg' => 'bg-sky-100', 'text' => 'text-sky-700'],
            'Disetujui Kecamatan' => ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-700'],
            'Disetujui Kota' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700'],
            'Ditolak' => ['bg' => 'bg-red-100', 'text' => 'text-red-700'],
        ];
    @endphp

    <!-- Section Atas: Usulan Milik Saya -->
    <section class="bg-gradient-to-b from-[#f4fbff] to-white py-10">
        <div class="max-w-6xl mx-auto px-4">
            <div class="mb-6">
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Monitoring Saya</h1>
                <p class="text-gray-500 mt-1">Ringkasan usulan yang Anda ajukan.</p>
            </div>

            @php
                $myList = $usulan ?? collect();
            @endphp

            @if ($myList->isEmpty())
                <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-6 text-center text-gray-500">
                    Anda belum memiliki usulan.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach ($myList as $u)
                        @php
                            $st = $statusMap[$u->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700'];
                            $supportCount = (int) ($u->usulan_supports_count ?? $u->usulanSupports()->count());
                        @endphp
                        <div class="bg-white rounded-xl shadow-sm ring-1 ring-gray-100 p-5 relative">
                            <!-- Right-top info -->
                            <div class="absolute top-4 right-4 flex items-center gap-1 text-gray-500">
                                <span class="mdi mdi-heart-outline text-xl"></span>
                                <span class="text-xl font-medium">{{ $supportCount }}</span>
                            </div>

                            <div>
                                <div class="flex items-start justify-between gap-3 max-w-[90%]">
                                    <h3 class="text-lg font-semibold text-gray-900 leading-snug">
                                        {{ $u->judul }}
                                    </h3>

                                </div>
                                <span
                                    class="inline-flex shrink-0 items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $st['bg'] }} {{ $st['text'] }}">
                                    {{ $u->status }}
                                </span>
                                <div class="mt-1.5 text-sm text-gray-500 flex flex-wrap items-center gap-x-2">
                                    <span class="font-medium">{{ $u->type }}</span>
                                    <span class="text-gray-300">•</span>
                                    <span>{{ optional($u->kelurahan)->name ?? '-' }}</span>
                                </div>

                                <p class="mt-3 text-sm text-gray-700 line-clamp-3">
                                    {{ $u->description }}
                                </p>

                                @php
                                    $detail = [
                                        'judul' => $u->judul,
                                        'status' => $u->status,
                                        'type' => $u->type,
                                        'kelurahan' => optional($u->kelurahan)->name ?? '-',
                                        'kecamatan' => optional($u->kecamatan)->name ?? '-',
                                        'description' => $u->description,
                                    ];
                                @endphp
                                <div class="mt-4 flex items-center justify-between">
                                    <a href="{{ route('usulan.detail', $u->id) }}"
                                        class="text-sky-600 hover:text-sky-700 text-sm font-medium underline">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if ($myList instanceof \Illuminate\Contracts\Pagination\Paginator && $myList->hasPages())
                    <div class="mt-6">
                        {{ $myList->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>

    <!-- Section Bawah: Usulan yang Disupport -->
    <section class="bg-white py-10">
        <div class="max-w-6xl mx-auto px-4">
            <div class="mb-6">
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Usulan yang Saya Dukung</h2>
                <p class="text-gray-500 mt-1">Daftar usulan yang telah Anda berikan dukungan.</p>
            </div>

            @php
                $supportList = $usulanSupports ?? collect();
            @endphp

            @if ($supportList->isEmpty())
                <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-6 text-center text-gray-500">
                    Belum ada usulan yang Anda dukung.
                </div>
            @else
                <div class="mt-2 space-y-4">
                    @foreach ($supportList as $s)
                        @php
                            $u = $s->usulan; // ambil model Usulan dari relasi
                            if (!$u) {
                                continue;
                            }
                            $st = $statusMap[$u->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700'];
                            $supportCount = (int) ($u->usulan_supports_count ?? $u->usulanSupports()->count());
                            $supportedByMe = 1; // sudah pasti didukung oleh user
                        @endphp
                        <div class="bg-white rounded-xl shadow-sm ring-1 ring-gray-100 p-4 sm:p-5 relative">
                            <div class="absolute top-4 right-4 sm:top-5 sm:right-5 flex items-center gap-1 text-gray-500">
                                <span
                                    class="mdi text-xl {{ $supportedByMe ? 'mdi-heart text-rose-500' : 'mdi-heart-outline' }}"></span>
                                <span class="text-xl font-medium">
                                    {{ $supportCount }}
                                </span>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-3">
                                        <h3 class="text-base sm:text-lg font-semibold text-gray-900 truncate">
                                            {{ $u->judul }}
                                        </h3>
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $st['bg'] }} {{ $st['text'] }}">
                                            {{ $u->status }}
                                        </span>
                                    </div>

                                    <div class="mt-1.5 text-sm text-gray-500">
                                        <span class="font-medium">{{ $u->type }}</span>
                                        <span class="text-gray-300 mx-1">•</span>
                                        <span>{{ optional($u->kelurahan)->name ?? '-' }}</span>
                                    </div>

                                    <p class="mt-2 text-sm sm:text-[15px] text-gray-700 line-clamp-2">
                                        {{ $u->description }}
                                    </p>

                                    <div class="mt-3 flex items-center justify-between">
                                        @php
                                            $detail = [
                                                'judul' => $u->judul,
                                                'status' => $u->status,
                                                'type' => $u->type,
                                                'kelurahan' => optional($u->kelurahan)->name ?? '-',
                                                'kecamatan' => optional($u->kecamatan)->name ?? '-',
                                                'description' => $u->description,
                                            ];
                                        @endphp
                                        <a href="{{ route('usulan.detail', $u->id) }}"
                                            class="text-sky-600 hover:text-sky-700 text-sm font-medium underline">
                                            Lihat Detail
                                        </a>

                                        <!-- Karena sudah didukung, tidak tampilkan tombol Dukung -->
                                        <div class="h-6"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($supportList instanceof \Illuminate\Contracts\Pagination\Paginator && $supportList->hasPages())
                    <div class="mt-6">
                        {{ $supportList->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>

    <!-- Modal Detail (konsisten dengan halaman usulan-masuk) -->
    <div id="usulanDetailModal" class="hidden fixed inset-0 z-[60]">
        <div class="absolute inset-0 bg-black/40" onclick="window.Monitoring.closeDetail()"></div>
        <div class="relative max-w-xl mx-auto mt-24 bg-white rounded-2xl p-6 shadow-lg">
            <div class="flex items-start justify-between">
                <h2 class="text-xl font-bold" id="mdlTitle">Detail Usulan</h2>
                <button class="text-gray-400 hover:text-gray-600" onclick="window.Monitoring.closeDetail()">
                    <span class="mdi mdi-close text-2xl"></span>
                </button>
            </div>
            <div class="mt-4 space-y-2 text-sm">
                <div><span class="text-gray-500">Status:</span> <span id="mdlStatus" class="font-medium"></span></div>
                <div><span class="text-gray-500">Jenis:</span> <span id="mdlType" class="font-medium"></span></div>
                <div><span class="text-gray-500">Kelurahan:</span> <span id="mdlKel" class="font-medium"></span></div>
                <div><span class="text-gray-500">Kecamatan:</span> <span id="mdlKec" class="font-medium"></span></div>
                <div class="pt-2">
                    <div class="text-gray-500">Deskripsi:</div>
                    <div id="mdlDesc" class="text-gray-800"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Alert container untuk konsistensi feedback UI --}}
    @include('components.alert-container')

    <script>
        window.Monitoring = {
            openDetail(btn) {
                try {
                    const data = JSON.parse(btn.getAttribute('data-detail') || '{}');
                    document.getElementById('mdlTitle').textContent = data.judul || 'Detail Usulan';
                    document.getElementById('mdlStatus').textContent = data.status || '-';
                    document.getElementById('mdlType').textContent = data.type || '-';
                    document.getElementById('mdlKel').textContent = data.kelurahan || '-';
                    document.getElementById('mdlKec').textContent = data.kecamatan || '-';
                    document.getElementById('mdlDesc').textContent = data.description || '-';
                    document.getElementById('usulanDetailModal').classList.remove('hidden');
                } catch (e) {
                    console.error(e);
                }
            },
            closeDetail() {
                document.getElementById('usulanDetailModal').classList.add('hidden');
            }
        };
    </script>
@endsection
