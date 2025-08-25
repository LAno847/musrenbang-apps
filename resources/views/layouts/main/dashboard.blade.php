@extends('layouts.app')

@section('content')
<div class="flex min-h-screen">
    {{-- Sidebar --}}
    @include('layouts.partials.dashboard.sidebar')
    
    {{-- Main Content --}}
    <div class="flex-1 ml-64">
        <main class="p-6">
            @yield('page-content')
        </main>
    </div>
</div>
@endsection
