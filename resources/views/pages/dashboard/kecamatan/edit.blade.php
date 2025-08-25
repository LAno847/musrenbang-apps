@extends('layouts.main.dashboard')
@section('title', 'Edit Kecamatan')

@section('page-content')
    <div class="w-full h-full">
        {{-- Header --}}
        <div class="mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <h1 class="text-2xl font-bold text-gray-800">Edit Kecamatan</h1>
            <a href="{{ route('kecamatan.index') }}"
               class="inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                <i class="ti ti-arrow-left text-lg"></i>
                <span>Kembali</span>
            </a>
        </div>

        {{-- Card Form --}}
        <div class="bg-white rounded-xl shadow border border-gray-100 p-6 max-w-2xl">
            <form action="{{ route('kecamatan.update', $kecamatan) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Kecamatan</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $kecamatan->name) }}"
                        placeholder="Masukkan nama kecamatan"
                        class="w-full border border-gray-200 rounded-lg text-sm px-3 py-2 bg-white shadow-sm
                               placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition"
                        required
                    />
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit"
                        class="inline-flex items-center gap-2 bg-primary text-white px-4 py-2 rounded-lg hover:brightness-110 transition">
                        <i class="ti ti-check"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                    <a href="{{ route('kecamatan.index') }}"
                       class="inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                        <i class="ti ti-x"></i>
                        <span>Batal</span>
                    </a>
                </div>
            </form>
        </div>

        {{-- Card Table: Daftar Kelurahan --}}
        <div class="mt-8 bg-white rounded-xl shadow border border-gray-100 p-4">
            <div class="mb-4 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
                <h2 class="text-lg font-semibold text-gray-800">Daftar Kelurahan di Kecamatan: {{ $kecamatan->name }}</h2>

                <div class="flex items-center gap-3">
                    {{-- Tombol Tambah Kelurahan (modal) --}}
                    <button id="btn-open-kel-modal"
                            class="inline-flex items-center gap-2 bg-primary text-white px-4 py-2 rounded-lg hover:brightness-110 transition">
                        <i class="ti ti-plus"></i>
                        <span>Tambah Kelurahan</span>
                    </button>

                    <div class="flex items-center gap-2">
                        <label for="kelPerPageSelect" class="text-sm text-gray-700">Tampilkan</label>
                        <div class="relative">
                            <select id="kelPerPageSelect"
                                    class="appearance-none bg-white border border-gray-200 rounded-lg text-sm pl-3 pr-9 py-2 shadow-sm
                                           focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                            <i class="ti ti-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-base"></i>
                        </div>
                        <span class="text-sm text-gray-700">baris</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <label for="kelSearchInput" class="text-sm text-gray-700">Cari:</label>
                        <div class="relative">
                            <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-base"></i>
                            <input id="kelSearchInput" type="text" placeholder="Nama Kelurahan"
                                   class="border border-gray-200 rounded-lg text-sm pl-9 pr-3 py-2 w-56 bg-white shadow-sm
                                          placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                        </div>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="text-left text-gray-600">
                            <th class="px-4 py-3 text-sm font-semibold">No</th>
                            <th class="px-4 py-3 text-sm font-semibold cursor-pointer select-none sortable-kel" data-sort="name">
                                Nama
                                <i class="ti ti-arrows-sort text-gray-400 text-base ml-1 align-middle"></i>
                            </th>
                            <th class="px-4 py-3 text-sm font-semibold w-[10%] text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="kel-table-body" class="divide-y divide-gray-100">
                        {{-- Baris kelurahan dirender via JS --}}
                    </tbody>
                </table>
            </div>

            <div id="kel-pagination" class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3">
                <div id="kel-page-info" class="text-sm text-gray-600"></div>
                <div class="flex items-center flex-wrap gap-2" id="kel-page-controls"></div>
            </div>
        </div>
    </div>

    @include('components.modal-confirm')
    {{-- Modal: Form Kelurahan (Create/Edit) --}}
    <div id="kel-modal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
        <div class="bg-white w-full max-w-md rounded-xl shadow-lg border border-gray-100">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 id="kel-modal-title" class="text-lg font-semibold text-gray-800">Tambah Kelurahan</h3>
                <button type="button" id="kel-modal-close" class="p-2 rounded-md hover:bg-gray-100">
                    <i class="ti ti-x"></i>
                </button>
            </div>
            <form id="kel-form" class="px-5 py-4 space-y-4">
                <input type="hidden" id="kel-id">
                <input type="hidden" id="kel-kecamatan-id" value="{{ $kecamatan->id }}">
                <div>
                    <label for="kel-name" class="block text-sm font-medium text-gray-700 mb-1">Nama Kelurahan</label>
                    <input id="kel-name" type="text" placeholder="Masukkan nama kelurahan"
                           class="w-full border border-gray-200 rounded-lg text-sm px-3 py-2 bg-white shadow-sm
                                  placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition" required>
                    <p id="kel-name-error" class="mt-1 text-sm text-red-600 hidden"></p>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" id="kel-btn-cancel"
                            class="inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                        <i class="ti ti-x"></i><span>Batal</span>
                    </button>
                    <button type="submit" id="kel-btn-save"
                            class="inline-flex items-center gap-2 bg-primary text-white px-4 py-2 rounded-lg hover:brightness-110 transition">
                        <i class="ti ti-check"></i><span>Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // URL data kelurahan untuk kecamatan ini
    const kelurahansUrl = "{{ route('kecamatan.kelurahans', $kecamatan) }}";
    const baseKelUrl = "{{ url('dashboard/kelurahan') }}";
    const kecamatanId = {{ $kecamatan->id }};

    // State tabel kelurahan (client-side)
    const kelState = {
        page: 1,
        perPage: 10,
        sort: 'name',
        direction: 'asc',
        search: '',
        data: [],        // semua data dari server (tanpa pagination)
        filtered: [],    // hasil filter + sort
    };

    // Elemen DOM
    const kelTableBody = document.getElementById('kel-table-body');
    const kelPageInfo = document.getElementById('kel-page-info');
    const kelPageControls = document.getElementById('kel-page-controls');
    const kelPerPageSelect = document.getElementById('kelPerPageSelect');
    const kelSearchInput = document.getElementById('kelSearchInput');
    const sortableKelHeaders = document.querySelectorAll('th.sortable-kel');

    // Modal elements
    const kelModal = document.getElementById('kel-modal');
    const kelModalTitle = document.getElementById('kel-modal-title');
    const kelModalClose = document.getElementById('kel-modal-close');
    const kelBtnOpen = document.getElementById('btn-open-kel-modal');
    const kelBtnCancel = document.getElementById('kel-btn-cancel');
    const kelForm = document.getElementById('kel-form');
    const kelIdInput = document.getElementById('kel-id');
    const kelKecamatanIdInput = document.getElementById('kel-kecamatan-id');
    const kelNameInput = document.getElementById('kel-name');
    const kelNameError = document.getElementById('kel-name-error');

    let kelFormMode = 'create'; // 'create' | 'edit'

    function debounce(fn, delay = 400) {
        let t;
        return (...args) => { clearTimeout(t); t = setTimeout(() => fn.apply(null, args), delay); };
    }

    function fetchKelurahans() {
        axios.get(kelurahansUrl).then(({ data }) => {
            kelState.data = Array.isArray(data) ? data : [];
            applyKelFilterSort();
            renderKelTable();
        }).catch(() => {
            kelTableBody.innerHTML = `
                <tr>
                    <td colspan="3" class="px-4 py-6 text-center text-gray-500">Gagal memuat data kelurahan.</td>
                </tr>`;
            kelPageInfo.textContent = '';
            kelPageControls.innerHTML = '';
        });
    }

    function applyKelFilterSort() {
        const q = (kelState.search || '').toLowerCase();
        let rows = kelState.data;

        // Filter
        if (q) {
            rows = rows.filter(item => (item.name || '').toLowerCase().includes(q));
        }

        // Sort (hanya name)
        const dir = kelState.direction === 'desc' ? -1 : 1;
        rows = rows.slice().sort((a, b) => {
            const A = (a.name || '').trim().toLowerCase();
            const B = (b.name || '').trim().toLowerCase();
            if (A === B) return 0;
            if (A === '') return 1;  // kosong di bawah
            if (B === '') return -1; // kosong di bawah
            return A > B ? dir : -dir;
        });

        kelState.filtered = rows;
    }

    function renderKelTable() {
        const total = kelState.filtered.length;
        const page = Math.max(1, kelState.page);
        const perPage = Math.max(1, kelState.perPage);
        const last = Math.max(1, Math.ceil(total / perPage));
        const current = Math.min(page, last);

        const startIdx = (current - 1) * perPage;
        const endIdx = Math.min(startIdx + perPage, total);
        const pageRows = kelState.filtered.slice(startIdx, endIdx);

        if (pageRows.length === 0) {
            kelTableBody.innerHTML = `
                <tr>
                    <td colspan="3" class="px-4 py-6 text-center text-gray-500">Belum ada data kelurahan.</td>
                </tr>`;
        } else {
            kelTableBody.innerHTML = pageRows.map((l, i) => `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-700">${startIdx + i + 1}</td>
                    <td class="px-4 py-3 text-sm text-gray-800 font-medium">${l.name ?? '-'}</td>
                    <td class="px-4 py-3 text-sm">
                        <div class="flex items-center gap-2 justify-center">
                            <button
                               class="btn-edit-kel inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-black bg-yellow-400 hover:bg-yellow-500"
                               data-id="${l.id}" data-name="${(l.name ?? '').replace(/"/g, '&quot;')}">
                                <i class="ti ti-edit"></i><span>Edit</span>
                            </button>
                            <button
                               class="btn-delete-kel inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-white bg-red-500 hover:bg-red-600"
                               data-id="${l.id}">
                                <i class="ti ti-trash"></i><span>Delete</span>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // Bind actions for current page rows
        kelTableBody.querySelectorAll('.btn-edit-kel').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.getAttribute('data-id');
                const name = btn.getAttribute('data-name');
                openKelEditModal(id, name);
            });
        });

        kelTableBody.querySelectorAll('.btn-delete-kel').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.getAttribute('data-id');
                handleKelDeleteAjax(id);
            });
        });

        renderKelPagination({ total, current, last, from: total ? startIdx + 1 : 0, to: endIdx });
        updateKelSortIndicators();
    }

    function renderKelPagination(p) {
        const { total, current, last, from, to } = p;

        kelPageInfo.textContent = total > 0
            ? `Menampilkan ${from} - ${to} dari ${total} data`
            : `Tidak ada data untuk ditampilkan`;

        const btn = ({ label, page, disabled = false, active = false, ariaLabel = '' }) => `
            <button
                class="min-w-[2.25rem] h-9 px-3 rounded-lg border ${active ? 'bg-primary text-white border-primary' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'} ${disabled ? 'opacity-50 cursor-not-allowed' : ''} shadow-sm transition"
                ${disabled ? 'disabled' : ''}
                ${active ? 'aria-current="page"' : ''}
                ${ariaLabel ? `aria-label="${ariaLabel}"` : ''}
                data-kel-page="${page}"
            >${label}</button>
        `;

        const sep = `<span class="px-2 text-gray-400 select-none">…</span>`;
        let html = '';

        html += btn({ label: '«', page: Math.max(1, current - 1), disabled: current === 1, ariaLabel: 'Halaman sebelumnya' });

        if (last <= 7) {
            for (let i = 1; i <= last; i++) {
                html += btn({ label: i, page: i, active: i === current });
            }
        } else {
            html += btn({ label: 1, page: 1, active: current === 1 });

            const maxAround = 1;
            const start = Math.max(2, current - maxAround);
            const end = Math.min(last - 1, current + maxAround);

            if (start > 2) html += sep;
            for (let i = start; i <= end; i++) {
                html += btn({ label: i, page: i, active: i === current });
            }
            if (end < last - 1) html += sep;

            html += btn({ label: last, page: last, active: current === last });
        }

        html += btn({ label: '»', page: Math.min(last, current + 1), disabled: current === last, ariaLabel: 'Halaman berikutnya' });

        kelPageControls.innerHTML = html;

        kelPageControls.querySelectorAll('button[data-kel-page]').forEach(el => {
            el.addEventListener('click', () => {
                const targetPage = parseInt(el.getAttribute('data-kel-page'), 10);
                if (!isNaN(targetPage) && targetPage !== kelState.page) {
                    kelState.page = targetPage;
                    renderKelTable();
                }
            });
        });
    }

    function updateKelSortIndicators() {
        sortableKelHeaders.forEach(th => {
            const icon = th.querySelector('i');
            if (!icon) return;
            icon.classList.remove('ti-arrow-up', 'ti-arrow-down');
            icon.classList.add('ti-arrows-sort');
        });

        const active = Array.from(sortableKelHeaders).find(th => th.dataset.sort === kelState.sort);
        if (active) {
            const icon = active.querySelector('i');
            if (icon) {
                icon.classList.remove('ti-arrows-sort');
                if (kelState.direction === 'asc') icon.classList.add('ti-arrow-up');
                else icon.classList.add('ti-arrow-down');
            }
        }
    }

    sortableKelHeaders.forEach(th => {
        th.addEventListener('click', () => {
            const col = th.dataset.sort;
            if (!col) return;
            if (kelState.sort === col) {
                kelState.direction = kelState.direction === 'asc' ? 'desc' : 'asc';
            } else {
                kelState.sort = col;
                kelState.direction = 'asc';
            }
            kelState.page = 1;
            applyKelFilterSort();
            renderKelTable();
        });
    });

    kelPerPageSelect.addEventListener('change', () => {
        kelState.perPage = parseInt(kelPerPageSelect.value, 10) || 10;
        kelState.page = 1;
        renderKelTable();
    });

    kelSearchInput.addEventListener('input', debounce(() => {
        kelState.search = kelSearchInput.value.trim();
        kelState.page = 1;
        applyKelFilterSort();
        renderKelTable();
    }, 400));

    // Modal helpers
    function resetKelFormErrors() {
        kelNameError.textContent = '';
        kelNameError.classList.add('hidden');
    }

    function openKelCreateModal() {
        kelFormMode = 'create';
        kelModalTitle.textContent = 'Tambah Kelurahan';
        kelIdInput.value = '';
        kelNameInput.value = '';
        resetKelFormErrors();
        kelModal.classList.remove('hidden');
        kelModal.classList.add('flex');
        setTimeout(() => kelNameInput.focus(), 0);
    }

    function openKelEditModal(id, name) {
        kelFormMode = 'edit';
        kelModalTitle.textContent = 'Edit Kelurahan';
        kelIdInput.value = id;
        kelNameInput.value = name || '';
        resetKelFormErrors();
        kelModal.classList.remove('hidden');
        kelModal.classList.add('flex');
        setTimeout(() => kelNameInput.focus(), 0);
    }

    function closeKelModal() {
        kelModal.classList.add('hidden');
        kelModal.classList.remove('flex');
    }

    // Delete via AJAX + Confirm modal
    function handleKelDeleteAjax(id) {
        ConfirmModal.open({
            title: 'Konfirmasi Hapus',
            text: 'Yakin ingin menghapus kelurahan ini?',
            onConfirm: async () => {
                try {
                    await axios.delete(`${baseKelUrl}/${id}`);
                    fetchKelurahans();
                    if (window.Alert?.show) {
                        Alert.show({ type: 'success', message: 'Kelurahan berhasil dihapus.' });
                    }
                } catch (e) {
                    if (window.Alert?.show) {
                        Alert.show({ type: 'error', message: 'Gagal menghapus kelurahan.' });
                    }
                }
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Set default CSRF header if available
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (csrfToken) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
        }

        kelPerPageSelect.value = String(kelState.perPage);
        fetchKelurahans();

        kelBtnOpen.addEventListener('click', openKelCreateModal);
        kelBtnCancel.addEventListener('click', closeKelModal);
        kelModalClose.addEventListener('click', closeKelModal);

        kelForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            resetKelFormErrors();
            const name = kelNameInput.value.trim();
            if (!name) {
                kelNameError.textContent = 'Nama kelurahan wajib diisi.';
                kelNameError.classList.remove('hidden');
                return;
            }

            try {
                if (kelFormMode === 'create') {
                    await axios.post(baseKelUrl, {
                        kecamatan_id: kecamatanId,
                        name
                    });
                    if (window.Alert?.show) {
                        Alert.show({ type: 'success', message: 'Kelurahan berhasil ditambahkan.' });
                    }
                } else {
                    const id = kelIdInput.value;
                    await axios.put(`${baseKelUrl}/${id}`, { name });
                    if (window.Alert?.show) {
                        Alert.show({ type: 'success', message: 'Kelurahan berhasil diperbarui.' });
                    }
                }
                closeKelModal();
                fetchKelurahans();
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    const errs = error.response.data.errors || {};
                    if (errs.name && errs.name.length) {
                        kelNameError.textContent = errs.name[0];
                        kelNameError.classList.remove('hidden');
                    } else {
                        kelNameError.textContent = 'Validasi gagal.';
                        kelNameError.classList.remove('hidden');
                    }
                } else {
                    if (window.Alert?.show) {
                        Alert.show({ type: 'error', message: 'Terjadi kesalahan. Coba lagi.' });
                    }
                }
            }
        });
    });
</script>
@endpush