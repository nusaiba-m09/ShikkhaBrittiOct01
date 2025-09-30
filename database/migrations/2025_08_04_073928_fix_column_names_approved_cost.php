<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FixColumnNamesApprovedCost extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Fix approved_applications table using raw SQL
        DB::statement('ALTER TABLE approved_applications CHANGE approval_cost approved_cost DOUBLE');

        // Fix monthly_statements table using raw SQL  
        DB::statement('ALTER TABLE monthly_statements CHANGE approval_cost approved_cost DOUBLE');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert approved_applications table using raw SQL
        DB::statement('ALTER TABLE approved_applications CHANGE approved_cost approval_cost DOUBLE');

        // Revert monthly_statements table using raw SQL
        DB::statement('ALTER TABLE monthly_statements CHANGE approved_cost approval_cost DOUBLE');
    }
}
