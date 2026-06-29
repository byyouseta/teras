<div>
    <div class="card my-5">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <h3 class="mb-0"><b>Reset Password</b></h3>
                <a href="{{ route('login') }}" class="link-primary">Already have an account?</a>
            </div>
            @if ($step === 'nip')
                <form wire:submit.prevent='verifNip' id="verifNip-form">
                    <div class="form-group mb-3">
                        <label class="form-label">Verifikasi NIP</label>
                        <input type="text" class="form-control @error('username') is-invalid @enderror"
                            placeholder="Nomor Induk Pegawai" wire:model="username">
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-grid mt-4">
                        <!-- reCAPTCHA -->
                        <input type="hidden" id="g-recaptcha-response" wire:model="recaptcha" name="recaptcha">
                        @error('recaptcha')
                            <div class="text-red-500 text-sm mt-2">{{ $message }}</div>
                        @enderror
                        <button type="submit" id="verif-btn" class="btn btn-primary">Verify NIP
                            <div class="spinner-grow  spinner-grow-sm float-end" role="status" wire:loading>
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </button>
                    </div>
                </form>
            @elseif ($step === 'otp')
                <form wire:submit.prevent='verifOtp' id="verifOtp-form">
                    <div class="form-group mb-3">
                        <label class="form-label">Verifikasi OTP</label>
                        {{-- <input type="text" class="form-control @error('otp') is-invalid @enderror"
                            placeholder="Kode OTP" wire:model="otp"> --}}
                        <div class="d-flex justify-content-between" style="gap:10px;">
                            @for ($i = 0; $i < 6; $i++)
                                <input type="text" maxlength="1" class="form-control text-center"
                                    style="width:45px; height:50px; font-size:20px;"
                                    wire:model.live="otpInputs.{{ $i }}">
                            @endfor
                        </div>
                        @error('otp')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-grid mt-4">
                        {{-- <!-- reCAPTCHA -->
                        <input type="hidden" id="g-recaptcha-response" wire:model="recaptcha" name="recaptcha">
                        @error('recaptcha')
                            <div class="text-red-500 text-sm mt-2">{{ $message }}</div>
                        @enderror --}}
                        <button type="submit" id="verif-btn" class="btn btn-primary">Verify OTP
                            <div class="spinner-grow  spinner-grow-sm float-end" role="status" wire:loading>
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </button>
                    </div>
                </form>
            @elseif ($step === 'password')
                <form wire:submit.prevent="resetPassword">
                    <div class="form-group mb-3">
                        <label>Password Baru</label>
                        <div class="position-relative">
                            <input type="{{ $showPassword ? 'text' : 'password' }}"
                                class="form-control pe-5 @error('password') is-invalid @enderror" placeholder="Password"
                                wire:model="password">

                            <button type="button"
                                class="btn position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent"
                                wire:click="$toggle('showPassword')">

                                @if ($showPassword)
                                    <i class="ti ti-eye-off"></i>
                                @else
                                    <i class="ti ti-eye"></i>
                                @endif

                            </button>
                        </div>
                        @error('password')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Konfirmasi Password</label>
                        <input type="{{ $showPassword ? 'text' : 'password' }}" wire:model="password_confirmation"
                            class="form-control" placeholder="Konfirmasi Password">
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" id="verif-btn" class="btn btn-primary">Simpan Password
                            <div class="spinner-grow  spinner-grow-sm float-end" role="status" wire:loading>
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </button>
                    </div>
                </form>
            @endif

            @if (session('sukses'))
                <div class="alert alert-success mt-3">
                    {{ session('sukses') }}
                </div>
            @elseif(session('error'))
                <div class="alert alert-danger mt-3">
                    {{ session('error') }}
                </div>
            @endif

            <div class="saprator mt-3">
                <span>Menu</span>
            </div>
            <div class="row">
                <div class="col-4">
                    <div class="d-grid">
                        <a href="/" type="button" class="btn mt-2 btn-light-primary bg-light text-muted">
                            <img src="{{ asset('assets/images/home-button.png') }}" alt="img"
                                style="width: 16px;">
                            <span class="d-none d-sm-inline-block"> Home</span>
                        </a>
                    </div>
                </div>
                <div class="col-4">
                    <div class="d-grid">
                        <a href="{{ route('password.request') }}" type="button"
                            class="btn mt-2 btn-light-primary bg-light text-muted">
                            <img src="{{ asset('assets/images/lock.png') }}" alt="img" style="width: 16px;"><span
                                class="d-none d-sm-inline-block"> Forgot Password</span>
                        </a>
                    </div>
                </div>
                <div class="col-4">
                    <div class="d-grid">
                        <a type="button" class="btn mt-2 btn-light-primary bg-light text-muted"
                            href="{{ route('login') }}">
                            <img src="{{ asset('assets/images/user.png') }}" alt="img" style="width: 16px;">
                            <span class="d-none d-sm-inline-block"> Login</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @script
        <script>
            document.getElementById('verifNip-form').addEventListener('submit', function(e) {
                e.preventDefault(); // Mencegah form disubmit secara default

                grecaptcha.ready(function() {
                    grecaptcha.execute('{{ config('recaptchav3.sitekey') }}', {
                        action: 'verif'
                    }).then(function(token) {
                        // Set token reCAPTCHA di properti Livewire sebelum submit
                        @this.set('recaptcha', token);

                        // Panggil metode verif di Livewire setelah token diatur
                        @this.call('verifNip');
                    });
                });
            });
        </script>
    @endscript
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('recaptchav3.sitekey') }}"></script>
</div>
