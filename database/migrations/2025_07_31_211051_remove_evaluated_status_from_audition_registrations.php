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
        // Update any existing 'evaluated' status to 'pending'
        DB::table('audition_registrations')
            ->where('status', 'evaluated')
            ->update(['status' => 'pending']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert 'pending' back to 'evaluated' if needed
        DB::table('audition_registrations')
            ->where('status', 'pending')
            ->update(['status' => 'evaluated']);
    }
};
