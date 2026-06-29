@extends('layouts.mantis')
@section('header-title')
    Pelaporan Dugaan Pelanggaran Etik
@endsection
@section('sidebar')
    @include('layouts.sidebar_etik')
@endsection

@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('etika.main') }}">Etika</a></li>
        <li class="breadcrumb-item" aria-current="page">Dashboard</li>
    </ul>
@endsection
@section('content')
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                Halo {{ Auth::user()->name }}, kamu sedang mengakses modul Etika.
            </div>
        </div>
    </div>
    <div class="col-md-12 mb-4">
        <h5 class="mb-3">
            Statistik KPI Pelaporan</h5>
        @livewire('etika.kpi-laporan')
    </div>
    <div class="col-md-12 col-xl-8">
        <h5 class="mb-3">Pelaporan yang masuk per bulan</h5>
        <div class="card">
            <div class="card-body">
                @livewire('etika.dashboard')
            </div>
        </div>
    </div>
    <div class="col-md-12 col-xl-4">
        <h5 class="mb-3">Statistik Pelaporan</h5>
        <div class="card">
            <div class="card-body">
                @livewire('etika.dash-status-pelapor')
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('mantis/assets/js/plugins/apexcharts.min.js') }}"></script>
@endpush
