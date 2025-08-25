<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;
use App\Models\Faq;
use Illuminate\Support\Facades\Redis;

class FaqEmbeddingService
{
    public function embedAllFaqs()
    {
        $faqs = Faq::all();

        foreach ($faqs as $faq) {
            $vector = Redis::get("faq:embedding:{$faq->id}");
            if (!$vector) {
                $response = OpenAI::embeddings()->create([
                    'model' => 'text-embedding-3-small',
                    'input' => $faq->question . " " . $faq->answer,
                ]);

                $embedding = $response->embeddings[0]->embedding;

                Redis::set("faq:embedding:{$faq->id}", json_encode($embedding));
            }
        }
    }
}
