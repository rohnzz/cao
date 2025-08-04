<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Auditionee;
use App\Models\Submission;
use App\Models\User;
use Carbon\Carbon;

class SyncAuditioneeSubmissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:auditionee-submissions 
                            {direction : Direction of sync (to-submissions, to-auditionee, both)}
                            {--force : Force sync even if records already exist}
                            {--dry-run : Show what would be synced without actually doing it}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync status between auditionee records and submissions system';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $direction = $this->argument('direction');
        $force = $this->option('force');
        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->info('DRY RUN MODE - No changes will be made');
        }

        switch ($direction) {
            case 'to-submissions':
                $this->syncAuditioneeToSubmissions($force, $dryRun);
                break;
            case 'to-auditionee':
                $this->syncSubmissionsToAuditionee($force, $dryRun);
                break;
            case 'both':
                $this->syncAuditioneeToSubmissions($force, $dryRun);
                $this->syncSubmissionsToAuditionee($force, $dryRun);
                break;
            default:
                $this->error('Invalid direction. Use: to-submissions, to-auditionee, or both');
                return 1;
        }

        return 0;
    }

    /**
     * Sync auditionee records to submissions (status only)
     */
    private function syncAuditioneeToSubmissions($force, $dryRun)
    {
        $this->info('Syncing auditionee status to submissions...');

        $auditionees = Auditionee::all();
        $syncedCount = 0;
        $skippedCount = 0;

        foreach ($auditionees as $auditionee) {
            // Check if submission already exists for this auditionee
            $existingSubmission = Submission::where('student_name', $auditionee->name)
                ->where('student_email', $auditionee->email)
                ->where('program', $auditionee->program)
                ->first();

            if ($existingSubmission && !$force) {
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

            if ($dryRun) {
                $this->info("Would sync status for {$auditionee->name} (Auditionee: {$auditionee->status} → Submission: {$submissionData['status']})");
            } else {
                if ($existingSubmission && $force) {
                    $existingSubmission->update($submissionData);
                    $this->info("Updated submission status for {$auditionee->name}");
                } else {
                    Submission::create($submissionData);
                    $this->info("Created submission with status sync for {$auditionee->name}");
                }
            }

            $syncedCount++;
        }

        $this->info("Auditionee to Submissions status sync completed!");
        $this->info("Synced: {$syncedCount} records");
        $this->info("Skipped: {$skippedCount} records");
    }

    /**
     * Sync submissions to auditionee records (status only)
     */
    private function syncSubmissionsToAuditionee($force, $dryRun)
    {
        $this->info('Syncing submission status to auditionee records...');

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

            if ($dryRun) {
                $this->info("Would sync status for {$submission->student_name} (Submission: {$submission->status} → Auditionee: {$newStatus})");
            } else {
                $auditionee->update([
                    'status' => $newStatus
                ]);
                $this->info("Updated auditionee status for {$submission->student_name}");
            }

            $syncedCount++;
        }

        $this->info("Submissions to Auditionee status sync completed!");
        $this->info("Synced: {$syncedCount} records");
        $this->info("Skipped: {$skippedCount} records");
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
