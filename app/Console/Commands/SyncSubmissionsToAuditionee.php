<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Submission;
use App\Models\Auditionee;
use App\Models\User;
use Carbon\Carbon;

class SyncSubmissionsToAuditionee extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:submissions-to-auditionee {--force : Force sync even if auditionee records already exist}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync submission status to auditionee records system';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting submission status to auditionee sync...');

        $submissions = Submission::where('submission_type', 'audition_registration_form')->get();
        $syncedCount = 0;
        $skippedCount = 0;

        foreach ($submissions as $submission) {
            // Find auditionee based on submission data
            $auditionee = Auditionee::where('email', $submission->student_email)
                ->where('club', $submission->club)
                ->first();
            
            if (!$auditionee) {
                $this->warn("Skipping {$submission->student_name} - auditionee not found");
                $skippedCount++;
                continue;
            }

            // Only update status - preserve all other details in auditionee records
            $newStatus = $this->mapSubmissionStatusToAuditioneeStatus($submission->status);

            $auditionee->update([
                'status' => $newStatus
            ]);
            $this->info("Updated auditionee status for {$submission->student_name}");

            $syncedCount++;
        }

        $this->command->info("Submission status sync completed! Synced: {$syncedCount} records, Skipped: {$skippedCount} records");
    }

    /**
     * Map submission status to auditionee status
     */
    private function mapSubmissionStatusToAuditioneeStatus($submissionStatus)
    {
        return match($submissionStatus) {
            'pending' => 'registered',
            'reviewed' => 'registered',
            'approved' => 'approved',
            'rejected' => 'rejected',
            default => 'registered'
        };
    }
}
