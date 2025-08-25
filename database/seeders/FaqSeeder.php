<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('faqs')->insert([
            [
                'question' => 'How can I reset my password?',
                'answer'   => 'Go to settings, click "Forgot password", and follow the instructions.',
            ],
            [
                'question' => 'What is your refund policy?',
                'answer'   => 'Refunds are available within 14 days of purchase if you are not satisfied.',
            ],
            [
                'question' => 'How do I contact support?',
                'answer'   => 'You can reach us via the support form or email support@example.com.',
            ],
        ]);
    }
}
