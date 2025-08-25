@extends('layouts.main.landingpage')
@section('title', 'Program Unggulan')

@section('page-content')
    <div class="max-w-7xl mx-auto  py-12">
        <h1 class="text-4xl font-bold mb-3 text-center leading-tight">
            Program Unggulan
        </h1>
        <p class="text-center mb-12 text-xl text-gray-500">
            Beberapa program pembangunan unggulan yang telah dan sedang dilaksanakan
        </p>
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
    </div>
@endsection
