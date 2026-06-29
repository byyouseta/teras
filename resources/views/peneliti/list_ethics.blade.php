@extends('layouts.mantis')
@section('header-title')
    SIPENELITI
@endsection
@section('sidebar')
    @include('layouts.sidebar_peneliti')
@endsection

@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('peneliti.list.ethics') }}">Daftar Review Etik</a></li>
        {{-- <li class="breadcrumb-item" aria-current="page">List</li> --}}
    </ul>
@endsection
@section('content')
    <div class="col-sm-12">
        @livewire('sipeneliti.ethic-review-list')
    </div>
@endsection
