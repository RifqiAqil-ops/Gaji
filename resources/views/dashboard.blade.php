@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<!-- Stat Cards -->
<div class="row mb-3">
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="text-muted mb-1" style="font-size:12px">Karyawan Aktif</div>
                <h4 class="mb-0 text-primary">{{ $totalEmployees }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="text-muted mb-1" style="font-size:12px">Hadir Hari Ini</div>
                <h4 class="mb-0 text-success">{{ $todayAttendance }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="text-muted mb-1" style="font-size:12px">Alpha Hari Ini</div>
                <h4 class="mb-0 text-danger">{{ $todayAbsent }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="text-muted mb-1" style="font-size:12px">Total Gaji Pokok</div>
                <div class="fw-bold text-dark" style="font-size:13px">Rp {{ number_format($totalSalaryBill,0,',','.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="text-muted mb-1" style="font-size:12px">Bonus Bulan Ini</div>
                <div class="fw-bold text-success" style="font-size:13px">Rp {{ number_format($monthlyBonus,0,',','.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="text-muted mb-1" style="font-size:12px">Potongan Bulan Ini</div>
                <div class="fw-bold text-danger" style="font-size:13px">Rp {{ number_format($monthlyDeduction,0,',','.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Kehadiran 7 Hari Terakhir -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-calendar-check me-1"></i> Kehadiran 7 Hari Terakhir
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th class="text-center text-success">Hadir</th>
                            <th class="text-center text-warning">Izin</th>
                            <th class="text-center text-info">Sakit</th>
                            <th class="text-center text-danger">Alpha</th>
                            <th class="text-center">Total</th>
                            <th>% Hadir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($chartData as $row)
                        @php
                            $pct = $row['pct_hadir'];
                            $barColor = $pct >= 80 ? 'bg-success' : ($pct >= 60 ? 'bg-warning' : 'bg-danger');
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $row['date'] }}</strong>
                                <small class="text-muted d-block">{{ $row['hari'] }}</small>
                            </td>
                            <td class="text-center">
                                @if($row['hadir'] > 0)
                                    <span class="badge bg-success">{{ $row['hadir'] }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($row['izin'] > 0)
                                    <span class="badge bg-warning text-dark">{{ $row['izin'] }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($row['sakit'] > 0)
                                    <span class="badge bg-info">{{ $row['sakit'] }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($row['alpha'] > 0)
                                    <span class="badge bg-danger">{{ $row['alpha'] }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $row['total'] > 0 ? $row['total'] : '-' }}</td>
                            <td style="min-width:120px">
                                @if($row['total'] > 0)
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height:14px">
                                            <div class="progress-bar {{ $barColor }}"
                                                 style="width:{{ $row['pct_hadir'] }}%">
                                            </div>
                                        </div>
                                        <span style="font-size:12px;white-space:nowrap">{{ $row['pct_hadir'] }}%</span>
                                    </div>
                                @else
                                    <span class="text-muted" style="font-size:12px">Tidak ada data</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Rekap Bulan Ini -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-pie me-1"></i> Rekap Kehadiran Bulan Ini
            </div>
            <div class="card-body p-0">
                @php
                    $pctHadir = $monthlyTotal > 0 ? round($monthlyHadir / $monthlyTotal * 100) : 0;
                    $pctIzin  = $monthlyTotal > 0 ? round($monthlyIzin  / $monthlyTotal * 100) : 0;
                    $pctSakit = $monthlyTotal > 0 ? round($monthlySakit / $monthlyTotal * 100) : 0;
                    $pctAlpha = $monthlyTotal > 0 ? round($monthlyAlpha / $monthlyTotal * 100) : 0;
                @endphp
                <table class="table table-bordered table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th class="text-center">Jumlah</th>
                            <th>Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge bg-success me-1">Hadir</span></td>
                            <td class="text-center">{{ $monthlyHadir }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:14px">
                                        <div class="progress-bar bg-success" style="width:{{ $pctHadir }}%"></div>
                                    </div>
                                    <span style="font-size:12px;white-space:nowrap">{{ $pctHadir }}%</span>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-warning text-dark me-1">Izin</span></td>
                            <td class="text-center">{{ $monthlyIzin }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:14px">
                                        <div class="progress-bar bg-warning" style="width:{{ $pctIzin }}%"></div>
                                    </div>
                                    <span style="font-size:12px;white-space:nowrap">{{ $pctIzin }}%</span>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-info me-1">Sakit</span></td>
                            <td class="text-center">{{ $monthlySakit }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:14px">
                                        <div class="progress-bar bg-info" style="width:{{ $pctSakit }}%"></div>
                                    </div>
                                    <span style="font-size:12px;white-space:nowrap">{{ $pctSakit }}%</span>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-danger me-1">Alpha</span></td>
                            <td class="text-center">{{ $monthlyAlpha }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:14px">
                                        <div class="progress-bar bg-danger" style="width:{{ $pctAlpha }}%"></div>
                                    </div>
                                    <span style="font-size:12px;white-space:nowrap">{{ $pctAlpha }}%</span>
                                </div>
                            </td>
                        </tr>
                        <tr class="table-secondary">
                            <td><strong>Total</strong></td>
                            <td class="text-center"><strong>{{ $monthlyTotal }}</strong></td>
                            <td><strong>100%</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Departemen -->
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-building me-1"></i> Per Departemen
            </div>
            <div class="card-body p-0">
                @if($departments->isEmpty())
                    <p class="text-center text-muted py-4">Belum ada data</p>
                @else
                <table class="table table-sm table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Departemen</th>
                            <th class="text-center">Karyawan</th>
                            <th class="text-center">% dari Total</th>
                            <th>Total Gaji Pokok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($departments as $d)
                        @php
                            $pctDept = $totalEmployees > 0 ? round($d->total / $totalEmployees * 100) : 0;
                        @endphp
                        <tr>
                            <td>{{ $d->department }}</td>
                            <td class="text-center">{{ $d->total }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:12px">
                                        <div class="progress-bar bg-primary" style="width:{{ $pctDept }}%"></div>
                                    </div>
                                    <span style="font-size:11px;white-space:nowrap">{{ $pctDept }}%</span>
                                </div>
                            </td>
                            <td>Rp {{ number_format($d->total_salary,0,',','.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
