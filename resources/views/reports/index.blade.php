@extends('layouts.app')
@section('title', 'Laporan')
@section('content')

<div class="card">
    <div class="card-header"><i class="fas fa-filter me-1"></i> Pilih Periode</div>
    <div class="card-body">
        <div class="row align-items-end">
            <div class="col-md-2">
                <label class="form-label">Bulan</label>
                <select id="rBulan" class="form-select form-select-sm">
                    @for($m=1;$m<=12;$m++)
                    <option value="{{ $m }}" {{ $m==now()->month ? 'selected' : '' }}>{{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Tahun</label>
                <select id="rTahun" class="form-select form-select-sm">
                    @for($y=now()->year;$y>=2020;$y--)
                    <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary btn-sm" onclick="muatSemua()">
                    <i class="fas fa-sync"></i> Tampilkan
                </button>
                <button class="btn btn-secondary btn-sm" onclick="window.print()">
                    <i class="fas fa-print"></i> Cetak
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Rekap Gaji -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-file-invoice-dollar me-1"></i> Rekap Gaji
        <span id="labelGaji" class="text-muted ms-2" style="font-size:12px"></span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
                <thead>
                    <tr>
                        <th>No</th><th>Karyawan</th><th>Departemen</th>
                        <th>Gaji Pokok</th><th>Bonus</th><th>Potongan</th>
                        <th>Gaji Bersih</th><th>Hadir</th><th>Status</th>
                    </tr>
                </thead>
                <tbody id="tbGaji">
                    <tr><td colspan="9" class="text-center py-3 text-muted">Klik Tampilkan</td></tr>
                </tbody>
                <tfoot id="tfGaji"></tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Rekap Absensi -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-calendar-check me-1"></i> Rekap Absensi
        <span id="labelAbsen" class="text-muted ms-2" style="font-size:12px"></span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
                <thead>
                    <tr><th>No</th><th>Karyawan</th><th>Departemen</th><th>Hadir</th><th>Izin</th><th>Sakit</th><th>Alpha</th><th>Total Hari</th><th>Potongan</th></tr>
                </thead>
                <tbody id="tbAbsen">
                    <tr><td colspan="9" class="text-center py-3 text-muted">Klik Tampilkan</td></tr>
                </tbody>
                <tfoot id="tfAbsen"></tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Rekap Bonus -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-gift me-1"></i> Rekap Bonus
        <span id="labelBonus" class="text-muted ms-2" style="font-size:12px"></span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
                <thead>
                    <tr><th>No</th><th>Karyawan</th><th>Departemen</th><th>Total Bonus</th><th>Rincian</th></tr>
                </thead>
                <tbody id="tbBonus">
                    <tr><td colspan="5" class="text-center py-3 text-muted">Klik Tampilkan</td></tr>
                </tbody>
                <tfoot id="tfBonus"></tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Statistik Departemen -->
<div class="card">
    <div class="card-header"><i class="fas fa-building me-1"></i> Statistik per Departemen</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
                <thead>
                    <tr>
                        <th>Departemen</th>
                        <th class="text-center">Karyawan</th>
                        <th>% Karyawan</th>
                        <th>Total Gaji Bersih</th>
                        <th>% Gaji</th>
                        <th class="text-center">Rata-rata Hadir</th>
                    </tr>
                </thead>
                <tbody id="tbDept">
                    <tr><td colspan="6" class="text-center py-3 text-muted">Klik Tampilkan</td></tr>
                </tbody>
                <tfoot id="tfDept"></tfoot>
            </table>
        </div>
    </div>
</div>

@endsection
@push('styles')
<style>
@media print {
    .sidebar, .topbar, .card:first-child { display: none !important; }
    .main-content { margin-left: 0 !important; }
}
</style>
@endpush
@push('scripts')
<script>
async function muatSemua() {
    const bulan = document.getElementById('rBulan').value;
    const tahun = document.getElementById('rTahun').value;
    const label = `${MONTHS[+bulan]} ${tahun}`;
    document.getElementById('labelGaji').textContent  = `— ${label}`;
    document.getElementById('labelAbsen').textContent = `— ${label}`;
    document.getElementById('labelBonus').textContent = `— ${label}`;
    showLoading();
    try {
        await Promise.all([
            muatGaji(bulan, tahun),
            muatAbsen(bulan, tahun),
            muatBonus(bulan, tahun),
            muatDept(bulan, tahun),
        ]);
    } finally { hideLoading(); }
}

async function muatGaji(bulan, tahun) {
    const tbody = document.getElementById('tbGaji');
    const tfoot = document.getElementById('tfGaji');
    try {
        const res = await ajax(`/reports/salary?month=${bulan}&year=${tahun}`);
        const s = res.summary;
        if (!res.salaries.length) {
            tbody.innerHTML = '<tr><td colspan="9" class="text-center text-muted py-3">Belum ada data gaji</td></tr>';
            tfoot.innerHTML = '';
            return;
        }
        tbody.innerHTML = res.salaries.map((sal, i) => `
            <tr>
                <td>${i+1}</td>
                <td>${sal.employee?.name || '-'}</td>
                <td>${sal.employee?.department || '-'}</td>
                <td>${rp(sal.base_salary)}</td>
                <td class="text-success">+${rp(sal.total_bonus)}</td>
                <td class="text-danger">-${rp(sal.total_deduction)}</td>
                <td><strong>${rp(sal.net_salary)}</strong></td>
                <td class="text-center">${sal.present_days}/${sal.working_days}</td>
                <td><span class="badge ${sal.status==='finalized'?'bg-success':'bg-warning text-dark'}">${sal.status==='finalized'?'Final':'Draft'}</span></td>
            </tr>
        `).join('');
        tfoot.innerHTML = `<tr class="table-secondary fw-bold">
            <td colspan="3">TOTAL (${s.total_employees} karyawan)</td>
            <td>${rp(s.total_base)}</td>
            <td class="text-success">+${rp(s.total_bonus)}</td>
            <td class="text-danger">-${rp(s.total_deduction)}</td>
            <td>${rp(s.total_net)}</td>
            <td colspan="2">${s.finalized_count} Final / ${s.draft_count} Draft</td>
        </tr>`;
    } catch(e) { tbody.innerHTML = '<tr><td colspan="9" class="text-center text-danger">Gagal memuat</td></tr>'; }
}

async function muatAbsen(bulan, tahun) {
    const tbody = document.getElementById('tbAbsen');
    const tfoot = document.getElementById('tfAbsen');
    try {
        const res = await ajax(`/reports/attendance?month=${bulan}&year=${tahun}`);
        const s = res.summary;
        if (!res.report.length) {
            tbody.innerHTML = '<tr><td colspan="9" class="text-center text-muted py-3">Tidak ada data</td></tr>';
            tfoot.innerHTML = '';
            return;
        }
        tbody.innerHTML = res.report.map((r, i) => `
            <tr>
                <td>${i+1}</td>
                <td>${r.employee.name}</td>
                <td>${r.employee.department}</td>
                <td class="text-center"><span class="badge bg-success">${r.hadir}</span></td>
                <td class="text-center"><span class="badge bg-warning text-dark">${r.izin}</span></td>
                <td class="text-center"><span class="badge bg-info">${r.sakit}</span></td>
                <td class="text-center"><span class="badge bg-danger">${r.alpha}</span></td>
                <td class="text-center">${r.total_days}</td>
                <td class="text-danger">${rp(r.total_deduction)}</td>
            </tr>
        `).join('');
        tfoot.innerHTML = `<tr class="table-secondary fw-bold">
            <td colspan="3">TOTAL</td>
            <td class="text-center">${s.total_hadir}</td>
            <td class="text-center">${s.total_izin}</td>
            <td class="text-center">${s.total_sakit}</td>
            <td class="text-center">${s.total_alpha}</td>
            <td></td>
            <td class="text-danger">${rp(s.total_deduction)}</td>
        </tr>`;
    } catch(e) { tbody.innerHTML = '<tr><td colspan="9" class="text-center text-danger">Gagal memuat</td></tr>'; }
}

async function muatBonus(bulan, tahun) {
    const tbody = document.getElementById('tbBonus');
    const tfoot = document.getElementById('tfBonus');
    try {
        const res = await ajax(`/reports/bonus?month=${bulan}&year=${tahun}`);
        const s = res.summary;
        if (!res.report.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Tidak ada data bonus</td></tr>';
            tfoot.innerHTML = '';
            return;
        }
        tbody.innerHTML = res.report.map((r, i) => `
            <tr>
                <td>${i+1}</td>
                <td>${r.employee?.name || '-'}</td>
                <td>${r.employee?.department || '-'}</td>
                <td class="text-success fw-bold">${rp(r.total_bonus)}</td>
                <td>${r.items.map(it => `<span class="badge bg-secondary me-1">${it.type}: ${rp(it.amount)}</span>`).join('')}</td>
            </tr>
        `).join('');
        tfoot.innerHTML = `<tr class="table-secondary fw-bold">
            <td colspan="3">TOTAL</td>
            <td class="text-success">${rp(s.total_bonus)}</td>
            <td></td>
        </tr>`;
    } catch(e) { tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger">Gagal memuat</td></tr>'; }
}

async function muatDept(bulan, tahun) {
    const tbody = document.getElementById('tbDept');
    const tfoot = document.getElementById('tfDept');
    try {
        const res = await ajax(`/reports/department?month=${bulan}&year=${tahun}`);
        if (!res.stats.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-3">Tidak ada data</td></tr>';
            tfoot.innerHTML = '';
            return;
        }

        // Hitung total untuk persentase
        const totalKaryawan = res.stats.reduce((sum, d) => sum + d.total_employees, 0);
        const totalGaji     = res.stats.reduce((sum, d) => sum + Number(d.total_net), 0);

        tbody.innerHTML = res.stats.map(d => {
            const pctKaryawan = totalKaryawan > 0 ? Math.round(d.total_employees / totalKaryawan * 100) : 0;
            const pctGaji     = totalGaji     > 0 ? Math.round(Number(d.total_net)  / totalGaji     * 100) : 0;
            return `<tr>
                <td><strong>${d.department}</strong></td>
                <td class="text-center">${d.total_employees} orang</td>
                <td style="min-width:140px">
                    <div class="d-flex align-items-center gap-2">
                        <div class="progress flex-grow-1" style="height:14px">
                            <div class="progress-bar bg-primary" style="width:${pctKaryawan}%"></div>
                        </div>
                        <span style="font-size:12px;white-space:nowrap">${pctKaryawan}%</span>
                    </div>
                </td>
                <td>${rp(d.total_net)}</td>
                <td style="min-width:140px">
                    <div class="d-flex align-items-center gap-2">
                        <div class="progress flex-grow-1" style="height:14px">
                            <div class="progress-bar bg-success" style="width:${pctGaji}%"></div>
                        </div>
                        <span style="font-size:12px;white-space:nowrap">${pctGaji}%</span>
                    </div>
                </td>
                <td class="text-center">${d.avg_attendance} hari</td>
            </tr>`;
        }).join('');

        tfoot.innerHTML = `<tr class="table-secondary fw-bold">
            <td>TOTAL</td>
            <td class="text-center">${totalKaryawan} orang</td>
            <td>100%</td>
            <td>${rp(totalGaji)}</td>
            <td>100%</td>
            <td></td>
        </tr>`;
    } catch(e) { tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Gagal memuat</td></tr>'; }
}

muatSemua();
</script>
@endpush
