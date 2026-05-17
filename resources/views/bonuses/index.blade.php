@extends('layouts.app')
@section('title', 'Bonus Karyawan')
@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-gift me-1"></i> Bonus Karyawan</span>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus"></i> Tambah Bonus
        </button>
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
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-secondary btn-sm" onclick="loadData(1)">
                    <i class="fas fa-search"></i> Filter
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Karyawan</th>
                        <th>Jenis Bonus</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelBody">
                    <tr><td colspan="6" class="text-center py-3">Memuat data...</td></tr>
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
                <h5 class="modal-title">Tambah Bonus</h5>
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
                            <label class="form-label">Jenis Bonus <span class="text-danger">*</span></label>
                            <select name="type" id="selJenis" class="form-select form-select-sm">
                                <option value="">-- Pilih Jenis --</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control form-control-sm" value="{{ now()->format('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Jumlah (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="amount" class="form-control form-control-sm" min="1">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan</label>
                        <textarea name="description" class="form-control form-control-sm" rows="2"></textarea>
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
                <h5 class="modal-title">Edit Bonus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formEdit">
                    <input type="hidden" id="editId">
                    <div class="mb-2">
                        <label class="form-label">Karyawan <span class="text-danger">*</span></label>
                        <select name="employee_id" id="eSelKaryawan" class="form-select form-select-sm">
                            <option value="">-- Pilih Karyawan --</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Jenis Bonus <span class="text-danger">*</span></label>
                            <select name="type" id="eSelJenis" class="form-select form-select-sm">
                                <option value="">-- Pilih Jenis --</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Jumlah (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="amount" class="form-control form-control-sm" min="1">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan</label>
                        <textarea name="description" class="form-control form-control-sm" rows="2"></textarea>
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

@endsection
@push('scripts')
<script>
let halaman = 1;

async function muatOpsi() {
    try {
        const [empRes, types] = await Promise.all([
            ajax('/employees/data?status=active&page=1'),
            ajax('/bonuses/types')
        ]);
        ['selKaryawan','eSelKaryawan'].forEach(id => {
            const s = document.getElementById(id);
            empRes.data.forEach(e => s.innerHTML += `<option value="${e.id}">${e.name}</option>`);
        });
        ['selJenis','eSelJenis'].forEach(id => {
            const s = document.getElementById(id);
            types.forEach(t => s.innerHTML += `<option value="${t}">${t}</option>`);
        });
    } catch(e) {}
}

async function loadData(page = 1) {
    halaman = page;
    const bulan = document.getElementById('fBulan').value;
    const tahun = document.getElementById('fTahun').value;
    const tbody = document.getElementById('tabelBody');
    tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3">Memuat data...</td></tr>';
    try {
        const res = await ajax(`/bonuses/data?page=${page}&month=${bulan}&year=${tahun}`);
        if (!res.data.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3 text-muted">Tidak ada data bonus</td></tr>';
            document.getElementById('paginasi').innerHTML = '';
            return;
        }
        tbody.innerHTML = res.data.map(b => `
            <tr>
                <td>${new Date(b.date).toLocaleDateString('id-ID')}</td>
                <td>${b.employee?.name || '-'}</td>
                <td><span class="badge bg-success">${b.type}</span></td>
                <td class="text-success fw-bold">${rp(b.amount)}</td>
                <td>${b.description || '-'}</td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick="editBonus(${b.id})"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-danger btn-sm" onclick="hapusBonus(${b.id})"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `).join('');
        renderPagination(res.meta, 'paginasi', 'loadData');
    } catch(e) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger py-3">Gagal memuat data</td></tr>';
    }
}

async function simpanTambah() {
    const form = document.getElementById('formTambah');
    clearErrors(form);
    const data = {
        employee_id: document.getElementById('selKaryawan').value,
        type:        document.getElementById('selJenis').value,
        date:        form.querySelector('[name=date]').value,
        amount:      form.querySelector('[name=amount]').value,
        description: form.querySelector('[name=description]').value || null,
    };
    try {
        showLoading();
        await ajax('/bonuses', { method: 'POST', body: JSON.stringify(data) });
        bootstrap.Modal.getInstance(document.getElementById('modalTambah')).hide();
        form.reset();
        showToast('Bonus berhasil ditambahkan', 'success');
        loadData(1);
    } catch(e) {
        if (e.errors) showErrors(form, e.errors);
        else showToast(e.message || 'Gagal', 'error');
    } finally { hideLoading(); }
}

async function editBonus(id) {
    try {
        showLoading();
        const b = await ajax(`/bonuses/${id}`);
        document.getElementById('editId').value = id;
        document.getElementById('eSelKaryawan').value = b.employee_id;
        document.getElementById('eSelJenis').value    = b.type;
        const f = document.getElementById('formEdit');
        f.querySelector('[name=date]').value        = b.date ? b.date.substring(0,10) : '';
        f.querySelector('[name=amount]').value      = b.amount;
        f.querySelector('[name=description]').value = b.description || '';
        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    } catch(e) { showToast('Gagal memuat data', 'error'); }
    finally { hideLoading(); }
}

async function simpanEdit() {
    const id   = document.getElementById('editId').value;
    const form = document.getElementById('formEdit');
    clearErrors(form);
    const data = {
        employee_id: document.getElementById('eSelKaryawan').value,
        type:        document.getElementById('eSelJenis').value,
        date:        form.querySelector('[name=date]').value,
        amount:      form.querySelector('[name=amount]').value,
        description: form.querySelector('[name=description]').value || null,
    };
    try {
        showLoading();
        await ajax(`/bonuses/${id}`, { method: 'PUT', body: JSON.stringify(data) });
        bootstrap.Modal.getInstance(document.getElementById('modalEdit')).hide();
        showToast('Bonus berhasil diperbarui', 'success');
        loadData(halaman);
    } catch(e) {
        if (e.errors) showErrors(form, e.errors);
        else showToast(e.message || 'Gagal', 'error');
    } finally { hideLoading(); }
}

async function hapusBonus(id) {
    if (!confirm('Hapus data bonus ini?')) return;
    try {
        showLoading();
        await ajax(`/bonuses/${id}`, { method: 'DELETE' });
        showToast('Bonus berhasil dihapus', 'success');
        loadData(halaman);
    } catch(e) { showToast(e.message || 'Gagal', 'error'); }
    finally { hideLoading(); }
}

muatOpsi();
loadData(1);
</script>
@endpush
