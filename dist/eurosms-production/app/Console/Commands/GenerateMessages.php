<?php

namespace App\Console\Commands;

use App\Services\MessageGenerationService;
use Illuminate\Console\Command;

class GenerateMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-messages {--limit=1 : Maximum messages to generate}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate simulated demonstration messages';

    /**
     * Execute the console command.
     */
    public function handle(MessageGenerationService $service): int
    {
        $limit = max(1, (int) $this->option('limit'));

        try {
            for ($index = 0; $index < $limit; $index++) {
                $service->generate();
            }
        } catch (\Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Generated {$limit} demonstration message(s).");

        return self::SUCCESS;
    }
}
