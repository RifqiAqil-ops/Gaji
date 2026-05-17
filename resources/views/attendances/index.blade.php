@extends('layouts.app')
@section('title', 'Absensi Karyawan')
@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-calendar-check me-1"></i> Absensi Karyawan</span>
        <div>
            <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalBulk">
                <i class="fas fa-users"></i> Input Massal
            </button>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus"></i> Tambah
            </button>
        </div>
    </div>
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
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select id="fStatus" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="hadir">Hadir</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="alpha">Alpha</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button class="btn btn-secondary btn-sm" onclick="loadData(1)">
                    <i class="fas fa-search"></i> Filter
                </button>
                <button class="btn btn-info btn-sm text-white" onclick="lihatRekap()">
                    <i class="fas fa-table"></i> Rekap
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Karyawan</th>
                        <th>Status</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Potongan</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelBody">
                    <tr><td colspan="8" class="text-center py-3">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>
        <div id="paginasi"></div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Absensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formTambah">
                    <div class="mb-2">
                        <label class="form-label">Karyawan <span class="text-danger">*</span></label>
                        <select name="employee_id" id="selKaryawan" class="form-select form-select-sm">
                            <option value="">-- Pilih Karyawan --</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control form-control-sm" value="{{ now()->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="hadir">Hadir</option>
                                <option value="izin">Izin</option>
                                <option value="sakit">Sakit</option>
                                <option value="alpha">Alpha</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Jam Masuk</label>
                            <input type="time" name="check_in" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Jam Keluar</label>
                            <input type="time" name="check_out" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control form-control-sm" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary btn-sm" onclick="simpanTambah()"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Absensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formEdit">
                    <input type="hidden" id="editId">
                    <div class="mb-2">
                        <label class="form-label">Karyawan</label>
                        <input type="text" id="editNama" class="form-control form-control-sm" disabled>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Tanggal</label>
                            <input type="text" id="editTgl" class="form-control form-control-sm" disabled>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="hadir">Hadir</option>
                                <option value="izin">Izin</option>
                                <option value="sakit">Sakit</option>
                                <option value="alpha">Alpha</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Jam Masuk</label>
                            <input type="time" name="check_in" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Jam Keluar</label>
                            <input type="time" name="check_out" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control form-control-sm" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary btn-sm" onclick="simpanEdit()"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Bulk -->
<div class="modal fade" id="modalBulk" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Input Absensi Massal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" id="bulkTgl" class="form-control form-control-sm" style="max-width:200px" value="{{ now()->format('Y-m-d') }}">
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr><th>Nama</th><th>NIK</th><th>Status</th><th>Jam Masuk</th><th>Jam Keluar</th></tr>
                        </thead>
                        <tbody id="bulkBody">
                            <tr><td colspan="5" class="text-center py-3">Memuat karyawan...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-success btn-sm" onclick="simpanBulk()"><i class="fas fa-save"></i> Simpan Semua</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Rekap -->
<div class="modal fade" id="modalRekap" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rekap Absensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="isiRekap">
                <p class="text-center">Memuat...</p>
            </div>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
let halaman = 1;
let semuaKaryawan = [];

const warnaBadge = { hadir: 'bg-success', izin: 'bg-warning text-dark', sakit: 'bg-info', alpha: 'bg-danger' };

async function muatKaryawan() {
    try {
        const res = await ajax('/employees/data?status=active&page=1');
        semuaKaryawan = res.data;
        const sel = document.getElementById('selKaryawan');
        res.data.forEach(e => sel.innerHTML += `<option value="${e.id}">${e.name} (${e.employee_id})</option>`);
        const tbody = document.getElementById('bulkBody');
        if (!res.data.length) { tbody.innerHTML = '<tr><td colspan="5" class="text-center">Tidak ada karyawan aktif</td></tr>'; return; }
        tbody.innerHTML = res.data.map(e => `
            <tr>
                <td>${e.name}</td>
                <td>${e.employee_id}</td>
                <td>
                    <select class="form-select form-select-sm" name="st_${e.id}">
                        <option value="hadir">Hadir</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="alpha">Alpha</option>
                    </select>
                </td>
                <td><input type="time" class="form-control form-control-sm" name="ci_${e.id}"></td>
                <td><input type="time" class="form-control form-control-sm" name="co_${e.id}"></td>
            </tr>
        `).join('');
    } catch(e) {}
}

async function loadData(page = 1) {
    halaman = page;
    const bulan  = document.getElementById('fBulan').value;
    const tahun  = document.getElementById('fTahun').value;
    const status = document.getElementById('fStatus').value;
    const tbody  = document.getElementById('tabelBody');
    tbody.innerHTML = '<tr><td colspan="8" class="text-center py-3">Memuat data...</td></tr>';
    try {
        const res = await ajax(`/attendances/data?page=${page}&month=${bulan}&year=${tahun}&status=${status}`);
        if (!res.data.length) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center py-3 text-muted">Tidak ada data absensi</td></tr>';
            document.getElementById('paginasi').innerHTML = '';
            return;
        }
        tbody.innerHTML = res.data.map(a => `
            <tr>
                <td>${new Date(a.date).toLocaleDateString('id-ID')}</td>
                <td>${a.employee?.name || '-'}</td>
                <td><span class="badge ${warnaBadge[a.status] || 'bg-secondary'}">${a.status.toUpperCase()}</span></td>
                <td>${a.check_in || '-'}</td>
                <td>${a.check_out || '-'}</td>
                <td class="text-danger">${Number(a.deduction) > 0 ? rp(a.deduction) : '-'}</td>
                <td>${a.notes || '-'}</td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick="editAbsensi(${a.id})"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-danger btn-sm" onclick="hapusAbsensi(${a.id})"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `).join('');
        renderPagination(res.meta, 'paginasi', 'loadData');
    } catch(e) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger py-3">Gagal memuat data</td></tr>';
    }
}

