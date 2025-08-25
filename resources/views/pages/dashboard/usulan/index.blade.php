{{-- List Usulan --}}
@extends('layouts.main.dashboard')
@section('title', 'Daftar Usulan')

@section('page-content')
    <div class="w-full h-full">
        <div class="mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Usulan</h1>
        </div>

        <div class="mb-4 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
            <div class="flex items-center gap-2">
                <label for="perPageSelect" class="text-sm text-gray-700">Tampilkan</label>

                <div class="relative">
                    <select id="perPageSelect"
                        class="appearance-none bg-white border border-gray-200 rounded-lg text-sm pl-3 pr-9 py-2 shadow-sm
                                   focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                    <i
                        class="ti ti-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-base"></i>
                </div>

                <span class="text-sm text-gray-700">baris</span>
            </div>

            <div class="flex items-center gap-2">
                <label for="searchInput" class="text-sm text-gray-700">Cari:</label>
                <div class="relative">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-base"></i>
                    <input id="searchInput" type="text" placeholder="Nama, No HP, Kecamatan, Kelurahan, atau Kategori"
                        class="border border-gray-200 rounded-lg text-sm pl-9 pr-3 py-2 w-56 bg-white shadow-sm
                                  placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow border border-gray-100 p-4 overflow-x-auto">
            <table id="table" class="min-w-full table-auto min-h-[70vh]">
                <thead>
                    <tr class="text-left text-gray-600">
                        <th class="px-4 py-3 text-sm font-semibold cursor-pointer select-none sortable"
                            data-sort="kecamatan">
                            Kecamatan
                            <i class="ti ti-arrows-sort text-gray-400 text-base ml-1 align-middle"></i>
                        </th>
                        <th class="px-4 py-3 text-sm font-semibold cursor-pointer select-none sortable"
                            data-sort="kelurahan">
                            Desa/Kelurahan
                            <i class="ti ti-arrows-sort text-gray-400 text-base ml-1 align-middle"></i>
                        </th>
                        <th class="px-4 py-3 text-sm font-semibold cursor-pointer select-none sortable" data-sort="rt">
                            RT
                            <i class="ti ti-arrows-sort text-gray-400 text-base ml-1 align-middle"></i>
                        </th>
                        <th class="px-4 py-3 text-sm font-semibold cursor-pointer select-none sortable" data-sort="rw">
                            RW
                            <i class="ti ti-arrows-sort text-gray-400 text-base ml-1 align-middle"></i>
                        </th>
                        <th class="px-4 py-3 text-sm font-semibold cursor-pointer select-none sortable" data-sort="status">
                            Status
                            <i class="ti ti-arrows-sort text-gray-400 text-base ml-1 align-middle"></i>
                        </th>
                        <th class="px-4 py-3 text-sm font-semibold cursor-pointer select-none sortable"
                            data-sort="fullname">
                            Nama
                            <i class="ti ti-arrows-sort text-gray-400 text-base ml-1 align-middle"></i>
                        </th>
                        <th class="px-4 py-3 text-sm font-semibold cursor-pointer select-none sortable" data-sort="phone">
                            No HP
                            <i class="ti ti-arrows-sort text-gray-400 text-base ml-1 align-middle"></i>
                        </th>
                        <th class="px-4 py-3 text-sm font-semibold cursor-pointer select-none sortable" data-sort="type">
                            Kategori
                            <i class="ti ti-arrows-sort text-gray-400 text-base ml-1 align-middle"></i>
                        </th>
                        <th class="px-4 py-3 text-sm font-semibold">Deskripsi</th>
                        <th class="px-4 py-3 text-sm font-semibold cursor-pointer select-none sortable" data-sort="votes">
                            Votes
                            <i class="ti ti-arrows-sort text-gray-400 text-base ml-1 align-middle"></i>
                        </th>
                        <th class="px-4 py-3 text-sm font-semibold w-[5%] text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="table-body" class="divide-y divide-gray-100">
                    {{-- Baris akan dirender via JavaScript --}}
                </tbody>
            </table>

            <div id="pagination" class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3">
                <div id="page-info" class="text-sm text-gray-600"></div>
                <div class="flex items-center flex-wrap gap-2" id="page-controls"></div>
            </div>
        </div>
    </div>

    {{-- Tambahkan komponen modal confirm agar dialog tersedia --}}
    @include('components.modal-confirm')
