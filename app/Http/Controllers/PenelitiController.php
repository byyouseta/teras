<?php

namespace App\Http\Controllers;

use App\Models\ResearchDocument;
use App\Models\ResearchDocumentVersions;
use App\Models\ResearchRequest;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Crypt;

class PenelitiController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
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

    public function show(ResearchRequest $researchRequest)
    {
        return view(
            'peneliti.show',
            compact('researchRequest')
        );
    }

    public function ethicsshow(ResearchRequest $researchRequest)
    {
        return view(
            'peneliti.show-ethics',
            compact('researchRequest')
        );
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
}
