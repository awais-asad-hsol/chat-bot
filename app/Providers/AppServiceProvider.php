<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\FaqEmbeddingService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    // public function boot(FaqEmbeddingService $faqEmbeddingService): void
    // {
    //     if (app()->runningInConsole() === false) {
    //         $faqEmbeddingService->embedAllFaqs();
    //     }
    // }

    public function boot(\App\Services\FaqOllamaService $faqService): void
    {
        $faqService->embedAllFaqs();
    }
}
