@extends('layouts.mantis_front')
@section('header-title')
    Pendaftaran Penelitian
@endsection
@section('header-menus')
    @include('peneliti.headermenu')
@endsection
@section('content')
    <div class="col-sm-12">
        @livewire('sipeneliti.submit-research')
    </div>
@endsection
