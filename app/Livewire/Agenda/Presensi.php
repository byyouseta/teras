<?php

namespace App\Livewire\Agenda;

use App\Models\Agenda;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Presensi extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public $undanganUrl;
    public $statusPresensi;
    public $pesanPresensi;
    public $selectedAgendaId;
    public $selectedUserId;
    public $enablePeriode = true;
    public $periode;
    public $today = false;

    public function mount()
    {
        $this->periode = Carbon::now()->format('Y-m');
    }

    public function enableStatusPeriode()
    {
        $this->enablePeriode = !$this->enablePeriode;
    }

    public function toggleToday()
    {
        $this->today = !$this->today;
    }


    public function cekPresensi($agendaId)
    {
        $userId = auth()->id();

        $this->selectedAgendaId = $agendaId;
        $this->selectedUserId   = $userId;

        $cek = DB::table('agenda_user')
            ->join('agenda', 'agenda.id', '=', 'agenda_user.agenda_id')
            ->where('agenda_user.user_id', $userId)
            ->where('agenda_user.agenda_id', $agendaId)
            ->select('agenda.*', 'agenda_user.presensi', 'agenda_user.presensi_at')
            ->first();

        if (!$cek) {
            $this->statusPresensi = 'invalid';
            $this->pesanPresensi = 'Anda tidak terdaftar pada agenda ini';
            return;
        }

        if ($cek->presensi === 'sudah') {
            $this->statusPresensi = 'done';
            $this->pesanPresensi = 'Anda sudah melakukan presensi';
            return;
        }

        if (!Carbon::parse($cek->tanggal)->isToday()) {
            $this->statusPresensi = 'expired';
            $this->pesanPresensi = 'Maaf, waktu presensi sudah terlewat';
            return;
        }

        $this->statusPresensi = 'valid';
        $this->pesanPresensi = 'Silakan lakukan presensi';
    }

    public function submitPresensi()
    {
        try {
            $agendaId = $this->selectedAgendaId;
            $userId   = auth()->id();

            $cek = DB::table('agenda_user')
                ->join('agenda', 'agenda.id', '=', 'agenda_user.agenda_id')
                ->where('agenda_user.user_id', $userId)
                ->where('agenda_user.agenda_id', $agendaId)
                ->select('agenda.*', 'agenda_user.presensi')
                ->first();

            if (!$cek) {
                $this->addError('presensi', 'Anda tidak diundang');
                return;
            }

            if ($cek->presensi === 'sudah') {
                $this->statusPresensi = 'done';
                $this->pesanPresensi = 'Anda sudah presensi sebelumnya';
                return;
            }

            if (!Carbon::parse($cek->tanggal)->isToday()) {
                $this->statusPresensi = 'expired';
                $this->pesanPresensi = 'Waktu presensi sudah lewat';
                return;
            }

            // ✅ UPDATE PRESENSI
            Agenda::find($agendaId)
                ->user()
                ->updateExistingPivot($userId, [
                    'presensi' => 'sudah',
                    'presensi_at' => now()
                ]);

            // ✅ UPDATE UI
            $this->statusPresensi = 'done';
            $this->pesanPresensi = 'Terima kasih telah presensi di PATRIK';

            session()->flash('sukses', 'Presensi berhasil');

            $this->dispatch('closeModal');
            $this->dispatch('$refresh');
        } catch (\Exception $e) {
            // ✅ ACTIVITY LOG
            activity()
                ->causedBy(auth()->user())
                ->performedOn(\App\Models\Agenda::find($agendaId))
                ->withProperties([
                    'agenda_id' => $agendaId,
                    'user_id' => $userId,
                    'waktu' => now()->toDateTimeString(),
                    'keterangan' => $e->getMessage(),
                ])
                ->log('Presensi agenda');

            $this->addError('presensi', 'Gagal menyimpan presensi');
        }
    }

    public function undangan($agendaId)
    {
        $agenda = Agenda::findOrFail($agendaId);

        // Folder penyimpanan
        $folder = 'agenda/undangan/';

        // Buat slug agenda
        $slug = Str::slug($agenda->nama_agenda);

        $hash = substr(md5($agenda->id), 0, 8);
        $filename = "undangan-{$slug}-{$hash}.pdf";

        $path = $folder . $filename;

        //cek apakah ada perubahan data agenda dibanding file undangan yang sudah ada
        if (Storage::disk('public')->exists($path)) {

            $fileUpdatedAt = Carbon::createFromTimestamp(
                Storage::disk('public')->lastModified($path)
            );

            if ($agenda->updated_at->gt($fileUpdatedAt)) {
                Storage::disk('public')->delete($path);
            }
        }

        if (Storage::disk('public')->exists($path)) {
            $this->undanganUrl = route('agenda.viewUndangan', $filename) . '?r=' . Str::random(6);
            $this->dispatch('show-undangan-modal');
            return;
        }

        $f4 = [0, 0, 595.28, 935.43];
        $pdf = Pdf::loadView('agenda.undangan-pdf', compact('agenda'))
            ->setPaper($f4, 'portrait')
            ->setOption('defaultFont', 'sans-serif');

        Storage::disk('public')->put($path, $pdf->output());

        $this->undanganUrl = route('agenda.viewUndangan', $filename) . '?r=' . Str::random(6);
        $this->dispatch('show-undangan-modal');
    }

    public function render()
    {
        $agendas = auth()->user()
            ->agenda()
            ->with(['userpic:id,name', 'ruangan:id,nama'])
            ->when($this->enablePeriode, function ($q) {

                $q->when($this->periode, function ($q) {
                    $q->whereYear('tanggal', $this->periode ? Carbon::parse($this->periode)->format('Y') : null)
                        ->whereMonth('tanggal', $this->periode ? Carbon::parse($this->periode)->format('m') : null);
                });
            })
            ->when($this->today, function ($q) {
                $q->whereDate('tanggal', Carbon::today());
            })
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('livewire.agenda.presensi', [
            'agendas' => $agendas,
        ]);
    }
}
