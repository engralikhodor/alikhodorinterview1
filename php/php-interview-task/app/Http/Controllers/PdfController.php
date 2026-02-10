<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PdfService;

class PdfController extends Controller
{
    public function show()
    {
        return view('upload');
    }

    public function upload(Request $request, PdfService $pdfService)
    {
        // validate
        $request->validate([
            'document' => 'required|mimes:pdf|max:10000', // Max 10MB
        ]);

        // Save Temporary File
        $file = $request->file('document');
        $path = $file->path();

        // Process
        $summary = $pdfService->analyzePdf($path);

        // Return Result
        return back()->with('summary', $summary);
    }
}