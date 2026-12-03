<?php

namespace Database\Seeders;

use App\Models\ApprovalLog;
use App\Models\EngagementLog;
use App\Models\Feedback;
use App\Models\Publication;
use App\Models\Resource;
use App\Models\SystemSetting;
use App\Models\User;
use App\Notifications\SystemAlertNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SipmsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Core Institutional Users (Default Password: password123)
        $admin = User::updateOrCreate(
            ['email' => 'a.sterling@university.edu'],
            [
                'user_code' => 'USR-001',
                'name' => 'Dr. Alexander Sterling',
                'short_name' => 'Dr. Sterling',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ADMIN,
                'department' => 'Office of the Vice President for Academic Affairs',
                'student_or_employee_id' => 'EMP-2026-0001',
                'avatar_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80',
                'status' => 'Active',
                'last_active_at' => now()->subMinutes(15),
            ]
        );

        $personnel = User::updateOrCreate(
            ['email' => 'm.drake@university.edu'],
            [
                'user_code' => 'USR-002',
                'name' => 'Marcus Drake',
                'short_name' => 'Marcus Drake',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_PERSONNEL,
                'department' => 'University Information & Publications Office',
                'student_or_employee_id' => 'EMP-2026-0014',
                'avatar_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=120&q=80',
                'status' => 'Active',
                'last_active_at' => now()->subMinutes(5),
            ]
        );

        $contributor = User::updateOrCreate(
            ['email' => 'e.rostova@university.edu'],
            [
                'user_code' => 'USR-003',
                'name' => 'Prof. Elena Rostova',
                'short_name' => 'Prof. Rostova',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_CONTRIBUTOR,
                'department' => 'College of Computer Studies',
                'student_or_employee_id' => 'FAC-2026-0118',
                'avatar_url' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=120&q=80',
                'status' => 'Active',
                'last_active_at' => now()->subDay(),
            ]
        );

        $student = User::updateOrCreate(
            ['email' => 'a.miravalles@student.university.edu'],
            [
                'user_code' => 'USR-004',
                'name' => 'Alliah Miravalles',
                'short_name' => 'Alliah Miravalles',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_STUDENT,
                'department' => 'College of Computer Studies (BSCS 4-A)',
                'student_or_employee_id' => '2026-0814',
                'avatar_url' => null,
                'status' => 'Active',
                'last_active_at' => now()->subDays(3),
            ]
        );

        User::updateOrCreate(
            ['email' => 'h.ford@university.edu'],
            [
                'user_code' => 'USR-005',
                'name' => 'Dr. Harrison Ford',
                'short_name' => 'Dr. Ford',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_CONTRIBUTOR,
                'department' => 'Department of Humanities',
                'student_or_employee_id' => 'FAC-2026-0205',
                'avatar_url' => null,
                'status' => 'Inactive',
                'last_active_at' => now()->subWeeks(2),
            ]
        );

        // 2. Seed Publications
        $publicationsSeed = [
            [
                'pub_code' => 'PUB-2026-001',
                'title' => 'Annual University Research Colloquium 2026: Call for Papers',
                'category' => 'Academic & Research',
                'author_id' => $admin->id,
                'author_display' => 'Dr. Eleanor Vance (VP Academic Affairs)',
                'status' => Publication::STATUS_PUBLISHED,
                'views_count' => 1420,
                'downloads_count' => 388,
                'featured' => true,
                'similarity_index' => 3.1,
                'readership_score' => 9.2,
                'summary' => 'The Office of Research invites faculty, graduate, and undergraduate researchers to submit abstracts on sustainable innovation, smart technologies, and community impact.',
                'submitted_at' => now()->subDays(18),
                'published_at' => now()->subDays(15),
            ],
            [
                'pub_code' => 'PUB-2026-002',
                'title' => 'University Board Approves Hybrid Learning Guidelines for AY 2026-2027',
                'category' => 'Policy & Governance',
                'author_id' => $admin->id,
                'author_display' => 'Office of the University Registrar',
                'status' => Publication::STATUS_PUBLISHED,
                'views_count' => 3120,
                'downloads_count' => 1250,
                'featured' => true,
                'similarity_index' => 2.4,
                'readership_score' => 9.6,
                'summary' => 'New academic guidelines outlining hybrid class attendance, digital submissions, and proctored examinations have been ratified.',
                'submitted_at' => now()->subDays(14),
                'published_at' => now()->subDays(12),
            ],
            [
                'pub_code' => 'PUB-2026-003',
                'title' => 'Guidelines for Institutional Digital Resource Access and Ethical Usage',
                'category' => 'Student Affairs',
                'author_id' => $personnel->id,
                'author_display' => 'Library Information Services',
                'status' => Publication::STATUS_PUBLISHED,
                'views_count' => 940,
                'downloads_count' => 412,
                'featured' => false,
                'similarity_index' => 5.0,
                'readership_score' => 8.4,
                'summary' => 'Updated policies on accessing digital journals, cloud repositories, and high-performance computing clusters on campus.',
                'submitted_at' => now()->subDays(12),
                'published_at' => now()->subDays(10),
            ],
            [
                'pub_code' => 'PUB-2026-004',
                'title' => 'Q3 Institutional Publication Digest: Faculty Achievements and Citations',
                'category' => 'Academic & Research',
                'author_id' => $personnel->id,
                'author_display' => 'Publications Personnel (Marcus Drake)',
                'status' => Publication::STATUS_PENDING,
                'views_count' => 0,
                'downloads_count' => 0,
                'featured' => false,
                'similarity_index' => 4.2,
                'readership_score' => 8.7,
                'summary' => 'A quarterly overview highlighting 45 Scopus-indexed research papers authored by university faculty members across diverse disciplines.',
                'submitted_at' => now()->subDays(2),
                'published_at' => null,
            ],
            [
                'pub_code' => 'PUB-2026-005',
                'title' => 'Campus Wellness and Mental Health Week 2026 Schedule of Activities',
                'category' => 'Campus Life',
                'author_id' => $contributor->id,
                'author_display' => 'Guidance & Counseling Center',
                'status' => Publication::STATUS_PUBLISHED,
                'views_count' => 1850,
                'downloads_count' => 510,
                'featured' => true,
                'similarity_index' => 1.8,
                'readership_score' => 8.9,
                'summary' => 'Workshops, mindfulness sessions, and free counseling consultations scheduled across all campus satellite units.',
                'submitted_at' => now()->subDays(9),
                'published_at' => now()->subDays(7),
            ],
            [
                'pub_code' => 'PUB-2026-006',
                'title' => 'Draft Proposal: Enhanced Cybersecurity Protocol for Student Data Management',
                'category' => 'Policy & Governance',
                'author_id' => $contributor->id,
                'author_display' => 'IT Infrastructure Directorate',
                'status' => Publication::STATUS_DRAFT,
                'views_count' => 0,
                'downloads_count' => 0,
                'featured' => false,
                'similarity_index' => 6.4,
                'readership_score' => 7.9,
                'summary' => 'Technical recommendations for zero-trust network implementation and multi-factor authentication for campus portals.',
                'submitted_at' => null,
                'published_at' => null,
            ],
            [
                'pub_code' => 'PUB-2026-007',
                'title' => 'University Alumni Homecoming 2026 Registration and Program Details',
                'category' => 'Announcements',
                'author_id' => $personnel->id,
                'author_display' => 'Alumni Relations Office',
                'status' => Publication::STATUS_PUBLISHED,
                'views_count' => 2680,
                'downloads_count' => 720,
                'featured' => false,
                'similarity_index' => 2.1,
                'readership_score' => 8.8,
                'summary' => 'Welcoming golden, silver, and pearl jubilarian batches back to the university grounds for grand reunions.',
                'submitted_at' => now()->subDays(22),
                'published_at' => now()->subDays(20),
            ],
            [
                'pub_code' => 'PUB-2026-008',
                'title' => 'Revised Undergraduate Thesis Formatting Manual 2026',
                'category' => 'Academic & Research',
                'author_id' => $contributor->id,
                'author_display' => 'University Curriculum Committee',
                'status' => Publication::STATUS_ARCHIVED,
                'views_count' => 4520,
                'downloads_count' => 2190,
                'featured' => false,
                'similarity_index' => 3.5,
                'readership_score' => 9.1,
                'summary' => 'Archived version of the 2026 edition, superseded by digital release v2.2.',
                'submitted_at' => now()->subDays(45),
                'published_at' => now()->subDays(40),
            ],
            [
                'pub_code' => 'PUB-2026-009',
                'title' => 'Commercialization Grant Opportunities for Engineering Innovations',
                'category' => 'Academic & Research',
                'author_id' => $contributor->id,
                'author_display' => 'Technology Transfer Office',
                'status' => Publication::STATUS_REJECTED,
                'views_count' => 0,
                'downloads_count' => 0,
                'featured' => false,
                'similarity_index' => 17.5,
                'readership_score' => 6.4,
                'summary' => 'Requires revision of intellectual property allocation clauses prior to resubmission.',
                'submitted_at' => now()->subDays(28),
                'published_at' => null,
            ],
        ];

        $seededPubs = [];
        foreach ($publicationsSeed as $item) {
            $seededPubs[$item['pub_code']] = Publication::updateOrCreate(
                ['pub_code' => $item['pub_code']],
                $item
            );
        }

        // Seed Approval Log for turnaround calculation
        if (ApprovalLog::count() === 0) {
            ApprovalLog::create([
                'publication_id' => $seededPubs['PUB-2026-001']->id,
                'reviewer_id' => $admin->id,
                'decision' => 'Approved',
                'notes' => 'Cleared all ethics checks and similarity verification.',
                'similarity_index' => 3.1,
                'decided_at' => now()->subDays(15),
            ]);
            ApprovalLog::create([
                'publication_id' => $seededPubs['PUB-2026-002']->id,
                'reviewer_id' => $personnel->id,
                'decision' => 'Approved',
                'notes' => 'Verified Board resolution attachment.',
                'similarity_index' => 2.4,
                'decided_at' => now()->subDays(12),
            ]);
        }

        // 3. Seed Digital Resources
        $resourcesSeed = [
            [
                'resource_code' => 'RES-001',
                'name' => 'University_Student_Handbook_2026_Edition.pdf',
                'category' => 'Handbook',
                'file_type' => 'pdf',
                'file_size_bytes' => 5033165,
                'file_size_label' => '4.8 MB',
                'uploaded_by_user_id' => $admin->id,
                'uploaded_by_office' => 'Student Affairs Office',
                'downloads_count' => 3210,
            ],
            [
                'resource_code' => 'RES-002',
                'name' => 'Faculty_Research_Publication_Template_IEEE.docx',
                'category' => 'Academic',
                'file_type' => 'docx',
                'file_size_bytes' => 839680,
                'file_size_label' => '820 KB',
                'uploaded_by_user_id' => $personnel->id,
                'uploaded_by_office' => 'Research Directorate',
                'downloads_count' => 1450,
            ],
            [
                'resource_code' => 'RES-003',
                'name' => 'Official_University_Brand_Identity_Guidelines.pdf',
                'category' => 'Branding',
                'file_type' => 'pdf',
                'file_size_bytes' => 13002342,
                'file_size_label' => '12.4 MB',
                'uploaded_by_user_id' => $personnel->id,
                'uploaded_by_office' => 'Public Affairs Office',
                'downloads_count' => 870,
            ],
            [
                'resource_code' => 'RES-004',
                'name' => 'Academic_Calendar_AY2026_2027_Approved.xlsx',
                'category' => 'Schedules',
                'file_type' => 'xlsx',
                'file_size_bytes' => 250880,
                'file_size_label' => '245 KB',
                'uploaded_by_user_id' => $admin->id,
                'uploaded_by_office' => 'University Registrar',
                'downloads_count' => 4190,
            ],
            [
                'resource_code' => 'RES-005',
                'name' => 'Campus_Master_Map_and_Emergency_Evacuation.png',
                'category' => 'Campus',
                'file_type' => 'image',
                'file_size_bytes' => 3355443,
                'file_size_label' => '3.2 MB',
                'uploaded_by_user_id' => $personnel->id,
                'uploaded_by_office' => 'Disaster Risk Reduction Office',
                'downloads_count' => 980,
            ],
        ];

        foreach ($resourcesSeed as $res) {
            Resource::updateOrCreate(['resource_code' => $res['resource_code']], $res);
        }

        // 4. Seed Feedback
        $feedbackSeed = [
            [
                'feedback_code' => 'FB-101',
                'user_id' => $student->id,
                'publication_id' => $seededPubs['PUB-2026-001']->id,
                'sender_name' => 'Alliah Miravalles (Student, CCS)',
                'sender_email' => 'a.miravalles@student.university.edu',
                'context_title' => 'Annual Research Colloquium 2026',
                'category' => 'Clarity',
                'message' => 'The formatting requirements for undergraduate student submissions were very clear. Would it be possible to provide an extra week for co-author verification?',
                'sentiment' => 'Positive',
                'status' => 'Pending Review',
            ],
            [
                'feedback_code' => 'FB-102',
                'user_id' => $contributor->id,
                'publication_id' => $seededPubs['PUB-2026-002']->id,
                'sender_name' => 'Prof. Arthur Pendelton',
                'sender_email' => 'a.pendelton@university.edu',
                'context_title' => 'Hybrid Learning Guidelines',
                'category' => 'Suggestion',
                'message' => 'We appreciate the clear guidelines for asynchronous class days. Suggesting that the library expand remote access licenses for Scopus to match student peak study hours.',
                'sentiment' => 'Positive',
                'status' => 'Pending Review',
            ],
            [
                'feedback_code' => 'FB-103',
                'user_id' => null,
                'publication_id' => $seededPubs['PUB-2026-007']->id,
                'sender_name' => 'Alumni Council Member (C. Reyes)',
                'sender_email' => 'c.reyes@alumni.university.edu',
                'context_title' => 'Alumni Homecoming Gala 2026',
                'category' => 'General',
                'message' => 'Outstanding communication portal layout. The event calendar sync with mobile calendars worked smoothly on our devices.',
                'sentiment' => 'Positive',
                'status' => 'Addressed',
                'editorial_response' => 'Thank you for the positive feedback. We have shared this with the Alumni Relations team.',
                'addressed_by' => $personnel->id,
                'addressed_at' => now()->subDays(2),
            ],
            [
                'feedback_code' => 'FB-104',
                'user_id' => null,
                'publication_id' => null,
                'sender_name' => 'Kenneth Yu (Eng Graduate Student)',
                'sender_email' => 'k.yu@student.university.edu',
                'context_title' => 'Digital Resource Management - IEEE Template',
                'category' => 'Access',
                'message' => 'The downloadable DOCX template was missing section 4 formatting instructions in the initial version. Thanks for the quick update yesterday!',
                'sentiment' => 'Positive',
                'status' => 'Addressed',
                'editorial_response' => 'Glad the updated IEEE DOCX template resolved the issue.',
                'addressed_by' => $personnel->id,
                'addressed_at' => now()->subDays(3),
            ],
        ];

        foreach ($feedbackSeed as $fb) {
            Feedback::updateOrCreate(['feedback_code' => $fb['feedback_code']], $fb);
        }

        // 5. Seed Sample Engagement Logs (for live 7d/30d/90d Analytics Charts)
        if (EngagementLog::count() === 0) {
            $categories = [
                'Academic & Research',
                'Policy & Governance',
                'Campus Life',
                'Announcements',
                'Student Affairs',
            ];
            $pubIds = array_values(array_map(fn ($p) => $p->id, $seededPubs));

            for ($day = 0; $day < 60; $day++) {
                $date = now()->subDays($day);
                $viewsCount = rand(4, 12);
                for ($i = 0; $i < $viewsCount; $i++) {
                    EngagementLog::create([
                        'publication_id' => $pubIds[array_rand($pubIds)],
                        'event_type' => ($i % 3 === 0) ? 'download' : 'view',
                        'category' => $categories[array_rand($categories)],
                        'occurred_at' => $date,
                    ]);
                }
            }
        }

        // 6. Seed Default System Settings
        $defaultSettings = [
            ['key' => 'institution_name', 'value' => 'Carlos Hilado Memorial State University', 'group' => 'general'],
            ['key' => 'academic_year', 'value' => '2026-2027', 'group' => 'general'],
            ['key' => 'default_license', 'value' => 'Open Access Institutional License', 'group' => 'general'],
            ['key' => 'desk_email', 'value' => 'publications.review@university.edu', 'group' => 'general'],
            ['key' => 'max_similarity_index', 'value' => '15', 'group' => 'automation'],
            ['key' => 'turnaround_target_days', 'value' => '5', 'group' => 'automation'],
            ['key' => 'auto_archive_superseded', 'value' => '1', 'group' => 'automation'],
            ['key' => 'auto_route_feedback', 'value' => '1', 'group' => 'automation'],
            ['key' => 'maintenance_mode', 'value' => '0', 'group' => 'governance'],
        ];

        foreach ($defaultSettings as $setting) {
            SystemSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // 7. Seed Initial Notifications
        if ($admin->notifications()->count() === 0) {
            $admin->notify(new SystemAlertNotification(
                title: 'New Publication Pending Your Approval',
                message: "Marcus Drake submitted 'Q3 Institutional Publication Digest' for editorial verification.",
                category: 'Approval',
                icon: 'fa-file-shield',
                level: 'warning',
                actionUrl: '/approval-queue'
            ));

            $admin->notify(new SystemAlertNotification(
                title: 'High Engagement Milestone Achieved',
                message: "'Hybrid Learning Guidelines' exceeded 3,000 views and 1,200 digital downloads.",
                category: 'Analytics',
                icon: 'fa-chart-line',
                level: 'success',
                actionUrl: '/analytics'
            ));
        }

        if ($student->notifications()->count() === 0) {
            $student->notify(new SystemAlertNotification(
                title: 'Student Handbook Released',
                message: 'AY 2026-2027 University Student Handbook is now ready for download.',
                category: 'System',
                icon: 'fa-book',
                level: 'info',
                actionUrl: '/resources'
            ));
        }
    }
}
