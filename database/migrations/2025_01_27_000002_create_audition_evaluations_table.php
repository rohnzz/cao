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
        Schema::create('audition_evaluations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('audition_registration_id');
            $table->unsignedBigInteger('evaluator_id'); // User who evaluated
            $table->integer('technical_score')->nullable(); // 1-10
            $table->integer('performance_score')->nullable(); // 1-10
            $table->integer('attitude_score')->nullable(); // 1-10
            $table->integer('overall_score')->nullable(); // Calculated average
            $table->text('technical_feedback')->nullable();
            $table->text('performance_feedback')->nullable();
            $table->text('attitude_feedback')->nullable();
            $table->text('overall_feedback')->nullable();
            $table->enum('recommendation', ['approve', 'reject', 'pending_approval'])->nullable();
            $table->timestamps();

            $table->foreign('audition_registration_id')->references('id')->on('audition_registrations')->onDelete('cascade');
            $table->foreign('evaluator_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('audition_evaluations');
    }
}; 