@extends('layouts.app')
@section('title', 'Data Karyawan')
@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-users me-1"></i> Data Karyawan</span>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus"></i> Tambah Karyawan
        </button>
    </div>
    <div class="card-body">
        <!-- Filter -->
        <div class="row mb-3">
            <div class="col-md-3">
                <input type="text" id="cari" class="form-control form-control-sm" placeholder="Cari nama / NIK...">
            </div>
            <div class="col-md-2">
                <select id="filterDept" class="form-select form-select-sm">
                    <option value="">-- Semua Dept --</option>
                </select>
            </div>
            <div class="col-md-2">
                <select id="filterStatus" class="form-select form-select-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Nonaktif</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-secondary btn-sm" onclick="loadData(1)">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </div>

        <!-- Tabel -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm">
                <thead>
                    <tr>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Departemen</th>
                        <th>Gaji Pokok</th>
                        <th>Tgl Masuk</th>
                        <th>Status</th>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user-plus me-1"></i> Tambah Karyawan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formTambah">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label">NIK <span class="text-danger">*</span></label>
                            <input type="text" name="employee_id" class="form-control form-control-sm" placeholder="EMP001">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="phone" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                            <input type="text" name="position" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Departemen <span class="text-danger">*</span></label>
                            <input type="text" name="department" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Gaji Pokok <span class="text-danger">*</span></label>
                            <input type="number" name="base_salary" class="form-control form-control-sm" min="0">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" name="join_date" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Foto</label>
                            <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary btn-sm" onclick="simpanTambah()">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-1"></i> Edit Karyawan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formEdit">
                    <input type="hidden" id="editId">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label">NIK <span class="text-danger">*</span></label>
                            <input type="text" name="employee_id" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="phone" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                            <input type="text" name="position" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Departemen <span class="text-danger">*</span></label>
                            <input type="text" name="department" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Gaji Pokok <span class="text-danger">*</span></label>
                            <input type="number" name="base_salary" class="form-control form-control-sm" min="0">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" name="join_date" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Foto Baru</label>
                            <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary btn-sm" onclick="simpanEdit()">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
let halaman = 1;

async function loadDept() {
    try {
        const data = await ajax('/employees/meta/departments');
        const sel = document.getElementById('filterDept');
        data.forEach(d => { if (d) sel.innerHTML += `<option value="${d}">${d}</option>`; });
    } catch(e) {}
}

async function loadData(page = 1) {
    halaman = page;
    const cari   = document.getElementById('cari').value;
    const dept   = document.getElementById('filterDept').value;
    const status = document.getElementById('filterStatus').value;
    const tbody  = document.getElementById('tabelBody');
    tbody.innerHTML = '<tr><td colspan="8" class="text-center py-3">Memuat data...</td></tr>';
    try {
        const res = await ajax(`/employees/data?page=${page}&search=${cari}&department=${dept}&status=${status}`);
        if (!res.data.length) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center py-3 text-muted">Tidak ada data</td></tr>';
            document.getElementById('paginasi').innerHTML = '';
            return;
        }
        tbody.innerHTML = res.data.map(e => `
            <tr>
                <td>${e.employee_id}</td>
                <td>${e.name}<br><small class="text-muted">${e.email}</small></td>
                <td>${e.position}</td>
                <td>${e.department}</td>
                <td>${rp(e.base_salary)}</td>
                <td>${e.join_date ? new Date(e.join_date).toLocaleDateString('id-ID') : '-'}</td>
                <td>
                    <span class="badge ${e.status === 'active' ? 'bg-success' : 'bg-secondary'}">
                        ${e.status === 'active' ? 'Aktif' : 'Nonaktif'}
                    </span>
                </td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick="editKaryawan(${e.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="hapusKaryawan(${e.id}, '${e.name}')">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `).join('');
        renderPagination(res.meta, 'paginasi', 'loadData');
    } catch(e) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger py-3">Gagal memuat data</td></tr>';
    }
}

async function simpanTambah() {
    const form = document.getElementById('formTambah');
    clearErrors(form);
    const fd = new FormData(form);
    try {
        showLoading();
        await ajax('/employees', { method: 'POST', body: fd });
        bootstrap.Modal.getInstance(document.getElementById('modalTambah')).hide();
        form.reset();
        showToast('Karyawan berhasil ditambahkan', 'success');
        loadData(1);
        loadDept();
    } catch(e) {
        if (e.errors) showErrors(form, e.errors);
        else showToast(e.message || 'Terjadi kesalahan', 'error');
    } finally { hideLoading(); }
}

async function editKaryawan(id) {
    try {
        showLoading();
        const e = await ajax(`/employees/${id}`);
        const form = document.getElementById('formEdit');
        document.getElementById('editId').value = id;
        form.querySelector('[name=employee_id]').value = e.employee_id;
        form.querySelector('[name=name]').value        = e.name;
        form.querySelector('[name=email]').value       = e.email;
        form.querySelector('[name=phone]').value       = e.phone || '';
        form.querySelector('[name=position]').value   = e.position;
        form.querySelector('[name=department]').value = e.department;
        form.querySelector('[name=base_salary]').value = e.base_salary;
        form.querySelector('[name=join_date]').value  = e.join_date ? e.join_date.substring(0,10) : '';
        form.querySelector('[name=status]').value     = e.status;
        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    } catch(e) {
        showToast('Gagal memuat data', 'error');
    } finally { hideLoading(); }
}

async function simpanEdit() {
    const id   = document.getElementById('editId').value;
    const form = document.getElementById('formEdit');
    clearErrors(form);
    const fd = new FormData(form);
    // Laravel method spoofing untuk PUT via FormData
    fd.append('_method', 'PUT');
    try {
        showLoading();
        await ajax(`/employees/${id}`, { method: 'POST', body: fd });
        bootstrap.Modal.getInstance(document.getElementById('modalEdit')).hide();
        showToast('Data berhasil diperbarui', 'success');
        loadData(halaman);
    } catch(e) {
        if (e.errors) showErrors(form, e.errors);
        else showToast(e.message || 'Terjadi kesalahan', 'error');
    } finally { hideLoading(); }
}

async function hapusKaryawan(id, nama) {
    if (!confirm(`Hapus karyawan "${nama}"?`)) return;
    try {
        showLoading();
        await ajax(`/employees/${id}`, { method: 'DELETE' });
        showToast('Karyawan berhasil dihapus', 'success');
        loadData(halaman);
    } catch(e) {
        showToast(e.message || 'Gagal menghapus', 'error');
    } finally { hideLoading(); }
}

document.getElementById('cari').addEventListener('keydown', e => { if (e.key === 'Enter') loadData(1); });
loadDept();
loadData(1);
</script>
@endpush
