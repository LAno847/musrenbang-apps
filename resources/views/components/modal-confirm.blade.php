<div id="confirm-modal" class="fixed inset-0 z-[100] hidden">
    <div class="absolute inset-0 bg-gray-900/60 z-10" data-close="true"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4 z-20">
        <div class="bg-white rounded-3xl shadow-xl w-full max-w-sm overflow-hidden">
            <!-- Accent Bar -->
            <div class="h-1 bg-gradient-to-r from-red-500 to-pink-500"></div>

            <div class="px-6 py-8 text-center relative">

                <h3 id="confirm-modal-title" class="text-lg font-semibold text-gray-900 mb-2">Konfirmasi</h3>
                <p id="confirm-modal-text" class="text-sm text-gray-500 mb-8">Apakah Anda yakin?</p>

                <!-- Buttons: horizontal with Flexbox -->
                <div class="flex items-center gap-3">

                    <button id="confirm-modal-cancel" type="button"
                        class="flex-1 py-3 rounded-2xl border border-gray-200 text-gray-600 hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <!-- Default sekarang primary dan label generik -->
                    <button id="confirm-modal-confirm" type="button"
                        class="flex-1 py-3 rounded-2xl bg-primary text-white hover:brightness-110 transition-colors font-medium">
                        Ya, Lanjutkan
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>
