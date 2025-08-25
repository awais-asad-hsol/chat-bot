<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redis;
use App\Models\Faq;

class FaqOllamaService
{
    protected string $embedModel = 'phi3';

    /**
     * Embed all FAQs and store in Redis if not already embedded
     */
    public function embedAllFaqs(): void
    {
        $faqs = Faq::all();

        foreach ($faqs as $faq) {
            $key = "faq:ollama:embedding:{$faq->id}";

            if (!Redis::exists($key)) {
                $res = Http::timeout(60) // 60s instead of default 10s
                ->post('http://localhost:11434/api/embeddings', [
                    'model' => $this->embedModel,
                    'input' => $faq->question,
                ]);

                $embedding = $res->json()['embedding'] ?? null;

                if ($embedding) {
                    Redis::set($key, json_encode($embedding));
                }
            }
        }
    }

    /**
     * Search nearest FAQ from Redis
     */
    public function searchSimilar(string $question): string
    {
        $res = Http::timeout(60) // 60s instead of default 10s
        ->post('http://localhost:11434/api/embeddings', [
            'model' => $this->embedModel,
            'input' => $question,
        ]);

        $questionVector = $res->json()['embedding'] ?? null;

        if (!$questionVector) {
            return "No embedding generated for query.";
        }

        // Simplified: in real case use RediSearch FT.SEARCH for vector similarity
        $closestFaq = null;
        $minDistance = PHP_FLOAT_MAX;

        $faqs = Faq::all();
        foreach ($faqs as $faq) {
            $faqVector = json_decode(Redis::get("faq:ollama:embedding:{$faq->id}"), true);
            if ($faqVector) {
                $distance = $this->cosineDistance($questionVector, $faqVector);
                if ($distance < $minDistance) {
                    $minDistance = $distance;
                    $closestFaq = $faq;
                }
            }
        }

        return $closestFaq?->answer ?? "No FAQ found.";
    }

    private function cosineDistance(array $a, array $b): float
    {
        $dot = $normA = $normB = 0.0;
        for ($i = 0; $i < count($a); $i++) {
            $dot += $a[$i] * $b[$i];
            $normA += $a[$i] ** 2;
            $normB += $b[$i] ** 2;
        }
        return 1 - ($dot / (sqrt($normA) * sqrt($normB)));
    }
}
