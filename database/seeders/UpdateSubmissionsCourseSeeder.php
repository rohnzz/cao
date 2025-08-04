<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Submission;

class UpdateSubmissionsCourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update all existing submissions to have BSIT as default course
        Submission::whereNull('course')->update(['course' => 'BSIT']);
        
        $this->command->info('Updated existing submissions with default course: BSIT');
    }
}
