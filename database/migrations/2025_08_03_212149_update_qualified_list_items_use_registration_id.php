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
            // Check if the foreign key constraint exists before trying to drop it
            $foreignKeys = $this->getForeignKeys('qualified_list_items');
            if (in_array('qualified_list_items_auditionee_id_foreign', $foreignKeys)) {
                $table->dropForeign(['auditionee_id']);
            }
            
            // Rename the column
            $table->renameColumn('auditionee_id', 'audition_registration_id');
            
            // Add the new foreign key constraint
            $table->foreign('audition_registration_id')->references('id')->on('audition_registrations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qualified_list_items', function (Blueprint $table) {
            // Drop the new foreign key constraint
            $table->dropForeign(['audition_registration_id']);
            
            // Rename the column back
            $table->renameColumn('audition_registration_id', 'auditionee_id');
            
            // Add the old foreign key constraint back
            $table->foreign('auditionee_id')->references('id')->on('auditionees')->onDelete('cascade');
        });
    }

    /**
     * Get foreign key constraints for a table
     */
    private function getForeignKeys($tableName)
    {
        $foreignKeys = [];
        $constraints = \DB::select("
            SELECT constraint_name 
            FROM information_schema.table_constraints 
            WHERE table_name = ? AND constraint_type = 'FOREIGN KEY'
        ", [$tableName]);
        
        foreach ($constraints as $constraint) {
            $foreignKeys[] = $constraint->constraint_name;
        }
        
        return $foreignKeys;
    }
};
