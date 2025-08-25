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

    <div class="bg-gradient-to-b from-[#f4fbff] to-white min-h-[60vh] py-8">
        <div class="max-w-5xl mx-auto px-4">
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-center">Daftar Usulan</h1>
            <p class="text-center text-gray-500 mt-1">Berikan vote Anda dengan memberikan dukung.</p>

            <!-- Filter Kelurahan -->
            <div class="mt-6">
                <form method="GET" class="max-w-xl mx-auto">
                    <div class="relative">
                        <select name="kelurahan"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 pe-11 text-gray-700 focus:ring-sky-400 focus:border-sky-400"
                            onchange="this.form.submit()">
                            <option value="">{{ __('Filter Desa/Kelurahan') }}</option>
                            @foreach ($kelurahans ?? [] as $k)
                                <option value="{{ $k->id }}" @selected(isset($selectedKelurahan) && (int) $selectedKelurahan === (int) $k->id)>
                                    {{ $k->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>

            <!-- List Usulan -->
            <div class="mt-6 space-y-4">
                @forelse ($usulans ?? [] as $u)
                    @php
                        $st = $statusMap[$u->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700'];
                        $supportCount = (int) ($u->usulan_supports_count ?? 0);
                        $supportedByMe = (int) ($u->supported_by_me ?? 0);
                    @endphp
                    <div class="bg-white rounded-xl shadow-sm ring-1 ring-gray-100 p-4 sm:p-5 relative">
                        <div class="absolute top-4 right-4 sm:top-5 sm:right-5 flex items-center gap-1 text-gray-500">
                            <span id="heart-{{ $u->id }}" data-heart
                                class="mdi text-xl {{ $supportedByMe ? 'mdi-heart text-rose-500' : 'mdi-heart-outline' }}">
                            </span>
                            <span class="text-xl font-medium" data-support-count id="count-{{ $u->id }}">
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
                                    <span>{{ $u->kelurahan->name ?? '-' }}</span>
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

                                    <div class="flex items-center gap-3">
                                        @if (auth()->check() && !$supportedByMe)
                                            <button type="button"
                                                class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg text-sm font-medium"
                                                data-supportable="true" data-id="{{ $u->id }}"
                                                data-url="{{ route('usulan.support', $u->id) }}"
                                                onclick="window.UsulanMasuk.support(this)">
                                                <span class="mdi mdi-thumb-up-outline text-base"></span>
                                                Dukung
                                            </button>
                                        @elseif(!auth()->check())
                                            <button type="button"
                                                class="inline-flex items-center gap-2 bg-gray-100 text-gray-400 px-3 py-1.5 rounded-lg text-sm font-medium cursor-not-allowed"
                                                title="Login untuk memberikan dukungan" disabled>
                                                <span class="mdi mdi-thumb-up-outline text-base"></span>
                                                Dukung
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-xl ring-1 ring-gray-100 p-6 text-center text-gray-500">
                        Belum ada usulan.
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if (isset($usulans) && $usulans instanceof \Illuminate\Contracts\Pagination\Paginator && $usulans->hasPages())
                <div class="mt-6">
                    {{ $usulans->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Detail -->
    <div id="usulanDetailModal" class="hidden fixed inset-0 z-[60]">
        <div class="absolute inset-0 bg-black/40" onclick="window.UsulanMasuk.closeDetail()"></div>
        <div class="relative max-w-xl mx-auto mt-24 bg-white rounded-2xl p-6 shadow-lg">
            <div class="flex items-start justify-between">
                <h2 class="text-xl font-bold" id="mdlTitle">Detail Usulan</h2>
                <button class="text-gray-400 hover:text-gray-600" onclick="window.UsulanMasuk.closeDetail()">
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

    {{-- Tambahkan container Alert agar desain/fungsi sama seperti di halaman dashboard --}}
    @include('components.alert-container')

    <script>
        window.UsulanMasuk = {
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
            },
            support(btn) {
                const id = btn.getAttribute('data-id');
                const url = btn.getAttribute('data-url');
                const countEl = document.getElementById(`count-${id}`);
                const heartEl = document.getElementById(`heart-${id}`);

                fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    })
                    .then(async (res) => {
                        const data = await res.json().catch(() => ({}));
                        if (res.ok) {
                            heartEl.classList.add('text-rose-500', 'mdi-heart');
                            heartEl.classList.remove('mdi-heart-outline');
                            if (typeof data.count === 'number') {
                                countEl.textContent = data.count;
                            }
                            // sembunyikan tombol
                            btn.remove();

                            // Tampilkan alert sukses (desain & fungsi sama dengan di dashboard users)
                            Alert.show({
                                type: 'success',
                                message: 'Terima kasih! Dukungan Anda berhasil disimpan.'
                            });
                        } else {
                            if (data && data.already_supported) {
                                heartEl.classList.add('text-rose-500', 'mdi-heart');
                                heartEl.classList.remove('mdi-heart-outline');
                                btn.remove();
                            } else {
                                alert(data.message || 'Gagal mengirim dukungan');
                            }
                        }
                    })
                    .catch(() => {
                        alert('Terjadi kesalahan jaringan');
                    });
            }
        };
    </script>
@endsection
