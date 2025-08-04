<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('audition_registrations', function (Blueprint $table) {
            // Add club field after program
            $table->string('club')->nullable()->after('program');
            
            // Update program field to default to BSIT
            $table->string('program')->default('BSIT')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('audition_registrations', function (Blueprint $table) {
            $table->dropColumn('club');
            $table->string('program')->change(); // Remove default
        });
    }
};
