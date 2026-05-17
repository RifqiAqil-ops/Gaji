/* ===== GLOBAL HELPERS ===== */
const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

// Sidebar toggle
const sidebar      = document.getElementById('sidebar');
const mainContent  = document.getElementById('mainContent');
const sidebarToggle = document.getElementById('sidebarToggle');
const topbarToggle  = document.getElementById('topbarToggle');

function toggleSidebar() {
    sidebar.classList.toggle('collapsed');
    mainContent.classList.toggle('expanded');
}
sidebarToggle?.addEventListener('click', toggleSidebar);
topbarToggle?.addEventListener('click', toggleSidebar);

// Current date
const dateEl = document.getElementById('currentDate');
if (dateEl) {
    const now = new Date();
    dateEl.textContent = now.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
}

/* ===== TOAST ===== */
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    const icons = { success: 'fa-check-circle', error: 'fa-times-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
    toast.className = `toast ${type} show`;
    toast.innerHTML = `<i class="fas ${icons[type] ?? icons.info}"></i> ${message}`;
    setTimeout(() => toast.classList.remove('show'), 3500);
}

/* ===== LOADING ===== */
function showLoading()  { document.getElementById('loadingOverlay').style.display = 'flex'; }
function hideLoading()  { document.getElementById('loadingOverlay').style.display = 'none'; }

/* ===== MODAL ===== */
function openModal(id)  { document.getElementById(id)?.classList.add('show'); }
function closeModal(id) { document.getElementById(id)?.classList.remove('show'); }

document.addEventListener('click', e => {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('show');
    }
});

/* ===== AJAX HELPER ===== */
async function ajax(url, options = {}) {
    const defaults = {
        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
    };
    if (!(options.body instanceof FormData)) {
        defaults.headers['Content-Type'] = 'application/json';
    }
    const res = await fetch(url, { ...defaults, ...options, headers: { ...defaults.headers, ...(options.headers ?? {}) } });
    const data = await res.json();
    if (!res.ok) throw data;
    return data;
}

/* ===== FORMAT CURRENCY ===== */
function formatRupiah(amount) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(amount);
}

/* ===== FORM VALIDATION DISPLAY ===== */
function clearErrors(form) {
    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
}

function showErrors(form, errors) {
    clearErrors(form);
    Object.entries(errors).forEach(([field, messages]) => {
        const input = form.querySelector(`[name="${field}"]`);
        if (input) {
            input.classList.add('is-invalid');
            const msg = document.createElement('div');
            msg.className = 'invalid-feedback';
            msg.textContent = Array.isArray(messages) ? messages[0] : messages;
            input.parentNode.appendChild(msg);
        }
    });
}

/* ===== PAGINATION RENDERER ===== */
function renderPagination(meta, containerId, callback) {
    const container = document.getElementById(containerId);
    if (!container) return;

    const { current_page, last_page, from, to, total } = meta;
    let btns = '';

    btns += `<button class="page-btn" onclick="${callback}(${current_page - 1})" ${current_page === 1 ? 'disabled' : ''}><i class="fas fa-chevron-left"></i></button>`;

    const start = Math.max(1, current_page - 2);
    const end   = Math.min(last_page, current_page + 2);
    for (let i = start; i <= end; i++) {
        btns += `<button class="page-btn ${i === current_page ? 'active' : ''}" onclick="${callback}(${i})">${i}</button>`;
    }

    btns += `<button class="page-btn" onclick="${callback}(${current_page + 1})" ${current_page === last_page ? 'disabled' : ''}><i class="fas fa-chevron-right"></i></button>`;

    container.innerHTML = `
        <div class="pagination-info">Menampilkan ${from ?? 0}–${to ?? 0} dari ${total} data</div>
        <div class="pagination-btns">${btns}</div>
    `;
}

/* ===== MONTH NAMES ===== */
const MONTHS = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
