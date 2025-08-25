@extends('layouts.app')
@section('title', 'Login')

@section('content')
    <div class="bg-[#e2f7fa] h-screen flex justify-center items-center flex-col">
        <h1 class="text-4xl font-bold mb-6">Login e-Musrenbang</h1>
        <div class="bg-white p-6 rounded-lg shadow-md w-full max-w-md">
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Tab Navigation -->
            <div class="flex border-b border-gray-200 mb-4">
                <button
                    class="flex-1 py-2 px-4 text-center border-b-2 border-primary text-primary font-medium transition-all duration-300 ease-in-out"
                    id="admin-tab" onclick="switchTab('admin')">
                    Admin
                </button>
                <button
                    class="flex-1 py-2 px-4 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition-all duration-300 ease-in-out"
                    id="user-tab" onclick="switchTab('user')">
                    User
                </button>
            </div>

            <!-- Tab Content Container -->
            <div class="relative overflow-hidden">
                <!-- Admin Login Form -->
                <div id="admin-form"
                    class="tab-content transition-all duration-500 ease-in-out transform translate-x-0 opacity-100">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="admin_email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 transition-all duration-200"
                                id="admin_email" name="email" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="admin_password"
                                class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <input type="password"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 transition-all duration-200"
                                id="admin_password" name="password" required>
                        </div>
                        <button type="submit"
                            class="w-full bg-primary text-white py-2 px-4 rounded-md transition-all duration-200 transform cursor-pointer">
                            Login sebagai Admin
                        </button>
                    </form>
                </div>

                <!-- User Login Form -->
                <div id="user-form"
                    class="tab-content absolute top-0 left-0 w-full transition-all duration-500 ease-in-out transform translate-x-full opacity-0">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="user_nik" class="block text-sm font-medium text-gray-700 mb-2">NIK</label>
                            <input type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2  transition-all duration-200"
                                id="user_nik" name="nik" placeholder="Masukkan NIK Anda" value="{{ old('nik') }}"
                                required>
                            <p class="text-sm text-gray-500 mt-1">Masukkan NIK untuk login otomatis</p>
                        </div>
                        <button type="submit"
                            class="w-full bg-primary text-white py-2 px-4 rounded-md transition-all duration-200 transform cursor-pointer">
                            Login dengan NIK
                        </button>
                    </form>
                </div>
            </div>

            <div class="flex justify-center">
                <a href="{{ route('customer-service') }}" class="text-center text-primary mt-3 ">
                    Belum punya akun?
                </a>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            const adminForm = document.getElementById('admin-form');
            const userForm = document.getElementById('user-form');
            const adminTab = document.getElementById('admin-tab');
            const userTab = document.getElementById('user-tab');

            if (tab === 'admin') {
                // Animate to admin form
                adminForm.classList.remove('translate-x-full', 'opacity-0');
                adminForm.classList.add('translate-x-0', 'opacity-100');
                userForm.classList.remove('translate-x-0', 'opacity-100');
                userForm.classList.add('translate-x-full', 'opacity-0');

                // Update tab styles
                adminTab.classList.add('border-primary', 'text-primary');
                adminTab.classList.remove('border-transparent', 'text-gray-500');
                userTab.classList.remove('border-primary', 'text-primary');
                userTab.classList.add('border-transparent', 'text-gray-500');
            } else {
                // Animate to user form
                userForm.classList.remove('translate-x-full', 'opacity-0');
                userForm.classList.add('translate-x-0', 'opacity-100');
                adminForm.classList.remove('translate-x-0', 'opacity-100');
                adminForm.classList.add('-translate-x-full', 'opacity-0');

                // Update tab styles
                userTab.classList.add('border-primary', 'text-primary');
                userTab.classList.remove('border-transparent', 'text-gray-500');
                adminTab.classList.remove('border-primary', 'text-primary');
                adminTab.classList.add('border-transparent', 'text-gray-500');
            }
        }
    </script>

    <style>
        .tab-content {
            min-height: 200px;
        }
    </style>
@endsection
