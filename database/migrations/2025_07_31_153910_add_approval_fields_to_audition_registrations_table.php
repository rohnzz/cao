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
            $table->text('final_notes')->nullable()->after('status');
            $table->unsignedBigInteger('approved_by')->nullable()->after('final_notes');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->unsignedBigInteger('locked_by')->nullable()->after('approved_at');
            $table->timestamp('locked_at')->nullable()->after('locked_by');
            $table->decimal('overall_score', 5, 2)->nullable()->after('locked_at');
            
            // Add foreign key constraints
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('locked_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('audition_registrations', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropForeign(['locked_by']);
            $table->dropColumn([
                'final_notes',
                'approved_by',
                'approved_at',
                'locked_by',
                'locked_at',
                'overall_score'
            ]);
        });
    }
};
