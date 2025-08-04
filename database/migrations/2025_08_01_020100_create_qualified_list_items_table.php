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
        Schema::create('qualified_list_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qualified_list_id')->constrained('qualified_lists')->onDelete('cascade');
            $table->foreignId('auditionee_id')->constrained('auditionees')->onDelete('cascade');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qualified_list_items');
    }
}; 