<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('audition_registrations', function (Blueprint $table) {
            $table->date('audition_date')->nullable()->after('previous_experience');
            $table->time('audition_time')->nullable()->after('audition_date');
            $table->string('venue')->nullable()->after('audition_time');
            $table->text('requirements')->nullable()->after('venue');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('audition_registrations', function (Blueprint $table) {
            $table->dropColumn(['audition_date', 'audition_time', 'venue', 'requirements']);
        });
    }
};
