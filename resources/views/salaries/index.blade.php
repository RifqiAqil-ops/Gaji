@extends('layouts.app')
@section('title', 'Penggajian')
@section('content')

<!-- Panel Hitung -->
<div class="card">
    <div class="card-header"><i class="fas fa-calculator me-1"></i> Hitung Gaji</div>
    <div class="card-body">
        <div class="row align-items-end">
            <div class="col-md-2">
                <label class="form-label">Bulan</label>
                <select id="cBulan" class="form-select form-select-sm">
                    @for($m=1;$m<=12;$m++)
                    <option value="{{ $m }}" {{ $m==now()->month ? 'selected' : '' }}>{{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Tahun</label>
                <select id="cTahun" class="form-select form-select-sm">
                    @for($y=now()->year;$y>=2020;$y--)
                    <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-6 d-flex gap-2">
                <button class="btn btn-primary btn-sm" onclick="hitungSemua()">
                    <i class="fas fa-calculator"></i> Hitung Semua Karyawan
                </button>
                <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalSingle">
                    <i class="fas fa-user"></i> Hitung Per Karyawan
                </button>
                <button class="btn btn-warning btn-sm" onclick="finalisasi()">
                    <i class="fas fa-check-double"></i> Finalisasi
                </button>
            </div>
        </div>

        <!-- Panduan & Rumus -->
        <div class="mt-3">
            <a class="text-decoration-none" data-bs-toggle="collapse" href="#panduanGaji" style="font-size:13px">
                <i class="fas fa-info-circle text-info me-1"></i>
                <span class="text-info">Lihat panduan & rumus perhitungan gaji</span>
            </a>
            <div class="collapse mt-2" id="panduanGaji">
                <div class="border rounded p-3" style="background:#f8f9fa;font-size:13px">
                    <div class="row">
                        <!-- Urutan kerja -->
                        <div class="col-md-4">
                            <p class="fw-bold mb-2"><i class="fas fa-list-ol me-1"></i> Urutan Kerja Tiap Bulan</p>
                            <ol class="mb-0 ps-3">
                                <li>Input absensi bulan tersebut</li>
                                <li>Input bonus (jika ada)</li>
                                <li>Klik <strong>Hitung Semua Karyawan</strong></li>
                                <li>Cek slip gaji tiap karyawan</li>
                                <li>Klik <strong>Finalisasi</strong> jika sudah benar</li>
                            </ol>
                            <div class="mt-2 text-muted">
                                <i class="fas fa-exclamation-triangle text-warning me-1"></i>
                                Data <strong>Final</strong> tidak bisa diubah lagi.
                            </div>
                        </div>

                        <!-- Rumus -->
                        <div class="col-md-4">
                            <p class="fw-bold mb-2"><i class="fas fa-square-root-alt me-1"></i> Rumus Gaji Bersih</p>
                            <div class="border rounded p-2 text-center mb-2" style="background:#fff;font-size:13px">
                                <strong>Gaji Bersih</strong><br>
                                = Gaji Pokok<br>
                                + Total Bonus<br>
                                − Total Potongan
                            </div>
                            <div class="text-muted">
                                <strong>Gaji Harian</strong> = Gaji Pokok ÷ 22 hari
                            </div>
                        </div>

                        <!-- Tabel potongan -->
                        <div class="col-md-4">
                            <p class="fw-bold mb-2"><i class="fas fa-cut me-1"></i> Aturan Potongan Absensi</p>
                            <table class="table table-bordered table-sm mb-0" style="font-size:12px">
                                <thead class="table-light">
                                    <tr>
                                        <th>Status</th>
                                        <th>Potongan</th>
                                        <th>Contoh*</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="badge bg-success">Hadir</span></td>
                                        <td>Tidak dipotong</td>
                                        <td class="text-success">Rp 0</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-info">Sakit</span></td>
                                        <td>Tidak dipotong</td>
                                        <td class="text-success">Rp 0</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-warning text-dark">Izin</span></td>
                                        <td>0.5× gaji harian</td>
                                        <td class="text-warning">Rp 114rb*</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-danger">Alpha</span></td>
                                        <td>1.5× gaji harian</td>
                                        <td class="text-danger">Rp 341rb*</td>
                                    </tr>
                                </tbody>
                            </table>
                            <small class="text-muted">*Contoh untuk gaji pokok Rp 5.000.000</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Tabel Gaji -->
<div class="card">
    <div class="card-header"><i class="fas fa-list me-1"></i> Data Gaji</div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-2">
                <label class="form-label">Bulan</label>
                <select id="fBulan" class="form-select form-select-sm">
                    @for($m=1;$m<=12;$m++)
                    <option value="{{ $m }}" {{ $m==now()->month ? 'selected' : '' }}>{{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Tahun</label>
                <select id="fTahun" class="form-select form-select-sm">
                    @for($y=now()->year;$y>=2020;$y--)
                    <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-secondary btn-sm" onclick="loadData(1)">
                    <i class="fas fa-search"></i> Tampilkan
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Departemen</th>
                        <th>Gaji Pokok</th>
                        <th>Bonus</th>
                        <th>Potongan</th>
                        <th>Gaji Bersih</th>
                        <th>Hadir / Kerja</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelBody">
                    <tr><td colspan="9" class="text-center py-3 text-muted">Pilih bulan dan tahun lalu klik Tampilkan</td></tr>
                </tbody>
            </table>
        </div>
        <div id="paginasi"></div>
    </div>
</div>

<!-- Modal Hitung Per Karyawan -->
<div class="modal fade" id="modalSingle" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hitung Gaji Per Karyawan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label">Karyawan <span class="text-danger">*</span></label>
                    <select id="sKaryawan" class="form-select form-select-sm">
                        <option value="">-- Pilih Karyawan --</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Bulan</label>
                        <select id="sBulan" class="form-select form-select-sm">
                            @for($m=1;$m<=12;$m++)
                            <option value="{{ $m }}" {{ $m==now()->month ? 'selected' : '' }}>{{ $m }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Tahun</label>
                        <select id="sTahun" class="form-select form-select-sm">
                            @for($y=now()->year;$y>=2020;$y--)
                            <option value="{{ $y }}">{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary btn-sm" onclick="hitungSingle()">
                    <i class="fas fa-calculator"></i> Hitung
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Slip Gaji -->
<div class="modal fade" id="modalSlip" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Slip Gaji</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="isiSlip">
                <p class="text-center">Memuat...</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                <button class="btn btn-primary btn-sm" onclick="window.print()">
                    <i class="fas fa-print"></i> Cetak
                </button>
            </div>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
let halaman = 1;

async function muatKaryawan() {
    try {
        const res = await ajax('/employees/data?status=active&page=1');
        const sel = document.getElementById('sKaryawan');
        res.data.forEach(e => sel.innerHTML += `<option value="${e.id}">${e.name} (${e.employee_id})</option>`);
    } catch(e) {}
}

async function loadData(page = 1) {
    halaman = page;
    const bulan = document.getElementById('fBulan').value;
    const tahun = document.getElementById('fTahun').value;
    const tbody = document.getElementById('tabelBody');
    tbody.innerHTML = '<tr><td colspan="9" class="text-center py-3">Memuat data...</td></tr>';
    try {
        const res = await ajax(`/salaries/data?page=${page}&month=${bulan}&year=${tahun}`);
        if (!res.data.length) {
            tbody.innerHTML = '<tr><td colspan="9" class="text-center py-3 text-muted">Belum ada data gaji. Klik "Hitung Semua Karyawan" untuk memulai.</td></tr>';
            document.getElementById('paginasi').innerHTML = '';
            return;
        }
        tbody.innerHTML = res.data.map(s => `
            <tr>
                <td><strong>${s.employee?.name || '-'}</strong></td>
                <td>${s.employee?.department || '-'}</td>
                <td>${rp(s.base_salary)}</td>
                <td class="text-success">+${rp(s.total_bonus)}</td>
                <td class="text-danger">-${rp(s.total_deduction)}</td>
                <td><strong class="text-primary">${rp(s.net_salary)}</strong></td>
                <td class="text-center">${s.present_days} / ${s.working_days}</td>
                <td>
                    <span class="badge ${s.status === 'finalized' ? 'bg-success' : 'bg-warning text-dark'}">
                        ${s.status === 'finalized' ? 'Final' : 'Draft'}
                    </span>
                </td>
                <td>
                    <button class="btn btn-info btn-sm text-white" onclick="lihatSlip(${s.id})">
                        <i class="fas fa-file-invoice"></i> Slip
                    </button>
                </td>
            </tr>
        `).join('');
        renderPagination(res.meta, 'paginasi', 'loadData');
    } catch(e) {
        tbody.innerHTML = '<tr><td colspan="9" class="text-center text-danger py-3">Gagal memuat data</td></tr>';
    }
}

async function hitungSemua() {
    const bulan = document.getElementById('cBulan').value;
    const tahun = document.getElementById('cTahun').value;
    if (!confirm(`Hitung gaji semua karyawan aktif untuk bulan ${MONTHS[+bulan]} ${tahun}?`)) return;
    try {
        showLoading();
        const res = await ajax('/salaries/calculate', { method: 'POST', body: JSON.stringify({ month: bulan, year: tahun }) });
        showToast(res.message, 'success');
        document.getElementById('fBulan').value = bulan;
        document.getElementById('fTahun').value = tahun;
        loadData(1);
    } catch(e) { showToast(e.message || 'Gagal menghitung', 'error'); }
    finally { hideLoading(); }
}

async function hitungSingle() {
    const emp   = document.getElementById('sKaryawan').value;
    const bulan = document.getElementById('sBulan').value;
    const tahun = document.getElementById('sTahun').value;
    if (!emp) { showToast('Pilih karyawan terlebih dahulu', 'warning'); return; }
    try {
        showLoading();
        const res = await ajax('/salaries/calculate-single', { method: 'POST', body: JSON.stringify({ employee_id: emp, month: bulan, year: tahun }) });
        bootstrap.Modal.getInstance(document.getElementById('modalSingle')).hide();
        showToast(res.message, 'success');
        document.getElementById('fBulan').value = bulan;
        document.getElementById('fTahun').value = tahun;
        loadData(1);
    } catch(e) { showToast(e.message || 'Gagal', 'error'); }
    finally { hideLoading(); }
}

async function finalisasi() {
    const bulan = document.getElementById('cBulan').value;
    const tahun = document.getElementById('cTahun').value;
    if (!confirm(`Finalisasi semua gaji bulan ${MONTHS[+bulan]} ${tahun}?\nData tidak bisa diubah setelah difinalisasi.`)) return;
    try {
        showLoading();
        const res = await ajax('/salaries/finalize', { method: 'POST', body: JSON.stringify({ month: bulan, year: tahun }) });
        showToast(res.message, 'success');
        loadData(halaman);
    } catch(e) { showToast(e.message || 'Gagal', 'error'); }
    finally { hideLoading(); }
}

async function lihatSlip(id) {
    const el = document.getElementById('isiSlip');
    el.innerHTML = '<p class="text-center">Memuat...</p>';
    new bootstrap.Modal(document.getElementById('modalSlip')).show();
    try {
        const res = await ajax(`/salaries/${id}/slip`);
        const s = res.salary, emp = s.employee;
        el.innerHTML = `
            <div class="text-center mb-3">
                <h5 class="mb-0">SLIP GAJI</h5>
                <small class="text-muted">${MONTHS[s.month]} ${s.year}</small>
            </div>
            <table class="table table-sm table-bordered">
                <tr><td>Nama</td><td><strong>${emp.name}</strong></td></tr>
                <tr><td>NIK</td><td>${emp.employee_id}</td></tr>
                <tr><td>Jabatan</td><td>${emp.position}</td></tr>
                <tr><td>Departemen</td><td>${emp.department}</td></tr>
            </table>
            <table class="table table-sm table-bordered">
                <tr><td>Gaji Pokok</td><td class="text-end">${rp(s.base_salary)}</td></tr>
                <tr><td>Total Bonus</td><td class="text-end text-success">+ ${rp(s.total_bonus)}</td></tr>
                <tr><td>Total Potongan</td><td class="text-end text-danger">- ${rp(s.total_deduction)}</td></tr>
                <tr class="table-primary"><td><strong>Gaji Bersih</strong></td><td class="text-end"><strong>${rp(s.net_salary)}</strong></td></tr>
            </table>
            <table class="table table-sm table-bordered">
                <tr><td>Hari Hadir</td><td>${s.present_days} hari</td></tr>
                <tr><td>Hari Alpha</td><td>${s.absent_days} hari</td></tr>
                <tr><td>Hari Sakit</td><td>${s.sick_days} hari</td></tr>
                <tr><td>Hari Izin</td><td>${s.permission_days} hari</td></tr>
            </table>
            <div class="text-center">
                <span class="badge ${s.status === 'finalized' ? 'bg-success' : 'bg-warning text-dark'} fs-6">
                    ${s.status === 'finalized' ? 'FINAL' : 'DRAFT'}
                </span>
            </div>
        `;
    } catch(e) { el.innerHTML = '<p class="text-center text-danger">Gagal memuat slip gaji</p>'; }
}

muatKaryawan();
</script>
@endpush
