<div>
    <div class="col-sm-8 offset-sm-2">
        <h3 class="text-center mb-3">Form Pendaftaran Penelitian</h3>
        @session('success')
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endsession
        {{-- create session for all errors --}}
        @session('error')
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endsession
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form wire:submit="submit">
            {{-- Honeypot --}}
            <div style="display:none;">
                <input type="text" wire:model="honeypot" tabindex="-1" autocomplete="off">
            </div>
            <div class="card border-primary">
                <div class="card-header">
                    <ul class="nav nav-pills nav-fill mb-4">
                        <li class="nav-item">
                            <button type="button" class="nav-link {{ $step == 1 ? 'active' : '' }}"
                                wire:click="goToStep(1)">
                                Data Peneliti
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button"
                                class="nav-link {{ $step == 2 ? 'active' : '' }} {{ !$this->canAccessStep(2) ? 'disabled' : '' }}"
                                wire:click="goToStep(2)">
                                Penelitian
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button"
                                class="nav-link {{ $step == 3 ? 'active' : '' }} {{ !$this->canAccessStep(3) ? 'disabled' : '' }}"
                                wire:click="goToStep(3)">
                                Metode Penelitian
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button"
                                class="nav-link {{ $step == 4 ? 'active' : '' }} {{ !$this->canAccessStep(4) ? 'disabled' : '' }}"
                                wire:click="goToStep(4)">
                                Dokumen
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button"
                                class="nav-link {{ $step == 5 ? 'active' : '' }} {{ !$this->canAccessStep(5) ? 'disabled' : '' }}"
                                wire:click="goToStep(5)">
                                Konfirmasi
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if ($step == 1)
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="researcher_name" class="form-label">Nama Peneliti</label>
                                    <input type="text"
                                        class="form-control @error('researcher_name') is-invalid @enderror"
                                        id="researcher_name" wire:model="researcher_name">
                                </div>
                                <div class="form-group">
                                    <label for="identity_number" class="form-label">NIK</label>
                                    <input type="text"
                                        class="form-control @error('identity_number') is-invalid @enderror"
                                        id="identity_number" wire:model="identity_number">
                                </div>
                                <div class="form-group">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="text" class="form-control @error('email') is-invalid @enderror"
                                        id="email" wire:model="email">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone" class="form-label">No HP</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                        id="phone" wire:model="phone">
                                </div>
                                <div class="form-group">
                                    <label for="address" class="form-label">Alamat</label>
                                    <textarea class="form-control @error('address') is-invalid @enderror" id="address" wire:model="address"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="submission_type" class="form-label">Tipe Penelitian</label>
                                    <!-- buat radio button sejajar -->
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="submission_type"
                                                id="submission_type_akademisi" value="clinical"
                                                wire:model.live.debounce.500ms="submission_type">
                                            <label class="form-check-label" for="submission_type_akademisi">
                                                Klinis
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="submission_type"
                                                id="submission_type_non_akademisi" value="non_clinical"
                                                wire:model.live.debounce.500ms="submission_type">
                                            <label class="form-check-label" for="submission_type_non_akademisi">
                                                Non Klinis
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                @if ($submission_type === 'clinical')
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="nim" class="form-label">NIM</label>
                                                <input type="text"
                                                    class="form-control @error('nim') is-invalid @enderror"
                                                    id="nim" wire:model="nim">
                                            </div>
                                            <div class="form-group">
                                                <label for="study_program" class="form-label">Program Studi</label>
                                                <input type="text"
                                                    class="form-control @error('study_program') is-invalid @enderror"
                                                    id="study_program" wire:model="study_program">
                                            </div>
                                            <div class="form-group">
                                                <label for="supervisor_name" class="form-label">Pembimbing</label>
                                                <input type="text"
                                                    class="form-control @error('supervisor_name') is-invalid @enderror"
                                                    id="supervisor_name" wire:model="supervisor_name">
                                            </div>
                                        </div>
                                        <!-- bagaimana caranya biar ada disebelah kanan -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="faculty" class="form-label">Fakultas</label>
                                                <input type="text"
                                                    class="form-control @error('faculty') is-invalid @enderror"
                                                    id="faculty" wire:model="faculty">
                                            </div>
                                            <div class="form-group">
                                                <label for="university" class="form-label">Universitas</label>
                                                <input type="text"
                                                    class="form-control @error('university') is-invalid @enderror"
                                                    id="university" wire:model="university">
                                            </div>
                                            <div class="form-group">
                                                <label for="second_supervisor_name" class="form-label">Pembimbing
                                                    2</label>
                                                <input type="text"
                                                    class="form-control @error('second_supervisor_name') is-invalid @enderror"
                                                    id="second_supervisor_name" wire:model="second_supervisor_name">
                                            </div>
                                        </div>
                                    </div>
                                @elseif($submission_type === 'non_clinical')
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="institution" class="form-label">Institusi</label>
                                                <input type="text"
                                                    class="form-control @error('institution') is-invalid @enderror"
                                                    id="institution" wire:model="institution">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                        @endif
                        @if ($step == 2)
                            <div class="form-group">
                                <label for="title" class="form-label">Judul Penelitian</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                    wire:model="title">
                            </div>
                            <div class="form-group">
                                <label for="background" class="form-label">Latar Belakang</label>
                                <textarea rows="6" class="form-control @error('background') is-invalid @enderror" wire:model="background"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="research_category" class="form-label">Kategori Penelitian</label>
                                <select class="form-select w-50 @error('research_category') is-invalid @enderror"
                                    wire:model="research_category">
                                    <option value="">
                                        Pilih
                                    </option>
                                    <option>KTI (Karya Tulis Ilmiah)</option>
                                    <option>Skripsi</option>
                                    <option>Tesis</option>
                                    <option>Disertasi</option>
                                    <option>Mandiri</option>
                                    <option>Institusi</option>
                                    <option>Sponsor</option>
                                </select>
                            </div>
                        @endif
                        @if ($step == 3)
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="research_type" class="form-label">Jenis Penelitian</label>
                                    <select wire:model="research_type"
                                        class="form-select @error('research_type') is-invalid @enderror">
                                        <option value="">Pilih Jenis</option>
                                        <option>Observasional</option>
                                        <option>Eksperimental</option>
                                    </select>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="research_design" class="form-label">Desain Penelitian</label>
                                    <select wire:model.live.debounce.500ms="research_design"
                                        class="form-select @error('research_design') is-invalid @enderror">
                                        <option value="">Pilih Desain</option>
                                        <option>Kuantitatif</option>
                                        <option>Kualitatif</option>
                                        <option>Mix Method</option>
                                        <option>Eksperimen</option>
                                        <option>Lainnya</option>
                                    </select>
                                </div>
                                @if ($research_design == 'Lainnya')
                                    <div class="form-group">
                                        <label for="research_design_other" class="form-label">Desain Penelitian
                                            Lainnya</label>
                                        <input type="text" wire:model="research_design_other"
                                            placeholder="Desain penelitian yang akan dilakukan"
                                            class="form-control @error('research_design_other') is-invalid @enderror">
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="research_subject" class="form-label">Subjek Penelitian</label>
                                    <select wire:model="research_subject"
                                        class="form-select @error('research_subject') is-invalid @enderror">
                                        <option value="">Pilih Subjek</option>
                                        <option>Pasien</option>
                                        <option>Tenaga Kesehatan</option>
                                        <option>Non Tenaga Kesehatan</option>
                                        <option>Rekam Medis</option>
                                        <option>Spesimen</option>
                                        <option>Lainnya</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="research_variable" class="form-label">Variabel Penelitian</label>
                                    <textarea class="form-control @error('research_variable') is-invalid @enderror" wire:model="research_variable"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_date" class="form-label">Tanggal Mulai</label>
                                    <input type="date"
                                        class="form-control @error('start_date') is-invalid @enderror"
                                        wire:model="start_date">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_date" class="form-label">Tanggal Selesai</label>
                                    <input type="date"
                                        class="form-control @error('end_date') is-invalid @enderror"
                                        wire:model="end_date">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="funding_source" class="form-label">Sumber Pendanaan</label>
                                    <select wire:model="funding_source"
                                        class="form-select @error('funding_source') is-invalid @enderror">
                                        <option value="">Pilih Sumber Pendanaan</option>
                                        <option>Pribadi</option>
                                        <option>Instansi</option>
                                        <option>Sponsor</option>
                                    </select>
                                </div>
                            </div>
                        @endif
                        @if ($step == 4)
                            @foreach ($masterDocuments as $document)
                                <div class="form-group mb-3">

                                    <label class="form-label">

                                        {{ $document->name }}

                                        @if ($document->required)
                                            <span class="text-danger">*</span>
                                        @endif

                                    </label>

                                    <input type="file"
                                        class="form-control @error('documents.' . $document->code) is-invalid @enderror"
                                        wire:model="documents.{{ $document->code }}" accept=".pdf">

                                    @error('documents.' . $document->code)
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    @if (isset($documents[$document->code]))
                                        <small class="text-success d-block mt-2">
                                            {{ $documents[$document->code]->getClientOriginalName() }}
                                        </small>
                                    @endif

                                    @if ($document->template_path)
                                        <div class="mt-2">

                                            <a href="{{ route('peneliti.template.download', Crypt::encryptString($document->id)) }}" target="_blank">
                                                📄 Download Template {{ $document->name }}
                                            </a>

                                        </div>
                                    @endif

                                </div>
                            @endforeach

                            <div class="form-group">
                                <small class="text-muted">* Dokumen yang diunggah harus dalam format PDF dan ukuran
                                    maksimal
                                    2MB</small>
                            </div>
                        @endif
                        @if ($step == 5)
                            <div class="form-check ms-3">
                                <input type="checkbox" id="statement_1"
                                    class="form-check-input @error('statement_1') is-invalid @enderror"
                                    wire:model="statement_1">
                                <label class="form-check-label" for="statement_1">
                                    Data yang saya masukkan benar
                                </label>
                            </div>
                            <div class="form-check ms-3">
                                <input type="checkbox" id="statement_2"
                                    class="form-check-input @error('statement_2') is-invalid @enderror"
                                    wire:model="statement_2">
                                <label class="form-check-label" for="statement_2">
                                    Menjaga kerahasiaan data pasien/responden
                                </label>
                            </div>
                            <div class="form-check ms-3">
                                <input type="checkbox" id="statement_3"
                                    class="form-check-input @error('statement_3') is-invalid @enderror"
                                    wire:model="statement_3">
                                <label class="form-check-label" for="statement_3">
                                    Mematuhi ketentuan yang ada di rumah sakit
                                </label>
                            </div>
                            {{-- Input verifikasi OTP --}}
                            <div class="form-group mt-3">
                                <label class="form-label d-block">
                                    Metode Verifikasi
                                </label>

                                <div class="d-flex align-items-center gap-3">
                                    <div class="form-check">
                                        <input type="radio"
                                            class="form-check-input @error('otp_method') is-invalid @enderror"
                                            id="otp_email" value="email" wire:model="otp_method" name="otp_method">
                                        <label class="form-check-label" for="otp_email">
                                            Email
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input type="radio"
                                            class="form-check-input @error('otp_method') is-invalid @enderror"
                                            id="otp_whatsapp" value="whatsapp" wire:model="otp_method"
                                            name="otp_method">
                                        <label class="form-check-label" for="otp_whatsapp">
                                            WhatsApp
                                        </label>
                                    </div>

                                    <div x-data="{
                                        countdown: {{ $otpCooldown }},
                                        timer: null,
                                    
                                        start() {
                                            if (this.countdown <= 0) return;
                                    
                                            this.timer = setInterval(() => {
                                                this.countdown--;
                                    
                                                if (this.countdown <= 0) {
                                                    clearInterval(this.timer);
                                                }
                                            }, 1000);
                                        }
                                    }" x-init="start()">
                                        <button type="button" class="btn btn-primary btn-sm" wire:click="sendOtp"
                                            x-bind:disabled="countdown > 0">

                                            <template x-if="countdown > 0">
                                                <span>
                                                    <i class="ti ti-clock me-1"></i>
                                                    Kirim ulang dalam <span x-text="countdown"></span> detik
                                                </span>
                                            </template>

                                            <template x-if="countdown <= 0">
                                                <span>
                                                    <i class="ti ti-send me-1"></i>
                                                    Kirim OTP
                                                </span>
                                            </template>

                                        </button>
                                    </div>

                                </div>
                            </div>
                            <div class="form-group mt-3">
                                <label class="form-label">Verifikasi OTP</label>
                                <input type="text" class="form-control w-50 @error('otp') is-invalid @enderror"
                                    wire:model="otp" placeholder="Masukkan OTP yang diterima">
                                @error('otp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mt-3">
                                <label class="form-label">
                                    Berapa hasil dari
                                    <strong>
                                        {{ $captchaA }} + {{ $captchaB }}
                                    </strong> ?
                                </label>
                                <input type="number"
                                    class="form-control w-50 @error('capchaAnswer') is-invalid @enderror"
                                    wire:model.defer="captchaAnswer">
                                @error('captchaAnswer')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    @if ($step > 1)
                        <button type="button" class="btn btn-primary me-2 d-inline-flex align-items-center"
                            wire:click="previousStep">

                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="currentColor"
                                class="icon icon-tabler icons-tabler-filled icon-tabler-caret-left">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path
                                    d="M13.883 5.007l.058 -.005h.118l.058 .005l.06 .009l.052 .01l.108 .032l.067 .027l.132 .07l.09 .065l.081 .073l.083 .094l.054 .077l.054 .096l.017 .036l.027 .067l.032 .108l.01 .053l.01 .06l.004 .057l.002 .059v12c0 .852 -.986 1.297 -1.623 .783l-.084 -.076l-6 -6a1 1 0 0 1 -.083 -1.32l.083 -.094l6 -6l.094 -.083l.077 -.054l.096 -.054l.036 -.017l.067 -.027l.108 -.032l.053 -.01l.06 -.01z" />
                            </svg>

                            <span>Sebelumnya</span>
                        </button>
                    @endif

                    @if ($step < 5)
                        <button type="button" class="btn btn-primary me-2 d-inline-flex align-items-center"
                            wire:click="nextStep">
                            <span>Selanjutnya</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="currentColor"
                                class="icon icon-tabler icons-tabler-filled icon-tabler-caret-right">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path
                                    d="M9 6c0 -.852 .986 -1.297 1.623 -.783l.084 .076l6 6a1 1 0 0 1 .083 1.32l-.083 .094l-6 6l-.094 .083l-.077 .054l-.096 .054l-.036 .017l-.067 .027l-.108 .032l-.053 .01l-.06 .01l-.057 .004l-.059 .002l-.059 -.002l-.058 -.005l-.06 -.009l-.052 -.01l-.108 -.032l-.067 -.027l-.132 -.07l-.09 -.065l-.081 -.073l-.083 -.094l-.054 -.077l-.054 -.096l-.017 -.036l-.027 -.067l-.032 -.108l-.01 -.053l-.01 -.06l-.004 -.057l-.002 -12.059z" />
                            </svg>
                        </button>
                    @elseif($step == 5)
                        <button type="submit" class="btn btn-primary me-2 d-inline-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="currentColor"
                                class="icon icon-tabler icons-tabler-filled icon-tabler-device-floppy">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path
                                    d="M16 3a1 1 0 0 1 .707 .293l4 4a1 1 0 0 1 .293 .707v10a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12a3 3 0 0 1 3 -3h1v4a1 1 0 0 0 .883 .993l.117 .007h6a1 1 0 0 0 1 -1v-4zm-4 8a2.995 2.995 0 0 0 -2.995 2.898a1 1 0 0 0 -.005 .102a3 3 0 1 0 3 -3m1 -8v3h-4v-3z" />
                            </svg>
                            <span>Simpan & Kirim</span>
                        </button>
                    @endif
                </div>
            </div>
    </div>
    </form>
</div>
</div>
