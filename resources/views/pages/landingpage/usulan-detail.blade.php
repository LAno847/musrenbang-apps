@extends('layouts.main.landingpage')

@section('page-content')
@php
    // Map status untuk warna konsisten dengan halaman landing lain
    $statusMap = [
        'Diajukan' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-700'],
        'Disetujui Desa / Kelurahan' => ['bg' => 'bg-sky-100', 'text' => 'text-sky-700'],
        'Disetujui Kecamatan' => ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-700'],
        'Disetujui Kota' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700'],
        'Ditolak' => ['bg' => 'bg-red-100', 'text' => 'text-red-700'],
    ];
    $status = $usulan->status ?? 'Diajukan';
    $st = $statusMap[$status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700'];

    // Bangun URL file gambar
    $fileUrl = null;
    if (!empty($usulan->file)) {
        if (filter_var($usulan->file, FILTER_VALIDATE_URL)) {
            $fileUrl = $usulan->file;
        } else {
            $fileUrl = asset('storage/' . ltrim($usulan->file, '/'));
        }
    }
@endphp

<section class="relative bg-gradient-to-b from-[#f4fbff] to-white">
    <div class="max-w-6xl mx-auto px-4 py-10 md:py-14">
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6">
            <div class="flex-1 min-w-0">
                <div class="inline-flex items-center gap-2 mb-3">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold {{ $st['bg'] }} {{ $st['text'] }}">
                        {{ $status }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-blue-50 text-blue-700">
                        <i class="ti ti-category-2 mr-1"></i>{{ $usulan->type ?? '-' }}
                    </span>
                    @if($usulan->kelurahan?->name)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-violet-50 text-violet-700">
                            <i class="ti ti-map-pin mr-1"></i>{{ $usulan->kelurahan?->name }}
                        </span>
                    @endif
                    @if($usulan->kecamatan?->name)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-teal-50 text-teal-700">
                            <i class="ti ti-map-2 mr-1"></i>{{ $usulan->kecamatan?->name }}
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight leading-tight">
                    {{ $usulan->judul ?? 'Detail Usulan' }}
                </h1>
                <p class="text-gray-500 mt-2">
                    Diajukan pada {{ $usulan->created_at?->setTimezone('Asia/Jakarta')?->format('d M Y, H:i') ?? '-' }}
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('usulan-masuk') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 bg-white hover:bg-gray-50 shadow-sm transition">
                    <i class="ti ti-arrow-left"></i>
                    <span>Kembali</span>
                </a>

                <button type="button"
                        id="btnSupport"
                        data-id="{{ $usulan->id }}"
                        data-url="{{ route('usulan.support', $usulan->id) }}"
                        class="group inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary text-white shadow hover:shadow-md active:scale-[0.98] transition">
                    <span id="heartIcon" class="mdi text-xl {{ $supportedByMe ? 'mdi-heart text-rose-100' : 'mdi-heart-outline' }}"></span>
                    <span>Dukung Usulan</span>
                    <span class="ms-1 text-white/90 font-semibold" id="support-count">{{ (int) ($usulan->usulan_supports_count ?? 0) }}</span>
                </button>
            </div>
        </div>
    </div>
</section>

<section class="py-8 md:py-12">
    <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Deskripsi -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6 md:p-7">
                <h2 class="text-lg font-semibold text-gray-900 mb-3">Deskripsi</h2>
                <div class="prose prose-sm max-w-none text-gray-700">
                    {!! nl2br(e($usulan->description ?? '-')) !!}
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Visual + Informasi -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Visual Pendukung</h3>
                @if ($fileUrl)
                    <a href="{{ $fileUrl }}" target="_blank" rel="noopener"
                       class="block group rounded-xl overflow-hidden border border-gray-100 shadow-sm">
                        <div class="bg-gray-50 aspect-[4/3] w-full overflow-hidden">
                            <img src="{{ $fileUrl }}" alt="Lampiran usulan"
                                 class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-200">
                        </div>
                        <div class="px-3 py-2 text-xs text-gray-500 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                            <span class="truncate">{{ basename($usulan->file) }}</span>
                            <span class="inline-flex items-center text-blue-600">
                                <i class="ti ti-external-link text-sm mr-1"></i>Lihat
                            </span>
                        </div>
                    </a>
                @else
                    <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 p-6 text-center">
                        <i class="ti ti-photo-off text-3xl text-gray-400"></i>
                        <div class="mt-2 text-sm text-gray-500">Tidak ada lampiran gambar</div>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Informasi Usulan</h3>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-gray-500">Nama Pelapor</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $usulan->fullname ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-gray-500">Kontak</dt>
                        @php $phone = $usulan->phone ?? null; @endphp
                        <dd class="text-sm font-medium text-gray-900">
                            @if($phone)
                                <a href="tel:{{ $phone }}" class="text-blue-700 hover:underline">{{ $phone }}</a>
                            @else
                                -
                            @endif
                        </dd>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-500">RT</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $usulan->rt ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-500">RW</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $usulan->rw ?? '-' }}</dd>
                        </div>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-gray-500">Kecamatan</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $usulan->kecamatan?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-gray-500">Desa / Kelurahan</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $usulan->kelurahan?->name ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</section>

{{-- Alert container dipakai oleh window.Alert dari ui-components --}}
@include('components.alert-container')

@push('scripts')
<script>
    (function() {
        const btn = document.getElementById('btnSupport');
        const icon = document.getElementById('heartIcon');
        const countEl = document.getElementById('support-count');
        if (!btn || !icon || !countEl) return;

        btn.addEventListener('click', async () => {
            const url = btn.getAttribute('data-url');
            if (!url) return;

            // Animasi micro-interaction kecil
            btn.classList.add('scale-[0.99]');
            setTimeout(() => btn.classList.remove('scale-[0.99]'), 120);

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                });

                if (res.status === 401) {
                    if (window.Alert) Alert.show({ type: 'info', message: 'Silakan login untuk mendukung usulan.' });
                    setTimeout(() => {
                        window.location.href = '{{ route('login') }}';
                    }, 900);
                    return;
                }

                const data = await res.json();
                const already = !!data.already_supported;
                const newCount = parseInt(data.count ?? (countEl.textContent || '0'), 10);

                countEl.textContent = isNaN(newCount) ? countEl.textContent : newCount;

                // Toggle ikon hati + animasi halus
                icon.classList.add('transition', 'duration-200');
                icon.classList.remove('mdi-heart-outline');
                icon.classList.add('mdi-heart', 'text-rose-100');

                // Micro interaction: pulse kecil di angka
                countEl.classList.add('animate-pulse');
                setTimeout(() => countEl.classList.remove('animate-pulse'), 300);

                if (window.Alert) {
                    Alert.show({
                        type: already ? 'info' : 'success',
                        message: already ? 'Anda sudah mendukung usulan ini.' : 'Terima kasih, dukungan Anda tercatat!',
                        timeout: 2500
                    });
                }
            } catch (e) {
                console.error(e);
                if (window.Alert) Alert.show({ type: 'error', message: 'Terjadi kesalahan. Coba beberapa saat lagi.' });
            }
        });
    })();
</script>
@endpush
@endsection