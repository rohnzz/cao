<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AuditionRegistration;
use App\Models\User;
use Carbon\Carbon;

class AuditionRegistrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create admin user for evaluator
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]);
        }

        // Create test users for audition registrations
        $users = [
            [
                'name' => 'Maria Santos',
                'email' => 'maria.santos@student.edu',
                'password' => bcrypt('password'),
                'role' => 'student',
            ],
            [
                'name' => 'Juan Dela Cruz',
                'email' => 'juan.delacruz@student.edu',
                'password' => bcrypt('password'),
                'role' => 'student',
            ],
            [
                'name' => 'Ana Rodriguez',
                'email' => 'ana.rodriguez@student.edu',
                'password' => bcrypt('password'),
                'role' => 'student',
            ],
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );

            // Create audition registration for each user
            AuditionRegistration::create([
                'user_id' => $user->id,
                'program' => 'DSSC Musikero',
                'year_level' => '2nd Year',
                'gender' => 'female',
                'document_status' => 'pending',
                'audition_details' => 'Piano and vocal audition',
                'contact_number' => '09123456789',
                'emergency_contact' => 'Mother: 09123456788',
                'previous_experience' => '2 years piano lessons, school choir member',
                'status' => 'pending',
                'final_notes' => null,
                'approved_by' => null,
                'approved_at' => null,
                'audition_date' => Carbon::now()->addDays(7),
                'audition_time' => '09:00:00',
                'venue' => 'Music Room 101',
                'requirements' => 'Piano piece, vocal piece, theory test',
                'locked_by' => null,
                'locked_at' => null,
                'overall_score' => null,
            ]);
        }

        // Create one more with different status
        $user4 = User::firstOrCreate(
            ['email' => 'carlos.mendoza@student.edu'],
            [
                'name' => 'Carlos Mendoza',
                'email' => 'carlos.mendoza@student.edu',
                'password' => bcrypt('password'),
                'role' => 'student',
            ]
        );

        AuditionRegistration::create([
            'user_id' => $user4->id,
            'program' => 'DSSC Teatro - Modern DT',
            'year_level' => '3rd Year',
            'gender' => 'male',
            'document_status' => 'approved',
            'audition_details' => 'Modern dance and theater performance',
            'contact_number' => '09123456787',
            'emergency_contact' => 'Father: 09123456786',
            'previous_experience' => 'Dance team captain, theater club member',
            'status' => 'approved',
            'final_notes' => 'Excellent performance, approved for advanced level',
            'approved_by' => $admin->id,
            'approved_at' => Carbon::now()->subDays(2),
            'audition_date' => Carbon::now()->subDays(3),
            'audition_time' => '14:00:00',
            'venue' => 'Dance Studio A',
            'requirements' => 'Dance routine, monologue, improvisation',
            'locked_by' => null,
            'locked_at' => null,
            'overall_score' => 85,
        ]);

        $this->command->info('Audition Registration Seeder completed!');
    }
}
