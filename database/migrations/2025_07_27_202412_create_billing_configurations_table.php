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
        Schema::create('billing_configurations', function (Blueprint $table) {
            $table->id();
            $table->string('config_key', 100)->unique();
            $table->decimal('config_value', 10, 2);
            $table->string('description');
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('updated_by');
            $table->timestamps();
            
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('cascade');
        });

        // Insert default billing configurations
        DB::table('billing_configurations')->insert([
            [
                'config_key' => 'office_rent_monthly',
                'config_value' => 0.00,
                'description' => 'Monthly office rent in Bangladesh',
                'is_active' => true,
                'updated_by' => 1, // Assuming admin user ID is 1
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'config_key' => 'coordinator_salary_monthly',
                'config_value' => 0.00,
                'description' => 'Monthly coordinator salary',
                'is_active' => true,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('billing_configurations');
    }
};
