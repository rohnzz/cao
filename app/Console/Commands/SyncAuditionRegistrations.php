<?php

namespace App\Console\Commands;

use App\Models\AuditionRegistration;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncAuditionRegistrations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auditions:sync {--force : Force sync without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync all audition registration data to ensure consistency';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        if (!$this->option('force')) {
            if (!$this->confirm('This will sync all audition registration data. Do you wish to continue?')) {
                $this->info('Operation cancelled.');
                return Command::SUCCESS;
            }
        }

        $this->info('Starting audition registration data synchronization...');
        
        $registrations = AuditionRegistration::with(['user', 'evaluations'])->get();
        $totalCount = $registrations->count();
        $syncedCount = 0;
        $errorCount = 0;

        $this->output->progressStart($totalCount);

        foreach ($registrations as $registration) {
            try {
                $registration->syncData();
                $syncedCount++;
                $this->output->progressAdvance();
            } catch (\Exception $e) {
                $errorCount++;
                Log::error('Failed to sync registration ' . $registration->id . ': ' . $e->getMessage());
                $this->output->progressAdvance();
            }
        }

        $this->output->progressFinish();

        $this->info("Synchronization completed!");
        $this->info("Total records processed: {$totalCount}");
        $this->info("Successfully synced: {$syncedCount}");
        
        if ($errorCount > 0) {
            $this->warn("Failed to sync: {$errorCount} records");
            $this->info("Check the logs for detailed error information.");
        }

        return Command::SUCCESS;
    }
}
