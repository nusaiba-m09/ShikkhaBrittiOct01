<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CommitteeMemberRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get or create Committee Member role
        $committeeMemberRole = Role::firstOrCreate([
            'name' => 'Committee Member',
            'guard_name' => 'web'
        ]);

        // Define permissions for Committee Member
        $permissions = [
            // Core admin permissions
            'admin-can',
            'tenant-can',

            // Student Management
            'view_students',
            'view_student_details',
            'edit_student_information',
            'view_student_profiles',
            'manage-student-list',

            // Application Management
            'view_applications',
            'approve_applications',
            'reject_applications',
            'view_approved_applications',

            // Statement Management
            'view_monthly_statements',
            'generate_monthly_statements',
            'generate_bulk_statements',
            'view_statement_pdf',
            'export_statements',
            'edit_statement_amounts',

            // Payment Management
            'view_payments',
            'mark_payments_paid',
            'view_payment_status',

            // Reports and Analytics
            'view_reports',
            'export_data',
            'view_analytics',

            // Account Management (view only)
            'view_accounts',

            // Renewal Management (view only)
            'view_renewals',

            // Scholarship Adjustments
            'scholarship-adjustments'
        ];

        // Create permissions if they don't exist
        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // Sync all permissions to Committee Member role (removes old ones, adds new ones)
        $committeeMemberRole->syncPermissions($permissions);

        $this->command->info('Committee Member role created with ' . count($permissions) . ' permissions');
    }
}
