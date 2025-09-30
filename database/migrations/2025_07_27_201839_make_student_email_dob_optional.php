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
        Schema::table('students', function (Blueprint $table) {
            // Make email and dob nullable - they're already nullable in current schema
            // This migration ensures they remain nullable and documents the requirement
            $table->string('email', 191)->nullable()->change();
            $table->datetime('dob')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('students', function (Blueprint $table) {
            // Revert to required fields (but we'll keep them nullable since data exists)
            $table->string('email', 191)->nullable()->change();
            $table->datetime('dob')->nullable()->change();
        });
    }
};
