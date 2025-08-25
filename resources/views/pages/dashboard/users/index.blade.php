@extends('layouts.main.dashboard')
@section('title', 'Dashboard')

@section('page-content')
    <div class="w-full h-full">
        {{-- Header Halaman --}}
        <div class="mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <h1 class="text-2xl font-bold text-gray-800">Halaman Pengguna</h1>
            <a href="{{ route('users.create') }}"
                class="inline-flex items-center gap-2 bg-primary text-white px-4 py-2 rounded-lg hover:brightness-110 transition">
                <i class="ti ti-user-plus text-lg"></i>
                <span>Tambah Pengguna</span>
            </a>
        </div>

        <div class="mb-4 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
            <div class="flex items-center gap-2">
                <label for="perPageSelect" class="text-sm text-gray-700">Tampilkan</label>

                <!-- SELECT: tampilan modern + chevron -->
                <div class="relative">
                    <select id="perPageSelect"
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

            <!-- INPUT SEARCH: ikon kiri + rounded + shadow -->
            <div class="flex items-center gap-2">
                <label for="searchInput" class="text-sm text-gray-700">Cari:</label>
                <div class="relative">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-base"></i>
                    <input id="searchInput" type="text" placeholder="Nama, Email, atau NIK"
                           class="border border-gray-200 rounded-lg text-sm pl-9 pr-3 py-2 w-56 bg-white shadow-sm
                                  placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
            </div>
        </div>

        {{-- Tabel Daftar Pengguna --}}
        <div class="bg-white rounded-xl shadow border border-gray-100 p-4 overflow-x-auto">
            <table id="table" class="min-w-full table-auto">
                <thead>
                    <tr class="text-left text-gray-600">
                        <th class="px-4 py-3 text-sm font-semibold">No</th>
                        <th class="px-4 py-3 text-sm font-semibold cursor-pointer select-none sortable" data-sort="name">
                            Nama
                            <i class="ti ti-arrows-sort text-gray-400 text-base ml-1 align-middle"></i>
                        </th>
                        <th class="px-4 py-3 text-sm font-semibold cursor-pointer select-none sortable" data-sort="email">
                            Email
                            <i class="ti ti-arrows-sort text-gray-400 text-base ml-1 align-middle"></i>
                        </th>
                        <th class="px-4 py-3 text-sm font-semibold cursor-pointer select-none sortable" data-sort="nik">
                            NIK
                            <i class="ti ti-arrows-sort text-gray-400 text-base ml-1 align-middle"></i>
                        </th>
                        <th class="px-4 py-3 text-sm font-semibold">Role</th>
                        <th class="px-4 py-3 text-sm font-semibold w-[10%] text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="table-body" class="divide-y divide-gray-100">
                    {{-- Baris akan dirender via JavaScript --}}
                </tbody>
            </table>

            {{-- Pagination Info + Controls --}}
            <div id="pagination" class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3">
                <div id="page-info" class="text-sm text-gray-600"></div>
                <div class="flex items-center flex-wrap gap-2" id="page-controls">
                    {{-- Tombol pagination akan dirender via JavaScript --}}
                </div>
            </div>
        </div>
    </div>

    {{-- Komponen ini harus di-include agar ConfirmModal memakai markup Blade, bukan fallback dinamis --}}
    @include('components.modal-confirm')
    {{-- @include('components.alert-container') --}}
@endsection

