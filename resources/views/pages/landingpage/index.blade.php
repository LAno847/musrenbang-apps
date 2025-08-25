@extends('layouts.main.landingpage')

@section('page-content')
    {{-- Hero --}}
    <section id="hero" class=" bg-[#e2f7fa]  ">
        <div class="max-w-7xl mx-auto flex justify-between items-center h-[92vh]">
            <div class="container mx-auto px-4 h-full flex items-center ">
                <div class="max-w-xl">
                    <h1 class="text-6xl font-bold  leading-tight">
                        Sampaikan <br>aspirasimu
                    </h1>
                    <p class="text-5xl text-primary leading-relaxed italic">
                        Ayo bikin Batu
                    </p>
                    <p class="text-5xl mb-6 text-primary italic">
                        Makin <span class="font-bold ">SAE!</span>
                    </p>
                    <p class="max-w-lg text-xl text-gray-500">
                        Kirimkan usulan dan ide pembangunan Anda untuk memperkuat daerah melalui platform e-Musrenbang.
                    </p>
                    <div class="flex justify-start  mt-6">
                        <a href="/kirim-usulan" class="bg-primary text-white px-8 py-3 rounded-lg">
                            Kirim Usulan
                        </a>
                    </div>
                </div>
            </div>
            <div class="">
                <img src="{{ asset('assets/image/walikota.png') }}" alt="" class="w-3xl bg-white rounded-full">
            </div>
        </div>
    </section>

    {{-- Statistik Usulan --}}
    <section id="statistik-usulan" class="py-20">
        <div class="max-w-7xl mx-auto ">
            <h1 class="text-4xl mb-12 font-bold text-center leading-tight">
                Statistik Usulan
            </h1>
            <div class="flex justify-between items-center gap-8">
                <div class="w-1/3 bg-white p-6 rounded-xl shadow-xl py-12 ">
                    <h2 class="text-6xl mb-3 font-bold text-center text-primary">
                        {{ $dataStatistik['totalUsulan'] }}

                    </h2>
                    <p class="text-center mb-2 text-xl font-medium">
                        Usulan Masuk
                    </p>
                    <p class="text-gray-400 text-center">
                        Total usulan dari masyarakat
                    </p>
                </div>
                <div class="w-1/3 bg-white p-6 rounded-xl shadow-xl py-12 ">
                    <h2 class="text-6xl mb-3 font-bold text-center text-green-600">
                        {{ $dataStatistik['totalDiverifikasi'] }}
                    </h2>
                    <p class="text-center mb-2 text-xl font-medium">
                        Usulan Diverifikasi
                    </p>
                    <p class="text-gray-400 text-center">
                        Usulan yang sedang diverifikasi
                    </p>
                </div>
                <div class="w-1/3 bg-white p-6 rounded-xl shadow-xl py-12 ">
                    <h2 class="text-6xl mb-3 font-bold text-center text-blue-600">
                        {{ $dataStatistik['totalDisetujui'] }}
                    </h2>
                    <p class="text-center mb-2 text-xl font-medium">
                        Usulan Disetujui
                    </p>
                    <p class="text-gray-400 text-center">
                        Untuk selanjutnya diproses perencanaan di Kota Batu
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Program Unggulan --}}
    <section id="program-unggulan" class="py-20 bg-gray-100">
        <div class="max-w-7xl mx-auto ">
            <h1 class="text-4xl font-bold mb-3 text-center leading-tight">
                Program Strategis Daerah </h1>
            <p class="text-center mb-12 text-xl text-gray-500">
                Beberapa program strategis daerah yang telah dan sedang dilaksanakan 2025 - 2029 </p>
            <div class="flex justify-center items-center gap-12 mb-6">
                <div class="grid grid-cols-2 gap-6">
                    @foreach ($projects as $item)
                        <div class="bg-white p-4 rounded-xl shadow-xl flex gap-3">
                            <div class="{{ $item['color'] }} p-4 rounded-lg h-fit text">
                                @switch($item['icon'])
                                    @case('graduation')
                                        <img src="{{ asset('assets/image/graduation.svg') }}" alt="">
                                    @break

                                    @case('heart')
                                        <img src="{{ asset('assets/image/heart.svg') }}" alt="">
                                    @break

                                    @case('dashboard')
                                        <img src="{{ asset('assets/image/dashboard.svg') }}" alt="">
                                    @break
                                @endswitch
                            </div>
                            <div class="space-y-2">
                                <h1 class="text-xl font-bold">{{ $item['title'] }}</h1>
                                <p class="text-sm text-gray-500 max-w-[400px]">
                                    {{ $item['description'] }}
                                </p>
                                <div class="flex items-center gap-1 animate-pulse font-semibold">
                                    <div class="size-2 rounded-full {{ $item['statusClasses']['dot'] }}"></div>
                                    <p class="text-sm {{ $item['statusClasses']['text'] }}">{{ ucwords($item['status']) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <a href="/program-unggulan" class="text-primary flex justify-center items-center">
                Lainnya...
            </a>
        </div>
    </section>

    {{-- Kirim Ulasan --}}
    <section id="kirim-ulasan" class="py-20 bg-[#e3e8f1]">
        <div class="max-w-7xl mx-auto ">
            <div class="flex justify-center ">
                <div class="w-1/2 bg-[#d5faff] p-6 py-8 rounded-xl shadow-xl">
                    <div class="flex justify-center mb-5 ">
                        <div class=" p-4 text-white w-fit bg-primary rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24"
                                fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-info-circle">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path
                                    d="M12 2c5.523 0 10 4.477 10 10a10 10 0 0 1 -19.995 .324l-.005 -.324l.004 -.28c.148 -5.393 4.566 -9.72 9.996 -9.72zm0 9h-1l-.117 .007a1 1 0 0 0 0 1.986l.117 .007v3l.007 .117a1 1 0 0 0 .876 .876l.117 .007h1l.117 -.007a1 1 0 0 0 .876 -.876l.007 -.117l-.007 -.117a1 1 0 0 0 -.764 -.857l-.112 -.02l-.117 -.006v-3l-.007 -.117a1 1 0 0 0 -.876 -.876l-.117 -.007zm.01 -3l-.127 .007a1 1 0 0 0 0 1.986l.117 .007l.127 -.007a1 1 0 0 0 0 -1.986l-.117 -.007z" />
                            </svg>
                        </div>
                    </div>
                    <h1 class="text-2xl font-bold text-center text-gray-600 mb-3">Punya Ide Pembangunan?</h1>
                    <h1 class="text-lg text-center text-gray-500 mb-3">Sampaikan usulan Anda melalui platform e-Musrenbang
                        dan berkontribusi
                        dalam pembangunan Kota Batu</h1>
                    <div class="flex justify-center">
                        <a href="/kirim-usulan"
                            class="w-fit block mt-4 bg-primary text-white px-8 py-3 rounded-lg text-center">
                            Kirim Usulan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
