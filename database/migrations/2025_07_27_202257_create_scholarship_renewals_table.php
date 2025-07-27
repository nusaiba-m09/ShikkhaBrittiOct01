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
        Schema::create('scholarship_renewals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('current_scholarship_id');
            $table->string('academic_year', 10);
            $table->enum('renewal_type', ['SAME_LEVEL', 'LEVEL_UPGRADE', 'AMOUNT_CHANGE']);
            $table->unsignedBigInteger('requested_scholarship_id')->nullable();
            $table->decimal('current_amount', 10, 2);
            $table->decimal('requested_amount', 10, 2);
            $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED', 'REQUIRES_DOCUMENTS'])->default('PENDING');
            $table->date('application_date');
            $table->date('review_deadline');
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->json('documents_required')->nullable();
            $table->json('documents_submitted')->nullable();
            $table->timestamps();
            
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('current_scholarship_id')->references('id')->on('scholarships')->onDelete('cascade');
            $table->foreign('requested_scholarship_id')->references('id')->on('scholarships')->onDelete('set null');
            $table->foreign('reviewed_by')->references('id')->on('users')->onDelete('set null');
            
            $table->index(['status', 'review_deadline']);
            $table->index('academic_year');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('scholarship_renewals');
    }
};
