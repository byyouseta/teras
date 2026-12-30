<?php

namespace App\Http\Controllers;

use App\Models\MasterResearchDocuments;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Crypt;

class MasterPenelitianController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            (new Middleware('auth'))->except(['download']),
        ];
    }

    public function masterTemplate()
    {
        return view('peneliti.master_template');
    }

    public function masterTarif()
    {
        return view('peneliti.master_tarif');
    }

    public function document()
    {
        return view('peneliti.master_document');
    }

    public function survey()
    {
        return view('peneliti.master_survei');
    }

    public function download($id)
    {
        $document = MasterResearchDocuments::findOrFail(Crypt::decrypt($id));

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

    public function ethicTemplate()
    {
        return view('peneliti.master_ethic_template');
    }
}
