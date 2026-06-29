<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Models\UserOtp;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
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

    public $user_id;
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

        $user = \App\Models\User::where('username', $this->username)->first();
        if (!$user) {
            throw ValidationException::withMessages([
                'username' => 'NIP tidak ditemukan. Pastikan NIP yang dimasukkan benar.',
            ]);
        }

        // 2️⃣ Generate OTP (6 digit)
        $otp = rand(100000, 999999);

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

        session()->flash('sukses', 'OTP dikirim ke WhatsApp');
    }

    public function updatedOtpInputs()
    {
        $this->otp = implode('', $this->otpInputs);
    }

    public function verifOtp()
    {
        $this->validate([
            'otp' => 'required|digits:6',
        ]);

        $user = UserOtp::where('user_id', $this->user_id)->first();

        if (!$user) {
            abort(403);
        }

        // cek expired
        if (now()->gt($user->expires_at)) {
            throw ValidationException::withMessages([
                'otp' => 'OTP sudah kadaluarsa',
            ]);
        }

        // cek OTP
        if (!Hash::check($this->otp, $user->otp)) {
            throw ValidationException::withMessages([
                'otp' => 'OTP salah',
            ]);
        }

        // 👉 pindah ke reset password
        Session::flash('sukses', 'OTP berhasil diverifikasi. Silakan buat password baru.');
        $this->step = 'password';
    }

    public function resetPassword()
    {
        $this->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::find($this->user_id);

        $user->password = Hash::make($this->password);
        $user->save();

        session()->flash('sukses', 'Password berhasil diubah');

        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.auth.forgot-password')->layout('layouts.mantis_auth');
    }
}
