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
        Schema::table('scholarships', function (Blueprint $table) {
            // Add scholarship versioning support
            $table->string('academic_year', 10)->default('2025')->after('status');
            $table->boolean('is_active')->default(true)->after('academic_year');
            $table->unsignedBigInteger('parent_scholarship_id')->nullable()->after('is_active');
            
            // Add foreign key for parent scholarship
            $table->foreign('parent_scholarship_id')->references('id')->on('scholarships')->onDelete('set null');
        });

        // Update all existing scholarships to extend deadline to 2025-12-31
        DB::table('scholarships')->update([
            'deadline' => '2025-12-31 23:59:59',
            'academic_year' => '2025',
            'is_active' => true
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('scholarships', function (Blueprint $table) {
            $table->dropForeign(['parent_scholarship_id']);
            $table->dropColumn(['academic_year', 'is_active', 'parent_scholarship_id']);
        });
    }
};
