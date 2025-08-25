@extends('layouts.main.dashboard')
@section('title', 'Tambah Pengguna')

@section('page-content')
    <div class="w-full h-full">
        {{-- Header Halaman --}}
        <div class="mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tambah Pengguna</h1>
                <p class="text-gray-600 mt-1">Pilih tab untuk membuat Admin atau User dengan bidang yang sesuai</p>
            </div>
            <a href="{{ route('users.index') }}"
               class="inline-flex items-center gap-2 bg-gray-500 text-white px-4 py-2 rounded-lg hover:brightness-110 transition">
                <i class="ti ti-arrow-left text-lg"></i>
                <span>Kembali</span>
            </a>
        </div>

        {{-- Tab Navigation --}}
        <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex">
                    <button id="tab-admin" 
                            class="tab-button py-3 px-6 border-b-2 border-primary text-primary font-medium focus:outline-none active"
                            data-tab="admin">
                        <i class="ti ti-shield-star mr-2"></i>Admin
                    </button>
                    <button id="tab-user" 
                            class="tab-button py-3 px-6 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium focus:outline-none"
                            data-tab="user">
                        <i class="ti ti-user mr-2"></i>User
                    </button>
                </nav>
            </div>

            {{-- Form Container --}}
            <div class="p-6">
                <form id="userForm" action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <input type="hidden" id="user_type" name="user_type" value="admin">

                    {{-- Admin Tab Content --}}
                    <div id="admin-content" class="tab-content">
                        <div class="space-y-4">
                            <div>
                                <label for="admin_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="admin_name" 
                                       name="name" 
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary/50 focus:border-primary"
                                       placeholder="Masukkan nama lengkap"
                                       value="{{ old('name') }}">
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="admin_email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" 
                                       id="admin_email" 
                                       name="email" 
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary/50 focus:border-primary"
                                       placeholder="admin@example.com"
                                       value="{{ old('email') }}">
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="admin_password" class="block text-sm font-medium text-gray-700 mb-2">
                                    Kata Sandi <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="password" 
                                           id="admin_password" 
                                           name="password" 
                                           class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 focus:ring-2 focus:ring-primary/50 focus:border-primary"
                                           placeholder="Masukkan kata sandi">
                                    <button type="button" 
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center toggle-password"
                                            data-target="admin_password">
                                        <i class="ti ti-eye text-gray-400"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                                <p class="text-gray-500 text-sm mt-1">Minimal 8 karakter</p>
                            </div>
                        </div>
                    </div>

                    {{-- User Tab Content --}}
                    <div id="user-content" class="tab-content hidden">
                        <div class="space-y-4">
                            <div>
                                <label for="user_nik" class="block text-sm font-medium text-gray-700 mb-2">
                                    NIK (Nomor Induk Kependudukan) <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="user_nik" 
                                       name="nik" 
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary/50 focus:border-primary"
                                       placeholder="1234567890123456"
                                       maxlength="16"
                                       pattern="[0-9]{16}"
                                       value="{{ old('nik') }}">
                                @error('nik')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                                <p class="text-gray-500 text-sm mt-1">16 digit angka</p>
                            </div>

                            <div>
                                <label for="user_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="user_name" 
                                       name="name" 
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary/50 focus:border-primary"
                                       placeholder="Masukkan nama lengkap"
                                       value="{{ old('name') }}">
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="mt-6 flex justify-end gap-3">
                        <a href="{{ route('users.index') }}" 
                           class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-primary text-white rounded-lg hover:brightness-110 transition">
                            <i class="ti ti-device-floppy mr-2"></i>
                            <span id="submit-text">Simpan Admin</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');
    const userTypeInput = document.getElementById('user_type');
    const submitText = document.getElementById('submit-text');
    const userForm = document.getElementById('userForm');

    // Tab switching logic
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            
            // Remove active state from all tabs
            tabButtons.forEach(btn => {
                btn.classList.remove('active', 'border-primary', 'text-primary');
                btn.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Add active state to clicked tab
            this.classList.add('active', 'border-primary', 'text-primary');
            this.classList.remove('border-transparent', 'text-gray-500');
            
            // Hide all tab contents
            tabContents.forEach(content => {
                content.classList.add('hidden');
            });
            
            // Show target content
            document.getElementById(targetTab + '-content').classList.remove('hidden');
            
            // Update hidden input and submit text
            userTypeInput.value = targetTab;
            submitText.textContent = targetTab === 'admin' ? 'Simpan Admin' : 'Simpan User';
            
            // Clear form validation errors
            clearFormErrors();
        });
    });

    // Password toggle functionality
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const passwordInput = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('ti-eye');
                icon.classList.add('ti-eye-off');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('ti-eye-off');
                icon.classList.add('ti-eye');
            }
        });
    });

    // NIK input validation (only numbers)
    document.getElementById('user_nik').addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Form submission handling - PERBAIKAN UTAMA
    userForm.addEventListener('submit', function(e) {
        const activeTab = userTypeInput.value;
        
        // Disable input fields dari tab yang tidak aktif sebelum submit
        if (activeTab === 'admin') {
            // Disable user tab inputs
            document.getElementById('user_nik').disabled = true;
            document.getElementById('user_name').disabled = true;
            
            // Ensure admin inputs are enabled
            document.getElementById('admin_name').disabled = false;
            document.getElementById('admin_email').disabled = false;
            document.getElementById('admin_password').disabled = false;
        } else {
            // Disable admin tab inputs
            document.getElementById('admin_name').disabled = true;
            document.getElementById('admin_email').disabled = true;
            document.getElementById('admin_password').disabled = true;
            
            // Ensure user inputs are enabled
            document.getElementById('user_nik').disabled = false;
            document.getElementById('user_name').disabled = false;
        }
        
        // Lanjutkan dengan validasi client-side
        let isValid = true;
        clearFormErrors();
        
        if (activeTab === 'admin') {
            // Validate admin fields
            const name = document.getElementById('admin_name').value.trim();
            const email = document.getElementById('admin_email').value.trim();
            const password = document.getElementById('admin_password').value;
            
            if (!name) {
                showFieldError('admin_name', 'Nama harus diisi');
                isValid = false;
            }
            if (!email) {
                showFieldError('admin_email', 'Email harus diisi');
                isValid = false;
            } else if (!isValidEmail(email)) {
                showFieldError('admin_email', 'Format email tidak valid');
                isValid = false;
            }
            if (!password) {
                showFieldError('admin_password', 'Kata sandi harus diisi');
                isValid = false;
            } else if (password.length < 8) {
                showFieldError('admin_password', 'Kata sandi minimal 8 karakter');
                isValid = false;
            }
        } else {
            // Validate user fields
            const nik = document.getElementById('user_nik').value.trim();
            const name = document.getElementById('user_name').value.trim();
            
            if (!nik) {
                showFieldError('user_nik', 'NIK harus diisi');
                isValid = false;
            } else if (nik.length !== 16) {
                showFieldError('user_nik', 'NIK harus 16 digit');
                isValid = false;
            }
            if (!name) {
                showFieldError('user_name', 'Nama harus diisi');
                isValid = false;
            }
        }
        
        if (!isValid) {
            e.preventDefault();
            // Re-enable all inputs jika ada error
            document.querySelectorAll('input').forEach(input => {
                input.disabled = false;
            });
        }
    });

    function clearFormErrors() {
        document.querySelectorAll('.error-message').forEach(error => error.remove());
        document.querySelectorAll('.border-red-500').forEach(input => {
            input.classList.remove('border-red-500');
            input.classList.add('border-gray-300');
        });
    }

    function showFieldError(fieldId, message) {
        const field = document.getElementById(fieldId);
        field.classList.remove('border-gray-300');
        field.classList.add('border-red-500');
        
        // Remove existing error message
        const existingError = field.parentNode.querySelector('.error-message');
        if (existingError) existingError.remove();
        
        // Add new error message
        const errorElement = document.createElement('p');
        errorElement.className = 'text-red-500 text-sm mt-1 error-message';
        errorElement.textContent = message;
        field.parentNode.appendChild(errorElement);
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Set default tab state on load
    @if(session('user_type') === 'user' || old('user_type') === 'user')
        document.getElementById('tab-user').click();
    @else
        document.getElementById('tab-admin').click();
    @endif
});
</script>
@endpush

@push('styles')
<style>
.tab-button.active {
    border-color: rgb(59 130 246);
    color: rgb(59 130 246);
}
</style>
@endpush