@push('scripts')
    <script>
        // State datatable
        const dtState = {
            page: 1,
            perPage: 10,
            sort: 'name',
            direction: 'asc',
            search: '',
        };

        const routeUrl = "{{ route('users.index') }}";
        const baseUrl = "{{ url('dashboard/users') }}";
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

        function fetchUsers() {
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
                <td colspan="6" class="px-4 py-6 text-center text-gray-500">Terjadi kesalahan memuat data.</td>
            </tr>`;
                pageInfo.textContent = '';
                pageControls.innerHTML = '';
                // Tampilkan alert error
                Alert.show({
                    type: 'error',
                    message: 'Gagal memuat data pengguna. Silakan coba lagi.'
                });
            });
        }

        function renderTable(rows, pagination) {
            if (!rows || rows.length === 0) {
                tableBody.innerHTML = `
            <tr>
                <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data pengguna.</td>
            </tr>`;
            } else {
                const startNo = pagination.from ?? ((dtState.page - 1) * dtState.perPage + 1);
                tableBody.innerHTML = rows.map((u, i) => `
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 text-sm text-gray-700">${startNo + i}</td>
                <td class="px-4 py-3 text-sm text-gray-800 font-medium">${u.name ?? '-'}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${u.email ?? '-'}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${u.nik ?? '-'}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${u.roles ?? '-'}</td>
                <td class="px-4 py-3 text-sm">
                    <div class="flex items-center gap-2">
                        <a href="${baseUrl}/${u.id}/edit"
                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-black bg-yellow-400 hover:bg-yellow-500">
                            <i class="ti ti-edit"></i><span>Edit</span>
                        </a>
                        <form id="delete-form-${u.id}" action="${baseUrl}/${u.id}" method="POST"
                              onsubmit="return handleDelete(event, 'delete-form-${u.id}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-white bg-red-500 hover:bg-red-600">
                                <i class="ti ti-trash"></i><span>Delete</span>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        `).join('');
            }

            renderPagination(pagination);
        }

        function renderPagination(p) {
            const total = p.total ?? 0;
            const current = p.current_page ?? 1;
            const last = Math.max(1, p.last_page ?? 1);
            const from = p.from ?? 0;
            const to = p.to ?? 0;

            pageInfo.textContent = total > 0
                ? `Menampilkan ${from} - ${to} dari ${total} data`
                : `Tidak ada data untuk ditampilkan`;

            const btn = ({ label, page, disabled = false, active = false, ariaLabel = '' }) => `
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
            html += btn({ label: '«', page: Math.max(1, current - 1), disabled: current === 1, ariaLabel: 'Halaman sebelumnya' });

            if (last <= 7) {
                // Jika halaman sedikit, tampilkan semua
                for (let i = 1; i <= last; i++) {
                    html += btn({ label: i, page: i, active: i === current });
                }
            } else {
                // Selalu tampilkan halaman pertama
                html += btn({ label: 1, page: 1, active: current === 1 });

                const maxAround = 1; // jumlah halaman di kiri/kanan current
                const start = Math.max(2, current - maxAround);
                const end = Math.min(last - 1, current + maxAround);

                if (start > 2) {
                    html += sep;
                }

                for (let i = start; i <= end; i++) {
                    html += btn({ label: i, page: i, active: i === current });
                }

                if (end < last - 1) {
                    html += sep;
                }

                // Selalu tampilkan halaman terakhir
                html += btn({ label: last, page: last, active: current === last });
            }

            // Next
            html += btn({ label: '»', page: Math.min(last, current + 1), disabled: current === last, ariaLabel: 'Halaman berikutnya' });

            pageControls.innerHTML = html;

            // Bind clicks
            pageControls.querySelectorAll('button[data-page]').forEach(el => {
                el.addEventListener('click', () => {
                    const targetPage = parseInt(el.getAttribute('data-page'), 10);
                    if (!isNaN(targetPage) && targetPage !== dtState.page) {
                        dtState.page = targetPage;
                        fetchUsers();
                    }
                });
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
                fetchUsers();
            });
        });

        perPageSelect.addEventListener('change', () => {
            dtState.perPage = parseInt(perPageSelect.value, 10) || 10;
            dtState.page = 1;
            fetchUsers();
        });

        searchInput.addEventListener('input', debounce(() => {
            dtState.search = searchInput.value.trim();
            dtState.page = 1;
            fetchUsers();
        }, 400));

        // Initial load
        document.addEventListener('DOMContentLoaded', () => {
            perPageSelect.value = String(dtState.perPage);
            fetchUsers();
        });

        function handleDelete(e, formId) {
            e.preventDefault();
            ConfirmModal.open({
                title: 'Konfirmasi Hapus',
                text: 'Yakin ingin menghapus pengguna ini?',
                onConfirm: () => {
                    const form = document.getElementById(formId);
                    if (form) {
                        form.submit();
                    } else {
                        Alert.show({ type: 'error', message: 'Form tidak ditemukan.' });
                    }
                }
            });
            return false;
        }
    </script>
@endpush
