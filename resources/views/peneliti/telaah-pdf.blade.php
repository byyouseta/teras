<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Hasil Telaah Proposal Penelitian</title>

    <style>
        @page {
            margin: 0.5cm 1.5cm 1.5cm 1.5cm;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: "Times New Roman", Times, serif;
            font-size: 12px;
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .label-col {
            width: 155px;
            vertical-align: top;
        }

        .separator-col {
            width: 12px;
            vertical-align: top;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #000;
            padding: 4px 5px;
            vertical-align: top;
        }

        .table-bordered th {
            text-align: center;
            font-weight: bold;
        }

        .check-cell {
            text-align: center;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 11px;
        }
    </style>
</head>

<body>
    @php
        $profile = $researchRequest->profile;
        $items = $review->items->sortBy('sort_order')->values();

        $unitItem = $items->first(function ($item) {
            return strtoupper(trim((string) $item->title)) === 'UNIT PENELITIAN';
        });

        $lokusRaw = $unitItem?->notes ?: ($unitItem?->value ?: $researchRequest->research_location);
        $lokusLines = collect(preg_split('/\r\n|\r|\n/', (string) $lokusRaw))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values();

        $reviewDate = $review->reviewed_at ?? $review->updated_at ?? now();
        $startDate = $researchRequest->start_date ?? null;
        $waktuPenelitian = $startDate
            ? 'Pengambilan Data Mulai ' .
                \Carbon\Carbon::parse($startDate)->locale('id')->translatedFormat('d F Y')
            : '-';

        $studyProgram = $profile?->study_program ?: '-';
        $institution = $profile?->university ?: ($researchRequest->institution ?: '-');
        $identityNumber = $researchRequest->identity_number ?: ($profile?->nim ?: '-');
    @endphp

    <div style="text-align: center;">
        <img src="{{ public_path('assets/images/KopSurat.png') }}" width="650">
    </div>

    <div style="text-align: center; font-size: 14px; font-weight: bold; margin-top: 14px; margin-bottom: 16px;">
        LAPORAN HASIL TELAAH PROPOSAL PENELITIAN
    </div>

    <table>
        <tr>
            <td style="width: 55px; vertical-align: top;">Kepada</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="vertical-align: top;">
                Ketua CRU<br>
                RSUP Surakarta
            </td>
        </tr>
    </table>

    <div style="margin-top: 12px;">
        Dasar : Surat Permohonan Izin Penelitian No. {{ $review->permit_letter_no }}
    </div>

    <div style="margin-top: 10px;">
        Divisi Penelitian Internal telah melakukan telaah atas proposal penelitian berikut :
    </div>

    <table style="margin-top: 8px;">
        <tr>
            <td class="label-col">Nama Peneliti</td>
            <td class="separator-col">:</td>
            <td>{{ $researchRequest->researcher_name }}</td>
        </tr>
        <tr>
            <td class="label-col">NIM/NIP</td>
            <td class="separator-col">:</td>
            <td>{{ $identityNumber }}</td>
        </tr>
        <tr>
            <td class="label-col">Jenjang Prodi</td>
            <td class="separator-col">:</td>
            <td>{{ $studyProgram }}</td>
        </tr>
        <tr>
            <td class="label-col">Universitas/Institusi</td>
            <td class="separator-col">:</td>
            <td>{{ $institution }}</td>
        </tr>
        <tr>
            <td class="label-col">Judul Penelitian</td>
            <td class="separator-col">:</td>
            <td style="text-transform: uppercase;">{{ $researchRequest->title }}</td>
        </tr>
        <tr>
            <td class="label-col">Waktu Penelitian</td>
            <td class="separator-col">:</td>
            <td>{{ $waktuPenelitian }}</td>
        </tr>
    </table>

    <table class="table-bordered" style="margin-top: 12px;">
        <thead>
            <tr>
                <th style="width: 18%;">FOKUS TELAAH</th>
                <th>URAIAN</th>
                <th style="width: 9%;">ADA*</th>
                <th style="width: 12%;">TIDAK ADA*</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                @php
                    $statusValue = strtolower(trim((string) $item->status));
                    $isSesuai = in_array($statusValue, ['yes', '1'], true);
                    $uraian = filled($item->notes)
                        ? $item->notes
                        : (filled($item->value)
                            ? $item->value
                            : '-');
                @endphp
                <tr>
                    <td style="text-transform: uppercase;">{{ $item->title }}</td>
                    <td>{!! nl2br(e($uraian)) !!}</td>
                    <td class="check-cell">{{ $isSesuai ? '√' : '' }}</td>
                    <td class="check-cell">{{ $isSesuai ? '' : '√' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">Belum ada item telaah.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 4px; font-style: italic;">
        *Beri tanda centang (<span style="font-family: 'DejaVu Sans', sans-serif;">√</span>)
    </div>

    <p style="margin-top: 14px; text-align: justify;">
        Dari hasil telaah yang telah dilakukan maka proposal penelitian tersebut :
        <strong>DAPAT</strong> dilaksanakan di RSUP Surakarta.
    </p>

    <div style="margin-top: 8px;">
        Rencana lokus penelitian/ tembusan :
    </div>

    @if ($lokusLines->isNotEmpty())
        <ol style="margin-top: 4px; margin-bottom: 0; padding-left: 22px;">
            @foreach ($lokusLines as $line)
                <li>{{ $line }}</li>
            @endforeach
        </ol>
    @else
        <div style="margin-top: 4px; padding-left: 22px;">-</div>
    @endif

    <div style="margin-top: 10px;">
        Atas perhatian dan kerjasamanya, disampaikan terima kasih.
    </div>

    <table style="margin-top: 10px;">
        <tr>
            <td style="width: 55%;"></td>
            <td style="width: 45%; text-align: center;">
                <div>
                    Surakarta, {{ \Carbon\Carbon::parse($reviewDate)->locale('id')->translatedFormat('d F Y') }}
                </div>
                <div style="margin-top: 2px;">
                    {{ $review->reviewer_position ?: 'a.n. Koordinator Divisi Penelitian Internal' }}
                </div>
                <div style="height: 60px;"></div>
                <div>{{ $review->reviewer?->name ?? '-' }}</div>
            </td>
        </tr>
    </table>
</body>

</html>
