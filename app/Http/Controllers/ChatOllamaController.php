<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\FaqOllamaService;

class ChatOllamaController extends Controller
{
    protected $faqService;

    public function __construct(FaqOllamaService $faqService)
    {
        $this->faqService = $faqService;
    }

    public function chat(Request $request)
    {
        $question = $request->input('message');
        if (!$question) {
            return response()->json(['answer' => '⚠️ No question provided.']);
        }

        // 1. Search FAQ via embeddings
        $context = $this->faqService->searchSimilar($question);

        // 2. Ask Ollama with context
        $chatRes = Http::timeout(60) // 60s instead of default 10s
        ->post('http://localhost:11434/v1/chat/completions', [
            'model' => 'phi3',
            'messages' => [
                ['role' => 'system', 'content' => 'You are a helpful FAQ assistant. Use context if relevant.'],
                ['role' => 'user', 'content' => "Question: {$question}\nContext: {$context}"],
            ],
        ]);

        $answer = $chatRes->json()['choices'][0]['message']['content'] ?? '⚠️ No reply from Ollama';

        return response()->json(['answer' => $answer]);
    }
}