async function lihatRekap() {
    const bulan = document.getElementById('fBulan').value;
    const tahun = document.getElementById('fTahun').value;
    const el = document.getElementById('isiRekap');
    el.innerHTML = '<p class="text-center">Memuat...</p>';
    new bootstrap.Modal(document.getElementById('modalRekap')).show();
    try {
        const data = await ajax(`/attendances/summary?month=${bulan}&year=${tahun}`);
        if (!data.length) { el.innerHTML = '<p class="text-center text-muted">Tidak ada data</p>'; return; }
        el.innerHTML = `<div class="table-responsive"><table class="table table-bordered table-sm">
            <thead><tr><th>Karyawan</th><th>Hadir</th><th>Izin</th><th>Sakit</th><th>Alpha</th><th>Total Potongan</th></tr></thead>
            <tbody>${data.map(d => `<tr>
                <td>${d.employee.name}</td>
                <td class="text-center"><span class="badge bg-success">${d.hadir}</span></td>
                <td class="text-center"><span class="badge bg-warning text-dark">${d.izin}</span></td>
                <td class="text-center"><span class="badge bg-info">${d.sakit}</span></td>
                <td class="text-center"><span class="badge bg-danger">${d.alpha}</span></td>
                <td class="text-danger">${rp(d.total_deduction)}</td>
            </tr>`).join('')}</tbody>
        </table></div>`;
    } catch(e) { el.innerHTML = '<p class="text-center text-danger">Gagal memuat rekap</p>'; }
}

async function simpanTambah() {
    const form = document.getElementById('formTambah');
    clearErrors(form);
    const data = {
        employee_id: form.querySelector('[name=employee_id]').value,
        date:        form.querySelector('[name=date]').value,
        status:      form.querySelector('[name=status]').value,
        check_in:    form.querySelector('[name=check_in]').value || null,
        check_out:   form.querySelector('[name=check_out]').value || null,
        notes:       form.querySelector('[name=notes]').value || null,
    };
    try {
        showLoading();
        await ajax('/attendances', { method: 'POST', body: JSON.stringify(data) });
        bootstrap.Modal.getInstance(document.getElementById('modalTambah')).hide();
        showToast('Absensi berhasil disimpan', 'success');
        loadData(halaman);
    } catch(e) {
        if (e.errors) showErrors(form, e.errors);
        else showToast(e.message || 'Gagal', 'error');
    } finally { hideLoading(); }
}

async function editAbsensi(id) {
    try {
        showLoading();
        const a = await ajax(`/attendances/${id}`);
        document.getElementById('editId').value   = id;
        document.getElementById('editNama').value = a.employee?.name || '';
        document.getElementById('editTgl').value  = a.date ? new Date(a.date).toLocaleDateString('id-ID') : '';
        const f = document.getElementById('formEdit');
        f.querySelector('[name=status]').value    = a.status;
        f.querySelector('[name=check_in]').value  = a.check_in || '';
        f.querySelector('[name=check_out]').value = a.check_out || '';
        f.querySelector('[name=notes]').value     = a.notes || '';
        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    } catch(e) { showToast('Gagal memuat data', 'error'); }
    finally { hideLoading(); }
}

async function simpanEdit() {
    const id   = document.getElementById('editId').value;
    const form = document.getElementById('formEdit');
    clearErrors(form);
    const data = {
        status:    form.querySelector('[name=status]').value,
        check_in:  form.querySelector('[name=check_in]').value || null,
        check_out: form.querySelector('[name=check_out]').value || null,
        notes:     form.querySelector('[name=notes]').value || null,
    };
    try {
        showLoading();
        await ajax(`/attendances/${id}`, { method: 'PUT', body: JSON.stringify(data) });
        bootstrap.Modal.getInstance(document.getElementById('modalEdit')).hide();
        showToast('Absensi berhasil diperbarui', 'success');
        loadData(halaman);
    } catch(e) {
        if (e.errors) showErrors(form, e.errors);
        else showToast(e.message || 'Gagal', 'error');
    } finally { hideLoading(); }
}

async function hapusAbsensi(id) {
    if (!confirm('Hapus data absensi ini?')) return;
    try {
        showLoading();
        await ajax(`/attendances/${id}`, { method: 'DELETE' });
        showToast('Absensi berhasil dihapus', 'success');
        loadData(halaman);
    } catch(e) { showToast(e.message || 'Gagal', 'error'); }
    finally { hideLoading(); }
}

async function simpanBulk() {
    const tgl = document.getElementById('bulkTgl').value;
    if (!tgl) { showToast('Pilih tanggal terlebih dahulu', 'warning'); return; }
    const attendances = semuaKaryawan.map(e => ({
        employee_id: e.id,
        status:      document.querySelector(`[name=st_${e.id}]`)?.value || 'hadir',
        check_in:    document.querySelector(`[name=ci_${e.id}]`)?.value || null,
        check_out:   document.querySelector(`[name=co_${e.id}]`)?.value || null,
    }));
    try {
        showLoading();
        await ajax('/attendances/bulk', { method: 'POST', body: JSON.stringify({ date: tgl, attendances }) });
        bootstrap.Modal.getInstance(document.getElementById('modalBulk')).hide();
        showToast('Absensi massal berhasil disimpan', 'success');
        loadData(halaman);
    } catch(e) { showToast(e.message || 'Gagal', 'error'); }
    finally { hideLoading(); }
}

muatKaryawan();
loadData(1);
</script>
@endpush
