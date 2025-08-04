<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Auditionee;

class UpdateAuditioneesCourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update all existing auditionees to have BSIT as default course
        Auditionee::whereNull('course')->update(['course' => 'BSIT']);
        
        $this->command->info('Updated existing auditionees with default course: BSIT');
    }
}
