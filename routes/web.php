<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AksesController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\EtikaController;
use App\Http\Controllers\InovasiController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\MasterPenelitianController;
use App\Http\Controllers\PenelitiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SipenelitiController;
use App\Livewire\Agenda\Detail;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('front');
});

// Route::get('/phpinfo', function () {
//     return view('phpinfo');
// });

Route::get('/login', Login::class)->name('login');
// Route::get('/register', Register::class)->name('register');
Route::get('/forgot-password', ForgotPassword::class)->name('password.request');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/main', function () {
    return view('main');
})->middleware(['auth', 'verified'])->name('main');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route::get('/agenda/{id}/detail', Detail::class)->name('agenda.detail');
    Route::get('/profile-image/{filename}', function ($filename) {
        $path = storage_path('app/public/profile/'.$filename);

        if (! File::exists($path)) {
            abort(404);
        }

        $file = File::get($path);
        $type = File::mimeType($path);

        return response($file, 200)->header('Content-Type', $type);
    })->name('profile.image');
});

Route::get('/agenda/tamu', function () {
    return view('agenda.tamu');
})->name('agenda.tamu');
// Middleware Auth dicontroller saja
Route::get('/agenda/dashboard', [AgendaController::class, 'dashboard'])->name('agenda.dashboard');
Route::get('/agenda/daftar', [AgendaController::class, 'index'])->name('agenda.list');
Route::get('/agenda/{id}/detail', [AgendaController::class, 'detail'])->name('agenda.detail');
Route::get('/agenda/detail/{id}/notulen', [AgendaController::class, 'notulen'])->name('agenda.notulen');
Route::get('/agenda/detail/{id}/daftar', [AgendaController::class, 'daftar'])->name('agenda.daftar');
Route::get('/agenda/detail/{id}/materi', [AgendaController::class, 'materi'])->name('agenda.materi');
Route::get('/agenda/detail/{id}/dokumentasi', [AgendaController::class, 'dokumentasi'])->name('agenda.dokumentasi');
Route::get('/agenda/detail/{id}/undangan', [AgendaController::class, 'undangan'])->name('agenda.undangan');
Route::get('/agenda/detail/{id}/hadir', [AgendaController::class, 'daftarHadir'])->name('agenda.hadir');
Route::get('/agenda/undangan/{filename}', [AgendaController::class, 'viewUndangan'])
    ->name('agenda.viewUndangan');
Route::get('/agenda/daftar-hadir/{filename}', [AgendaController::class, 'viewDaftarHadir'])
    ->name('agenda.viewDaftarHadir');
Route::get('/agenda/presensi', [AgendaController::class, 'presensi'])->name('agenda.presensi');

Route::get('/etika/pelaporan', [EtikaController::class, 'pelaporan'])->name('etika.pelaporan')->middleware('throttle:5,1');
Route::get('/etika/dokumen/{filename}', [EtikaController::class, 'filePendukung'])
    ->name('etika.dokumen.view')->middleware('throttle:5,1');
Route::middleware('auth')->group(function () {
    Route::get('/etika/tindaklanjut', [EtikaController::class, 'tindaklanjut'])->name('etika.tindaklanjut');
    Route::get('/etika', [EtikaController::class, 'main'])->name('etika.main');
    Route::get('/etika/download/{file}', [EtikaController::class, 'download'])->name('etika.file.pendukung');
    Route::get('/etika/rtl/{file}', [EtikaController::class, 'fileRtl'])->name('etika.file.tindak.lanjut');
});

Route::get('/sipinter/main', [SipenelitiController::class, 'main'])->name('peneliti.main');
Route::get('/sipinter/register', [SipenelitiController::class, 'index'])->name('peneliti.register');
Route::get('/sipinter/syarat', [SipenelitiController::class, 'syarat'])->name('peneliti.syarat');
Route::get('/sipinter/tracking', [SipenelitiController::class, 'tracking'])->name('peneliti.tracking');
Route::get('/sipinter/followup/{attachment}/preview', [SipenelitiController::class, 'preview'])->name('peneliti.followup.attachment.preview');
Route::get('/sipinter/followup/{attachment}/download', [SipenelitiController::class, 'download'])->name('peneliti.followup.attachment.download');
Route::get('/sipinter/template/{id}/download', [SipenelitiController::class, 'downloadTemplate'])->name('peneliti.template.download');
Route::get('/sipinter/payment-receipt/{id}/preview', [SipenelitiController::class, 'previewPaymentReceipt'])->name('research-payment-receipt.preview');
Route::get('/sipinter/document-version/{id}/preview', [SipenelitiController::class, 'previewDocumentVersion'])->name('peneliti.document-version.preview');

