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
        Schema::table('submissions', function (Blueprint $table) {
            // Rename program to club
            $table->renameColumn('program', 'club');
            
            // Add course column with enum values (nullable initially)
            $table->enum('course', ['BSIT', 'BSED', 'BSAB', 'BSIS'])->nullable()->after('club');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            // Drop course column
            $table->dropColumn('course');
            
            // Rename club back to program
            $table->renameColumn('club', 'program');
        });
    }
};
