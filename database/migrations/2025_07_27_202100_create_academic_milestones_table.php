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
        // Create academic milestones tracking table
        Schema::create('academic_milestones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->enum('milestone_type', ['SSC_COMPLETED', 'HSC_COMPLETED', 'GRADUATED', 'LEVEL_CHANGE']);
            $table->date('completion_date');
            $table->enum('verification_status', ['PENDING', 'VERIFIED', 'REJECTED'])->default('PENDING');
            $table->boolean('documents_submitted')->default(false);
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
        });

        // Add academic status tracking to students table
        Schema::table('students', function (Blueprint $table) {
            $table->string('current_academic_level', 50)->nullable()->after('reason');
            $table->enum('scholarship_status', ['ACTIVE', 'TERMINATED', 'RENEWED', 'WARNING', 'PENDING_RENEWAL'])->default('ACTIVE')->after('current_academic_level');
            $table->date('last_academic_update')->nullable()->after('scholarship_status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('academic_milestones');
        
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['current_academic_level', 'scholarship_status', 'last_academic_update']);
        });
    }
};
