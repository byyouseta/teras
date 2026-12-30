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
    <style>
        .research-step {
            position: relative;
        }

        .research-step-item {
            position: relative;
            display: flex;
            gap: 20px;
            padding-bottom: 35px;
        }

        .research-step-item:last-child {
            padding-bottom: 0;
        }

        .research-step-item:not(:last-child)::before {
            content: "";
            position: absolute;
            left: 20px;
            top: 42px;
            bottom: 0;
            width: 2px;
            background: var(--bs-border-color);
        }

        .research-step-number {
            position: relative;
            z-index: 1;

            width: 42px;
            height: 42px;
            min-width: 42px;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #fff;
            font-size: 12px;
            font-weight: 600;
        }

        .research-step-content {
            padding-top: 2px;
        }

        .research-step-content h5 {
            margin-bottom: 8px;
            font-weight: 600;
        }

        .research-step-content p {
            margin-bottom: 10px;
            line-height: 1.7;
        }

        .requirement-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 15px 0;
            border-bottom: 1px solid var(--bs-border-color);
        }

        .requirement-item:last-child {
            border-bottom: 0;
        }

        .requirement-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 8px;

            background: rgba(13, 110, 253, 0.08);
            color: var(--bs-primary);
        }

        @media (max-width: 576px) {

            .research-step-item {
                gap: 14px;
            }

            .research-step-item:not(:last-child)::before {
                left: 18px;
            }

            .research-step-number {
                width: 36px;
                height: 36px;
                min-width: 36px;
            }
        }
    </style>
    <div class="col-sm-12">
        <div class="col-sm-8 offset-sm-2">
            <div>

                {{-- =========================================================
        HEADER
    ========================================================== --}}

                <div class="text-center mb-5">

                    <h3 class="fw-bold mb-2">
                        Alur dan Persyaratan Penelitian
                    </h3>

                    <p class="text-muted mb-0">
                        Panduan pengajuan dan pelaksanaan penelitian
                        melalui Sistem Sipeneliti RSUP Surakarta
                    </p>

                </div>


                {{-- =========================================================
        ALUR PENELITIAN
    ========================================================== --}}

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="ti ti-route me-2 text-primary"></i>
                            Alur Pengajuan Penelitian
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="research-step">

                            {{-- 01 --}}
                            <div class="research-step-item">

                                <div class="research-step-number bg-primary">
                                    01
                                </div>

                                <div class="research-step-content">

                                    <h5>
                                        Pendaftaran Online
                                    </h5>

                                    <p class="text-muted">
                                        Peneliti melakukan pengajuan penelitian melalui
                                        <a href="{{ route('peneliti.register') }}" target="_blank">SIPINTER</a> dengan
                                        mengisi data
                                        penelitian
                                        dan mengunggah dokumen persyaratan.
                                    </p>

                                    <div class="alert alert-light-primary mb-0">
                                        <i class="ti ti-info-circle me-1"></i>

                                        Setelah pengajuan berhasil, peneliti akan
                                        memperoleh nomor pengajuan untuk digunakan
                                        dalam memantau proses penelitian.
                                    </div>

                                </div>

                            </div>


                            {{-- 02 --}}
                            <div class="research-step-item">

                                <div class="research-step-number bg-info">
                                    02
                                </div>

                                <div class="research-step-content">

                                    <h5>
                                        Verifikasi Administrasi
                                    </h5>

                                    <p class="text-muted">
                                        Petugas melakukan pemeriksaan terhadap data
                                        dan kelengkapan dokumen yang telah disampaikan
                                        oleh peneliti.
                                    </p>

                                    <ul class="text-muted">
                                        <li>
                                            Dokumen lengkap → proses dilanjutkan.
                                        </li>

                                        <li>
                                            Dokumen belum lengkap → peneliti diminta
                                            melakukan perbaikan atau melengkapi dokumen.
                                        </li>
                                    </ul>

                                </div>

                            </div>


                            {{-- 03 --}}
                            <div class="research-step-item">

                                <div class="research-step-number bg-warning">
                                    03
                                </div>

                                <div class="research-step-content">

                                    <h5>
                                        Telaah dan Persetujuan Penelitian
                                    </h5>

                                    <p class="text-muted">
                                        Pengajuan yang telah memenuhi persyaratan
                                        selanjutnya diproses sesuai ketentuan dan
                                        kebutuhan penelitian.
                                    </p>

                                    <p class="text-muted mb-0">
                                        Untuk penelitian yang memerlukan telaah etik,
                                        proses telaah dilakukan sesuai ketentuan yang
                                        berlaku.
                                    </p>

                                </div>

                            </div>


                            {{-- 04 --}}
                            <div class="research-step-item">

                                <div class="research-step-number bg-success">
                                    04
                                </div>

                                <div class="research-step-content">

                                    <h5>
                                        Pembayaran Administrasi
                                    </h5>

                                    <p class="text-muted">
                                        Setelah penelitian mendapatkan persetujuan,
                                        peneliti melakukan pembayaran sesuai tarif
                                        layanan penelitian yang berlaku.
                                    </p>

                                    <div class="alert alert-light-success mb-0">
                                        <i class="ti ti-info-circle me-1"></i>

                                        Besaran biaya penelitian mengikuti tarif
                                        layanan penelitian RSUP Surakarta.
                                    </div>

                                </div>

                            </div>


                            {{-- 05 --}}
                            <div class="research-step-item">

                                <div class="research-step-number bg-primary">
                                    05
                                </div>

                                <div class="research-step-content">

                                    <h5>
                                        Penelitian Berlangsung
                                    </h5>

                                    <p class="text-muted">
                                        Setelah seluruh persyaratan administrasi
                                        terpenuhi, peneliti dapat melaksanakan
                                        kegiatan penelitian sesuai dengan
                                        proposal dan persetujuan yang diberikan.
                                    </p>

                                </div>

                            </div>


                            {{-- 06 --}}
                            <div class="research-step-item">

                                <div class="research-step-number bg-info">
                                    06
                                </div>

                                <div class="research-step-content">

                                    <h5>
                                        Monitoring Penelitian
                                    </h5>

                                    <p class="text-muted">
                                        Selama penelitian berlangsung, peneliti
                                        melakukan pencatatan kegiatan pengambilan
                                        data melalui logbook atau monitoring penelitian.
                                    </p>

                                    <div class="alert alert-light-info mb-0">
                                        <i class="ti ti-clipboard-check me-1"></i>

                                        Monitoring digunakan untuk mencatat perkembangan
                                        kegiatan penelitian sampai seluruh proses
                                        pengambilan data selesai.
                                    </div>

                                </div>

                            </div>


                            {{-- 07 --}}
                            <div class="research-step-item">

                                <div class="research-step-number bg-success">
                                    <i class="ti ti-check"></i>
                                </div>

                                <div class="research-step-content">

                                    <h5>
                                        Penyelesaian Penelitian
                                    </h5>

                                    <p class="text-muted">
                                        Setelah kegiatan penelitian selesai, peneliti
                                        mengajukan penyelesaian penelitian melalui
                                        Sistem Sipeneliti.
                                    </p>

                                    <p class="text-muted mb-0">
                                        Petugas melakukan pemeriksaan akhir dan
                                        proses penelitian dinyatakan selesai setelah
                                        seluruh ketentuan terpenuhi.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =========================================================
        PERSYARATAN DOKUMEN
    ========================================================== --}}

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-header">

                        <h5 class="mb-0">
                            <i class="ti ti-file-description me-2 text-primary"></i>
                            Persyaratan Dokumen
                        </h5>

                    </div>

                    <div class="card-body">

                        <p class="text-muted">
                            Dokumen berikut perlu dipersiapkan sebelum melakukan
                            pengajuan penelitian:
                        </p>

                        <div class="row">

                            <div class="col-md-6">

                                <div class="requirement-item">

                                    <div class="requirement-icon">
                                        <i class="ti ti-file-text"></i>
                                    </div>

                                    <div>
                                        <h6 class="mb-1">
                                            Proposal Penelitian
                                        </h6>

                                        <small class="text-muted">
                                            Proposal penelitian yang akan dilaksanakan.
                                        </small>
                                    </div>

                                </div>


                                <div class="requirement-item">

                                    <div class="requirement-icon">
                                        <i class="ti ti-mail"></i>
                                    </div>

                                    <div>
                                        <h6 class="mb-1">
                                            Surat Pengantar
                                        </h6>

                                        <small class="text-muted">
                                            Surat pengantar dari institusi atau
                                            instansi asal peneliti.
                                        </small>
                                    </div>

                                </div>


                                <div class="requirement-item">

                                    <div class="requirement-icon">
                                        <i class="ti ti-user"></i>
                                    </div>

                                    <div>
                                        <h6 class="mb-1">
                                            Curriculum Vitae
                                        </h6>

                                        <small class="text-muted">
                                            CV peneliti dan anggota tim apabila
                                            penelitian dilakukan secara berkelompok.
                                        </small>
                                    </div>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="requirement-item">

                                    <div class="requirement-icon">
                                        <i class="ti ti-certificate"></i>
                                    </div>

                                    <div>
                                        <h6 class="mb-1">
                                            Ethical Clearance
                                        </h6>

                                        <small class="text-muted">
                                            Dokumen persetujuan etik apabila
                                            dipersyaratkan untuk penelitian.
                                        </small>
                                    </div>

                                </div>


                                <div class="requirement-item">

                                    <div class="requirement-icon">
                                        <i class="ti ti-clipboard-list"></i>
                                    </div>

                                    <div>
                                        <h6 class="mb-1">
                                            Instrumen Penelitian
                                        </h6>

                                        <small class="text-muted">
                                            Kuesioner, formulir observasi, atau
                                            instrumen penelitian lainnya apabila ada.
                                        </small>
                                    </div>

                                </div>


                                <div class="requirement-item">

                                    <div class="requirement-icon">
                                        <i class="ti ti-file-check"></i>
                                    </div>

                                    <div>
                                        <h6 class="mb-1">
                                            Dokumen Pendukung Lainnya
                                        </h6>

                                        <small class="text-muted">
                                            Dokumen lain sesuai dengan jenis dan
                                            kebutuhan penelitian.
                                        </small>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =========================================================
        KETENTUAN PENELITIAN
    ========================================================== --}}

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-header">

                        <h5 class="mb-0">
                            <i class="ti ti-notes me-2 text-primary"></i>
                            Ketentuan Pelaksanaan Penelitian
                        </h5>

                    </div>

                    <div class="card-body">

                        <div class="alert alert-warning">



                            <strong class="text-primary"><i class="ti ti-alert-circle me-2"></i> Perhatian</strong>

                            <p class="mb-0 mt-1">
                                Peneliti wajib melaksanakan penelitian sesuai
                                dengan proposal dan persetujuan yang telah diberikan
                                serta mengikuti ketentuan yang berlaku di RSUP Surakarta.
                            </p>

                        </div>

                        <ol class="text-muted mb-0">

                            <li class="mb-2">
                                Penelitian hanya dapat dilaksanakan setelah seluruh
                                proses perizinan dan administrasi terpenuhi.
                            </li>

                            <li class="mb-2">
                                Peneliti wajib menjaga kerahasiaan data dan informasi
                                yang diperoleh selama kegiatan penelitian.
                            </li>

                            <li class="mb-2">
                                Pengambilan data dilakukan pada unit atau lokasi
                                penelitian yang telah mendapatkan persetujuan.
                            </li>

                            <li class="mb-2">
                                Setiap perubahan terhadap metode, lokasi, atau
                                pelaksanaan penelitian harus mengikuti ketentuan
                                yang berlaku.
                            </li>

                            <li class="mb-2">
                                Peneliti wajib melakukan monitoring atau pencatatan
                                kegiatan penelitian selama proses pengambilan data.
                            </li>

                            <li>
                                Setelah penelitian selesai, peneliti wajib melakukan
                                proses penyelesaian penelitian melalui Sistem Sipeneliti.
                            </li>

                        </ol>

                    </div>

                </div>


                {{-- =========================================================
        CATATAN
    ========================================================== --}}

                <div class="alert alert-light-primary border-0">

                    <div class="d-flex">

                        <div class="me-3">
                            <i class="ti ti-info-circle fs-4 text-primary"></i>
                        </div>

                        <div>

                            <h6 class="mb-1">
                                Perlu Bantuan?
                            </h6>

                            <p class="mb-0 text-muted">
                                Apabila terdapat kendala dalam proses pengajuan
                                penelitian, silakan menghubungi petugas layanan
                                penelitian RSUP Surakarta.
                            </p>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
@endsection
