<?php

namespace App\Console\Commands;

use App\Services\PublicApiService;
use Illuminate\Console\Command;

class SyncSkillCategories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'skills:sync-categories';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync skill categories from public API and discover new ones';

    /**
     * Execute the console command.
     */
    public function handle(PublicApiService $apiService): int
    {
        $this->info('Fetching categories from Public APIs...');
        
        try {
            $newCategories = $apiService->fetchAndSyncCategories();
            
            if (empty($newCategories)) {
                $this->info('No new categories found. All categories are up to date.');
                return Command::SUCCESS;
            }
            
            $this->info('Found ' . count($newCategories) . ' new categories:');
            
            foreach ($newCategories as $category) {
                $this->line("  - {$category}");
            }
            
            $this->newLine();
            $this->success('Categories synced successfully!');
            $this->comment('These categories are now available when creating new skills.');
            
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Failed to sync categories: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}

