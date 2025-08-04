<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Auditionee;
use Carbon\Carbon;

class AuditioneeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $auditionees = [
            [
                'name' => 'Maria Santos',
                'email' => 'maria.santos@student.edu',
                'institute' => 'DSSC Main Campus',
                'phone' => '09123456789',
                'program' => 'DSSC Musikero',
                'year_level' => '2nd Year',
                'gender' => 'female',
                'audition_details' => 'Piano and vocal audition',
                'previous_experience' => '2 years piano lessons, school choir member',
                'status' => 'pending',
                'notes' => 'Ready for audition',
            ],
            [
                'name' => 'Juan Dela Cruz',
                'email' => 'juan.delacruz@student.edu',
                'institute' => 'DSSC Main Campus',
                'phone' => '09123456788',
                'program' => 'DSSC Teatro - Modern DT',
                'year_level' => '3rd Year',
                'gender' => 'male',
                'audition_details' => 'Modern dance and theater performance',
                'previous_experience' => 'Dance team captain, theater club member',
                'status' => 'approved',
                'notes' => 'Excellent performance, approved for advanced level',
            ],
            [
                'name' => 'Ana Rodriguez',
                'email' => 'ana.rodriguez@student.edu',
                'institute' => 'DSSC Main Campus',
                'phone' => '09123456787',
                'program' => 'DSSC Chorale',
                'year_level' => '1st Year',
                'gender' => 'female',
                'audition_details' => 'Vocal audition for choir',
                'previous_experience' => 'Church choir member, music theory background',
                'status' => 'pending',
                'notes' => 'Good vocal range, needs more practice',
            ],
            [
                'name' => 'Carlos Mendoza',
                'email' => 'carlos.mendoza@student.edu',
                'institute' => 'DSSC Main Campus',
                'phone' => '09123456786',
                'program' => 'DSSC Teatro - Cultural DT',
                'year_level' => '4th Year',
                'gender' => 'male',
                'audition_details' => 'Cultural dance and traditional theater',
                'previous_experience' => 'Cultural dance group leader, traditional theater experience',
                'status' => 'rejected',
                'notes' => 'Does not meet minimum requirements',
            ],
        ];

        foreach ($auditionees as $auditioneeData) {
            Auditionee::create($auditioneeData);
        }

        $this->command->info('Auditionee Seeder completed!');
    }
}
