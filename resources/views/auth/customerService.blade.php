@extends('layouts.app')
@section('title', 'Customer Service')

@section('content')
    <div class="bg-[#e2f7fa] min-h-screen p-6 flex justify-center items-center flex-col w-full">
        <div class="max-w-7xl w-full">
            <a href="/login" class="mb-4">
                <span class="mdi mdi-arrow-left text-2xl"></span>
            </a>
            <div class="flex justify-center mb-12">
                <div class="bg-white p-8 rounded-xl shadow-md w-fit ">
                    <div class="flex justify-center">
                        <img src="{{ asset('assets/image/phone.png') }}" alt="" width="36" height="36"
                            class="w-[36px] h-[36px] object-contain">
                    </div>
                    <h1 class="text-4xl font-bold text-center mt-4 mb-6">Hubungi CS</h1>
                    <p class="text-primary text-lg italic mb-6 text-center">
                        Belum Punya Akun? Kami Siap Membantu!
                    </p>
                    <p class="text-center text-gray-400 max-w-xl mb-6">Untuk dapat berpartisipasi dalam e-Musrenbang, Anda
                        perlu memiliki akun yang terdaftar. Silahkan hubungi admin melalui cs di bawah ini untuk mendapatkan
                        bantuan pendaftaran akun.</p>
                    <div class="bg-[#06B6D48A] rounded-xl p-3 max-w-xl">
                        <h1>
                            <span class="font-bold">Informasi Penting: </span>
                            Pendaftaran akun e-Musrenbang memerlukan verifikasi data kependudukan. Pastikan Anda menyiapkan
                            KTP.
                        </h1>
                    </div>
                </div>
            </div>
            <div class="flex justify-center">
                <div class="bg-white p-8 rounded-xl shadow-md w-fit ">
                    <div class="flex justify-center">
                        <img src="{{ asset('assets/image/whatsapp.png') }}" alt="" width="64" height="64"
                            class="w-[64px] h-[64px] object-contain">
                    </div>
                    <h1 class="text-2xl font-bold text-center mt-4 mb-6">WhatsApp CS</h1>
                    <p class="text-gray-400 text-lg mb-3 text-center">
                        Hubungi cs melalui Whatsapp untuk respon yang lebih cepat. </p>
                    <p class="text-center">
                        <span class="font-semibold text-gray-500">Jam Kerja :</span>
                        08.00 - 15.00 WIB
                    </p>
                    <p class="text-center">
                        <span class="font-semibold text-gray-500">Nomor : </span>
                        +62 812-3335-5363
                    </p>
                    <a href="https://wa.me/6281233355363" class="bg-[#06B6D4] text-white rounded-xl p-3 block text-center mt-6">
                        Chat WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
