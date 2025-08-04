<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Update existing records from 'registered' to 'pending'
        DB::table('audition_registrations')
            ->where('status', 'registered')
            ->update(['status' => 'pending']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert back to 'registered' if needed
        DB::table('audition_registrations')
            ->where('status', 'pending')
            ->update(['status' => 'registered']);
    }
};
