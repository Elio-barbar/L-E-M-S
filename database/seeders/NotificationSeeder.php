<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeder.
     * Creates system notifications for various audiences.
     */
    public function run(): void
    {
        // Get all elections
        $elections = DB::table('election')->get();
        
        if ($elections->count() === 0) {
            $this->command->error('Elections must be seeded first!');
            return;
        }

        $notificationCount = 0;

        // Notification templates
        $templates = [
            'Voter' => [
                [
                    'subject' => 'Voter Registration Now Open - {election}',
                    'body' => 'Dear Citizen, Voter registration for the {election} is now open. Visit your local municipality office or register online at elections.gov.lb. Registration closes on {date}. Your vote matters!',
                    'channel' => 'SMS',
                ],
                [
                    'subject' => 'Verify Your Voter Registration Status',
                    'body' => 'The voter registration period ends soon. Please verify your registration status online or at your local polling center. For assistance, call 1214.',
                    'channel' => 'Email',
                ],
                [
                    'subject' => 'Election Day Information - {date}',
                    'body' => 'Voting takes place on {date} from 7:00 AM to 7:00 PM. Find your polling station at elections.gov.lb. Bring your ID card. Make your voice heard!',
                    'channel' => 'Push',
                ],
                [
                    'subject' => 'Reminder: Election Day is Tomorrow',
                    'body' => 'Tomorrow is election day! Polls open at 7 AM. Check your polling station location and bring your national ID card. Your participation strengthens democracy.',
                    'channel' => 'SMS',
                ],
                [
                    'subject' => 'Official Election Results Published',
                    'body' => 'The official results of the {election} have been published. View complete results at elections.gov.lb. Thank you for participating in the democratic process.',
                    'channel' => 'Email',
                ],
            ],
            'Candidate' => [
                [
                    'subject' => 'Candidate Registration Approved',
                    'body' => 'Congratulations! Your candidacy for the {election} has been approved. Please review campaign finance regulations and reporting requirements at elections.gov.lb/candidates.',
                    'channel' => 'Email',
                ],
                [
                    'subject' => 'Campaign Finance Report Deadline',
                    'body' => 'Reminder: Campaign finance reports are due within 30 days after election day. Submit your report via the candidate portal. Late submissions may result in penalties.',
                    'channel' => 'Email',
                ],
                [
                    'subject' => 'Debate Invitation - {date}',
                    'body' => 'You are invited to participate in the televised candidate debate on {date} at 8:00 PM. Venue details and format guidelines have been sent to your registered email.',
                    'channel' => 'Email',
                ],
            ],
            'Staff' => [
                [
                    'subject' => 'Staff Training Session - {date}',
                    'body' => 'You have been assigned to work at {station} for the {election}. Mandatory training session scheduled for {date} at 10:00 AM. Attendance is required.',
                    'channel' => 'Email',
                ],
                [
                    'subject' => 'Election Day Assignment Confirmation',
                    'body' => 'Your assignment: {station}. Report at 6:00 AM on election day. Bring your ID and assignment letter. Contact supervisor at 01-XXX-XXX for questions.',
                    'channel' => 'SMS',
                ],
                [
                    'subject' => 'Post-Election Procedures',
                    'body' => 'Thank you for serving as election staff. Please complete the post-election survey and submit any incident reports within 48 hours via the staff portal.',
                    'channel' => 'Email',
                ],
            ],
            'Observer' => [
                [
                    'subject' => 'Observer Accreditation Approved',
                    'body' => 'Your observer accreditation for the {election} has been approved. Please collect your badge from the Elections Commission office before {date}.',
                    'channel' => 'Email',
                ],
                [
                    'subject' => 'Observer Briefing Session',
                    'body' => 'Mandatory observer briefing session on {date} at 2:00 PM at the Elections Commission HQ. Topics: observation protocols, reporting procedures, and code of conduct.',
                    'channel' => 'Email',
                ],
                [
                    'subject' => 'Submit Your Observation Report',
                    'body' => 'Thank you for observing the {election}. Please submit your detailed observation report within 5 days via the observer portal.',
                    'channel' => 'Email',
                ],
            ],
            'All' => [
                [
                    'subject' => 'Elections Commission Announcement',
                    'body' => 'The Elections Commission has published the official candidate list for the {election}. Review all candidates and lists at elections.gov.lb.',
                    'channel' => 'Push',
                ],
                [
                    'subject' => 'Electoral Zone Boundaries Updated',
                    'body' => 'Minor adjustments have been made to electoral zone boundaries. Verify your assigned zone and polling station at elections.gov.lb.',
                    'channel' => 'Email',
                ],
                [
                    'subject' => 'Election Security Measures',
                    'body' => 'Enhanced security measures will be in place on election day. Allow extra time for ID verification. Security forces will ensure a safe voting environment.',
                    'channel' => 'Push',
                ],
            ],
        ];

        foreach ($elections as $election) {
            $isPastElection = $election->code === 'PARL-2022';
            
            // Determine timeline
            if ($isPastElection) {
                $registrationStart = Carbon::create(2022, 1, 1);
                $electionDay = Carbon::create(2022, 5, 15);
            } else {
                $registrationStart = Carbon::create(2024, 1, 15);
                $electionDay = Carbon::create(2024, 5, 30);
            }

            // Generate notifications for each audience
            foreach ($templates as $audience => $notificationList) {
                foreach ($notificationList as $template) {
                    // Determine scheduling based on content
                    $scheduledDate = $registrationStart->copy();
                    
                    if (str_contains($template['subject'], 'Registration Now Open')) {
                        $scheduledDate = $registrationStart;
                    } elseif (str_contains($template['subject'], 'Verify Your Registration')) {
                        $scheduledDate = $registrationStart->copy()->addMonths(1);
                    } elseif (str_contains($template['subject'], 'Election Day Information')) {
                        $scheduledDate = $electionDay->copy()->subDays(7);
                    } elseif (str_contains($template['subject'], 'Reminder: Election Day is Tomorrow')) {
                        $scheduledDate = $electionDay->copy()->subDay();
                    } elseif (str_contains($template['subject'], 'Training Session')) {
                        $scheduledDate = $electionDay->copy()->subWeeks(2);
                    } elseif (str_contains($template['subject'], 'Results Published')) {
                        $scheduledDate = $electionDay->copy()->addDays(3);
                    } elseif (str_contains($template['subject'], 'Debate Invitation')) {
                        $scheduledDate = $electionDay->copy()->subWeeks(3);
                    } else {
                        $scheduledDate = $electionDay->copy()->subDays(rand(10, 60));
                    }

                    // Determine status based on election and scheduled date
                    if ($isPastElection || $scheduledDate->isPast()) {
                        $status = 'Sent';
                        $sentDate = $scheduledDate->copy()->addMinutes(rand(5, 30));
                    } else {
                        $status = 'Planned';
                        $sentDate = null;
                    }

                    // Replace placeholders in subject and body
                    $subject = str_replace(
                        ['{election}', '{date}', '{station}'],
                        [$election->name, $scheduledDate->format('F j, Y'), 'Polling Station #' . rand(1, 25)],
                        $template['subject']
                    );
                    
                    $body = str_replace(
                        ['{election}', '{date}', '{station}'],
                        [$election->name, $scheduledDate->format('F j, Y'), 'Polling Station #' . rand(1, 25)],
                        $template['body']
                    );

                    // Generate delivery stats for sent notifications
                    $stats = null;
                    if ($status === 'Sent') {
                        $totalRecipients = match($audience) {
                            'Voter' => rand(50000, 200000),
                            'Candidate' => rand(20, 50),
                            'Staff' => rand(100, 500),
                            'Observer' => rand(30, 100),
                            'All' => rand(100000, 300000),
                        };
                        
                        $delivered = (int)($totalRecipients * rand(85, 98) / 100);
                        $failed = $totalRecipients - $delivered;
                        
                        $stats = json_encode([
                            'total_recipients' => $totalRecipients,
                            'delivered' => $delivered,
                            'failed' => $failed,
                            'delivery_rate' => round(($delivered / $totalRecipients) * 100, 2) . '%',
                        ]);
                    }

                    DB::table('notification')->insert([
                        'notif_id' => Str::uuid(),
                        'election_id' => $election->election_id,
                        'audience' => $audience,
                        'channel' => $template['channel'],
                        'subject' => $subject,
                        'body' => $body,
                        'scheduled_ts' => $scheduledDate,
                        'sent_ts' => $sentDate,
                        'status' => $status,
                        'stats_json' => $stats,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $notificationCount++;
                }
            }

            // Add a few system-wide notifications (no election_id)
            if ($isPastElection) {
                DB::table('notification')->insert([
                    'notif_id' => Str::uuid(),
                    'election_id' => null,
                    'audience' => 'All',
                    'channel' => 'Email',
                    'subject' => 'LEMS Platform Maintenance Notice',
                    'body' => 'The Lebanon Election Management System will undergo scheduled maintenance on Saturday, December 15th from 2:00 AM to 6:00 AM. Services may be temporarily unavailable.',
                    'scheduled_ts' => Carbon::create(2022, 12, 14),
                    'sent_ts' => Carbon::create(2022, 12, 14, 10, 0),
                    'status' => 'Sent',
                    'stats_json' => json_encode([
                        'total_recipients' => 5000,
                        'delivered' => 4875,
                        'failed' => 125,
                        'delivery_rate' => '97.5%',
                    ]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                $notificationCount++;
            }
        }

        $this->command->info("Notifications seeded successfully! Total: {$notificationCount}");
    }
}
