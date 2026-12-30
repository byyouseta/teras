<!DOCTYPE html>
<html>

<head>
    <title>Draf Letter {{ $letter->nomor_surat }}</title>

    <style>
        @page {
            margin: 0.5cm 1.5cm 0cm 1.5cm;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
        }

        /* Atas : 2.5 cm Kanan : 2 cm Bawah : 2 cm Kiri : 2 cm */

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            /* default tabel */
        }

        table th {
            font-size: 10pt;
            font-weight: bold;
        }

        table td {
            font-size: 10pt;
        }

        footer {
            position: fixed;
            bottom: -60px;
            left: 0px;
            right: 0px;
            height: 50px;

            /** Extra personal styles **/
            /* background-color: #03a9f4; */
            color: grey;
            text-align: right;
            font-size: 10pt;
            line-height: 35px;
        }
    </style>
</head>

<body>
    <main>
        <div style="text-align:center; top:-60;">
            <img src="{{ public_path('assets/images/KopSurat.png') }}" width="650">
        </div>

        <div style="text-align:right; margin-top:5px; margin-bottom:10px;">
            <i>No. Formulir : FL 06/09-rev.00</i>
        </div>

        <table style="width: 100%; padding-left:30px;padding-right:30px;">
            <tbody>
                <tr>
                    <td colspan='4' style="text-align: center; font-size: 12pt; font-weight:bold;">
                        PERSETUJUAN ETIK
                        <br>
                        <u><i>ETHICAL APPROVAL</i></u>

                    </td>
                </tr>
                <tr>
                    <td colspan='4' style="text-align: center; font-size: 11pt; ">
                        {{ $letter->letter_number }}
                    </td>
                </tr>
                <tr>
                    <td colspan="4" style="text-align: justify; ">
                        <p>Tim Etik Penelitian Rumah Sakit Umum Pusat (RSUP) Surakarta, dalam upaya melindungi hak asasi
                            dan kesejahteraan subjek penelitian serta menjamin bahwa penelitian berjalan sesuai dengan
                            pedoman <i>International Conference on Harmonisation – Good Clinical Practice</i> (ICH-GCP)
                            dan
                            aturan
                            lainnya yang berlaku, telah mengkaji dengan teliti dan menyetujui proposal penelitian
                            berjudul:</p>
                        <p><i>The Research Ethics Team Surakarta Central General Hospital (RSUP), in an effort to
                                protect
                                the
                                basic rights and welfare of the subject of the research and to assure that a research
                                operates
                                in accordance with International Conference on Harmonisation– Good Clinical Practice
                                (ICH-GCP)
                                guidlines and other applicable laws and regulations, has throughly reviewed and approved
                                a
                                reaserch proposal entitled:</i>
                        </p>
                        <div style="text-align: center; text-transform: uppercase; text-size: 12pt;">
                            "{{ $letter->researchRequest->title }}"
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="width:30%; padding-left: 30px; padding-top:10px;">Versi Protocol</td>
                    <td style="width: 10px; padding-top: 10px; vertical-align:top;">:</td>
                    <td style="width:60%; padding-top: 10px;"> Studi Protokol Versi 01 2025</td>
                </tr>
                <tr>
                    <td colspan="2" style="width:40%; padding-left: 30px; padding-top:5px;">Versi ICF</td>
                    <td style="width: 10px; padding-top: 5px; vertical-align:top;">:</td>
                    <td style="width:60%; padding-top: 5px;"> Informed consent versi 01 2025</td>
                </tr>
                <tr>
                    <td colspan="2" style="width:40%; padding-left: 30px; padding-top:5px;">
                        Nama Peneliti Utama <br> <i>Principal Researcher</i>
                    </td>
                    <td style="width: 10px; padding-top: 5px; vertical-align:top;">:</td>
                    <td style="width:60%; padding-top: 5px; vertical-align:top;">
                        {{ $letter->researchRequest->researcher_name }}
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="width:40%; padding-left: 30px; padding-top:5px;">
                        Pembimbing/Peneliti Lain <br> <i>Supervisor/Other Researcher</i>
                    </td>
                    <td style="width: 10px;  padding-top: 5px; vertical-align:top;">:</td>
                    <td style="width:60%; padding-top: 5px; vertical-align:top;">
                        {{ $letter->researchRequest->profile->supervisor_name ?? '' }} <br>
                        {{ $letter->researchRequest->profile->second_supervisor_name ?? '' }}
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="width:40%; padding-left: 30px; padding-top:5px;">
                        Lokasi Penelitian <br> <i>Research Site</i>
                    </td>
                    <td style="width: 10px; padding-top: 5px; vertical-align:top;">:</td>
                    <td style="width:60%; padding-top: 5px; vertical-align:top;">
                        {{-- {{ $letter->researchRequest->research_location }} --}}
                        RSUP Surakarta
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="width:40%; padding-left: 30px; padding-top:5px;">
                        Nama Institusi <br> <i>Institution</i>
                    </td>
                    <td style="width: 10px; padding-top: 5px; vertical-align:top;">:</td>
                    <td style="width:60%; padding-top: 5px; vertical-align:top;">
                        {{ $letter->researchRequest->profile->study_program ?? '' }}
                        {{ $letter->researchRequest->profile->faculty ?? '' }}
                        <br>
                        {{ $letter->researchRequest->profile->university ?? '' }}
                    </td>
                </tr>
                <tr>
                    <td colspan="4" style="text-align: justify; ">
                        <p>Proposal tersebut dapat disetujui pelaksanaannya.<br>
                            <i>Hereby declare that the proposal is approved.</i>
                        </p>
                    </td>
                </tr>
                <tr>
                    <td>Ditetapkan di <br><i>Issued in</i></td>
                    <td style="vertical-align: top;">: Surakarta</td>
                </tr>
                <tr>
                    <td>Tanggal <br><i>Date</i></td>
                    <td style="vertical-align: top;" colspan="2">:
                        {{ \Carbon\Carbon::parse($letter->letter_date)->locale('id')->translatedFormat('d F Y') }}</td>
                </tr>

            </tbody>
        </table>
        <table style="width: 100%;padding-left:30px;padding-right:30px;">
            <tr>
                <td colspan="3" style="width: 70%;"></td>
                <td style="width:30%; text-align: center;">Ketua <br><i>Chairperson,</i> </td>
            </tr>
            <tr>
                <td colspan="3" style="width: 70%; padding-top:40px;"></td>
                <td style="width:30%; text-align: center; padding-top:40px;">{{ $letter->signer_name }}</td>
            </tr>
        </table>
        <table style="width: 100%;padding-left:30px;padding-right:30px; text-align: justify;">
            <tr>
                <td colspan="2" style="font-size: 8pt;">Keterangan/notes :</td>
            </tr>
            <tr>
                <td style="width:5; vertical-align: top;">•</td>
                <td style="font-size: 8pt;">Persetujuan etik ini berlaku selama satu tahun sejak tanggal ditetapkan.
                    Peneliti wajib mengajukan
                    perpanjangan di akhir periode bila pelaksanaan penelitian akan melebihi periode izin. <br>
                    <i>This ethical clearance is effective for one year from the issued date. The Principal Investigator
                        must submit a continuing review at the end of the ethical clearance period if the study will be
                        prolonged.</i>
                </td>
            </tr>
            <tr>
                <td style="width:5; vertical-align: top;">•</td>
                <td style="font-size: 8pt;">Pada akhir penelitian, laporan pelaksanaan penelitian harus diserahkan ke
                    Komite Etik Penelitian.
                    <br>
                    <i>In the end of the research, progress and final summary report should be submitted to the Research
                        Ethics Team.</i>
                </td>
            </tr>
            <tr>
                <td style="width:5; vertical-align: top;">•</td>
                <td style="font-size: 8pt;">Jika ada perubahan protocol yang meningkatkan risiko terhadap subjek,
                    peneliti wajib mengajukan
                    permohonan kajian etik penelitian.
                    <br>
                    <i>If there be any protocol modification that increases risk to the subject, the Principal
                        Investigator is required to resubmit the protocol for approval.</i>
                </td>
            </tr>
            <tr>
                <td style="width:5; vertical-align: top;">•</td>
                <td style="font-size: 8pt;">Peneliti wajib mengirimkan laporan kejadian yang tidak diinginkan yang
                    serius ke Tim Etik Penelitian
                    dalam 3 hari.
                    <br>
                    <i>The Principal Investigator is required to send a SAE report within 3 days.</i>
                </td>
            </tr>
            <tr>
                <td style="width:5; vertical-align: top;">•</td>
                <td style="font-size: 8pt;">Jika ada perubahan atau penyimpangan protokol, peneliti harus melaporkan ke
                    Tim Etik Penelitian.
                    <br>
                    <i>If there be any protocol deviation/violation, the Principal Investigator is required to submit
                        report to the Research Ethics Team</i>
                </td>
            </tr>
        </table>
    </main>
    <footer>
        {{-- Dicetak dari PATRIK (Rapat Elektronik) pada
        {{ \Carbon\Carbon::now()->format('d/m/Y h:i:s') }} --}}
    </footer>
</body>

</html>
