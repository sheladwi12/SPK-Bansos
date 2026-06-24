@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <h3>Dashboard Petugas Desa</h3>
    <p>Selamat datang, {{ auth()->user()->name }}</p>

    <!-- STAT BOX -->
    <div class="row">

        <!-- TOTAL WARGA -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalWarga ?? 0 }}</h3>
                    <p>Total Warga</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <!-- SUDAH DINILAI -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $sudahDinilai ?? 0 }}</h3>
                    <p>Sudah Dinilai</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check"></i>
                </div>
            </div>
        </div>

        <!-- BELUM DINILAI -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $belumDinilai ?? 0 }}</h3>
                    <p>Belum Dinilai</p>
                </div>
                <div class="icon">
                    <i class="fas fa-hourglass-half"></i>
                </div>
            </div>
        </div>

        <!-- HASIL SAW -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $totalHasil ?? 0 }}</h3>
                    <p>Hasil SPK</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection