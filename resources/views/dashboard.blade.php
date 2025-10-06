@extends('layouts.main')

@section('content')
<div class="container">
  <h3 class="mb-4 fw-bold">🏠 Dashboard Absensi</h3>
  <div class="row g-3">
    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h6 class="text-muted">Total Siswa</h6>
          <h2>120</h2>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h6 class="text-muted">Hadir Hari Ini</h6>
          <h2>110</h2>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h6 class="text-muted">Izin/Sakit</h6>
          <h2>10</h2>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h6 class="text-muted">Tanpa Keterangan</h6>
          <h2>5</h2>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
