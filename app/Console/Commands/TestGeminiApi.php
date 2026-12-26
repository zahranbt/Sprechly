<?php

namespace App\Console\Commands;

use App\Services\GeminiService;
use Illuminate\Console\Command;

class TestGeminiApi extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ai:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Gemini API connection';

    /**
     * Execute the console command.
     */
    public function handle(GeminiService $gemini)
    {
        $this->info('Testing Gemini API connection...');

        $result = $gemini->testConnection();

        if ($result['success']) {
            $this->info('✅ ' . $result['message']);

            if (isset($result['models'])) {
                $this->newLine();
                $this->info('Available models:');
                foreach ($result['models'] as $model) {
                    $this->info('  - ' . $model);
                }
            }

            return Command::SUCCESS;
        } else {
            $this->error('❌ ' . $result['message']);

            if (isset($result['status'])) {
                $this->error('Status code: ' . $result['status']);
            }

            $this->newLine();
            $this->info('Troubleshooting tips:');
            $this->info('1. Pastikan API key valid dan tidak expired');
            $this->info('2. Cek koneksi internet');
            $this->info('3. Pastikan API key memiliki akses ke OpenAI API');
            $this->info('4. Cek quota usage di OpenAI dashboard');
            $this->info('5. Pastikan billing account sudah disetup (jika diperlukan)');

            return Command::FAILURE;
        }
    }
}