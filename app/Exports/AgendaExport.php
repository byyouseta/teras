<?php

namespace App\Exports;

use App\Models\Agenda;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AgendaExport implements FromCollection, WithHeadings
{
    protected $year;
    protected $month;
    protected $userId;

    public function __construct($year, $month, $userId)
    {
        $this->year = $year;
        $this->month = $month;
        $this->userId = $userId;
    }

    public function headings(): array
    {
        return [
            'Nama Agenda',
            'Tanggal',
            'Jam Mulai',
            'Jam Selesai',
            'Ruangan',
            'PIC'
        ];
    }

    public function collection()
    {
        return Agenda::whereYear('tanggal', $this->year)
            ->whereMonth('tanggal', $this->month)
            // ->whereHas('user', function ($q) {
            //     $q->where('pic', $this->userId);
            // })
            ->with(['ruangan', 'userpic'])
            ->get()
            ->map(function ($agenda) {
                return [
                    'Nama Agenda' => $agenda->nama_agenda,
                    'Tanggal'     => $agenda->tanggal,
                    'Jam Mulai'   => $agenda->waktu_mulai,
                    'Jam Selesai' => $agenda->waktu_selesai,
                    'Ruangan'     => $agenda->ruangan->nama ?? '-',
                    'PIC'         => $agenda->userpic->name ?? '-',
                ];
            });
    }
}
