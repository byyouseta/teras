<div>
    @if ($step == 1 || $step == 2)
        <div class="card">
            <div class="card-header d-flex flex-column flex-md-row gap-2 justify-content-between">
                <div>
                    <h4 class="card-title mb-0">
                        Pelaporan Dugaan Pelanggaran Etik
                    </h4>
                    <h6 class="card-subtitle mt-2 mb-2 text-muted">Jangan ragu melaporkan dugaan pelanggaran etik apabila
                        anda
                        merasa mendapatkan pelanggaran etik (intimidasi, pelecehan, kekerasan, dll)</h6>
                </div>

                <div>

                    <div class="dropdown">
                        <a class="btn btn-danger" href="#" role="button" aria-expanded="false"
                            wire:click="showCekPelaporan">
                            Cek Pelaporan
                        </a>
                        <a class="btn btn-secondary dropdown-toggle" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Dokumen Terkait
                        </a>

                        <ul class="dropdown-menu">
                            <li><a target="_blank" href="{{ route('etika.dokumen.view', 'instruksi_menkes.pdf') }}"
                                    class="dropdown-item">Instruksi Menteri Kesehatan</a></li>
                            <li><a target="_blank" href="{{ route('etika.dokumen.view', 'dokumen_coc.pdf') }}"
                                    class="dropdown-item">Dokumen COC</a></li>
                        </ul>

                    </div>
                </div>
            </div>
            @if ($step == 2)
                <div class="card-body">
                    <div class="text-center py-4">

                        {{-- ICON --}}
                        <div class="mb-3">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 60px;"></i>
                        </div>

                        {{-- TITLE --}}
                        <h4 class="fw-bold text-success">Laporan Berhasil Dikirim</h4>

                        <p class="text-muted">
                            Terima kasih, laporan Anda telah berhasil disimpan.
                        </p>

                        {{-- TIKET --}}
                        <div class="alert alert-success d-inline-block px-4">
                            <div class="fw-semibold">Nomor Tiket</div>
                            <div class="fs-5 fw-bold">
                                {{ $noTicket }}
                            </div>
                        </div>

                        {{-- INFO TAMBAHAN --}}
                        <p class="text-muted small mt-3">
                            Simpan nomor tiket ini untuk memantau status laporan Anda.
                        </p>

                        {{-- ACTION --}}
                        <div class="mt-4">
                            <button class="btn btn-outline-primary me-2" wire:click="resetForm">
                                Buat Laporan Baru
                            </button>

                            <a href="/" class="btn btn-secondary">
                                Kembali ke Beranda
                            </a>
                        </div>

                    </div>
                </div>
            @elseif($step == 1)
                <div class="card-body">
                    <p class="text-muted">KAMI AKAN MENJAMIN KERAHASIAAN DATA ANDA</p>

                    <form wire:submit.prevent="submit">

                        <div class="mb-3">
                            <label class="form-label">Apakah anda ingin merahasiakan identitas diri (anonymous)?</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="anonYes"
                                        wire:model.live.debounce.300="anonymous" value="1">
                                    <label class="form-check-label" for="anonYes">Ya</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="anonNo"
                                        wire:model.live.debounce.300="anonymous" value="0">
                                    <label class="form-check-label" for="anonNo">Tidak</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Status (pelapor)</label>
                                <select class="form-select" wire:model="status">
                                    <option value="">-- Pilih Status --</option>
                                    <option value="Korban">Korban</option>
                                    <option value="Saksi">Saksi</option>
                                </select>
                                @error('status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nama Pelapor<small>* Optional</small></label>
                                <input type="text" class="form-control" wire:model.defer="nama"
                                    {{ $anonymous == true ? 'disabled' : '' }}>
                                @error('nama')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="form-label">No HP / WhatsApp Pelapor<small>* Optional</small></label>
                                <input type="text" class="form-control" wire:model.defer="phone">
                                @error('phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Pelapor<small>* Optional</small></label>
                                <input type="email" class="form-control" wire:model.defer="email">
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <small class="text-muted fst-italic">* Dengan memberikan No HP dan email yang benar,
                                    Anda
                                    dapat
                                    mengetahui
                                    perkembangan status penanganan pengaduan dan membantu proses investigasi menjadi
                                    lebih
                                    cepat.</small>
                            </div>
                        </div>

                        <hr>
                        <h5>Kejadian yang akan dilaporkan</h5>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="form-label">Lokasi Kejadian</label>
                                <input type="text" class="form-control" wire:model.defer="lokasi">
                                @error('lokasi')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Hari/Tanggal</label>
                                <input type="date" class="form-control" wire:model.defer="tanggal">
                                @error('tanggal')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Waktu</label>
                                <input type="time" class="form-control" wire:model.defer="waktu">
                                @error('waktu')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <hr>
                        <h5>Identitas Terlapor</h5>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="form-label">Nama Terlapor</label>
                                <input type="text" class="form-control" wire:model.defer="terlapor_nama">
                                @error('terlapor_nama')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jabatan Terlapor</label>
                                <input type="text" class="form-control" wire:model.defer="terlapor_jabatan">
                                @error('terlapor_jabatan')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="form-label">Silakan laporkan kejadian yang dialami dengan rinci</label>
                            <textarea class="form-control" rows="5" wire:model.defer="deskripsi"></textarea>
                            @error('deskripsi')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mt-3">
                            <label class="form-label">Jika ada dokumen bukti atau pendukung, mohon upload</label>
                            <input type="file" class="form-control" wire:model="file">
                            @error('file')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <div wire:loading wire:target="file">Uploading...</div>
                        </div>

                        <div class="mt-3 form-check">
                            <input class="form-check-input" type="checkbox" id="agree" wire:model="agree">
                            <label class="form-check-label" for="agree">Demikian formulir pelaporan ini saya buat
                                tanpa
                                paksaan dari pihak manapun</label>
                            @error('agree')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mt-3">
                            <label class="form-label">Captcha: {{ $captchaQuestion }}</label>
                            <input type="text" class="form-control" wire:model.defer="captchaUser">
                            @error('captchaUser')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mt-4 d-flex justify-content-end">
                            <button class="btn btn-secondary me-2" type="button"
                                wire:click.prevent="resetForm">Reset</button>
                            <button class="btn btn-primary" type="submit" wire:loading.attr="disabled">
                                <span wire:loading.remove> Simpan</span>
                                <span wire:loading><span class="spinner-border spinner-border-sm me-2"
                                        role="status"></span>
                                    Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                    @if (session()->has('message'))
                        <div class="alert alert-success mt-3">
                            {{ session('message') }}
                        </div>
                    @elseif (session()->has('error'))
                        <div class="alert alert-danger mt-3">
                            {{ session('error') }}
                        </div>
                    @endif
                </div>
            @endif
        </div>
    @endif
    @if ($step === 3)
        <div class="d-flex justify-content-center">
            <div style="max-width: 500px; width:100%;">

                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <h5 class="fw-semibold mb-3 text-center">Cek Status Laporan</h5>

                        {{-- INPUT TIKET --}}
                        @if (!$showOtpForm)
                            <form wire:submit.prevent="cekTiket">

                                <div class="mb-3">
                                    <label class="form-label">Nomor Tiket</label>
                                    <input type="text"
                                        class="form-control @error('inputTiket') is-invalid @enderror"
                                        wire:model="inputTiket">

                                    @error('inputTiket')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button class="btn btn-primary w-100">
                                    Lanjut Verifikasi
                                </button>

                            </form>
                        @endif

                        {{-- OTP --}}
                        @if ($showOtpForm)
                            <form wire:submit.prevent="verifOtp">

                                <div class="d-flex justify-content-between mb-3" style="gap:10px;">
                                    @for ($i = 0; $i < 6; $i++)
                                        <input type="text" maxlength="1" class="form-control text-center"
                                            style="height:50px; font-size:20px;"
                                            wire:model="otpInputs.{{ $i }}">
                                    @endfor
                                </div>

                                @error('otp')
                                    <div class="text-danger text-center mb-2">{{ $message }}</div>
                                @enderror

                                <button class="btn btn-primary w-100">
                                    Verifikasi OTP
                                </button>

                            </form>

                        @endif
                        @if (session()->has('message'))
                            <div class="alert alert-success mt-3">
                                {{ session('message') }}
                            </div>
                        @elseif (session()->has('error'))
                            <div class="alert alert-danger mt-3">
                                {{ session('error') }}
                            </div>
                        @endif
                        <div class="mt-3 d-flex justify-content-between">
                            <button class="btn btn-outline-primary me-2" wire:click="resetForm">
                                Buat Laporan Baru
                            </button>

                            <a href="/" class="btn btn-secondary">
                                Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    @endif
    {{-- HASIL --}}
    @if ($showResult)
        <div class="d-flex justify-content-center">
            <div style="max-width: 500px; width:100%;">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="mt-4">
                            <div class="alert alert-success text-center">
                                <strong>Status Laporan</strong>
                            </div>

                            <div class="border rounded p-3">

                                <p class="mb-2">
                                    <strong>No Tiket:</strong><br>
                                    {{ $detailTiket->ticket_no }}
                                </p>

                                <p class="mb-2">
                                    <strong>Status:</strong><br>
                                    <span class="badge bg-info">
                                        {{ $detailTiket->resolved ? 'Selesai' : 'Dalam Proses' }}
                                    </span>
                                </p>

                                <p class="mb-0">
                                    <strong>Keterangan:</strong><br>
                                    {!! nl2br(e($detailTiket->tindakLanjuts->catatan ?? '-')) !!}
                                </p>

                            </div>
                        </div>
                        <div class="mt-4 d-flex justify-content-between">
                            <button class="btn btn-outline-primary me-2" wire:click="resetForm">
                                Buat Laporan Baru
                            </button>

                            <a href="/" class="btn btn-secondary">
                                Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.onError((statusCode) => {

                if (statusCode === 419) { // CSRF / session expired
                    alert('Session habis, halaman akan direfresh');
                    window.location.reload();
                    return false;
                }

                return true;
            });
        });
    </script>
</div>
