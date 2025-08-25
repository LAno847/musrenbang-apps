{{-- Sidebar --}}
<div class="fixed left-0 top-0 w-64 h-screen bg-gradient-to-b from-[#061832] to-[#0C2D65] flex flex-col z-40">
    {{-- Header Sidebar --}}
    <div class="p-6 border-b border-gray-600/20">
        {{-- Logo --}}
        <div class="flex flex-col items-center mb-4">
            <img src="{{ asset('assets/image/logo-batu.png') }}" alt="Logo" class="w-16 h-16 mb-3">
            <h1 class="text-white text-xl font-bold">e-Musrenbang</h1>
        </div>
    </div>

    {{-- Menu Navigasi --}}
    <nav class="flex-1 py-6">
        <ul class="space-y-2 px-4">
            {{-- Dashboard Menu --}}
            <li>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center px-4 py-3 text-white hover:bg-white/10 rounded-lg transition-colors duration-200 {{ request()->routeIs('dashboard') ? 'bg-white/20' : '' }}">
                    <i class="ti ti-dashboard text-xl mr-3"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
            </li>

            {{-- User Menu --}}
            <li>
                <a href="{{ route('users.index') }}"
                    class="flex items-center px-4 py-3 text-white hover:bg-white/10 rounded-lg transition-colors duration-200 {{ Request::is('dashboard/users*') ? 'bg-white/20' : '' }}">
                    <i class="ti ti-users text-xl mr-3"></i>
                    <span class="font-medium">User</span>
                </a>
            </li>

            {{-- Kecamatan Menu --}}
            <li>
                <a href="{{ route('kecamatan.index') }}"
                   class="flex items-center px-4 py-3 text-white hover:bg-white/10 rounded-lg transition-colors duration-200 {{ Request::is('dashboard/kecamatan*') ? 'bg-white/20' : '' }}">
                    <i class="ti ti-map-pin text-xl mr-3"></i>
                    <span class="font-medium">Kecamatan</span>
                </a>
            </li>

            {{-- Usulan Menu --}}
            <li>
                <a href="{{ route('usulan.index') }}"
                   class="flex items-center px-4 py-3 text-white hover:bg-white/10 rounded-lg transition-colors duration-200 {{ Request::is('dashboard/usulan*') ? 'bg-white/20' : '' }}">
                    <i class="ti ti-list-details text-xl mr-3"></i>
                    <span class="font-medium">Usulan</span>
                </a>
            </li>
        </ul>
    </nav>

    {{-- Footer Sidebar --}}
    <div class="p-4 border-t border-gray-600/20">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center justify-center px-4 py-3 text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors duration-200 cursor-pointer">
                <i class="ti ti-logout text-xl mr-2"></i>
                <span class="font-medium">Logout</span>
            </button>
        </form>
    </div>
</div>
