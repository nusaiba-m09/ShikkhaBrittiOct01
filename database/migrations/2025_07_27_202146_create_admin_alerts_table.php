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
        Schema::create('admin_alerts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->enum('alert_type', [
                'RENEWAL_DUE', 
                'SSC_COMPLETED', 
                'HSC_COMPLETED', 
                'POOR_PERFORMANCE', 
                'GRADUATION_COMPLETED',
                'LEVEL_UPGRADE_REQUEST',
                'DOCUMENT_MISSING'
            ]);
            $table->enum('priority', ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'])->default('MEDIUM');
            $table->string('title');
            $table->text('message');
            $table->boolean('action_required')->default(true);
            $table->enum('status', ['PENDING', 'REVIEWED', 'RESOLVED', 'DISMISSED'])->default('PENDING');
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->date('deadline')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('reviewed_by')->references('id')->on('users')->onDelete('set null');
            
            $table->index(['status', 'priority']);
            $table->index('alert_type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admin_alerts');
    }
};
