@extends('layouts.mantis')
@section('header-title')
    SIPINTER
@endsection
@section('sidebar')
    @include('layouts.sidebar_peneliti')
@endsection

@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('peneliti.list') }}">Daftar Penelitian</a></li>
    </ul>
@endsection
@section('content')
    <div class="col-sm-12">
        @livewire('sipeneliti.research-request-index')
    </div>
@endsection
