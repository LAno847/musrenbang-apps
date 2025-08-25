@extends('layouts.main.dashboard')
@section('title', 'Tambah Kecamatan')

@section('page-content')
    <div class="w-full h-full">
        <div class="mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <h1 class="text-2xl font-bold text-gray-800">Tambah Kecamatan</h1>
            <a href="{{ route('kecamatan.index') }}"
               class="inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                <i class="ti ti-arrow-left text-lg"></i>
                <span>Kembali</span>
            </a>
        </div>

        <div class="bg-white rounded-xl shadow border border-gray-100 p-6 ">
            <form action="{{ route('kecamatan.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Kecamatan</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama kecamatan"
                        class="w-full border border-gray-200 rounded-lg text-sm px-3 py-2 bg-white shadow-sm
                               placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition"
                        required
                    />
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit"
                        class="inline-flex items-center gap-2 bg-primary text-white px-4 py-2 rounded-lg hover:brightness-110 transition">
                        <i class="ti ti-check"></i>
                        <span>Simpan</span>
                    </button>
                    <a href="{{ route('kecamatan.index') }}"
                       class="inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                        <i class="ti ti-x"></i>
                        <span>Batal</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection