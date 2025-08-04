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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('student_name');
            $table->string('student_email');
            $table->string('program');
            $table->string('year_level');
            $table->string('submission_type'); // assignment, project, report, etc.
            $table->string('file_path')->nullable();
            $table->string('status')->default('pending'); // pending, reviewed, approved, rejected
            $table->integer('score')->nullable();
            $table->text('feedback')->nullable();
            $table->text('evaluator_notes')->nullable();
            $table->foreignId('evaluator_id')->nullable()->constrained('users');
            $table->date('submission_date');
            $table->date('due_date');
            $table->boolean('is_late')->default(false);
            $table->boolean('notified_student')->default(false);
            $table->boolean('notified_superadmin')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('submissions');
    }
};
