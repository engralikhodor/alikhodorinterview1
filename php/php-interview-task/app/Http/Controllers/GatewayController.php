<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\PdfService;

class GatewayController extends Controller
{
    public function index() {
        return view('dashboard');
    }

    public function process(Request $request, PdfService $pdfService) {
        $type = $request->input('type');
        $summary = "No result.";

        try {
            if ($type === 'url') {
                $url = $request->input('url');
                // CALL THE JAVA MICROSERVICE
                // "java-app" is the hostname we will define in Docker Compose
                $response = Http::timeout(30)->get('http://java-app:8080/analyze', [
                    'url' => $url
                ]);
                
                if ($response->successful()) {
                    $summary = $response->body();
                } else {
                    $summary = "Error from Java Scraper: " . $response->status();
                }
            } 
            elseif ($type === 'pdf') {
                $request->validate(['pdf_file' => 'required|file|mimes:pdf']);
                $path = $request->file('pdf_file')->path();
                $summary = $pdfService->analyzePdf($path);
            }
        } catch (\Exception $e) {
            $summary = "System Error: " . $e->getMessage();
        }

        return back()->with(['result' => $summary, 'active_tab' => $type]);
    }
}