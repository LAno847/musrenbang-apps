{{-- Detail Usulan --}}
@extends('layouts.main.dashboard')
@section('title', 'Detail Usulan')

@section('page-content')
    @php
        // Mapping status ke style badge
        $status = $usulan->status ?? 'Diajukan';
        $statusStyles = [
            'Diajukan' => 'bg-gray-100 text-gray-700',
            'Disetujui Desa / Kelurahan' => 'bg-emerald-100 text-emerald-700',
            'Disetujui Kecamatan' => 'bg-indigo-100 text-indigo-700',
            'Disetujui Kota' => 'bg-purple-100 text-purple-700',
            'Ditolak' => 'bg-rose-100 text-rose-700',
        ];
        $statusClass = $statusStyles[$status] ?? 'bg-gray-100 text-gray-700';

        // Buat URL gambar
        $fileUrl = null;
        if (!empty($usulan->file)) {
            if (filter_var($usulan->file, FILTER_VALIDATE_URL)) {
                $fileUrl = $usulan->file;
            } else {
                $fileUrl = asset('storage/' . ltrim($usulan->file, '/'));
            }
        }
    @endphp

    <div class="w-full h-full">
        <div class="mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Detail Usulan</h1>
                <p class="text-sm text-gray-500 mt-1">Informasi rinci laporan yang dikirim oleh pengguna.</p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('usulan.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 bg-white hover:bg-gray-50 shadow-sm">
                    <i class="ti ti-arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            {{-- Kolom kiri: informasi utama --}}
            <div class="xl:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow border border-gray-100 p-6">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900">{{ $usulan->judul ?? '-' }}</h2>
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold {{ $statusClass }}">
                                    {{ $status }}
                                </span>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-blue-50 text-blue-700">
                                    <i class="ti ti-category-2 mr-1"></i>{{ $usulan->type ?? '-' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <div class="text-xs uppercase tracking-wide text-gray-500">Nama Pelapor</div>
                                <div class="text-sm font-medium text-gray-900">{{ $usulan->fullname ?? '-' }}</div>
                            </div>
                            <div>
                                <div class="text-xs uppercase tracking-wide text-gray-500">Kontak</div>
                                @php $phone = $usulan->phone ?? null; @endphp
                                @if($phone)
                                    <a href="tel:{{ $phone }}" class="text-sm font-medium text-blue-700 hover:underline">
                                        {{ $phone }}
                                    </a>
                                @else
                                    <div class="text-sm font-medium text-gray-900">-</div>
                                @endif
                            </div>
                            <div>
                                <div class="text-xs uppercase tracking-wide text-gray-500">RT / RW</div>
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $usulan->rt ?? '-' }} / {{ $usulan->rw ?? '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <div class="text-xs uppercase tracking-wide text-gray-500">Kecamatan</div>
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $usulan->kecamatan?->name ?? '-' }}
                                </div>
                            </div>
                            <div>
                                <div class="text-xs uppercase tracking-wide text-gray-500">Desa / Kelurahan</div>
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $usulan->kelurahan?->name ?? '-' }}
                                </div>
                            </div>
                            <div>
                                <div class="text-xs uppercase tracking-wide text-gray-500">Tanggal Dibuat</div>
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $usulan->created_at?->setTimezone('Asia/Jakarta')?->format('d M Y, H:i') ?? '-' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="bg-white rounded-2xl shadow border border-gray-100 p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-3">Deskripsi</h3>
                    <div class="prose prose-sm max-w-none text-gray-700">
                        {!! nl2br(e($usulan->description ?? '-')) !!}
                    </div>
                </div>
            </div>

            {{-- Kolom kanan: gambar/file --}}
            <div class="xl:col-span-1 space-y-6">
                <div class="bg-white rounded-2xl shadow border border-gray-100 p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-4">Lampiran Gambar</h3>

                    @if($fileUrl)
                        <a href="{{ $fileUrl }}" target="_blank" rel="noopener"
                           class="block group rounded-xl overflow-hidden border border-gray-100 shadow-sm">
                            <div class="bg-gray-50 aspect-[4/3] w-full overflow-hidden">
                                <img src="{{ $fileUrl }}"
                                     alt="Lampiran usulan"
                                     class="w-full h-full object-cover group-hover:scale-[1.01] transition-transform duration-200">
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

                    <div class="mt-4 text-xs text-gray-500">
                        Catatan: Lampiran pada usulan ini dianggap berupa gambar.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection