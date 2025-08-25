// Reusable Alert
(() => {
    const ensureContainer = () => {
        let el = document.getElementById('alert-container');
        if (!el) {
            el = document.createElement('div');
            el.id = 'alert-container';
            el.className = 'fixed z-[110] top-4 right-4 space-y-2';
            document.body.appendChild(el);
        }
        return el;
    };

    const typeStyles = {
        success: { base: 'bg-green-50 text-green-800 border-green-200', icon: 'ti ti-check', iconColor: 'text-green-600' },
        error:   { base: 'bg-red-50 text-red-800 border-red-200',     icon: 'ti ti-alert-triangle', iconColor: 'text-red-600' },
        warning: { base: 'bg-yellow-50 text-yellow-800 border-yellow-200', icon: 'ti ti-alert-circle', iconColor: 'text-yellow-600' },
        info:    { base: 'bg-blue-50 text-blue-800 border-blue-200',  icon: 'ti ti-info-circle', iconColor: 'text-blue-600' },
    };

    function show({ type = 'info', message = '', timeout = 3000 } = {}) {
        const container = ensureContainer();
        const style = typeStyles[type] ?? typeStyles.info;
        const wrap = document.createElement('div');
        wrap.className = `border ${style.base} rounded-lg shadow px-4 py-3 flex items-start gap-3 min-w-[260px]`;
        wrap.innerHTML = `
            <i class="${style.icon} ${style.iconColor} text-xl mt-0.5"></i>
            <div class="flex-1 text-sm">${message}</div>
            <button class="ml-2 w-6 h-6 inline-flex items-center justify-center rounded hover:bg-black/5">
                <i class="ti ti-x text-base"></i>
            </button>
        `;
        const closeBtn = wrap.querySelector('button');
        const remove = () => {
            if (!wrap.isConnected) return;
            wrap.style.opacity = '0';
            wrap.style.transform = 'translateX(6px)';
            setTimeout(() => wrap.remove(), 150);
        };
        closeBtn.addEventListener('click', remove);
        wrap.style.opacity = '0';
        wrap.style.transform = 'translateX(6px)';
        container.appendChild(wrap);
        requestAnimationFrame(() => {
            wrap.style.transition = 'opacity .15s, transform .15s';
            wrap.style.opacity = '1';
            wrap.style.transform = 'translateX(0px)';
        });
        if (timeout > 0) setTimeout(remove, timeout);
    }

    window.Alert = { show };
})();

// Reusable Confirm Modal
(() => {
    // Support: jika markup belum di-include, siapkan minimal struktur agar tetap bisa dipakai
    function ensureModal() {
        let root = document.getElementById('confirm-modal');
        if (!root) {
            const temp = document.createElement('div');
            temp.innerHTML = `
                <div id="confirm-modal" class="fixed inset-0 z-[100] hidden">
                    <div class="absolute inset-0 bg-black/40" data-close="true"></div>
                    <div class="fixed inset-0 flex items-center justify-center p-4">
                        <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden">
                            <div class="px-5 py-4 border-b flex items-center justify-between">
                                <h3 id="confirm-modal-title" class="text-lg font-semibold text-gray-800">Konfirmasi</h3>
                                <button id="confirm-modal-close" class="w-8 h-8 inline-flex items-center justify-center rounded-md hover:bg-gray-100">
                                    <i class="ti ti-x text-xl text-gray-600"></i>
                                </button>
                            </div>
                            <div class="px-5 py-4">
                                <p id="confirm-modal-text" class="text-gray-700">Apakah Anda yakin?</p>
                            </div>
                            <div class="px-5 py-4 border-t flex items-center justify-end gap-2">
                                <button id="confirm-modal-cancel" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">
                                    Batal
                                </button>
                                <button id="confirm-modal-confirm" class="px-4 py-2 rounded-lg bg-primary text-white hover:brightness-110">
                                    Ya, Lanjutkan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `.trim();
            document.body.appendChild(temp.firstChild);
            root = document.getElementById('confirm-modal');
        }
        return root;
    }

    function setupRefs(root) {
        return {
            root,
            titleEl: root.querySelector('#confirm-modal-title'),
            textEl: root.querySelector('#confirm-modal-text'),
            closeBtn: root.querySelector('#confirm-modal-close'),
            cancelBtn: root.querySelector('#confirm-modal-cancel'),
            confirmBtn: root.querySelector('#confirm-modal-confirm'),
        };
    }

    const state = { onConfirm: null, url: null, isOpen: false };
    let refs = null;

    // Tambah: base classes dan variant map untuk tombol
    const confirmBase = 'flex-1 py-3 rounded-2xl font-medium transition-colors';
    const cancelBase = 'flex-1 py-3 rounded-2xl border border-gray-200 text-gray-600 hover:bg-gray-50 transition-colors';
    const variants = {
        primary: 'bg-primary text-white hover:brightness-110',
        danger: 'bg-red-500 text-white hover:bg-red-600',
        success: 'bg-emerald-600 text-white hover:bg-emerald-700',
        warning: 'bg-yellow-500 text-white hover:bg-yellow-600',
        neutral: 'bg-gray-700 text-white hover:bg-gray-800',
    };

    function open({
        title = 'Konfirmasi',
        text = 'Apakah Anda yakin?',
        url = null,
        onConfirm = null,
        confirmLabel = null,
        cancelLabel = null,
        confirmVariant = null,
        confirmClass = null,
        cancelClass = null,
    } = {}) {
        if (!refs) refs = setupRefs(ensureModal());
        const { root, titleEl, textEl, confirmBtn, cancelBtn } = refs;

        titleEl.textContent = title;
        textEl.textContent = text;

        // Label dinamis
        if (typeof cancelLabel === 'string') cancelBtn.textContent = cancelLabel;
        if (typeof confirmLabel === 'string') confirmBtn.textContent = confirmLabel;

        // Style tombol batal (opsional)
        if (typeof cancelClass === 'string' && cancelClass.trim()) {
            cancelBtn.className = cancelClass.trim();
        } else {
            cancelBtn.className = cancelBase;
        }

        // Style tombol konfirmasi: variant atau class kustom
        if (typeof confirmClass === 'string' && confirmClass.trim()) {
            confirmBtn.className = `${confirmBase} ${confirmClass.trim()}`;
        } else if (confirmVariant && variants[confirmVariant]) {
            confirmBtn.className = `${confirmBase} ${variants[confirmVariant]}`;
        } else {
            // Default primary agar tidak selalu merah
            confirmBtn.className = `${confirmBase} ${variants.primary}`;
        }

        state.onConfirm = typeof onConfirm === 'function' ? onConfirm : null;
        state.url = url || null;

        root.classList.remove('hidden');
        state.isOpen = true;
        document.addEventListener('keydown', handleKey);
    }

    function close() {
        if (!refs) return;
        const { root } = refs;
        root.classList.add('hidden');
        state.onConfirm = null;
        state.url = null;
        state.isOpen = false;
        document.removeEventListener('keydown', handleKey);
    }

    function handleKey(e) {
        if (!state.isOpen) return;
        if (e.key === 'Escape') {
            e.preventDefault();
            close();
        } else if (e.key === 'Enter') {
            e.preventDefault();
            doConfirm();
        }
    }

    function doConfirm() {
        const action = state.onConfirm || (state.url ? () => { window.location.href = state.url; } : null);
        close();
        if (action) action();
    }

    // Bindings (lazily ensure first)
    document.addEventListener('click', (e) => {
        if (!refs) return;
        const { root, closeBtn, cancelBtn, confirmBtn } = refs;
        if (e.target === closeBtn) close();
        if (e.target === cancelBtn) close();
        if (e.target === confirmBtn) doConfirm();
        if (e.target?.dataset?.close && e.target.closest('#confirm-modal') === root) close();
    });

    window.ConfirmModal = { open, close };
})();