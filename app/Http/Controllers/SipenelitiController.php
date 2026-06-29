<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResearchAttachments;
use Illuminate\Support\Facades\Crypt;

class SipenelitiController extends Controller
{
    public function index(Request $request)
    {
        return view('peneliti.register');
    }

    public function tracking(Request $request)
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
}
