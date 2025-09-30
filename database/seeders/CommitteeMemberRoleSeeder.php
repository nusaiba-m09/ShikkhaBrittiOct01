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
        // Create Committee Member role
        $committeeMemberRole = Role::create([
            'name' => 'Committee Member',
            'guard_name' => 'web'
        ]);

        // Define permissions for Committee Member
        $permissions = [
            // Student Management
            'view_students',
            'view_student_details',
            'edit_student_information',
            'view_student_profiles',
            
            // Scholarship Management
            'view_scholarships',
            'create_scholarships',
            'edit_scholarships',
            'delete_scholarships',
            'activate_scholarships',
            'deactivate_scholarships',
            
            // Application Management
            'view_applications',
            'approve_applications',
            'reject_applications',
            'edit_application_amounts',
            'view_approved_applications',
            'edit_approved_applications',
            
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
            
            // Account Management
            'view_accounts',
            'create_accounts',
            'edit_accounts',
            
            // Coordinator Management
            'view_coordinators',
            'manage_coordinators',
            
            // Renewal Management
            'view_renewals',
            'approve_renewals',
            'manage_renewals'
        ];

        // Create permissions if they don't exist
        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // Assign all permissions to Committee Member role
        $committeeMemberRole->givePermissionTo($permissions);

        $this->command->info('Committee Member role created with ' . count($permissions) . ' permissions');
    }
}