Route::get('/peneliti/index', [PenelitiController::class, 'index'])->name('peneliti.dashboard');
Route::get('/peneliti/list', [PenelitiController::class, 'list'])->name('peneliti.list');
Route::get('/peneliti/{researchRequest}/show', [PenelitiController::class, 'show'])->name('research.show');
Route::get('/peneliti/ethics', [PenelitiController::class, 'ethics'])->name('peneliti.list.ethics');
Route::get('/peneliti/{researchRequest}/ethics', [PenelitiController::class, 'ethicsshow'])->name('research.show-ethics');
Route::get('/peneliti/ethic-letter/{letter}/download', [PenelitiController::class, 'downloadEthicLetter'])->name('research.ethic-letter.download');
Route::get('/peneliti/ethic-draft/{letter}/download', [PenelitiController::class, 'downloadEthicDraft'])->name('research.ethic-draft.stream');
Route::get('/peneliti/telaah/{id}/pdf', [PenelitiController::class, 'streamReviewPdf'])->name('research.review.pdf');

Route::get('/peneliti/{document}/preview', [PenelitiController::class, 'preview'])->name('research-document.preview');
Route::get('/peneliti/document-version/{id}/preview', [PenelitiController::class, 'previewDocumentVersion'])->name('research-document-version.preview');
Route::get('/peneliti/{document}/download', [PenelitiController::class, 'download'])->name('research-document.download');
Route::get('/peneliti/document-version/{id}/download', [PenelitiController::class, 'downloadDocumentVersion'])->name('research-document-version.download');
Route::get('/peneliti/payment-letter/{id}/preview', [PenelitiController::class, 'previewPaymentLetter'])->name('research-payment-letter.preview');
Route::get('/peneliti/payment-receipt/{id}/preview', [PenelitiController::class, 'previewReceipt'])->name('research-payment-receipt-verif.preview');

Route::get('/peneliti/approval-supervisor', [PenelitiController::class, 'approvalSupervisor'])->name('peneliti.approval-supervisor');

Route::get('/peneliti/master/template', [MasterPenelitianController::class, 'masterTemplate'])->name('peneliti.master.template');
Route::get('/peneliti/master/document', [MasterPenelitianController::class, 'document'])->name('peneliti.master.document');
Route::get('/peneliti/master/document/{document}/download', [MasterPenelitianController::class, 'download'])->name('master-research-document.download');
Route::get('/peneliti/master/ethic_template', [MasterPenelitianController::class, 'ethicTemplate'])->name('peneliti.master.ethic_template');
Route::get('/peneliti/master/survey', [MasterPenelitianController::class, 'survey'])->name('peneliti.master.survey');
Route::get('/peneliti/master/tarif', [MasterPenelitianController::class, 'masterTarif'])->name('peneliti.master.tarif');

Route::get('/master/unit', [MasterController::class, 'masterUnit'])->name('master.unit');
Route::get('/master/pegawai', [MasterController::class, 'masterPegawai'])->name('master.pegawai');
Route::get('/master/ruangan', [MasterController::class, 'masterRuangan'])->name('master.ruangan');
Route::get('/master/users', [MasterController::class, 'masterUsers'])->name('master.users');
Route::get('/master/logs', [MasterController::class, 'logUsers'])->name('master.logusers');

// Modul Inovasi
Route::get('/inovasi/index', [InovasiController::class, 'index'])->name('inovasi.index');
Route::get('/inovasi/daftar', [InovasiController::class, 'list'])->name('inovasi.list');
Route::get('/inovasi/periode', [InovasiController::class, 'periode'])->name('inovasi.periode');
Route::get('/inovasi/pengajuan', [InovasiController::class, 'pengajuan'])->name('inovasi.pengajuan');
Route::get('/inovasi/status', [InovasiController::class, 'status'])->name('inovasi.status');
Route::get('/inovasi/persetujuan', [InovasiController::class, 'persetujuan'])->name('inovasi.persetujuan');
Route::get('/inovasi/paparan', [InovasiController::class, 'paparan'])->name('inovasi.paparan');
Route::get('/inovasi/monitoring', [InovasiController::class, 'monitoring'])->name('inovasi.monitoring');
Route::get('/inovasi/beritaacara', [InovasiController::class, 'beritaAcara'])->name('inovasi.beritaacara');
Route::get('/inovasi/{id}/proposal', [InovasiController::class, 'showProposal'])->name('inovasi.proposal.show');
Route::get('/inovasi/{id}/file', [InovasiController::class, 'showFile'])->name('inovasi.file.show');
Route::get('/inovasi/berita-acara/{id}/print', [InovasiController::class, 'print'])
    ->name('inovasi.print.berita.acara');

Route::get('/akses/index', [AksesController::class, 'index'])->name('akses.index');
Route::get('/akses/permission', [AksesController::class, 'permission'])->name('akses.permission');
Route::get('/akses/roles', [AksesController::class, 'role'])->name('akses.roles');

// require __DIR__ . '/auth.php';
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');
