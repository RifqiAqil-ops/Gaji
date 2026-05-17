<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SiGaji') - Sistem Gaji</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f5f5; font-size: 14px; }
        .sidebar {
            width: 220px;
            min-height: 100vh;
            background-color: #2c3e50;
            position: fixed;
            top: 0; left: 0;
        }
        .sidebar .brand {
            padding: 15px;
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            border-bottom: 1px solid #3d5166;
        }
        .sidebar .nav-link {
            color: #bdc3c7;
            padding: 10px 15px;
            font-size: 13px;
            border-radius: 0;
        }
        .sidebar .nav-link:hover { background-color: #3d5166; color: #fff; }
        .sidebar .nav-link.active { background-color: #1abc9c; color: #fff; }
        .sidebar .nav-link i { width: 20px; }
        .main-content { margin-left: 220px; padding: 20px; }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #ddd;
            padding: 10px 20px;
            margin: -20px -20px 20px -20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .topbar h5 { margin: 0; font-size: 15px; color: #333; }
        .card { border: 1px solid #ddd; border-radius: 4px; margin-bottom: 20px; }
        .card-header { background-color: #f8f9fa; border-bottom: 1px solid #ddd; padding: 10px 15px; font-weight: bold; font-size: 14px; }
        .table th { background-color: #ecf0f1; font-size: 12px; }
        .table td { font-size: 13px; vertical-align: middle; }
        .btn { font-size: 13px; }
        .badge { font-size: 11px; }
        /* Modal */
        .modal-header { background-color: #f8f9fa; }
        /* Toast */
        #toast-container { position: fixed; bottom: 20px; right: 20px; z-index: 9999; }
        .toast-msg { padding: 10px 16px; border-radius: 4px; color: #fff; margin-top: 8px; font-size: 13px; }
        .toast-success { background: #27ae60; }
        .toast-error   { background: #e74c3c; }
        .toast-warning { background: #f39c12; }
        /* Loading */
        #loading { display:none; position:fixed; inset:0; background:rgba(0,0,0,.3); z-index:9998; align-items:center; justify-content:center; }
        #loading .spinner-border { width: 3rem; height: 3rem; }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="brand">
        <i class="fas fa-money-bill-wave me-2"></i> SiGaji
    </div>
    <nav class="nav flex-column mt-2">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="{{ route('employees.index') }}" class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Karyawan
        </a>
        <a href="{{ route('attendances.index') }}" class="nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-check"></i> Absensi
        </a>
        <a href="{{ route('bonuses.index') }}" class="nav-link {{ request()->routeIs('bonuses.*') ? 'active' : '' }}">
            <i class="fas fa-gift"></i> Bonus
        </a>
        <a href="{{ route('salaries.index') }}" class="nav-link {{ request()->routeIs('salaries.*') ? 'active' : '' }}">
            <i class="fas fa-file-invoice-dollar"></i> Penggajian
        </a>
        <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="fas fa-chart-bar"></i> Laporan
        </a>
    </nav>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="topbar">
        <h5>@yield('title', 'Dashboard')</h5>
        <small class="text-muted" id="tgl"></small>
    </div>
    @yield('content')
</div>

<!-- Toast -->
<div id="toast-container"></div>

<!-- Loading -->
<div id="loading" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.3); z-index:9998; align-items:center; justify-content:center;">
    <div class="spinner-border text-light"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
// Tanggal
const tgl = document.getElementById('tgl');
if (tgl) tgl.textContent = new Date().toLocaleDateString('id-ID', {weekday:'long', day:'numeric', month:'long', year:'numeric'});

// CSRF
const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

// Toast
function showToast(msg, type = 'success') {
    const c = document.getElementById('toast-container');
    const d = document.createElement('div');
    d.className = 'toast-msg toast-' + type;
    d.textContent = msg;
    c.appendChild(d);
    setTimeout(() => d.remove(), 3000);
}

// Loading
function showLoading() { document.getElementById('loading').style.display = 'flex'; }
function hideLoading() { document.getElementById('loading').style.display = 'none'; }

// AJAX
async function ajax(url, opts = {}) {
    const headers = { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' };
    if (!(opts.body instanceof FormData)) headers['Content-Type'] = 'application/json';
    const res = await fetch(url, { ...opts, headers: { ...headers, ...(opts.headers || {}) } });
    const data = await res.json();
    if (!res.ok) throw data;
    return data;
}

// Format Rupiah
function rp(n) {
    return 'Rp ' + Number(n).toLocaleString('id-ID');
}

// Pagination
function renderPagination(meta, containerId, cb) {
    const c = document.getElementById(containerId);
    if (!c) return;
    const { current_page: cp, last_page: lp, from, to, total } = meta;
    let html = '<nav><ul class="pagination pagination-sm mb-0">';
    html += `<li class="page-item ${cp===1?'disabled':''}"><a class="page-link" href="#" onclick="${cb}(${cp-1});return false">«</a></li>`;
    for (let i = Math.max(1, cp-2); i <= Math.min(lp, cp+2); i++) {
        html += `<li class="page-item ${i===cp?'active':''}"><a class="page-link" href="#" onclick="${cb}(${i});return false">${i}</a></li>`;
    }
    html += `<li class="page-item ${cp===lp?'disabled':''}"><a class="page-link" href="#" onclick="${cb}(${cp+1});return false">»</a></li>`;
    html += '</ul></nav>';
    c.innerHTML = `<div class="d-flex justify-content-between align-items-center px-2 py-2">
        <small class="text-muted">Menampilkan ${from||0}–${to||0} dari ${total} data</small>
        ${html}
    </div>`;
}

// Form errors
function clearErrors(form) {
    form.querySelectorAll('.is-invalid').forEach(e => e.classList.remove('is-invalid'));
    form.querySelectorAll('.invalid-feedback').forEach(e => e.remove());
}
function showErrors(form, errors) {
    clearErrors(form);
    Object.entries(errors).forEach(([f, msgs]) => {
        const inp = form.querySelector(`[name="${f}"]`);
        if (inp) {
            inp.classList.add('is-invalid');
            const d = document.createElement('div');
            d.className = 'invalid-feedback';
            d.textContent = Array.isArray(msgs) ? msgs[0] : msgs;
            inp.parentNode.appendChild(d);
        }
    });
}

const MONTHS = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
</script>
@stack('scripts')
</body>
</html>
