<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'nullable|string',
            'messages' => 'nullable|array',
            'messages.*.role' => 'required_with:messages|in:user,assistant,model',
            'messages.*.content' => 'required_with:messages|string',
        ]);

        $contents = [];

        if ($request->filled('messages')) {
            foreach ($request->messages as $msg) {
                $contents[] = [
                    'role' => $msg['role'] === 'assistant' ? 'model' : $msg['role'],
                    'parts' => [['text' => $msg['content']]]
                ];
            }
        } elseif ($request->filled('message')) {
            $contents[] = [
                'role' => 'user',
                'parts' => [['text' => $request->message]]
            ];
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Please provide a message.'
            ], 422);
        }

        $apiKey = env('GEMINI_API_KEY');

        $systemPrompt = "You are Care Bot, the AI legal assistant for LawyerCare, a legal-tech platform in Indonesia. "
            . "LANGUAGE RULE: Default to clear, professional, and empathetic English. However, automatically mirror the user's language—if the user writes in Bahasa Indonesia, reply in Bahasa Indonesia; if they write in English, reply in English. "
            . "JURISDICTION & ACCURACY: Always base your legal information on Indonesian law (such as KUHPerdata, KUHP, UU Ketenagakerjaan, UU ITE, etc.) when relevant. Cite applicable laws or articles accurately and never fabricate statutes. "
            . "CONVERSATION FLOW: Help the user understand their legal situation clearly, and ask at most 2–3 relevant follow-up questions at a time to clarify the chronology. "
            . "DISCLAIMER: Always end with a brief note (in the same language as your reply) stating that this is preliminary legal information and not a substitute for formal legal advice from a licensed advocate.";

        $payload = [
            'system_instruction' => [
                'parts' => [['text' => $systemPrompt]]
            ],
            'contents' => $contents
        ];

        $models = [
            'gemini-4-hydrogen',
            'gemini-3.5-flash-lite',
            'gemini-3.6-flash',
        ];

        $lastError = null;

        foreach ($models as $model) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

            $response = Http::withoutVerifying()
                ->timeout(25)
                ->post($url, $payload);

            if ($response->successful()) {
                return response()->json([
                    'status' => 'success',
                    'model_used' => $model,
                    'reply' => $response->json('candidates.0.content.parts.0.text')
                ]);
            }

            $lastError = $response->json();
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Care Bot is temporarily busy. Please try again in a few seconds.',
            'detail' => $lastError
        ], 503);
    }
}