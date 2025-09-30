<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyYearlyStatementsTableMakeJsonFieldsNullable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('yearly_statements', function (Blueprint $table) {
            $table->json('monthly_breakdown')->nullable()->change();
            $table->json('scholarship_breakdown')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('yearly_statements', function (Blueprint $table) {
            $table->json('monthly_breakdown')->nullable(false)->change();
            $table->json('scholarship_breakdown')->nullable(false)->change();
        });
    }
}
