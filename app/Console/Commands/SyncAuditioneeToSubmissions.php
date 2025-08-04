<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Auditionee;
use App\Models\Submission;
use App\Models\User;
use Carbon\Carbon;

class SyncAuditioneeToSubmissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:auditionee-to-submissions {--force : Force sync even if submissions already exist}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync auditionee status to submissions system';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting auditionee status to submissions sync...');

        $auditionees = Auditionee::all();
        $syncedCount = 0;
        $skippedCount = 0;

        foreach ($auditionees as $auditionee) {
            // Check if submission already exists for this auditionee
            $existingSubmission = Submission::where('student_name', $auditionee->name)
                ->where('student_email', $auditionee->email)
                ->where('program', $auditionee->program)
                ->first();

            if ($existingSubmission && !$this->option('force')) {
                $this->warn("Skipping {$auditionee->name} - submission already exists");
                $skippedCount++;
                continue;
            }

            // Only sync status - keep all other details in auditionee records
            $submissionData = [
                'description' => "Status sync from auditionee record - Institute: {$auditionee->institute}, Year: {$auditionee->year_level}, Gender: {$auditionee->gender}",
                'student_name' => $auditionee->name,
                'student_email' => $auditionee->email,
                'program' => $auditionee->program,
                'year_level' => $auditionee->year_level,
                'submission_type' => 'audition_registration_form',
                'file_path' => null,
                'status' => $this->mapAuditioneeStatusToSubmissionStatus($auditionee->status),
                'feedback' => null,
                'evaluator_notes' => null,
                'evaluator_id' => null,
                'submission_date' => $auditionee->created_at,
                'due_date' => $auditionee->created_at->addDays(7),
                'is_late' => false,
                'notified_student' => false,
                'notified_superadmin' => false,
            ];

            if ($existingSubmission && $this->option('force')) {
                $existingSubmission->update($submissionData);
                $this->info("Updated submission status for {$auditionee->name}");
            } else {
                Submission::create($submissionData);
                $this->info("Created submission with status sync for {$auditionee->name}");
            }

            $syncedCount++;
        }

        $this->command->info("Auditionee status sync completed! Synced: {$syncedCount} records, Skipped: {$skippedCount} records");
    }

    /**
     * Map auditionee status to submission status
     */
    private function mapAuditioneeStatusToSubmissionStatus($auditioneeStatus)
    {
        return match($auditioneeStatus) {
            'registered' => 'pending',
            'approved' => 'approved',
            'rejected' => 'rejected',
            default => 'pending'
        };
    }
}
