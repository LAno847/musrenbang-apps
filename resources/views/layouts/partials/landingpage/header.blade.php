<header class="bg-white  py-3 px-6 shadow">
    <div class="container mx-auto flex justify-between items-center">
        <!-- Logo dan Brand -->
        <a href="{{ route('home') }}">
            <div class="flex gap-3 items-center">
                <img src="{{ asset('assets/image/logo-batu.png') }}" alt="Logo Batu" class="h-12 ">
                <img src="{{ asset('assets/image/sae.jpg') }}" alt="Logo SAE" class="h-14">
                <span class="text-xl font-semibold text-gray-800">e-Musrenbang</span>
            </div>
        </a>

        <!-- Navigation Menu -->
        <nav class="hidden md:flex gap-8 items-center">
            <a href="{{ route('visi-misi') }}"
                class="text-gray-600 hover:text-gray-800 transition-colors {{ request()->routeIs('visi-misi') ? 'text-primary hover:text-primary' : '' }}">Visi
                Misi</a>
            <a href="{{ route('usulan-masuk') }}"
                class="text-gray-600 hover:text-gray-800 transition-colors {{ request()->routeIs('usulan-masuk') ? 'text-primary hover:text-primary' : '' }}">Lihat
                usulan masuk</a>
            @if (auth()->check())
                <a href="/kirim-usulan" class="bg-primary text-white px-4 py-2 rounded-full transition-colors">Kirim
                    Usulan</a>
                {{-- User Menu Dropdown --}}
                <div class="relative" id="userMenuContainer">
                    <button type="button" id="userMenuButton" class="rounded-full cursor-pointer">
                        <i class="ti ti-user-circle text-4xl text-gray-700"></i>
                    </button>
                    <div id="userDropdown"
                        class="absolute right-0 mt-2 w-44 bg-white rounded-md shadow-lg hidden z-50 py-1">
                        <div class="w-full ">
                            <a href="/monitoring"
                                class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 cursor-pointer">
                                {{ auth()->user()->name }}
                            </a>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" clas>

                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 cursor-pointer">Logout</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}"
                    class="bg-primary text-white px-4 py-2 rounded-full transition-colors">Login</a>
            @endif

        </nav>

        <!-- Mobile Menu Button -->
        <button class="md:hidden p-2 cursor-pointer" onclick="toggleMobileMenu()">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                </path>
            </svg>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden mt-4 pb-4">
        <nav class="flex flex-col gap-4">
            <a href="{{ route('visi-misi') }}"
                class="px-4 py-2 transition-colors {{ request()->routeIs('visi-misi') ? 'text-primary' : 'text-gray-600 hover:text-gray-800' }}">
                Visi Misi
            </a>
            <a href="{{ route('usulan-masuk') }}"
                class="px-4 py-2 transition-colors {{ request()->routeIs('usulan-masuk') ? 'text-primary' : 'text-gray-600 hover:text-gray-800' }}">
                Lihat usulan masuk
            </a>

            @if (auth()->check())
                <a href="/kirim-usulan" class="px-4 py-2 transition-colors text-gray-600 hover:text-gray-800">
                    Kirim Usulan
                </a>
                <form method="POST" action="{{ route('logout') }}" class="px-4">
                    @csrf
                    <button type="submit"
                        class="w-full text-left bg-red-50 text-red-600 px-4 py-2 rounded-md hover:bg-red-100">
                        Logout
                    </button>
                </form>
            @else
                <div class="flex flex-col gap-2 px-4">
                    <a href="{{ route('login') }}" class="text-center bg-primary text-white px-4 py-2 rounded-md">
                        Login
                    </a>
                </div>
            @endif
        </nav>
    </div>
</header>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
    }

    // Toggle dropdown user
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('userMenuContainer');
        const btn = document.getElementById('userMenuButton');
        const dropdown = document.getElementById('userDropdown');

        if (!btn || !dropdown || !container) return;

        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', function(e) {
            if (!container.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                dropdown.classList.add('hidden');
            }
        });
    });
</script>
