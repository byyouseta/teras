@extends('layouts.mantis')
@section('header-title')
    SIPENELITI
@endsection
@section('sidebar')
    @include('layouts.sidebar_peneliti')
@endsection

@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('peneliti.list') }}">Daftar Penelitian</a></li>
        <li class="breadcrumb-item" aria-current="page">Detail Penelitian</li>
    </ul>
@endsection
@section('content')
    <div class="col-sm-12">
        @livewire('sipeneliti.research-request-show', ['researchRequest' => $researchRequest])
    </div>
@endsection

@push('header')
    <style>
        .timeline {
            position: relative;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 10px;
            bottom: 10px;
            width: 2px;
            background: #dee2e6;
        }

        .timeline-item {
            position: relative;
            padding-left: 40px;
            margin-bottom: 25px;
        }

        .timeline-marker {
            position: absolute;
            left: 2px;
            top: 6px;

            width: 18px;
            height: 18px;

            border-radius: 50%;
            background: #0d6efd;
            border: 3px solid #fff;
            z-index: 2;
        }
    </style>
@endpush
