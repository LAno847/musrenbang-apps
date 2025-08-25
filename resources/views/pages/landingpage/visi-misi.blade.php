@extends('layouts.main.landingpage')

@section('page-content')
    <section class="my-10 max-w-7xl mx-auto">
        <h1 class="text-4xl font-bold text-center mb-10">Visi Misi</h1>
        <p class="text-3xl font-semibold">Visi</p>
        <p class="text-xl mt-3 text-gray-500 max-w-5xl">
            Kota Batu Madani, Berkelanjutan, Agro-Kreatif, Terpadu, Unggul, Sinergis, Akomodatif, dan Ekologis Menuju
            Generasi Emas 2045.
        </p>
        <p class="text-3xl font-semibold mt-10 mb-3">Misi</p>
        <div class="grid grid-cols-3 gap-8">

            @foreach ($datas as $data)
                <div class="{{ $data['color'] }} p-5 rounded-lg shadow-md flex gap-3 items-center">
                    <div class="w-[53px] h-[53px] shrink-0">
                        <img src="{{ asset('assets/image/' . $data['icon']) }}" alt="" width="53" height="53"
                            class="w-[53px] h-[53px] object-contain">
                    </div>
                    <div class="flex-1 text-white text-lg">
                        <p>{{ $data['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
