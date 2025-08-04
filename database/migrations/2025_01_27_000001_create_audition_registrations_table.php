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
        Schema::create('audition_registrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('program'); // Program filter
            $table->string('year_level'); // Year Level filter
            $table->enum('gender', ['male', 'female', 'other']); // Gender filter
            $table->string('document_status')->default('pending'); // Document Status filter
            $table->text('audition_details')->nullable();
            $table->string('contact_number');
            $table->string('emergency_contact')->nullable();
            $table->text('previous_experience')->nullable();
            $table->string('status')->default('pending'); // pending, evaluated, approved, rejected
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('audition_registrations');
    }
}; 