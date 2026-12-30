<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Models\UserOtp;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class ForgotPassword extends Component
{
    public $step = 'nip'; // nip | otp | password

    public $username;
    public $otp;
    public $otpInputs = ['', '', '', '', '', ''];

    public $showPassword = false;
    public $password;
    public $password_confirmation;

    #[Locked] public $user_id;
    public $timer = 0;

    public $recaptcha;

    public function verifNip()
    {
        $messages = [
            // 'email.email' => 'Kolom email harus dalam format email',
            'recaptcha.recaptchav3' => 'Verify blocked, suspicious activity detected.',
        ];

        $this->validate([
            'username' => 'required',
            'recaptcha' => 'required|recaptchav3:verif,0.5',
        ], $messages);

        $key = 'otp-request:' . Str::lower($this->username) . '|' . request()->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            throw ValidationException::withMessages([
                'username' => 'Terlalu banyak permintaan. Coba lagi dalam '
                    . RateLimiter::availableIn($key) . ' detik.',
            ]);
        }
        RateLimiter::hit($key, 300);

        $user = \App\Models\User::where('username', $this->username)->first();
        if (!$user) {
            throw ValidationException::withMessages([
                'username' => 'Jika NIP terdaftar, kode OTP akan dikirim',
            ]);
        }

        // 2️⃣ Generate OTP (6 digit)
        $otp = random_int(100000, 999999);

        // Hapus OTP lama
        UserOtp::where('user_id', $user->id)->delete();

        // Simpan OTP ke session (atau bisa juga ke DB)
        UserOtp::create([
            'user_id'    => $user->id,
            'otp'        => Hash::make($otp),
            'expires_at' => now()->addMinutes(5),
            'ip_address' => request()->ip(),
        ]);

        // Simpan user_id di session untuk proses berikutnya
        session()->put('otp_user_id', $user->id);
        session()->save();

        // kirim OTP via WA API
        try {
            $client = new Client();

            $client->request('POST', env('DOMAIN_WA') . '/api/send-otp', [
                'headers' => [
                    'Authorization' => 'Bearer ' . env('TOKEN_WA'),
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'phone' => $user->pegawai->no_hp,
                    'otp' => $otp,
                    'aplikasi' => 'Teras',
                ]
            ]);
        } catch (RequestException $e) {
            throw ValidationException::withMessages([
                'username' => 'Gagal mengirim OTP.',
            ]);
        }

        // simpan state
        $this->user_id = $user->id;
        $this->step = 'otp';
        $this->timer = 60; // countdown resend

        session()->flash('sukses', 'Jika NIP terdaftar, kode OTP akan dikirim ke WhatsApp.');
    }

    public function updatedOtpInputs()
    {
        $this->otp = implode('', $this->otpInputs);
    }

    // public function verifOtp()
    // {
    //     $this->validate([
    //         'otp' => 'required|digits:6',
    //     ]);

    //     $user = UserOtp::where('user_id', $this->user_id)->first();

    //     if (!$user) {
    //         abort(403);
    //     }

    //     // cek expired
    //     if (now()->gt($user->expires_at)) {
    //         throw ValidationException::withMessages([
    //             'otp' => 'OTP sudah kadaluarsa',
    //         ]);
    //     }

    //     // cek OTP
    //     if (!Hash::check($this->otp, $user->otp)) {
    //         throw ValidationException::withMessages([
    //             'otp' => 'OTP salah',
    //         ]);
    //     }

    //     // 👉 pindah ke reset password
    //     Session::flash('sukses', 'OTP berhasil diverifikasi. Silakan buat password baru.');
    //     $this->step = 'password';
    // }

    // public function resetPassword()
    // {
    //     $this->validate([
    //         'password' => 'required|min:6|confirmed',
    //     ]);

    //     $user = User::find($this->user_id);

    //     $user->password = Hash::make($this->password);
    //     $user->save();

    //     session()->flash('sukses', 'Password berhasil diubah');

    //     return redirect()->route('login');
    // }

    public function verifOtp()
    {
        $this->validate(['otp' => 'required|digits:6']);

        $userId = session('otp_user_id');
        abort_unless($userId && (int) $userId === (int) $this->user_id, 403);

        $key = 'otp-verify:' . $userId . '|' . request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'otp' => 'Terlalu banyak percobaan. Minta kode baru.',
        ]);
        }

        $record = UserOtp::where('user_id', $userId)->first();

        if (!$record || now()->gt($record->expires_at)) {
            throw ValidationException::withMessages(['otp' => 'OTP sudah kadaluarsa']);
        }

        if (!Hash::check($this->otp, $record->otp)) {
            RateLimiter::hit($key, 300);
            $record->increment('attempts');

            if ($record->attempts >= 5) {
                $record->delete();
            throw ValidationException::withMessages([
                    'otp' => 'Terlalu banyak percobaan. Minta kode baru.',
            ]);
        }
            throw ValidationException::withMessages(['otp' => 'OTP salah']);
        }

        // Sukses: OTP sekali pakai
        $record->delete();
        RateLimiter::clear($key);

        session()->put('password_reset_user_id', $userId);
        session()->put('password_reset_verified_at', now()->timestamp);
        session()->save();

        $this->step  = 'password';
        $this->timer = 0;
    }

    public function resetPassword()
    {
        $this->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // WAJIB: hanya boleh lanjut jika OTP sudah diverifikasi di sesi ini
        $userId     = session('password_reset_user_id');
        $verifiedAt = session('password_reset_verified_at');

        abort_unless($userId && $verifiedAt && (now()->timestamp - $verifiedAt) <= 600, 403);

        $user = User::findOrFail($userId);

        $user->forceFill([
            'password'       => Hash::make($this->password),
            'remember_token' => Str::random(60),
        ])->save();

        DB::table('sessions')->where('user_id', $user->id)->delete();

        session()->forget(['otp_user_id', 'password_reset_user_id', 'password_reset_verified_at']);
        session()->flash('sukses', 'Password berhasil diubah');

        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.auth.forgot-password')->layout('layouts.mantis_auth');
    }
}
