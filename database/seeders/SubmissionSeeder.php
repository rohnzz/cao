<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Submission;
use App\Models\User;
use Carbon\Carbon;

class SubmissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get or create an admin user for evaluation
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::create([
                'name' => 'Admin User',
                'email' => 'admin@test.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]);
        }

        $submissions = [
            [
                'description' => 'Eligibility form submission for DSSC Musikero audition',
                'student_name' => 'Maria Santos',
                'student_email' => 'maria.santos@student.edu',
                'program' => 'DSSC Musikero',
                'year_level' => '2nd Year',
                'submission_type' => 'eligibility_form',
                'file_path' => 'submissions/maria_santos_eligibility.pdf',
                'status' => 'pending',
                'feedback' => null,
                'evaluator_notes' => null,
                'evaluator_id' => null,
                'submission_date' => Carbon::now()->subDays(2),
                'due_date' => Carbon::now()->addDays(3),
                'is_late' => false,
                'notified_student' => false,
                'notified_superadmin' => false,
            ],
            [
                'description' => 'Audition registration form for DSSC Teatro - Modern DT',
                'student_name' => 'Juan Dela Cruz',
                'student_email' => 'juan.delacruz@student.edu',
                'program' => 'DSSC Teatro - Modern DT',
                'year_level' => '3rd Year',
                'submission_type' => 'audition_registration_form',
                'file_path' => 'submissions/juan_delacruz_registration.pdf',
                'status' => 'reviewed',
                'feedback' => 'All requirements met. Registration approved.',
                'evaluator_notes' => 'Complete documentation provided. Ready for audition.',
                'evaluator_id' => $admin->id,
                'submission_date' => Carbon::now()->subDays(5),
                'due_date' => Carbon::now()->subDays(1),
                'is_late' => false,
                'notified_student' => true,
                'notified_superadmin' => false,
            ],
            [
                'description' => 'Eligibility form for DSSC Chorale audition',
                'student_name' => 'Ana Rodriguez',
                'student_email' => 'ana.rodriguez@student.edu',
                'program' => 'DSSC Chorale',
                'year_level' => '1st Year',
                'submission_type' => 'eligibility_form',
                'file_path' => 'submissions/ana_rodriguez_eligibility.pdf',
                'status' => 'approved',
                'feedback' => 'Eligibility confirmed. All criteria met.',
                'evaluator_notes' => 'Excellent academic standing. Ready for audition process.',
                'evaluator_id' => $admin->id,
                'submission_date' => Carbon::now()->subDays(7),
                'due_date' => Carbon::now()->subDays(2),
                'is_late' => false,
                'notified_student' => true,
                'notified_superadmin' => true,
            ],
            [
                'description' => 'Audition registration form for DSSC Teatro - Cultural DT',
                'student_name' => 'Carlos Mendoza',
                'student_email' => 'carlos.mendoza@student.edu',
                'program' => 'DSSC Teatro - Cultural DT',
                'year_level' => '4th Year',
                'submission_type' => 'audition_registration_form',
                'file_path' => 'submissions/carlos_mendoza_registration.pdf',
                'status' => 'pending',
                'feedback' => null,
                'evaluator_notes' => null,
                'evaluator_id' => null,
                'submission_date' => Carbon::now()->subDays(1),
                'due_date' => Carbon::now()->addDays(5),
                'is_late' => false,
                'notified_student' => false,
                'notified_superadmin' => false,
            ],
            [
                'description' => 'Eligibility form for DSSC Musikero audition',
                'student_name' => 'Sofia Martinez',
                'student_email' => 'sofia.martinez@student.edu',
                'program' => 'DSSC Musikero',
                'year_level' => '2nd Year',
                'submission_type' => 'eligibility_form',
                'file_path' => 'submissions/sofia_martinez_eligibility.pdf',
                'status' => 'reviewed',
                'feedback' => 'Eligibility requirements met. Some additional documents needed.',
                'evaluator_notes' => 'Good academic standing. Missing one required document.',
                'evaluator_id' => $admin->id,
                'submission_date' => Carbon::now()->subDays(3),
                'due_date' => Carbon::now()->subDays(1),
                'is_late' => true,
                'notified_student' => true,
                'notified_superadmin' => false,
            ],
        ];

        foreach ($submissions as $submission) {
            Submission::create($submission);
        }

        $this->command->info('5 student submissions have been created successfully!');
    }
} 