<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Comprehensive permission list
        $permissions = [
            // Election Management
            'view-elections',
            'create-elections',
            'edit-elections',
            'delete-elections',
            'manage-elections',
            'publish-elections',
            
            // Voter Management
            'view-voters',
            'create-voters',
            'edit-voters',
            'delete-voters',
            'verify-voters',
            'check-in-voters',
            
            // Candidate Management
            'view-candidates',
            'create-candidates',
            'edit-candidates',
            'delete-candidates',
            'approve-candidates',
            'reject-candidates',
            
            // Results Management
            'view-results',
            'calculate-results',
            'publish-results',
            'audit-results',
            'view-reports',
            'generate-reports',
            
            // User & Role Management
            'manage-users',
            'manage-roles',
            'assign-roles',
            'manage-permissions',
            
            // Party Management
            'manage-party-data',
            'view-party-analytics',
            'view-voter-opinions',
            'create-voter-opinions',
            
            // Campaign Management
            'view-campaigns',
            'create-campaigns',
            'approve-campaigns',
            'manage-donations',
            
            // Polling Operations
            'manage-polling-stations',
            'view-polling-stations',
            'assign-staff',
            'accredit-delegates',
            
            // Complaint & Observer
            'view-complaints',
            'manage-complaints',
            'adjudicate-complaints',
            'view-observer-reports',
            'create-observer-reports',
            
            // System Administration
            'system-settings',
            'view-audit-logs',
            'system-health',
            'backup-system',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Super Admin - All permissions
        $super = Role::firstOrCreate(['name' => 'Super Admin']);
        $super->givePermissionTo(Permission::all());

        // Electoral Commission - Full election management
        $commission = Role::firstOrCreate(['name' => 'Electoral Commission']);
        $commission->givePermissionTo([
            'view-elections', 'create-elections', 'edit-elections', 'manage-elections', 'publish-elections',
            'view-voters', 'verify-voters',
            'view-candidates', 'approve-candidates', 'reject-candidates',
            'view-results', 'calculate-results', 'publish-results', 'audit-results',
            'view-reports', 'generate-reports',
            'manage-polling-stations', 'view-polling-stations', 'assign-staff', 'accredit-delegates',
            'view-complaints', 'manage-complaints', 'adjudicate-complaints',
            'view-observer-reports',
            'view-audit-logs',
        ]);

        // Election Manager - Day-to-day election operations
        $electionManager = Role::firstOrCreate(['name' => 'Election Manager']);
        $electionManager->givePermissionTo([
            'view-elections', 'edit-elections', 'manage-elections',
            'view-voters', 'create-voters', 'edit-voters', 'verify-voters',
            'view-candidates', 'create-candidates', 'edit-candidates',
            'view-results',
            'view-polling-stations', 'assign-staff',
            'view-complaints',
        ]);

        // Polling Station Manager - Station operations
        $stationManager = Role::firstOrCreate(['name' => 'Polling Station Manager']);
        $stationManager->givePermissionTo([
            'view-elections',
            'view-voters', 'check-in-voters',
            'view-polling-stations',
            'view-results',
        ]);

        // Election Observer - Monitoring only
        $observer = Role::firstOrCreate(['name' => 'Election Observer']);
        $observer->givePermissionTo([
            'view-elections',
            'view-candidates',
            'view-polling-stations',
            'view-results',
            'view-observer-reports',
            'create-observer-reports',
        ]);

        // Candidate - Own candidacy management
        $candidate = Role::firstOrCreate(['name' => 'Candidate']);
        $candidate->givePermissionTo([
            'view-elections',
            'view-candidates',
            'view-results',
            'view-campaigns',
            'create-campaigns',
        ]);

        // Party Manager - Party portal access (assigned in PartySeeder)
        $partyManager = Role::firstOrCreate(['name' => 'Party Manager']);
        $partyManager->givePermissionTo([
            'view-elections',
            'view-candidates',
            'view-results',
            'manage-party-data',
            'view-party-analytics',
            'view-voter-opinions',
            'create-voter-opinions',
            'view-campaigns',
            'create-campaigns',
            'manage-donations',
        ]);

        // Party Delegate - Field operations (assigned in PartySeeder)
        $partyDelegate = Role::firstOrCreate(['name' => 'Party Delegate']);
        $partyDelegate->givePermissionTo([
            'view-elections',
            'view-candidates',
            'view-voter-opinions',
            'create-voter-opinions',
        ]);

        // Voter - Basic access
        $voter = Role::firstOrCreate(['name' => 'Voter']);
        $voter->givePermissionTo([
            'view-elections',
            'view-candidates',
        ]);
    }
}
