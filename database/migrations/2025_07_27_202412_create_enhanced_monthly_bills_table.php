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
        Schema::create('enhanced_monthly_bills', function (Blueprint $table) {
            $table->id();
            $table->date('bill_month'); // First day of the billing month
            $table->unsignedBigInteger('mentor_id');
            $table->decimal('total_scholarship_amount', 12, 2)->default(0);
            $table->decimal('office_rent_allocated', 10, 2)->default(0);
            $table->decimal('coordinator_salary_allocated', 10, 2)->default(0);
            $table->decimal('total_bill_amount', 12, 2);
            $table->integer('student_count')->default(0);
            $table->enum('status', ['GENERATED', 'SENT', 'PAID'])->default('GENERATED');
            $table->unsignedBigInteger('generated_by');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->foreign('mentor_id')->references('id')->on('mentors')->onDelete('cascade');
            $table->foreign('generated_by')->references('id')->on('users')->onDelete('cascade');
            
            $table->unique(['bill_month', 'mentor_id'], 'unique_monthly_bill_per_mentor');
            $table->index(['bill_month', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enhanced_monthly_bills');
    }
};
