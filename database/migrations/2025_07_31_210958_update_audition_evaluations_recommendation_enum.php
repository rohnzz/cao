<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, update existing 'conditional' values to 'pending_approval'
        DB::table('audition_evaluations')
            ->where('recommendation', 'conditional')
            ->update(['recommendation' => 'pending_approval']);

        // Then update the enum column for PostgreSQL
        DB::statement("ALTER TABLE audition_evaluations ALTER COLUMN recommendation TYPE VARCHAR(20)");
        DB::statement("ALTER TABLE audition_evaluations ADD CONSTRAINT check_recommendation CHECK (recommendation IN ('approve', 'reject', 'pending_approval'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert 'pending_approval' back to 'conditional'
        DB::table('audition_evaluations')
            ->where('recommendation', 'pending_approval')
            ->update(['recommendation' => 'conditional']);

        // Revert the enum column for PostgreSQL
        DB::statement("ALTER TABLE audition_evaluations DROP CONSTRAINT IF EXISTS check_recommendation");
        DB::statement("ALTER TABLE audition_evaluations ALTER COLUMN recommendation TYPE VARCHAR(20)");
        DB::statement("ALTER TABLE audition_evaluations ADD CONSTRAINT check_recommendation CHECK (recommendation IN ('approve', 'reject', 'conditional'))");
    }
};
