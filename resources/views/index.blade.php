@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold mb-4">🏠 Dashboard Utama</h2>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Siswa</h5>
                    <h3 class="fw-bold text-primary">120</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Hadir Hari Ini</h5>
                    <h3 class="fw-bold text-success">112</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Izin / Sakit</h5>
                    <h3 class="fw-bold text-warning">5</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Alfa</h5>
                    <h3 class="fw-bold text-danger">3</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4 shadow-sm">
        <div class="card-header fw-bold">📅 Aktivitas Hari Ini</div>
        <div class="card-body">
            <p>RFID Reader aktif dan siap menerima data absensi siswa.</p>
            <p><strong>Terakhir Update:</strong> 06 Oktober 2025 - 10:45 WIB</p>
        </div>
    </div>
</div>
@endsection
