<?php

namespace App\Http\Controllers;

use App\Models\MasterResearchDocuments;
use App\Models\ResearchAttachments;
use App\Models\ResearchDocument;
use App\Models\ResearchPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class SipenelitiController extends Controller
{
    public function index()
    {
        return view('peneliti.register');
    }

    public function main()
    {
        return view('peneliti.main');
    }

    public function syarat()
    {
        return view('peneliti.syarat');
    }

    public function tracking()
    {
        return view('peneliti.tracking');
    }

    public function preview(ResearchAttachments $attachment)
    {
        return response()->file(
            storage_path(
                'app/public/' . $attachment->path
            )
        );
    }

    public function previewDocumentVersion($versionId)
    {
        $document = ResearchDocument::findOrFail(Crypt::decryptString($versionId));

        // cek apakah file nya ada jika ada dikembalikan jika tidak ada notif file not found
        if (! file_exists(storage_path('app/public/' . $document->file_path))) {
            return response()->json(['message' => 'File not found'], 404);
        }

        return response()->file(
            storage_path('app/public/' . $document->file_path)
        );
    }

    public function download(string $id)
    {
        $attachment = ResearchAttachments::findOrFail(
            Crypt::decryptString($id)
        );

        return response()->download(
            storage_path('app/public/' . $attachment->path),
            $attachment->original_name
        );
    }

    public function previewPaymentReceipt($paymentId)
    {
        $payment = ResearchPayment::findOrFail($paymentId);

        return response()->file(
            storage_path(
                'app/public/' . $payment->receipt_path
            )
        );
    }

    public function downloadTemplate(string $id)
    {
        $document = MasterResearchDocuments::findOrFail(Crypt::decryptString($id));

        if (!$document->template_path) {
            return redirect()->back()->with('error', 'Template tidak ditemukan');
        }

        $path = storage_path('app/public/' . $document->template_path);
        $extension = pathinfo($document->template_path, PATHINFO_EXTENSION);

        return response()->download(
            $path,
            $document->name . '.' . $extension
        );
    }
}
