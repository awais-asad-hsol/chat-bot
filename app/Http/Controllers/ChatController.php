<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OpenAI\Laravel\Facades\OpenAI;
use Illuminate\Support\Facades\Redis;
use App\Models\Faq;

class ChatController extends Controller
{
    // public function chat(Request $request)
    // {
    //     $question = $request->input('message');

    //     if (!$question) {
    //         return response()->json(['answer' => '⚠️ No question provided.']);
    //     }

    //     // ChatController.php
    //     return response()->json([
    //         'answer' => "This is a test reply (no OpenAI). Your question was: $question"
    //     ]);

    //     // 1. Embed user question
    //     $embeddingResponse = OpenAI::embeddings()->create([
    //         'model' => 'text-embedding-3-small',
    //         'input' => $question,
    //     ]);
    //     $queryVector = $embeddingResponse->embeddings[0]->embedding;

    //     // 2. Search Redis for closest FAQ
    //     $faqs = Faq::all(); // fallback if no Redis
    //     $bestMatch = null;
    //     $bestScore = -INF;

    //     foreach ($faqs as $faq) {
    //         $storedVector = json_decode(Redis::get("faq:embedding:{$faq->id}"), true);
    //         if ($storedVector) {
    //             $score = $this->cosineSimilarity($queryVector, $storedVector);
    //             if ($score > $bestScore) {
    //                 $bestScore = $score;
    //                 $bestMatch = $faq;
    //             }
    //         }
    //     }

    //     if (!$bestMatch) {
    //         return response()->json(['answer' => "Sorry, I couldn’t find an answer."]);
    //     }

    //     // 3. Send best match FAQ to GPT for nice reply
    //     $gptResponse = OpenAI::chat()->create([
    //         'model' => 'gpt-4o-mini',
    //         'messages' => [
    //             ['role' => 'system', 'content' => 'You are a helpful FAQ assistant. Answer clearly.'],
    //             ['role' => 'user', 'content' => "User question: $question\n\nFAQ answer: {$bestMatch->answer}"],
    //         ],
    //     ]);

    //     $answer = $gptResponse->choices[0]->message->content;

    //     return response()->json(['answer' => $answer]);
    // }
    public function chat(Request $request)
    {
        $question = $request->input('message');

        if (!$question) {
            return response()->json(['answer' => '⚠️ No question provided.']);
        }

        // 👉 Mock response instead of OpenAI
        $mockAnswers = [
            "reset password" => "To reset your password, go to settings → Forgot Password.",
            "pricing"        => "Our pricing plans start at $10/month.",
            "support"        => "You can reach support at support@example.com.",
        ];

        $answer = "Sorry, I don't have an answer for that yet. (Mock bot reply)";

        foreach ($mockAnswers as $keyword => $mock) {
            if (stripos($question, $keyword) !== false) {
                $answer = $mock;
                break;
            }
        }

        return response()->json(['answer' => $answer]);
    }

    private function cosineSimilarity($a, $b)
    {
        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;
        foreach ($a as $i => $val) {
            $dot += $val * $b[$i];
            $normA += $val * $val;
            $normB += $b[$i] * $b[$i];
        }
        return $dot / (sqrt($normA) * sqrt($normB));
    }
}
