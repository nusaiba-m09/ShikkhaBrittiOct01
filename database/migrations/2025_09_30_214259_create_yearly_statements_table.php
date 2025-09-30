<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateYearlyStatementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('yearly_statements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained();
            $table->year('year');
            $table->json('monthly_breakdown')->nullable(); // Store monthly data as JSON
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('total_charges', 15, 2)->default(0);
            $table->decimal('total_grand_total', 15, 2)->default(0);
            $table->integer('total_students')->default(0);
            $table->integer('total_statements')->default(0);
            $table->json('scholarship_breakdown')->nullable(); // Store scholarship-wise breakdown
            $table->text('notes')->nullable();
            $table->string('status')->default('DRAFT'); // DRAFT, FINALIZED, ARCHIVED
            $table->timestamps();
            
            $table->unique(['tenant_id', 'year']);
            $table->index(['year', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('yearly_statements');
    }
}
