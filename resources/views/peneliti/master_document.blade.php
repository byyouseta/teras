@extends('layouts.mantis')
@section('header-title')
    SIPINTER
@endsection
@section('sidebar')
    @include('layouts.sidebar_peneliti')
@endsection

@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('peneliti.master.document') }}">Master Document</a></li>
        {{-- <li class="breadcrumb-item" aria-current="page">List</li> --}}
    </ul>
@endsection

@section('content')
    <div class="col-sm-12">
        @livewire('sipeneliti.master-research-document')
    </div>
@endsection
