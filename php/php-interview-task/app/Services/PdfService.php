<?php

namespace App\Services;

use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\Log;
use OpenAI;
use GuzzleHttp\Client as GuzzleClient;

class PdfService
{
    protected $parser;
    protected $openai;

    public function __construct()
    {
        $this->parser = new Parser();

        // custom Guzzle client that ignores SSL errors
        $this->openai = OpenAI::factory()
            ->withApiKey(env('OPENAI_API_KEY'))
            ->withHttpClient(new GuzzleClient(['verify' => false]))
            ->make();
    }

    public function analyzePdf(string $filePath)
    {
        try {
            // Extract Text
            $pdf = $this->parser->parseFile($filePath);
            $text = $pdf->getText();

            // Clean Up: Remove extra whitespace/newlines to save tokens
            $cleanText = preg_replace('/\s+/', ' ', $text);
            $cleanText = trim($cleanText);

            if (strlen($cleanText) < 50) {
                return "Error: The PDF appears to be empty or image-based (OCR required).";
            }

            // Limit Context (First 10,000 chars for the summary)
            $preview = substr($cleanText, 0, 10000);

            // Send to AI
            $response = $this->openai->chat()->create([
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a Senior Analyst. Summarize the key risks and opportunities in this document.'],
                    ['role' => 'user', 'content' => $preview],
                ],
            ]);

            return $response->choices[0]->message->content;
        } catch (\Exception $e) {
            return "Error processing PDF: " . $e->getMessage();
        }
    }
}
