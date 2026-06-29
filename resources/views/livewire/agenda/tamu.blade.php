<div>
    <form id="tamu-form">
        <div class="card shadow-sm">
            <div class="card-header bg-primary">
                <h5 class="mb-0 text-white">Presensi Tamu PATRIK (Rapat Elektronik)</h5>
            </div>

            <div class="card-body">

                <div class="row">
                    {{-- List Agenda --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Agenda</label>
                        <select class="form-control @error('selectedAgenda') is-invalid @enderror"
                            wire:model.defer="selectedAgenda">
                            <option value="">Pilih Agenda</option>
                            @foreach ($listAgenda as $agenda)
                                <option value="{{ $agenda->id }}">{{ $agenda->nama_agenda }}</option>
                            @endforeach
                        </select>
                        @error('selectedAgenda')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- NAMA --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror"
                            wire:model.defer="nama" placeholder="Masukkan nama lengkap">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- NIK --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIK / Identitas</label>
                        <input type="text" class="form-control @error('nik') is-invalid @enderror"
                            wire:model.defer="nik" placeholder="Masukkan NIK / No Identitas">
                        @error('nik')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- INSTANSI --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Unit/Instansi</label>
                        <input type="text" class="form-control @error('instansi') is-invalid @enderror"
                            wire:model.defer="instansi" placeholder="Contoh: RS, Perusahaan, dll">
                        @error('instansi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- NO HP --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No HP / WhatsApp</label>
                        <input type="text" class="form-control @error('no_hp') is-invalid @enderror"
                            wire:model.defer="no_hp" placeholder="08xxxxxxxxxx">
                        @error('no_hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- EMAIL --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                            wire:model.defer="email" placeholder="email@example.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <input type="hidden" wire:model="recaptcha" id="recaptchaToken">

                </div>

            </div>

            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">

                    {{-- KIRI: ALERT --}}
                    <div>
                        @if (session()->has('success'))
                            <small class="text-success fst-italic fw-semibold">
                                ✔ {{ session('success') }}
                            </small>
                        @elseif (session()->has('error'))
                            <small class="text-danger fst-italic fw-semibold">
                                ✖ {{ session('error') }}
                            </small>
                        @endif
                    </div>

                    {{-- KANAN: BUTTON --}}
                    <div class="d-flex gap-2">

                        <button type="button" class="btn btn-secondary" wire:click="resetForm"
                            wire:loading.attr="disabled" wire:target="resetForm">

                            <span wire:loading.remove wire:target="resetForm">
                                Reset
                            </span>

                            <span wire:loading wire:target="resetForm">
                                <span class="spinner-border spinner-border-sm"></span>
                            </span>

                        </button>

                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled"
                            wire:target="simpanTamu">

                            <span wire:loading.remove wire:target="simpanTamu">
                                Simpan Data
                            </span>

                            <span wire:loading wire:target="simpanTamu">
                                <span class="spinner-border spinner-border-sm me-1"></span>
                                Menyimpan...
                            </span>

                        </button>

                    </div>

                </div>
            </div>
        </div>
    </form>
</div>
@script
    <script>
        document.getElementById('tamu-form').addEventListener('submit', function(e) {
            e.preventDefault();

            grecaptcha.ready(function() {
                grecaptcha.execute('{{ config('recaptchav3.sitekey') }}', {
                    action: 'tamu'
                }).then(function(token) {

                    // set token ke Livewire
                    @this.set('recaptcha', token);

                    // panggil function Livewire
                    @this.call('simpanTamu');

                });
            });
        });
    </script>
@endscript

<script src="https://www.google.com/recaptcha/api.js?render={{ config('recaptchav3.sitekey') }}"></script>
