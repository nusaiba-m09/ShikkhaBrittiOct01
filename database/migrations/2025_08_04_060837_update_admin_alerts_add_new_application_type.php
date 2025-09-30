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
        // Add NEW_APPLICATION to the alert_type enum
        DB::statement("ALTER TABLE admin_alerts MODIFY alert_type ENUM('RENEWAL_DUE', 'SSC_COMPLETED', 'HSC_COMPLETED', 'POOR_PERFORMANCE', 'GRADUATION_COMPLETED', 'LEVEL_UPGRADE_REQUEST', 'DOCUMENT_MISSING', 'NEW_APPLICATION')");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Remove NEW_APPLICATION from the alert_type enum
        DB::statement("ALTER TABLE admin_alerts MODIFY alert_type ENUM('RENEWAL_DUE', 'SSC_COMPLETED', 'HSC_COMPLETED', 'POOR_PERFORMANCE', 'GRADUATION_COMPLETED', 'LEVEL_UPGRADE_REQUEST', 'DOCUMENT_MISSING')");
    }
};
