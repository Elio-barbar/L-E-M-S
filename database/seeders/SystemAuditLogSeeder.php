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
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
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
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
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
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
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
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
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
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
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
                'created_at' => now()->subHours(12),
                'updated_at' => now()->subHours(12),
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
                'created_at' => now()->subHours(6),
                'updated_at' => now()->subHours(6),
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
                'created_at' => now()->subHours(3),
                'updated_at' => now()->subHours(3),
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
                'created_at' => now()->subHours(1),
                'updated_at' => now()->subHours(1),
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
                'created_at' => now()->subMinutes(30),
                'updated_at' => now()->subMinutes(30),
            ],
        ];

        DB::table('system_audit_logs')->insert($auditLogs);

        $this->command->info('✓ Created 10 system audit log entries');
    }
}
