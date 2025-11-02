<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiAiService
{
    public function generateReply(string $prompt): ?string
    {
        $apiKey = config('services.gemini.key') ?? env('GEMINI_API_KEY');
        $model = env('GEMINI_MODEL', 'gemini-1.5-flash');
        $base = env('GEMINI_API_BASE', 'https://generativelanguage.googleapis.com/v1beta');

        if (!$apiKey) {
            return null;
        }

        $url = rtrim($base, '/') . '/models/' . $model . ':generateContent?key=' . $apiKey;

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => "You are a helpful customer support bot. Reply briefly and politely.\nGuest: " . $prompt],
                    ],
                ],
            ],
        ];

        $response = Http::acceptJson()->post($url, $payload);

        if (!$response->ok()) {
            return null;
        }

        $data = $response->json();
        // Parse basic text content from Gemini response
        $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
        return $text ? trim($text) : null;
    }
}