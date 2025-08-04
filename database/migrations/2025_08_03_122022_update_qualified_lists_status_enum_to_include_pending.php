<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // First modify the enum constraint to allow 'pending'
        DB::statement("ALTER TABLE qualified_lists DROP CONSTRAINT qualified_lists_status_check");
        DB::statement("ALTER TABLE qualified_lists ADD CONSTRAINT qualified_lists_status_check CHECK (status IN ('draft', 'submitted', 'pending', 'approved', 'rejected'))");
        
        // Then update the data
        DB::table('qualified_lists')
            ->where('status', 'submitted')
            ->update(['status' => 'pending']);
            
        // Finally, remove 'submitted' from the constraint
        DB::statement("ALTER TABLE qualified_lists DROP CONSTRAINT qualified_lists_status_check");
        DB::statement("ALTER TABLE qualified_lists ADD CONSTRAINT qualified_lists_status_check CHECK (status IN ('draft', 'pending', 'approved', 'rejected'))");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // First update the data back
        DB::table('qualified_lists')
            ->where('status', 'pending')
            ->update(['status' => 'submitted']);
            
        // Then restore the original enum constraint
        DB::statement("ALTER TABLE qualified_lists DROP CONSTRAINT qualified_lists_status_check");
        DB::statement("ALTER TABLE qualified_lists ADD CONSTRAINT qualified_lists_status_check CHECK (status IN ('draft', 'submitted', 'approved', 'rejected'))");
    }
};
