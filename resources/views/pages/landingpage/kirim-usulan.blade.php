@extends('layouts.main.landingpage')
@section('title', 'Kirim Usulan')

@section('page-content')
    {{-- Alert Container untuk flash message --}}
    @include('components.alert-container')

    <div class="bg-[#e2f7fa] pb-8">
        <!-- Hero title -->
        <section class="">
            <div class="max-w-5xl mx-auto px-4 pt-8">
                <h1 class="text-4xl lg:text-5xl font-extrabold text-center">Usulan</h1>
            </div>
        </section>
        <!-- Form Card -->
        <section class="  max-w-5xl mx-auto px-4 py-16 ">
            <div class="bg-white shadow-sm rounded-2xl ring-1 ring-gray-100 p-6 md:p-8">
                <form action="{{ route('usulan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <!-- Pilih Jenis Usulan -->
                    <div class="mb-6 flex flex-col justify-center items-center">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Jenis Usulan</label>
                        <div class="inline-flex items-center gap-6 bg-white rounded-full px-5 py-3 shadow-sm ring-1 ring-gray-100">
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="type" value="Infrastruktur" class="accent-sky-500" checked>
                                <span class="text-sm font-medium">Infrastruktur</span>
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="type" value="Pemberdayaan" class="accent-sky-500">
                                <span class="text-sm font-medium">Pemberdayaan</span>
                            </label>
                        </div>
                    </div>

                    <!-- Judul Usulan -->
                    <div class="mb-4">
                        <input type="text" name="judul" placeholder="Judul Usulan" required
                            class="w-full rounded-lg border border-gray-200 focus:border-sky-400 focus:ring-sky-400 outline-none px-4 py-3 placeholder-gray-400">
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="mb-4">
                        <input type="text" name="fullname" placeholder="Nama Lengkap" required
                            class="w-full rounded-lg border border-gray-200 focus:border-sky-400 focus:ring-sky-400 outline-none px-4 py-3 placeholder-gray-400">
                    </div>

                    <!-- Kecamatan -->
                    <div class="mb-4">
                        <div class="relative">
                            <select name="kecamatan_id" id="kecamatanSelect" required
                                class="appearance-none w-full rounded-lg border border-gray-200 focus:border-sky-400 focus:ring-sky-400 outline-none px-4 py-3 text-gray-700">
                                <option value="" selected disabled>Kecamatan</option>
                                @foreach ($kecamatans as $kecamatan)
                                    <option value="{{ $kecamatan->id }}">{{ $kecamatan->name }}</option>
                                @endforeach
                            </select>
                            <span class="mdi mdi-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></span>
                        </div>
                    </div>

                    <!-- Desa / Kelurahan -->
                    <div class="mb-4">
                        <div class="relative">
                            <select name="kelurahan_id" id="kelurahanSelect" disabled required
                                class="appearance-none w-full rounded-lg border border-gray-200 focus:border-sky-400 focus:ring-sky-400 outline-none px-4 py-3 text-gray-700">
                                <option value="" selected disabled>Desa / Kelurahan</option>
                            </select>
                            <span class="mdi mdi-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div class="relative">
                            <input type="number" name="rt" placeholder="RT" min="1" step="1" required
                                inputmode="numeric" pattern="[0-9]*"
                                class="appearance-none w-full rounded-lg border border-gray-200 focus:border-sky-400 focus:ring-sky-400 outline-none px-4 py-3 text-gray-700" />
                        </div>
                        <div class="relative">
                            <input type="number" name="rw" placeholder="RW" min="1" step="1" required
                                inputmode="numeric" pattern="[0-9]*"
                                class="appearance-none w-full rounded-lg border border-gray-200 focus:border-sky-400 focus:ring-sky-400 outline-none px-4 py-3 text-gray-700" />
                        </div>
                    </div>

                    <!-- No HP / WA -->
                    <div class="mb-4">
                        <input type="tel" name="phone" placeholder="No HP / WA" required
                            class="w-full rounded-lg border border-gray-200 focus:border-sky-400 focus:ring-sky-400 outline-none px-4 py-3 placeholder-gray-400">
                    </div>

                    <!-- Deskripsi/Aspirasi -->
                    <div class="mb-6">
                        <textarea name="description" rows="5" required placeholder="Tuliskan aspirasimu selengkap lengkap nya..."
                            class="w-full rounded-lg border border-gray-200 focus:border-sky-400 focus:ring-sky-400 outline-none px-4 py-3 placeholder-gray-400 resize-y"></textarea>
                    </div>

                    <!-- Upload Dokumen Pendukung (single file sesuai kolom 'file') -->
                    <div class="mb-8">
                        <label class="block" id="fileDropArea">
                            <input type="file" name="file" id="fileInput" accept=".png,.jpg,.jpeg" class="hidden" required>
                            <div id="fileDropBox" class="w-full rounded-xl border-2 border-dashed border-gray-300 hover:border-sky-400 transition-colors bg-gray-50">
                                <div id="uploadPrompt" class="flex flex-col items-center justify-center gap-2 py-10">
                                    <div class="w-12 h-12 rounded-full bg-white shadow flex items-center justify-center ring-1 ring-gray-100">
                                        <span class="mdi mdi-cloud-upload-outline text-2xl text-gray-500"></span>
                                    </div>
                                    <p class="text-gray-600">Upload Dokumen Pendukung</p>
                                    <p class="text-xs text-gray-400">PNG, JPG</p>
                                </div>
                                <div id="previewWrapper" class="hidden px-4 py-4">
                                    <div class="flex items-center gap-4">
                                        <img id="imgPreview" class="max-h-40 rounded-md object-contain border" alt="Preview">
                                        <div class="flex-1">
                                            <p id="fileName" class="text-gray-700 font-medium break-all"></p>
                                            <p id="fileSize" class="text-xs text-gray-500 mt-0.5"></p>
                                            <button type="button" id="removeFile" class="mt-2 text-sm text-red-600 hover:underline">Hapus</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Submit -->
                    <div class="flex justify-center">
                        <button type="submit"
                            class="inline-flex items-center gap-2 bg-sky-500 hover:bg-sky-600 text-white font-medium px-6 py-3 rounded-lg shadow-sm">
                            Kirim Usulan
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const kecSelect = document.getElementById('kecamatanSelect');
            const kelSelect = document.getElementById('kelurahanSelect');
            const baseUrl = "{{ url('/kecamatan') }}"; // akan menjadi /kecamatan/{id}/kelurahans

            function setKelurahanOptions(items) {
                kelSelect.innerHTML = '<option value="" selected disabled>Desa / Kelurahan</option>';
                items.forEach(item => {
                    const opt = document.createElement('option');
                    opt.value = item.id;
                    opt.textContent = item.name;
                    kelSelect.appendChild(opt);
                });
            }

            kecSelect.addEventListener('change', async () => {
                const id = kecSelect.value;
                if (!id) return;

                kelSelect.disabled = true;
                kelSelect.innerHTML = '<option>Memuat...</option>';

                try {
                    const res = await fetch(`${baseUrl}/${id}/kelurahans`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) throw new Error('Gagal memuat kelurahan');
                    const data = await res.json();
                    setKelurahanOptions(data);
                    kelSelect.disabled = false;
                } catch (e) {
                    kelSelect.innerHTML = '<option>Gagal memuat data</option>';
                    console.error(e);
                }
            });

            // --- Pratinjau Gambar untuk input[name="file"] ---
            const fileInput = document.getElementById('fileInput');
            const dropBox = document.getElementById('fileDropBox');
            const promptBox = document.getElementById('uploadPrompt');
            const previewWrapper = document.getElementById('previewWrapper');
            const imgPreview = document.getElementById('imgPreview');
            const fileNameEl = document.getElementById('fileName');
            const fileSizeEl = document.getElementById('fileSize');
            const removeBtn = document.getElementById('removeFile');

            function formatBytes(bytes) {
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                if (bytes === 0) return '0 Byte';
                const i = Math.floor(Math.log(bytes) / Math.log(1024));
                return parseFloat((bytes / Math.pow(1024, i)).toFixed(2)) + ' ' + sizes[i];
            }

            function showError(message) {
                try {
                    window.Alert?.show('error', message);
                } catch (_) {
                    console.error(message);
                }
            }

            function resetPreview() {
                imgPreview.src = '';
                fileNameEl.textContent = '';
                fileSizeEl.textContent = '';
                previewWrapper.classList.add('hidden');
                promptBox.classList.remove('hidden');
                dropBox.classList.remove('ring-2', 'ring-sky-400', 'border-sky-400');
            }

            function handleFile(file) {
                if (!file) return;

                const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                const maxSize = 5 * 1024 * 1024; // 5MB, sesuai rules max:5120

                if (!validTypes.includes(file.type)) {
                    showError('File harus berupa gambar PNG atau JPG.');
                    fileInput.value = '';
                    resetPreview();
                    return;
                }
                if (file.size > maxSize) {
                    showError('Ukuran file maksimal 5MB.');
                    fileInput.value = '';
                    resetPreview();
                    return;
                }

                const reader = new FileReader();
                reader.onload = (e) => {
                    imgPreview.src = e.target.result;
                    fileNameEl.textContent = file.name;
                    fileSizeEl.textContent = formatBytes(file.size);
                    promptBox.classList.add('hidden');
                    previewWrapper.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }

            fileInput.addEventListener('change', () => {
                const file = fileInput.files && fileInput.files[0];
                handleFile(file);
            });

            // Drag & Drop
            ['dragenter', 'dragover'].forEach(evt => {
                dropBox.addEventListener(evt, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropBox.classList.add('ring-2', 'ring-sky-400', 'border-sky-400');
                });
            });
            ['dragleave', 'drop'].forEach(evt => {
                dropBox.addEventListener(evt, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    if (evt === 'dragleave') {
                        dropBox.classList.remove('ring-2', 'ring-sky-400', 'border-sky-400');
                    }
                });
            });
            dropBox.addEventListener('drop', (e) => {
                const files = e.dataTransfer?.files;
                if (files && files.length) {
                    const file = files[0];
                    // sinkronkan ke input agar form mengirim file yang di-drop
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    fileInput.files = dt.files;
                    handleFile(file);
                }
                dropBox.classList.remove('ring-2', 'ring-sky-400', 'border-sky-400');
            });

            removeBtn.addEventListener('click', () => {
                fileInput.value = '';
                resetPreview();
            });

            // Inisialisasi awal
            resetPreview();
        });
    </script>
@endsection
