@extends('layouts.app')

@section('title', 'Data Absensi')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold mb-4">📝 Log Kehadiran Siswa</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Waktu Tap</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Andi Setiawan</td>
                        <td>220101</td>
                        <td>XI RPL 1</td>
                        <td>07:01 WIB</td>
                        <td><span class="badge bg-success">Hadir</span></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Budi Hartono</td>
                        <td>220102</td>
                        <td>XI RPL 1</td>
                        <td>07:05 WIB</td>
                        <td><span class="badge bg-warning">Izin</span></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Citra Anggraini</td>
                        <td>220103</td>
                        <td>XI RPL 2</td>
                        <td>-</td>
                        <td><span class="badge bg-danger">Alfa</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