@endsection

@push('scripts')
    <script>
        // State datatable
        const dtState = {
            page: 1,
            perPage: 10,
            sort: 'fullname',
            direction: 'asc',
            search: '',
        };

        const routeUrl = "{{ route('usulan.index') }}";
        const baseUrl = "{{ url('dashboard/usulan') }}";
        const tableBody = document.getElementById('table-body');
        const searchInput = document.getElementById('searchInput');
        const perPageSelect = document.getElementById('perPageSelect');
        const pageInfo = document.getElementById('page-info');
        const pageControls = document.getElementById('page-controls');
        const sortableHeaders = document.querySelectorAll('th.sortable');

        function debounce(fn, delay = 400) {
            let t;
            return (...args) => {
                clearTimeout(t);
                t = setTimeout(() => fn.apply(null, args), delay);
            };
        }

        function fetchUsulan() {
            axios.get(routeUrl, {
                params: {
                    page: dtState.page,
                    per_page: dtState.perPage,
                    sort: dtState.sort,
                    direction: dtState.direction,
                    search: dtState.search
                }
            }).then(({
                data
            }) => {
                renderTable(data.data, data.pagination);
                updateSortIndicators(data.sort);
            }).catch(() => {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="11" class="px-4 py-6 text-center text-gray-500">Terjadi kesalahan memuat data.</td>
                    </tr>`;
                pageInfo.textContent = '';
                pageControls.innerHTML = '';
                Alert?.show?.({
                    type: 'error',
                    message: 'Gagal memuat data usulan. Silakan coba lagi.'
                });
            });
        }

        function renderTable(rows, pagination) {
            if (!rows || rows.length === 0) {
                tableBody.innerHTML = `
            <tr>
                <td colspan="11" class="px-4 py-6 text-center text-gray-500">Belum ada usulan.</td>
            </tr>`;
                renderPagination({
                    total: 0,
                    current_page: 1,
                    last_page: 1,
                    from: 0,
                    to: 0
                });
                return;
            }

            tableBody.innerHTML = rows.map((u) => {
                const kecamatan = (u.kecamatan && u.kecamatan.name) ? u.kecamatan.name : '-';
                const kelurahan = (u.kelurahan && u.kelurahan.name) ? u.kelurahan.name : '-';
                const rt = u.rt ?? '-';
                const rw = u.rw ?? '-';
                const status = u.status ?? '-';
                const fullname = u.fullname ?? '-';
                const phone = u.phone ?? '-';
                const type = u.type ?? '-';
                const desc = u.description ?? '-';
                const votes = u.usulan_supports_count ?? 0;

                const statusClass = (() => {
                    switch (status) {
                        case 'Diajukan':
                            return 'bg-sky-100 text-sky-700';
                        case 'Disetujui Desa / Kelurahan':
                            return 'bg-emerald-100 text-emerald-700';
                        case 'Disetujui Kecamatan':
                            return 'bg-indigo-100 text-indigo-700';
                        case 'Disetujui Kota':
                            return 'bg-purple-100 text-purple-700';
                        case 'Ditolak':
                            return 'bg-rose-100 text-rose-700';
                        default:
                            return 'bg-gray-100 text-gray-700';
                    }
                })();

                // ===== dropdown items (detail, hapus, dan opsi status dinamis) =====
                const st = String(status || '').toLowerCase();
                let statusItems = '';
                if (st === 'diajukan') {
                    statusItems = `
                <button type="button" class="w-full px-3 py-2 text-left text-sm hover:bg-gray-50"
                        role="menuitem" data-action="status" data-id="${u.id}"
                        data-status="Disetujui Desa / Kelurahan">
                    <i class="ti ti-check mr-2"></i>Setujui Desa/Kelurahan
                </button>
                <button type="button" class="w-full px-3 py-2 text-left text-sm text-rose-700 hover:bg-rose-50"
                        role="menuitem" data-action="status" data-id="${u.id}" data-status="Ditolak">
                    <i class="ti ti-x mr-2"></i>Tolak
                </button>`;
                } else if (st === 'disetujui desa / kelurahan') {
                    statusItems = `
                <button type="button" class="w-full px-3 py-2 text-left text-sm hover:bg-gray-50"
                        role="menuitem" data-action="status" data-id="${u.id}"
                        data-status="Disetujui Kecamatan">
                    <i class="ti ti-check mr-2"></i>Setujui Kecamatan
                </button>
                <button type="button" class="w-full px-3 py-2 text-left text-sm text-rose-700 hover:bg-rose-50"
                        role="menuitem" data-action="status" data-id="${u.id}" data-status="Ditolak">
                    <i class="ti ti-x mr-2"></i>Tolak
                </button>`;
                } else if (st === 'disetujui kecamatan') {
                    statusItems = `
                <button type="button" class="w-full px-3 py-2 text-left text-sm hover:bg-gray-50"
                        role="menuitem" data-action="status" data-id="${u.id}"
                        data-status="Disetujui Kota">
                    <i class="ti ti-check mr-2"></i>Setujui Kota
                </button>
                <button type="button" class="w-full px-3 py-2 text-left text-sm text-rose-700 hover:bg-rose-50"
                        role="menuitem" data-action="status" data-id="${u.id}" data-status="Ditolak">
                    <i class="ti ti-x mr-2"></i>Tolak
                </button>`;
                } else {
                    statusItems = '';
                }

                const dropdownItems = `
            <a href="${baseUrl}/${u.id}" class="block px-3 py-2 text-sm hover:bg-gray-50 flex"
               role="menuitem">
                <i class="ti ti-eye mr-2"></i>Detail
            </a>
            <button type="button" class="w-full px-3 py-2 text-left text-sm text-rose-700 hover:bg-rose-50"
                    role="menuitem" data-action="delete" data-id="${u.id}">
                <i class="ti ti-trash mr-2"></i>Hapus
            </button>
            ${statusItems}
        `;

                return `
            <tr class="hover:bg-gray-50 align-top">
                <td class="px-4 py-3 text-sm text-gray-800 font-medium">${kecamatan}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${kelurahan}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${rt}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${rw}</td>
                <td class="px-4 py-3 text-sm">
                    <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-semibold ${statusClass}">
                        ${status}
                    </span>
                </td>
                <td class="px-4 py-3 text-sm text-gray-700">${fullname}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${phone}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${type}</td>
                <td class="px-4 py-3 text-sm text-gray-700 max-w-[24rem]">
                    <div class="line-clamp-3">${desc}</div>
                </td>
                <td class="px-4 py-3 text-sm text-gray-700">${votes}</td>
                <td class="px-4 py-3 text-sm flex justify-center">
                    <div class="relative inline-block text-left">
                        <button type="button"
                                class="inline-flex items-center justify-center w-9 h-9 rounded-md border border-gray-200 bg-white shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary/20"
                                aria-haspopup="true" aria-expanded="false"
                                data-dropdown-btn data-id="${u.id}">
                            <i class="ti ti-dots-vertical text-gray-700"></i>
                            <span class="sr-only">Buka menu</span>
                        </button>

                        <div class="absolute right-0 z-20 mt-2 w-56 origin-top-right rounded-lg bg-white ring-1 ring-black/5 shadow-lg hidden"
                             role="menu" aria-orientation="vertical" tabindex="-1"
                             data-dropdown-menu data-id="${u.id}">
                            <div class="py-1">
                                ${dropdownItems}
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
        `;
            }).join('');

            renderPagination(pagination);
        }

        function renderPagination(p) {
            const total = p.total ?? 0;
            const current = p.current_page ?? 1;
            const last = Math.max(1, p.last_page ?? 1);
            const from = p.from ?? 0;
            const to = p.to ?? 0;

            pageInfo.textContent = total > 0 ?
                `Menampilkan ${from} - ${to} dari ${total} data` :
                `Tidak ada data untuk ditampilkan`;

            const btn = ({
                label,
                page,
                disabled = false,
                active = false,
                ariaLabel = ''
            }) => `
                <button
                    class="min-w-[2.25rem] h-9 px-3 rounded-lg border ${active ? 'bg-primary text-white border-primary' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'} ${disabled ? 'opacity-50 cursor-not-allowed' : ''} shadow-sm transition"
                    ${disabled ? 'disabled' : ''}
                    ${active ? 'aria-current="page"' : ''}
                    ${ariaLabel ? `aria-label="${ariaLabel}"` : ''}
                    data-page="${page}"
                >${label}</button>
            `;

            const sep = `<span class="px-2 text-gray-400 select-none">…</span>`;

            let html = '';
            // Prev
            html += btn({
                label: '«',
                page: Math.max(1, current - 1),
                disabled: current === 1,
                ariaLabel: 'Halaman sebelumnya'
            });

            if (last <= 7) {
                for (let i = 1; i <= last; i++) {
                    html += btn({
                        label: i,
                        page: i,
                        active: i === current
                    });
                }
            } else {
                html += btn({
                    label: 1,
                    page: 1,
                    active: current === 1
                });

                const maxAround = 1;
                const start = Math.max(2, current - maxAround);
                const end = Math.min(last - 1, current + maxAround);

                if (start > 2) html += sep;
                for (let i = start; i <= end; i++) {
                    html += btn({
                        label: i,
                        page: i,
                        active: i === current
                    });
                }
                if (end < last - 1) html += sep;

                html += btn({
                    label: last,
                    page: last,
                    active: current === last
                });
            }

            // Next
            html += btn({
                label: '»',
                page: Math.min(last, current + 1),
                disabled: current === last,
                ariaLabel: 'Halaman berikutnya'
            });

            pageControls.innerHTML = html;

            // Bind clicks
            pageControls.querySelectorAll('button[data-page]').forEach(el => {
                el.addEventListener('click', () => {
                    const targetPage = parseInt(el.getAttribute('data-page'), 10);
                    if (!isNaN(targetPage) && targetPage !== dtState.page) {
                        dtState.page = targetPage;
                        fetchUsulan();
                    }
                });
            });
        }

        // Ganti confirm() dengan ConfirmModal untuk ubah status
        async function handleStatusChange(id, toStatus) {
            if (!id || !toStatus) return;

            const isReject = String(toStatus || '').toLowerCase() === 'ditolak';

            ConfirmModal.open({
                title: 'Ubah Status Usulan',
                text: `Yakin ingin mengubah status menjadi: ${toStatus}?`,
                confirmLabel: isReject ? 'Ya, Tolak' : 'Ya, Ubah Status',
                confirmVariant: isReject ? 'danger' : 'primary',
                onConfirm: async () => {
                    try {
                        await axios.patch(`${baseUrl}/${id}/status`, {
                            status: toStatus
                        });
                        Alert?.show?.({
                            type: 'success',
                            message: 'Status usulan berhasil diperbarui.'
                        });
                        fetchUsulan();
                    } catch (e) {
                        const msg = e?.response?.data?.message || 'Gagal memperbarui status usulan.';
                        Alert?.show?.({
                            type: 'error',
                            message: msg
                        });
                    }
                }
            });
        }

        // Ganti confirm() dengan ConfirmModal untuk hapus
        async function handleDelete(id) {
            if (!id) return;

            ConfirmModal.open({
                title: 'Konfirmasi Hapus',
                text: 'Yakin ingin menghapus usulan ini? Tindakan ini tidak dapat dibatalkan.',
                confirmLabel: 'Ya, Hapus',
                confirmVariant: 'danger',
                onConfirm: async () => {
                    try {
                        await axios.delete(`${baseUrl}/${id}`);
                        Alert?.show?.({
                            type: 'success',
                            message: 'Usulan berhasil dihapus.'
                        });
                        // Opsional: reset ke halaman 1 agar aman jika halaman aktif kosong
                        dtState.page = 1;
                        fetchUsulan();
                    } catch (e) {
                        const msg = e?.response?.data?.message || 'Gagal menghapus usulan.';
                        Alert?.show?.({
                            type: 'error',
                            message: msg
                        });
                    }
                }
            });
        }

        function updateSortIndicators(sort) {
            sortableHeaders.forEach(th => {
                const icon = th.querySelector('i');
                if (!icon) return;
                icon.classList.remove('ti-arrow-up', 'ti-arrow-down');
                icon.classList.add('ti-arrows-sort');
            });

            const active = Array.from(sortableHeaders).find(th => th.dataset.sort === (sort?.column ?? dtState.sort));
            if (active) {
                const icon = active.querySelector('i');
                if (icon) {
                    icon.classList.remove('ti-arrows-sort');
                    if ((sort?.direction ?? dtState.direction) === 'asc') {
                        icon.classList.add('ti-arrow-up');
                    } else {
                        icon.classList.add('ti-arrow-down');
                    }
                }
            }
        }

        sortableHeaders.forEach(th => {
            th.addEventListener('click', () => {
                const col = th.dataset.sort;
                if (!col) return;
                if (dtState.sort === col) {
                    dtState.direction = dtState.direction === 'asc' ? 'desc' : 'asc';
                } else {
                    dtState.sort = col;
                    dtState.direction = 'asc';
                }
                dtState.page = 1;
                fetchUsulan();
            });
        });

        perPageSelect.addEventListener('change', () => {
            dtState.perPage = parseInt(perPageSelect.value, 10) || 10;
            dtState.page = 1;
            fetchUsulan();
        });

        searchInput.addEventListener('input', debounce(() => {
            dtState.search = searchInput.value.trim();
            dtState.page = 1;
            fetchUsulan();
        }, 400));

        document.addEventListener('DOMContentLoaded', () => {
            perPageSelect.value = String(dtState.perPage);
            fetchUsulan();
        });
    </script>

    <script>
        // ===== Headless dropdown helpers =====
        function closeAllDropdowns() {
            document.querySelectorAll('[data-dropdown-menu]').forEach(menu => {
                menu.classList.add('hidden');
                const id = menu.getAttribute('data-id');
                const btn = document.querySelector(`[data-dropdown-btn][data-id="${id}"]`);
                if (btn) btn.setAttribute('aria-expanded', 'false');
            });
        }

        function toggleDropdownById(id) {
            const menu = document.querySelector(`[data-dropdown-menu][data-id="${id}"]`);
            const btn = document.querySelector(`[data-dropdown-btn][data-id="${id}"]`);
            if (!menu || !btn) return;

            const willOpen = menu.classList.contains('hidden');
            closeAllDropdowns();
            if (willOpen) {
                menu.classList.remove('hidden');
                btn.setAttribute('aria-expanded', 'true');
                // fokus item pertama
                const first = menu.querySelector('[role="menuitem"]');
                if (first) first.focus({
                    preventScroll: true
                });
            }
        }

        // Tutup saat klik di luar
        document.addEventListener('click', (e) => {
            const isBtn = e.target.closest('[data-dropdown-btn]');
            const isMenu = e.target.closest('[data-dropdown-menu]');
            if (!isBtn && !isMenu) closeAllDropdowns();
        });

        // Tutup saat tekan ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeAllDropdowns();
        });

        // Delegasi klik di tbody (karena baris dinamis)
        tableBody.addEventListener('click', (e) => {
            // Toggle dropdown
            const btn = e.target.closest('[data-dropdown-btn]');
            if (btn) {
                e.preventDefault();
                const id = btn.getAttribute('data-id');
                toggleDropdownById(id);
                return;
            }

            // Klik item: Hapus
            const del = e.target.closest('[data-action="delete"]');
            if (del) {
                e.preventDefault();
                const id = del.getAttribute('data-id');
                closeAllDropdowns();
                handleDelete(Number(id));
                return;
            }

            // Klik item: Ubah Status
            const sts = e.target.closest('[data-action="status"]');
            if (sts) {
                e.preventDefault();
                const id = sts.getAttribute('data-id');
                const toStatus = sts.getAttribute('data-status');
                closeAllDropdowns();
                handleStatusChange(Number(id), toStatus);
                return;
            }
        });

        // (opsional) tutup dropdown saat scroll
        document.addEventListener('scroll', closeAllDropdowns, true);
    </script>
@endpush
