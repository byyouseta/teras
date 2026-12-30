<?php

namespace App\Http\Controllers;

use App\Models\ResearchDocument;
use App\Models\ResearchDocumentVersions;
use App\Models\ResearchEthicLetter;
use App\Models\ResearchPayment;
use App\Models\ResearchRequest;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class PenelitiController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            (new Middleware('auth'))->except(['downloadDocumentVersion']),
        ];
    }

    public function index(Request $request)
    {
        return view('peneliti.index');
    }

    public function list(Request $request)
    {
        return view('peneliti.list');
    }

    public function ethics(Request $request)
    {
        return view('peneliti.list_ethics');
    }

    public function show($id)
    {
        $researchRequest = ResearchRequest::findOrFail(Crypt::decryptString($id));

        return view(
            'peneliti.show',
            compact('researchRequest')
        );
    }

    public function ethicsshow($id)
    {
        $researchRequest = ResearchRequest::findOrFail(Crypt::decryptString($id));

        return view(
            'peneliti.show-ethics',
            compact('researchRequest')
        );
    }

    public function approvalSupervisor()
    {
        return view('peneliti.list_approval');
    }

    public function preview(ResearchDocument $document)
    {
        return response()->file(
            storage_path('app/public/' . $document->file_path)
        );
    }

    public function previewDocumentVersion($versionId)
    {
        $document = ResearchDocumentVersions::findOrFail(Crypt::decryptString($versionId));

        return response()->file(
            storage_path('app/public/' . $document->path)
        );
    }

    public function previewPaymentLetter($paymentId)
    {
        $payment = ResearchPayment::findOrFail($paymentId);

        return response()->file(
            storage_path(
                'app/public/' . $payment->letter_path
            )
        );
    }

    public function download(ResearchDocument $document)
    {
        return response()->download(
            storage_path('app/public/' . $document->file_path),
            $document->file_name
        );
    }

    public function downloadDocumentVersion($versionId)
    {
        $document = ResearchDocumentVersions::findOrFail(Crypt::decrypt($versionId));

        return response()->download(
            storage_path('app/public/' . $document->path),
            $document->original_name
        );
    }

    public function downloadEthicDraft($letterId)
    {
        $letter = ResearchEthicLetter::findOrFail(Crypt::decryptString($letterId));

        // create file pdf with Dompdf
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('peneliti.ethic-draft', compact('letter'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream('ethic-draft.pdf');
    }

    public function streamReviewPdf($id)
    {
        $researchRequest = ResearchRequest::findOrFail(Crypt::decryptString($id));

        $review = $researchRequest->reviews()
            ->with(['items', 'reviewer'])
            ->latest('id')
            ->first();

        abort_if(
            ! $review || $review->status !== 'accepted',
            404,
            'Telaah proposal belum disetujui.'
        );

        abort_if(
            blank($review->permit_letter_no),
            404,
            'Nomor surat permohonan izin penelitian belum diisi.'
        );

        $researchRequest->load('profile');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'peneliti.telaah-pdf',
            compact('researchRequest', 'review')
        )->setPaper('A4', 'portrait');

        $fileName = 'telaah-proposal-'
            . ($researchRequest->request_no ?: $researchRequest->id)
            . '.pdf';

        return $pdf->stream($fileName);
    }

    public function previewReceipt($id)
    {
        $payment = ResearchPayment::findOrFail(
            Crypt::decryptString($id)
        );

        abort_if(
            empty($payment->receipt_path) || ! Storage::disk('public')->exists($payment->receipt_path),
            404
        );

        return response()->file(
            storage_path('app/public/' . $payment->receipt_path)
        );
    }
}
