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
        Schema::table('qualified_list_items', function (Blueprint $table) {
            // Rename the column
            $table->renameColumn('audition_registration_id', 'auditionee_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qualified_list_items', function (Blueprint $table) {
            // Rename the column back
            $table->renameColumn('auditionee_id', 'audition_registration_id');
        });
    }
};
