@extends('layouts.app')

@section('title', 'Laporan Absensi')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold mb-4">📊 Laporan Absensi Siswa</h2>

    <!-- Filter Laporan -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form class="row g-3">
                <div class="col-md-3">
                    <label for="filterKelas" class="form-label">Kelas</label>
                    <select class="form-select" id="filterKelas">
                        <option selected>Semua Kelas</option>
                        <option value="XI RPL 1">XI RPL 1</option>
                        <option value="XI RPL 2">XI RPL 2</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="filterTanggal" class="form-label">Tanggal</label>
                    <input type="date" class="form-control" id="filterTanggal">
                </div>
                <div class="col-md-3">
                    <label for="filterPeriode" class="form-label">Periode</label>
                    <select class="form-select" id="filterPeriode">
                        <option selected>Harian</option>
                        <option value="mingguan">Mingguan</option>
                        <option value="bulanan">Bulanan</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="button" class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Laporan -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Andi Setiawan</td>
                        <td>220101</td>
                        <td>XI RPL 1</td>
                        <td>06-10-2025</td>
                        <td><span class="badge bg-success">Hadir</span></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Budi Hartono</td>
                        <td>220102</td>
                        <td>XI RPL 1</td>
                        <td>06-10-2025</td>
                        <td><span class="badge bg-warning">Izin</span></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Citra Anggraini</td>
                        <td>220103</td>
                        <td>XI RPL 2</td>
                        <td>06-10-2025</td>
                        <td><span class="badge bg-danger">Alfa</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tombol Ekspor -->
    <div class="d-flex justify-content-end mt-3">
        <button class="btn btn-outline-success me-2">⬇ Ekspor ke Excel</button>
        <button class="btn btn-outline-danger">⬇ Ekspor ke PDF</button>
    </div>
</div>
@endsection
