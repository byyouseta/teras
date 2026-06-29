<?php

namespace App\Livewire\Agenda;

use App\Models\Agenda;
use App\Models\Tamu as ModelsTamu;
use Illuminate\Support\Facades\Http;
use Livewire\Component;

class Tamu extends Component
{
    public $nama, $nik, $instansi, $no_hp, $email, $listAgenda;
    public $selectedAgenda, $recaptcha;
    public $publicKey;

    public function mount()
    {
        $this->listAgenda = Agenda::where('tanggal', date('Y-m-d'))->get();
        $this->publicKey = env('RECAPTCHAV3_SITEKEY');
    }

    public function resetForm()
    {
        $this->nama = '';
        $this->nik = '';
        $this->instansi = '';
        $this->no_hp = '';
        $this->email = '';
        $this->selectedAgenda = '';
        $this->recaptcha = '';
    }

    public function simpanTamu()
    {
        $this->validate([
            'nama' => 'required',
            'instansi' => 'required',
            'no_hp' => 'required',
            'email' => 'email',
            'selectedAgenda' => 'required',
            'recaptcha' => 'required',
        ]);

        $response = Http::asForm()->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'secret' => config('recaptchav3.secret'),
                'response' => $this->recaptcha,
            ]
        );

        $result = $response->json();

        if (
            !$result['success'] ||
            $result['action'] !== 'tamu' ||
            $result['score'] < 0.5
        ) {
            $this->addError('recaptcha', 'Terindikasi aktivitas mencurigakan');
            return;
        }

        # cek apakah masuk daftar undangan
        $cekUndangan = Agenda::where('id', $this->selectedAgenda)
            ->whereHas('user', function ($q) {
                $q->where('email', $this->email)
                    ->orWhere('username', $this->nik)
                    // 🔥 cek ke relasi pegawai
                    ->orWhereHas('pegawai', function ($q2) {
                        $q2->where('no_hp', $this->no_hp);
                    });
            })
            ->first();

        if ($cekUndangan) {
            //Simpan ke presensi dengan status hadir
            $cekUndangan->user()->syncWithoutDetaching([
                $cekUndangan->userpic->id => [
                    'presensi' => 'sudah',
                    'presensi_at' => now(),
                ]
            ]);
            session()->flash('success', 'Anda sudah terdaftar sebagai tamu undangan. Presensi Anda telah dicatat sebagai hadir.');
            return;
        }

        $cekTamu = ModelsTamu::where('agenda_id', $this->selectedAgenda)->where('no_hp', $this->no_hp)->first();

        if ($cekTamu) {
            session()->flash('error', 'Tamu dengan nomor hp ini sudah terdaftar.');
            return;
        }

        $tamu = ModelsTamu::create([
            'agenda_id' => $this->selectedAgenda,
            'nama' => $this->nama,
            'nip' => $this->nik,
            'unit' => $this->instansi,
            'no_hp' => $this->no_hp,
            'email' => $this->email,
        ]);

        session()->flash('success', 'Data tamu berhasil disimpan');
    }

    public function render()
    {
        return view('livewire.agenda.tamu');
    }
}
