@extends('layouts.main.dashboard')
@section('title', 'Ubah Pengguna')

@section('page-content')
    <div class="w-full h-full">
        {{-- Header Halaman --}}
        <div class="mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Ubah Pengguna</h1>
                <p class="text-gray-600 mt-1">Detail akun dapat diperbarui sesuai jenis pengguna</p>
            </div>
            <a href="{{ route('users.index') }}"
               class="inline-flex items-center gap-2 bg-gray-500 text-white px-4 py-2 rounded-lg hover:brightness-110 transition">
                <i class="ti ti-arrow-left text-lg"></i>
                <span>Kembali</span>
            </a>
        </div>

        {{-- Tab Navigation (jenis pengguna dikunci) --}}
        <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex">
                    <button id="tab-admin"
                            class="tab-button py-3 px-6 border-b-2 {{ ($userType ?? 'admin') === 'admin' ? 'border-primary text-primary' : 'border-transparent text-gray-400 pointer-events-none opacity-50 cursor-not-allowed' }} font-medium focus:outline-none"
                            data-tab="admin"
                            aria-disabled="{{ ($userType ?? 'admin') === 'admin' ? 'false' : 'true' }}">
                        <i class="ti ti-shield-star mr-2"></i>Admin
                    </button>
                    <button id="tab-user"
                            class="tab-button py-3 px-6 border-b-2 {{ ($userType ?? 'admin') === 'user' ? 'border-primary text-primary' : 'border-transparent text-gray-400 pointer-events-none opacity-50 cursor-not-allowed' }} font-medium focus:outline-none"
                            data-tab="user"
                            aria-disabled="{{ ($userType ?? 'admin') === 'user' ? 'false' : 'true' }}">
                        <i class="ti ti-user mr-2"></i>User
                    </button>
                </nav>
            </div>

            {{-- Form Container --}}
            <div class="p-6">
                <form id="userForm" action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="user_type" name="user_type" value="{{ $userType ?? 'admin' }}">

                    {{-- Admin Tab Content --}}
                    <div id="admin-content" class="tab-content {{ ($userType ?? 'admin') === 'admin' ? '' : 'hidden' }}">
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
                                       value="{{ old('name', $user->name) }}"
                                       {{ ($userType ?? 'admin') === 'admin' ? '' : 'disabled' }}>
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
                                       value="{{ old('email', $user->email) }}"
                                       {{ ($userType ?? 'admin') === 'admin' ? '' : 'disabled' }}>
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="admin_password" class="block text-sm font-medium text-gray-700 mb-2">
                                    Kata Sandi (opsional)
                                </label>
                                <div class="relative">
                                    <input type="password"
                                           id="admin_password"
                                           name="password"
                                           class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 focus:ring-2 focus:ring-primary/50 focus:border-primary"
                                           placeholder="Kosongkan jika tidak diubah"
                                           {{ ($userType ?? 'admin') === 'admin' ? '' : 'disabled' }}>
                                    <button type="button"
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center toggle-password"
                                            data-target="admin_password">
                                        <i class="ti ti-eye text-gray-400"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                                <p class="text-gray-500 text-sm mt-1">Biarkan kosong jika tidak ingin mengganti kata sandi. Minimal 8 karakter jika diisi.</p>
                            </div>
                        </div>
                    </div>

                    {{-- User Tab Content --}}
                    <div id="user-content" class="tab-content {{ ($userType ?? 'admin') === 'user' ? '' : 'hidden' }}">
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
                                       value="{{ old('nik', $user->nik) }}"
                                       {{ ($userType ?? 'admin') === 'user' ? '' : 'disabled' }}>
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
                                       value="{{ old('name', $user->name) }}"
                                       {{ ($userType ?? 'admin') === 'user' ? '' : 'disabled' }}>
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
                            <span id="submit-text">{{ ($userType ?? 'admin') === 'admin' ? 'Perbarui Admin' : 'Perbarui User' }}</span>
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
    const userType = "{{ $userType ?? 'admin' }}";
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');
    const userTypeInput = document.getElementById('user_type');
    const submitText = document.getElementById('submit-text');
    const userForm = document.getElementById('userForm');

    // Kunci tab sesuai userType (tab lain disabled)
    tabButtons.forEach(btn => {
        const tab = btn.getAttribute('data-tab');
        if (tab !== userType) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                // Tab lain dinonaktifkan pada mode edit
            });
        }
    });

    // Tampilkan konten tab aktif saja
    tabContents.forEach(content => content.classList.add('hidden'));
    document.getElementById(userType + '-content').classList.remove('hidden');
    userTypeInput.value = userType;
    submitText.textContent = userType === 'admin' ? 'Perbarui Admin' : 'Perbarui User';

    // Password toggle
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

    // NIK hanya angka
    const nikInput = document.getElementById('user_nik');
    if (nikInput) {
        nikInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }

    // Validasi client-side
    userForm.addEventListener('submit', function(e) {
        let isValid = true;
        clearFormErrors();

        if (userType === 'admin') {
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
            // password opsional saat edit; validasi hanya jika diisi
            if (password && password.length < 8) {
                showFieldError('admin_password', 'Kata sandi minimal 8 karakter');
                isValid = false;
            }
        } else {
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
        if (!field) return;
        field.classList.remove('border-gray-300');
        field.classList.add('border-red-500');
        const existingError = field.parentNode.querySelector('.error-message');
        if (existingError) existingError.remove();
        const errorElement = document.createElement('p');
        errorElement.className = 'text-red-500 text-sm mt-1 error-message';
        errorElement.textContent = message;
        field.parentNode.appendChild(errorElement);
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
});
</script>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const userType = "{{ $userType ?? 'admin' }}";
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');
    const userTypeInput = document.getElementById('user_type');
    const submitText = document.getElementById('submit-text');
    const userForm = document.getElementById('userForm');

    // Kunci tab sesuai userType (tab lain disabled)
    tabButtons.forEach(btn => {
        const tab = btn.getAttribute('data-tab');
        if (tab !== userType) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                // Tab lain dinonaktifkan pada mode edit
            });
        }
    });

    // Tampilkan konten tab aktif saja
    tabContents.forEach(content => content.classList.add('hidden'));
    document.getElementById(userType + '-content').classList.remove('hidden');
    userTypeInput.value = userType;
    submitText.textContent = userType === 'admin' ? 'Perbarui Admin' : 'Perbarui User';

    // Password toggle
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

    // NIK hanya angka
    const nikInput = document.getElementById('user_nik');
    if (nikInput) {
        nikInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }

    // Validasi client-side
    userForm.addEventListener('submit', function(e) {
        let isValid = true;
        clearFormErrors();

        if (userType === 'admin') {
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
            // password opsional saat edit; validasi hanya jika diisi
            if (password && password.length < 8) {
                showFieldError('admin_password', 'Kata sandi minimal 8 karakter');
                isValid = false;
            }
        } else {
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
        if (!field) return;
        field.classList.remove('border-gray-300');
        field.classList.add('border-red-500');
        const existingError = field.parentNode.querySelector('.error-message');
        if (existingError) existingError.remove();
        const errorElement = document.createElement('p');
        errorElement.className = 'text-red-500 text-sm mt-1 error-message';
        errorElement.textContent = message;
        field.parentNode.appendChild(errorElement);
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Nonaktifkan input dari tab yang tidak aktif saat submit (mencegah konflik nama field)
    const userForm = document.getElementById('userForm');
    const userTypeInput = document.getElementById('user_type');

    userForm.addEventListener('submit', function(e) {
        const activeType = (userTypeInput?.value || 'admin');

        // Admin aktif => nonaktifkan input user
        if (activeType === 'admin') {
            document.querySelectorAll('#user-content input, #user-content select, #user-content textarea')
                .forEach(el => el.disabled = true);
            // pastikan field admin aktif
            document.querySelectorAll('#admin-content input, #admin-content select, #admin-content textarea')
                .forEach(el => el.disabled = false);
        } else {
            // User aktif => nonaktifkan input admin
            document.querySelectorAll('#admin-content input, #admin-content select, #admin-content textarea')
                .forEach(el => el.disabled = true);
            // pastikan field user aktif
            document.querySelectorAll('#user-content input, #user-content select, #user-content textarea')
                .forEach(el => el.disabled = false);
        }
    });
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