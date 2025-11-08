<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;

class SystemAuditLogSeeder extends Seeder
{
    public function run(): void
    {
        // Get first user ID
        $adminUser = User::where('email', 'admin@lems.test')->first();
        $userId = $adminUser ? $adminUser->id : null;

        $auditLogs = [
            [
                'id' => Str::uuid(),
                'user_id' => $userId,
                'action' => 'login',
                'entity_type' => null,
                'entity_id' => null,
                'old_values' => null,
                'new_values' => json_encode(['status' => 'success', 'method' => 'email']),
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'description' => 'Admin user logged in successfully',
            ],
            [
                'id' => Str::uuid(),
                'user_id' => $userId,
                'action' => 'create',
                'entity_type' => 'Election',
                'entity_id' => '1',
                'old_values' => null,
                'new_values' => json_encode([
                    'name' => '2025 Parliamentary Elections',
                    'status' => 'Scheduled'
                ]),
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'description' => 'Created new election',
            ],
            [
                'id' => Str::uuid(),
                'user_id' => $userId,
                'action' => 'update',
                'entity_type' => 'Election',
                'entity_id' => '1',
                'old_values' => json_encode(['status' => 'Scheduled']),
                'new_values' => json_encode(['status' => 'Ongoing']),
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'description' => 'Updated election status to Ongoing',
            ],
            [
                'id' => Str::uuid(),
                'user_id' => $userId,
                'action' => 'create',
                'entity_type' => 'Candidate',
                'entity_id' => '1',
                'old_values' => null,
                'new_values' => json_encode([
                    'name' => 'John Doe',
                    'party_id' => '1',
                    'status' => 'Approved'
                ]),
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'description' => 'Registered new candidate',
            ],
            [
                'id' => Str::uuid(),
                'user_id' => $userId,
                'action' => 'view',
                'entity_type' => 'Voter',
                'entity_id' => null,
                'old_values' => null,
                'new_values' => json_encode(['count' => 150000]),
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'description' => 'Viewed voter list',
            ],
            [
                'id' => Str::uuid(),
                'user_id' => $userId,
                'action' => 'update',
                'entity_type' => 'PollingCenter',
                'entity_id' => '5',
                'old_values' => json_encode(['status' => 'Inactive']),
                'new_values' => json_encode(['status' => 'Active']),
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'description' => 'Activated polling center',
            ],
            [
                'id' => Str::uuid(),
                'user_id' => $userId,
                'action' => 'create',
                'entity_type' => 'Staff',
                'entity_id' => '10',
                'old_values' => null,
                'new_values' => json_encode([
                    'name' => 'Jane Smith',
                    'role' => 'Polling Officer'
                ]),
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'description' => 'Added new polling station staff member',
            ],
            [
                'id' => Str::uuid(),
                'user_id' => $userId,
                'action' => 'export',
                'entity_type' => 'Report',
                'entity_id' => null,
                'old_values' => null,
                'new_values' => json_encode([
                    'report_type' => 'Voter Registration Summary',
                    'format' => 'PDF'
                ]),
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'description' => 'Exported voter registration report',
            ],
            [
                'id' => Str::uuid(),
                'user_id' => $userId,
                'action' => 'delete',
                'entity_type' => 'Complaint',
                'entity_id' => '3',
                'old_values' => json_encode([
                    'title' => 'Duplicate voter registration',
                    'status' => 'Resolved'
                ]),
                'new_values' => null,
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'description' => 'Deleted resolved complaint',
            ],
            [
                'id' => Str::uuid(),
                'user_id' => $userId,
                'action' => 'logout',
                'entity_type' => null,
                'entity_id' => null,
                'old_values' => null,
                'new_values' => json_encode(['session_duration' => '2 hours']),
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'description' => 'Admin user logged out',
            ],
        ];

        DB::table('system_audit_logs')->insert($auditLogs);

        $this->command->info('✓ Created 10 system audit log entries');
    }
}
