@extends('layouts.mantis_front')
@section('header-title')
    Pendaftaran Penelitian
@endsection
@section('header-menus')
    @include('peneliti.headermenu')
@endsection
@section('header')
@endsection
@section('content')
    <div class="col-sm-10">
        {{-- Hero --}}
        <section class="py-5 bg-light">
            <div class="container py-lg-5">
                <div class="row align-items-center">
                    <div class="col-lg-7 mb-4 mb-lg-0">
                        <div class="mb-3"> <span class="badge bg-success-subtle text-success px-3 py-2"> <i
                                    class="ti ti-building-hospital me-1"></i> Sistem Informasi Penelitian </span> </div>
                        <h1 class="display-5 fw-bold mb-3"> Pengajuan Penelitian <span class="text-primary">Lebih Mudah
                                dan
                                Terarah</span> </h1>
                        <p class="fs-5 text-muted mb-4"> Kelola proses pengajuan penelitian di rumah sakit mulai dari
                            pendaftaran, verifikasi, pelaksanaan penelitian, hingga penyelesaian penelitian secara
                            terpadu. </p>
                        <div class="d-flex flex-wrap gap-2"> <a href="{{ route('peneliti.register') }}"
                                class="btn btn-primary btn-lg px-4"> <i class="ti ti-file-plus me-1"></i> Daftar
                                Penelitian </a>
                            <a href="{{ route('peneliti.tracking') }}" class="btn btn-outline-primary btn-lg px-4"> <i
                                    class="ti ti-search me-1"></i> Lacak Penelitian </a>
                        </div>
                    </div>
                    <div class="col-lg-5 text-center">
                        <div class="p-4"> <i class="ti ti-microscope" style="font-size: 180px; opacity: .12;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        {{-- Menu Utama --}}
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h3 class="fw-bold mb-2"> Layanan Penelitian </h3>
                    <p class="text-muted mb-0"> Pilih layanan yang Anda perlukan </p>
                </div>
                <div class="row g-4 justify-content-center">
                    {{-- Pendaftaran --}}
                    <div class="col-md-4">
                        <div class="card h-100 border shadow-sm">
                            <div class="card-body text-center p-4">
                                <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-4"
                                    style="width:70px;height:70px;"> <i class="ti ti-file-plus fs-2"></i> </div>
                                <h5 class="fw-bold"> Pendaftaran Penelitian </h5>
                                <p class="text-muted"> Ajukan penelitian Anda secara online tanpa perlu membuat akun
                                    terlebih
                                    dahulu. </p> <a href="{{ route('peneliti.register') }}" class="btn btn-primary">
                                    Mulai
                                    Pendaftaran <i class="ti ti-arrow-right ms-1"></i> </a>
                            </div>
                        </div>
                    </div>
                    {{-- Syarat --}}
                    <div class="col-md-4">
                        <div class="card h-100 border shadow-sm">
                            <div class="card-body text-center p-4">
                                <div class="rounded-circle bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center mb-4"
                                    style="width:70px;height:70px;"> <i class="ti ti-clipboard-list fs-2"></i> </div>
                                <h5 class="fw-bold"> Syarat & Alur Penelitian </h5>
                                <p class="text-muted"> Ketahui persyaratan dokumen dan tahapan proses penelitian sebelum
                                    melakukan pendaftaran. </p> <a href="{{ route('peneliti.syarat') }}"
                                    class="btn btn-outline-primary"> Lihat Syarat & Alur <i
                                        class="ti ti-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    {{-- Tracking --}}
                    <div class="col-md-4">
                        <div class="card h-100 border shadow-sm">
                            <div class="card-body text-center p-4">
                                <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mb-4"
                                    style="width:70px;height:70px;"> <i class="ti ti-search fs-2"></i> </div>
                                <h5 class="fw-bold"> Tracking Penelitian </h5>
                                <p class="text-muted"> Periksa status dan riwayat proses penelitian Anda menggunakan
                                    nomor
                                    pendaftaran. </p> <a href="{{ route('peneliti.tracking') }}"
                                    class="btn btn-outline-success"> Lacak Penelitian <i class="ti ti-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> {{-- Alur Singkat --}}
        <section class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-5">
                    <h3 class="fw-bold"> Alur Penelitian </h3>
                    <p class="text-muted"> Proses penelitian dilakukan secara bertahap dan transparan. </p>
                </div>
                <div class="row g-4 text-center">
                    @php
                        $steps = [
                            [
                                'icon' => 'ti-file-plus',
                                'title' => 'Pendaftaran',
                                'desc' => 'Peneliti mengajukan penelitian dan mengunggah dokumen persyaratan.',
                            ],
                            [
                                'icon' => 'ti-file-search',
                                'title' => 'Verifikasi',
                                'desc' => 'Dokumen penelitian diperiksa oleh petugas.',
                            ],
                            [
                                'icon' => 'ti-shield-check',
                                'title' => 'Review Etik',
                                'desc' => 'Penelitian yang membutuhkan telaah etik diproses sesuai ketentuan.',
                            ],
                            [
                                'icon' => 'ti-run',
                                'title' => 'Pelaksanaan',
                                'desc' => 'Peneliti melaksanakan kegiatan penelitian di rumah sakit.',
                            ],
                            [
                                'icon' => 'ti-file-check',
                                'title' => 'Penyelesaian',
                                'desc' => 'Laporan sementara diverifikasi dan penelitian dinyatakan selesai.',
                            ],
                        ];
                    @endphp
                    @foreach ($steps as $index => $step)
                        <div class="col">
                            <div class="position-relative">
                                <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3"
                                    style="width:55px;height:55px;"> <i class="ti {{ $step['icon'] }} fs-4"></i> </div>
                                <div class="small text-primary fw-semibold mb-1"> Tahap {{ $index + 1 }} </div>
                                <h6 class="fw-bold"> {{ $step['title'] }} </h6>
                                <p class="text-muted small mb-0"> {{ $step['desc'] }} </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section> {{-- Tracking CTA --}}
        <section class="py-5">
            <div class="container">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-lg-5">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <h4 class="fw-bold mb-2"> Sudah mengajukan penelitian? </h4>
                                <p class="text-muted mb-lg-0"> Pantau perkembangan penelitian Anda secara berkala
                                    menggunakan
                                    nomor pendaftaran dan token tracking. </p>
                            </div>
                            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0"> <a href="{{ route('peneliti.tracking') }}"
                                    class="btn btn-success px-4"> <i class="ti ti-search me-1"></i> Tracking Penelitian
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
