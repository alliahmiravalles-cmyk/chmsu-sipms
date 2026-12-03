<?php
/**
 * CHMSU SIPMS - Schema Creation & Seed Data (database/init.php)
 */

function sipms_create_schema(PDO $pdo): void
{
    $isSqlite = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite';
    $autoInc = $isSqlite ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT AUTO_INCREMENT PRIMARY KEY';

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id {$autoInc},
            user_code VARCHAR(20) UNIQUE NOT NULL,
            name VARCHAR(255) NOT NULL,
            short_name VARCHAR(120) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            role VARCHAR(30) NOT NULL DEFAULT 'student',
            department VARCHAR(255) DEFAULT NULL,
            student_or_employee_id VARCHAR(60) DEFAULT NULL,
            avatar_url VARCHAR(500) DEFAULT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'Active',
            last_active_at DATETIME DEFAULT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS publications (
            id {$autoInc},
            pub_code VARCHAR(30) UNIQUE NOT NULL,
            title VARCHAR(255) NOT NULL,
            category VARCHAR(100) NOT NULL,
            author_id INT DEFAULT NULL,
            author_display VARCHAR(255) NOT NULL,
            summary TEXT NOT NULL,
            content TEXT DEFAULT NULL,
            file_path VARCHAR(500) DEFAULT NULL,
            status VARCHAR(30) NOT NULL DEFAULT 'Draft',
            featured INT NOT NULL DEFAULT 0,
            similarity_index REAL NOT NULL DEFAULT 3.5,
            dean_verified INT NOT NULL DEFAULT 1,
            readership_score REAL NOT NULL DEFAULT 8.5,
            views_count INT NOT NULL DEFAULT 0,
            downloads_count INT NOT NULL DEFAULT 0,
            submitted_at DATETIME DEFAULT NULL,
            published_at DATETIME DEFAULT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS approval_logs (
            id {$autoInc},
            publication_id INT NOT NULL,
            reviewer_id INT DEFAULT NULL,
            decision VARCHAR(30) NOT NULL,
            notes TEXT DEFAULT NULL,
            similarity_index REAL DEFAULT NULL,
            decided_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (publication_id) REFERENCES publications(id) ON DELETE CASCADE,
            FOREIGN KEY (reviewer_id) REFERENCES users(id) ON DELETE SET NULL
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS resources (
            id {$autoInc},
            resource_code VARCHAR(30) UNIQUE NOT NULL,
            name VARCHAR(255) NOT NULL,
            category VARCHAR(100) NOT NULL,
            file_type VARCHAR(20) NOT NULL DEFAULT 'pdf',
            file_path VARCHAR(500) DEFAULT NULL,
            file_size_bytes INT NOT NULL DEFAULT 0,
            file_size_label VARCHAR(30) NOT NULL DEFAULT '0 KB',
            uploaded_by_user_id INT DEFAULT NULL,
            uploaded_by_office VARCHAR(255) NOT NULL,
            downloads_count INT NOT NULL DEFAULT 0,
            is_archived INT NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (uploaded_by_user_id) REFERENCES users(id) ON DELETE SET NULL
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS feedback (
            id {$autoInc},
            feedback_code VARCHAR(30) UNIQUE NOT NULL,
            user_id INT DEFAULT NULL,
            publication_id INT DEFAULT NULL,
            sender_name VARCHAR(255) NOT NULL,
            sender_email VARCHAR(255) NOT NULL,
            context_title VARCHAR(255) NOT NULL,
            category VARCHAR(50) NOT NULL DEFAULT 'General',
            message TEXT NOT NULL,
            sentiment VARCHAR(20) NOT NULL DEFAULT 'Positive',
            status VARCHAR(30) NOT NULL DEFAULT 'Pending Review',
            editorial_response TEXT DEFAULT NULL,
            addressed_by INT DEFAULT NULL,
            addressed_at DATETIME DEFAULT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
            FOREIGN KEY (publication_id) REFERENCES publications(id) ON DELETE SET NULL,
            FOREIGN KEY (addressed_by) REFERENCES users(id) ON DELETE SET NULL
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS engagement_logs (
            id {$autoInc},
            publication_id INT DEFAULT NULL,
            resource_id INT DEFAULT NULL,
            user_id INT DEFAULT NULL,
            event_type VARCHAR(20) NOT NULL DEFAULT 'view',
            category VARCHAR(100) DEFAULT NULL,
            ip_address VARCHAR(45) DEFAULT NULL,
            occurred_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (publication_id) REFERENCES publications(id) ON DELETE CASCADE,
            FOREIGN KEY (resource_id) REFERENCES resources(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS notifications (
            id {$autoInc},
            notif_code VARCHAR(30) UNIQUE NOT NULL,
            user_id INT DEFAULT NULL,
            target_role VARCHAR(30) DEFAULT NULL,
            title VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            category VARCHAR(50) NOT NULL DEFAULT 'System',
            icon VARCHAR(60) NOT NULL DEFAULT 'fa-circle-info',
            type VARCHAR(20) NOT NULL DEFAULT 'info',
            action_url VARCHAR(255) DEFAULT 'dashboard.php',
            is_read INT NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS system_settings (
            setting_key VARCHAR(100) PRIMARY KEY,
            setting_value TEXT DEFAULT NULL,
            setting_group VARCHAR(50) NOT NULL DEFAULT 'general',
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ");
}

function sipms_seed_database(PDO $pdo): void
{
    $defaultPassword = password_hash('password123', PASSWORD_DEFAULT);
    $now = date('Y-m-d H:i:s');

    // 1. Users
    $users = [
        ['USR-001', 'Dr. Alexander Sterling', 'Dr. Sterling', 'a.sterling@university.edu', $defaultPassword, 'admin', 'Office of the Vice President for Academic Affairs', 'EMP-2026-0001', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80', 'Active', date('Y-m-d H:i:s', strtotime('-15 minutes'))],
        ['USR-002', 'Marcus Drake', 'Marcus Drake', 'm.drake@university.edu', $defaultPassword, 'personnel', 'University Information & Publications Office', 'EMP-2026-0014', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=120&q=80', 'Active', date('Y-m-d H:i:s', strtotime('-5 minutes'))],
        ['USR-003', 'Prof. Elena Rostova', 'Prof. Rostova', 'e.rostova@university.edu', $defaultPassword, 'contributor', 'College of Computer Studies', 'FAC-2026-0118', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=120&q=80', 'Active', date('Y-m-d H:i:s', strtotime('-1 day'))],
        ['USR-004', 'Alliah Miravalles', 'Alliah Miravalles', 'a.miravalles@student.university.edu', $defaultPassword, 'student', 'College of Computer Studies (BSCS 4-A)', '2026-0814', '', 'Active', date('Y-m-d H:i:s', strtotime('-2 days'))],
        ['USR-005', 'Dr. Harrison Ford', 'Dr. Ford', 'h.ford@university.edu', $defaultPassword, 'contributor', 'Department of Humanities', 'FAC-2026-0205', '', 'Inactive', date('Y-m-d H:i:s', strtotime('-14 days'))],
    ];

    $stmtUser = $pdo->prepare("
        INSERT OR IGNORE INTO users
        (user_code, name, short_name, email, password_hash, role, department, student_or_employee_id, avatar_url, status, last_active_at, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    foreach ($users as $u) {
        $stmtUser->execute(array_merge($u, [$now]));
    }

    // Resolve IDs
    $userIds = [];
    foreach ($pdo->query("SELECT id, user_code FROM users") as $row) {
        $userIds[$row['user_code']] = (int) $row['id'];
    }

    $adminId = $userIds['USR-001'] ?? 1;
    $personnelId = $userIds['USR-002'] ?? 2;
    $contributorId = $userIds['USR-003'] ?? 3;
    $studentId = $userIds['USR-004'] ?? 4;

    // 2. Publications
    $pubs = [
        ['PUB-2026-001', 'Annual University Research Colloquium 2026: Call for Papers', 'Academic & Research', $adminId, 'Dr. Eleanor Vance (VP Academic Affairs)', 'The Office of Research invites faculty, graduate, and undergraduate researchers to submit abstracts on sustainable innovation, smart technologies, and community impact.', 'Published', 1, 3.1, 1, 9.2, 1420, 388, date('Y-m-d H:i:s', strtotime('-18 days')), date('Y-m-d H:i:s', strtotime('-15 days'))],
        ['PUB-2026-002', 'University Board Approves Hybrid Learning Guidelines for AY 2026-2027', 'Policy & Governance', $adminId, 'Office of the University Registrar', 'New academic guidelines outlining hybrid class attendance, digital submissions, and proctored examinations have been ratified.', 'Published', 1, 2.4, 1, 9.6, 3120, 1250, date('Y-m-d H:i:s', strtotime('-14 days')), date('Y-m-d H:i:s', strtotime('-12 days'))],
        ['PUB-2026-003', 'Guidelines for Institutional Digital Resource Access and Ethical Usage', 'Student Affairs', $personnelId, 'Library Information Services', 'Updated policies on accessing digital journals, cloud repositories, and high-performance computing clusters on campus.', 'Published', 0, 5.0, 1, 8.4, 940, 412, date('Y-m-d H:i:s', strtotime('-12 days')), date('Y-m-d H:i:s', strtotime('-10 days'))],
        ['PUB-2026-004', 'Q3 Institutional Publication Digest: Faculty Achievements and Citations', 'Academic & Research', $personnelId, 'Publications Personnel (Marcus Drake)', 'A quarterly overview highlighting 45 Scopus-indexed research papers authored by university faculty members across diverse disciplines.', 'Pending Approval', 0, 4.2, 1, 8.7, 0, 0, date('Y-m-d H:i:s', strtotime('-2 days')), null],
        ['PUB-2026-005', 'Campus Wellness and Mental Health Week 2026 Schedule of Activities', 'Campus Life', $contributorId, 'Guidance & Counseling Center', 'Workshops, mindfulness sessions, and free counseling consultations scheduled across all campus satellite units.', 'Published', 1, 1.8, 1, 8.9, 1850, 510, date('Y-m-d H:i:s', strtotime('-9 days')), date('Y-m-d H:i:s', strtotime('-7 days'))],
        ['PUB-2026-006', 'Draft Proposal: Enhanced Cybersecurity Protocol for Student Data Management', 'Policy & Governance', $contributorId, 'IT Infrastructure Directorate', 'Technical recommendations for zero-trust network implementation and multi-factor authentication for campus portals.', 'Draft', 0, 6.4, 1, 7.9, 0, 0, null, null],
        ['PUB-2026-007', 'University Alumni Homecoming 2026 Registration and Program Details', 'Announcements', $personnelId, 'Alumni Relations Office', 'Welcoming golden, silver, and pearl jubilarian batches back to the university grounds for grand reunions.', 'Published', 0, 2.1, 1, 8.8, 2680, 720, date('Y-m-d H:i:s', strtotime('-22 days')), date('Y-m-d H:i:s', strtotime('-20 days'))],
        ['PUB-2026-008', 'Revised Undergraduate Thesis Formatting Manual 2026', 'Academic & Research', $contributorId, 'University Curriculum Committee', 'Archived version of the 2026 edition, superseded by digital release v2.2.', 'Archived', 0, 3.5, 1, 9.1, 4520, 2190, date('Y-m-d H:i:s', strtotime('-45 days')), date('Y-m-d H:i:s', strtotime('-40 days'))],
        ['PUB-2026-009', 'Commercialization Grant Opportunities for Engineering Innovations', 'Academic & Research', $contributorId, 'Technology Transfer Office', 'Requires revision of intellectual property allocation clauses prior to resubmission.', 'Rejected', 0, 17.5, 0, 6.4, 0, 0, date('Y-m-d H:i:s', strtotime('-28 days')), null],
        ['PUB-2026-010', 'Sustainable Smart Agriculture IoT Deployment in Negros Occidental', 'Academic & Research', $contributorId, 'Prof. Elena Rostova (College of Computer Studies)', 'Field evaluation of low-power LoRaWAN soil telemetry sensors developed by CHMSU CCS faculty and senior students.', 'Pending Approval', 0, 3.8, 1, 9.1, 0, 0, date('Y-m-d H:i:s', strtotime('-1 day')), null],
    ];

    $stmtPub = $pdo->prepare("
        INSERT OR IGNORE INTO publications
        (pub_code, title, category, author_id, author_display, summary, status, featured, similarity_index, dean_verified, readership_score, views_count, downloads_count, submitted_at, published_at, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    foreach ($pubs as $p) {
        $created = $p[13] ?? date('Y-m-d H:i:s', strtotime('-5 days'));
        $stmtPub->execute(array_merge($p, [$created, $now]));
    }

    $pubIds = [];
    foreach ($pdo->query("SELECT id, pub_code FROM publications") as $row) {
        $pubIds[$row['pub_code']] = (int) $row['id'];
    }

    // 3. Approval Logs
    if ((int) $pdo->query("SELECT COUNT(*) FROM approval_logs")->fetchColumn() === 0) {
        $stmtLog = $pdo->prepare("INSERT INTO approval_logs (publication_id, reviewer_id, decision, notes, similarity_index, decided_at) VALUES (?, ?, ?, ?, ?, ?)");
        $stmtLog->execute([$pubIds['PUB-2026-001'], $adminId, 'Approved', 'Cleared ethics and similarity checks.', 3.1, date('Y-m-d H:i:s', strtotime('-15 days'))]);
        $stmtLog->execute([$pubIds['PUB-2026-002'], $personnelId, 'Approved', 'Board resolution verified.', 2.4, date('Y-m-d H:i:s', strtotime('-12 days'))]);
        $stmtLog->execute([$pubIds['PUB-2026-005'], $personnelId, 'Approved', 'Campus wellness schedule confirmed.', 1.8, date('Y-m-d H:i:s', strtotime('-7 days'))]);
    }

    // 4. Digital Resources
    $resources = [
        ['RES-001', 'University_Student_Handbook_2026_Edition.pdf', 'Handbook', 'pdf', null, 5033165, '4.8 MB', $adminId, 'Student Affairs Office', 3210, 0, date('Y-m-d H:i:s', strtotime('-20 days'))],
        ['RES-002', 'Faculty_Research_Publication_Template_IEEE.docx', 'Academic', 'docx', null, 839680, '820 KB', $personnelId, 'Research Directorate', 1450, 0, date('Y-m-d H:i:s', strtotime('-15 days'))],
        ['RES-003', 'Official_University_Brand_Identity_Guidelines.pdf', 'Branding', 'pdf', null, 13002342, '12.4 MB', $personnelId, 'Public Affairs Office', 870, 0, date('Y-m-d H:i:s', strtotime('-30 days'))],
        ['RES-004', 'Academic_Calendar_AY2026_2027_Approved.xlsx', 'Schedules', 'xlsx', null, 250880, '245 KB', $adminId, 'University Registrar', 4190, 0, date('Y-m-d H:i:s', strtotime('-10 days'))],
        ['RES-005', 'Campus_Master_Map_and_Emergency_Evacuation.png', 'Campus', 'image', null, 3355443, '3.2 MB', $personnelId, 'Disaster Risk Reduction Office', 980, 0, date('Y-m-d H:i:s', strtotime('-40 days'))],
    ];

    $stmtRes = $pdo->prepare("
        INSERT OR IGNORE INTO resources
        (resource_code, name, category, file_type, file_path, file_size_bytes, file_size_label, uploaded_by_user_id, uploaded_by_office, downloads_count, is_archived, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    foreach ($resources as $r) {
        $stmtRes->execute($r);
    }

    // 5. Feedback
    $feedback = [
        ['FB-101', $studentId, $pubIds['PUB-2026-001'] ?? null, 'Alliah Miravalles (Student, CCS)', 'a.miravalles@student.university.edu', 'Annual Research Colloquium 2026', 'Clarity', 'The formatting requirements for undergraduate student submissions were very clear. Would it be possible to provide an extra week for co-author verification?', 'Positive', 'Pending Review', null, null, null, date('Y-m-d H:i:s', strtotime('-2 days'))],
        ['FB-102', $contributorId, $pubIds['PUB-2026-002'] ?? null, 'Prof. Arthur Pendelton', 'a.pendelton@university.edu', 'Hybrid Learning Guidelines', 'Suggestion', 'We appreciate the clear guidelines for asynchronous class days. Suggesting that the library expand remote access licenses for Scopus to match student peak study hours.', 'Positive', 'Pending Review', null, null, null, date('Y-m-d H:i:s', strtotime('-3 days'))],
        ['FB-103', null, $pubIds['PUB-2026-007'] ?? null, 'Alumni Council Member (C. Reyes)', 'c.reyes@alumni.university.edu', 'Alumni Homecoming Gala 2026', 'General', 'Outstanding communication portal layout. The event calendar sync with mobile calendars worked smoothly on our devices.', 'Positive', 'Addressed', 'Thank you! We shared your feedback with the Alumni Relations team.', $personnelId, date('Y-m-d H:i:s', strtotime('-4 days')), date('Y-m-d H:i:s', strtotime('-5 days'))],
        ['FB-104', $studentId, null, 'Alliah Miravalles (Student, CCS)', 'a.miravalles@student.university.edu', 'Digital Resource Management - IEEE Template', 'Access', 'The downloadable DOCX template was missing section 4 formatting instructions in the initial version. Thanks for the quick update!', 'Positive', 'Addressed', 'Glad the updated IEEE DOCX template resolved the issue.', $personnelId, date('Y-m-d H:i:s', strtotime('-5 days')), date('Y-m-d H:i:s', strtotime('-6 days'))],
    ];

    $stmtFb = $pdo->prepare("
        INSERT OR IGNORE INTO feedback
        (feedback_code, user_id, publication_id, sender_name, sender_email, context_title, category, message, sentiment, status, editorial_response, addressed_by, addressed_at, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    foreach ($feedback as $fb) {
        $stmtFb->execute($fb);
    }

    // 6. Engagement Logs (seed 75 days for rich 7d/30d/90d charts)
    if ((int) $pdo->query("SELECT COUNT(*) FROM engagement_logs")->fetchColumn() === 0) {
        $cats = ['Academic & Research', 'Policy & Governance', 'Campus Life', 'Announcements', 'Student Affairs'];
        $pubIdList = array_values($pubIds);
        $stmtEng = $pdo->prepare("INSERT INTO engagement_logs (publication_id, event_type, category, occurred_at) VALUES (?, ?, ?, ?)");

        for ($d = 0; $d < 75; $d++) {
            $dateStr = date('Y-m-d H:i:s', strtotime("-{$d} days"));
            $count = 6 + ($d % 5);
            for ($i = 0; $i < $count; $i++) {
                $cat = $cats[($d + $i) % count($cats)];
                $pid = $pubIdList[($d + $i) % count($pubIdList)];
                $type = ($i % 3 === 0) ? 'download' : 'view';
                $stmtEng->execute([$pid, $type, $cat, $dateStr]);
            }
        }
    }

    // 7. Notifications
    $notifs = [
        ['NOTIF-01', null, 'admin', 'New Publication Pending Your Approval', "Marcus Drake submitted 'Q3 Institutional Publication Digest' for editorial verification.", 'Approval', 'fa-file-shield', 'warning', 'approval-queue.php', 0, date('Y-m-d H:i:s', strtotime('-10 minutes'))],
        ['NOTIF-02', null, 'admin', 'High Engagement Milestone Achieved', "'Hybrid Learning Guidelines' exceeded 3,000 views and 1,200 digital downloads.", 'Analytics', 'fa-chart-line', 'success', 'analytics.php', 0, date('Y-m-d H:i:s', strtotime('-1 hour'))],
        ['NOTIF-03', null, 'personnel', 'New Reader Feedback Received', 'Alliah Miravalles submitted feedback regarding Annual Research Colloquium 2026.', 'Feedback', 'fa-comment-dots', 'info', 'feedback.php', 0, date('Y-m-d H:i:s', strtotime('-2 hours'))],
        ['NOTIF-04', $contributorId, 'contributor', 'Manuscript Queued for Editorial Review', "Your submission 'Sustainable Smart Agriculture IoT Deployment' is now in the review queue.", 'Approval', 'fa-file-shield', 'info', 'publications.php', 0, date('Y-m-d H:i:s', strtotime('-3 hours'))],
        ['NOTIF-05', $studentId, 'student', 'Student Handbook Released', 'AY 2026-2027 University Student Handbook is now ready for download in Digital Resources.', 'System', 'fa-book', 'success', 'resources.php', 0, date('Y-m-d H:i:s', strtotime('-4 hours'))],
        ['NOTIF-06', null, 'all', 'System Online with Live Database Backend', 'CHMSU SIPMS is now running with persistent database storage and role-based access control.', 'System', 'fa-circle-info', 'info', 'dashboard.php', 1, date('Y-m-d H:i:s', strtotime('-1 day'))],
    ];

    $stmtNotif = $pdo->prepare("
        INSERT OR IGNORE INTO notifications
        (notif_code, user_id, target_role, title, message, category, icon, type, action_url, is_read, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    foreach ($notifs as $n) {
        $stmtNotif->execute($n);
    }

    // 8. System Settings
    $settings = [
        ['institution_name', 'Carlos Hilado Memorial State University', 'general'],
        ['academic_year', '2026-2027', 'general'],
        ['default_license', 'Open Access Institutional License', 'general'],
        ['desk_email', 'publications.review@university.edu', 'general'],
        ['max_similarity_index', '15', 'automation'],
        ['turnaround_target_days', '5', 'automation'],
        ['auto_archive_superseded', '1', 'automation'],
        ['auto_route_feedback', '1', 'automation'],
        ['maintenance_mode', '0', 'governance'],
    ];

    $stmtSet = $pdo->prepare("INSERT OR IGNORE INTO system_settings (setting_key, setting_value, setting_group, updated_at) VALUES (?, ?, ?, ?)");
    foreach ($settings as $s) {
        $stmtSet->execute([$s[0], $s[1], $s[2], $now]);
    }
}
