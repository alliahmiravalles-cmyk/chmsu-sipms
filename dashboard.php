<?php
/**
 * Role-Based Dashboard Engine (dashboard.php)
 * Dynamic Institutional View Adapter for:
 * 1. Administrator (Dr. Alexander Sterling)
 * 2. Publication Personnel (Marcus Drake)
 * 3. Faculty Contributor (Prof. Elena Rostova)
 * 4. Student User (Alliah Miravalles)
 */
include 'includes/header.php';

$pageTitles = [
    'admin' => 'Institutional Executive Dashboard',
    'personnel' => 'Editorial Review Desk',
    'contributor' => 'Faculty Submissions Dashboard',
    'student' => 'CHMSU Student Information Portal'
];
$pageTitle = $pageTitles[$currentRole] ?? 'Portal Dashboard';
$breadcrumb = ($currentRole === 'student') ? 'Student Feed' : 'Overview';
$extraScripts = ['assets/js/dashboard.js'];

// Live DB KPIs for all 4 dashboard views
$dbTotalPubs = (int) $pdo->query("SELECT COUNT(*) FROM publications")->fetchColumn();
$dbPublishedPubs = (int) $pdo->query("SELECT COUNT(*) FROM publications WHERE status = 'Published'")->fetchColumn();
$dbPendingPubs = (int) $pdo->query("SELECT COUNT(*) FROM publications WHERE status = 'Pending Approval'")->fetchColumn();
$dbTotalViews = (int) $pdo->query("SELECT COALESCE(SUM(views_count), 0) FROM publications")->fetchColumn();
$dbTotalDownloads = (int) $pdo->query("SELECT COALESCE(SUM(downloads_count), 0) FROM publications")->fetchColumn()
    + (int) $pdo->query("SELECT COALESCE(SUM(downloads_count), 0) FROM resources")->fetchColumn();
$dbTotalEngagements = $dbTotalViews + $dbTotalDownloads;
$dbAcceptRate = $dbTotalPubs > 0 ? round(($dbPublishedPubs / $dbTotalPubs) * 100, 1) : 0;
$dbActiveNotices = (int) $pdo->query("SELECT COUNT(*) FROM publications WHERE status = 'Published' AND category IN ('Announcements','Policy & Governance')")->fetchColumn();
$dbHandbooksCount = (int) $pdo->query("SELECT COUNT(*) FROM resources WHERE is_archived = 0")->fetchColumn();
$dbContributorsCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'contributor' AND status = 'Active'")->fetchColumn();

$stmtMyInq = $pdo->prepare("SELECT COUNT(*) AS total, SUM(CASE WHEN status='Addressed' THEN 1 ELSE 0 END) AS resolved FROM feedback WHERE user_id = ? OR LOWER(sender_email) = LOWER(?)");
$stmtMyInq->execute([$currentUser['db_id'], $currentUser['email']]);
$myInqRow = $stmtMyInq->fetch() ?: ['total' => 0, 'resolved' => 0];
$dbMyInquiries = (int) ($myInqRow['total'] ?? 0);
$dbMyResolved = (int) ($myInqRow['resolved'] ?? 0);

$stmtMySubs = $pdo->prepare("SELECT COUNT(*) AS total, SUM(CASE WHEN status='Published' THEN 1 ELSE 0 END) AS pub, SUM(CASE WHEN status='Pending Approval' THEN 1 ELSE 0 END) AS pend, COALESCE(SUM(views_count), 0) AS views FROM publications WHERE author_id = ?");
$stmtMySubs->execute([$currentUser['db_id']]);
$mySubRow = $stmtMySubs->fetch() ?: ['total' => 0, 'pub' => 0, 'pend' => 0, 'views' => 0];
$dbMyTotalSubs = (int) ($mySubRow['total'] ?? 0);
$dbMyPublished = (int) ($mySubRow['pub'] ?? 0);
$dbMyPending = (int) ($mySubRow['pend'] ?? 0);
$dbMyViews = (int) ($mySubRow['views'] ?? 0);
$dbMyAcceptRate = $dbMyTotalSubs > 0 ? round(($dbMyPublished / $dbMyTotalSubs) * 100, 1) : 0;
?>

<div class="app-container">
  <!-- Sidebar Navigation -->
  <?php include 'includes/sidebar.php'; ?>

  <!-- Main Content Shell -->
  <main class="app-main">
    <!-- Top Navbar -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Dashboard Main Page Content -->
    <div class="page-content">

      <?php if ($currentRole === 'student'): ?>
      <!-- ==============================================================
           1. STUDENT PORTAL & KNOWLEDGE FEED VIEW
           ============================================================== -->
      
      <!-- Student Banner -->
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
        <div>
          <div style="display:inline-flex; align-items:center; gap:8px; padding:4px 12px; background:#dcfce7; color:#166534; border-radius:var(--radius-full); font-size:0.75rem; font-weight:700; text-transform:uppercase; margin-bottom:8px;">
            <i class="fa-solid fa-graduation-cap"></i> Student Information Gateway &bull; AY 2026-2027
          </div>
          <h1 style="font-size:1.6rem; margin-bottom:4px; color:var(--primary-navy);">
            CHMSU Student Portal & Knowledge Hub
          </h1>
          <p style="font-size:0.85rem; color:var(--text-muted); margin:0;">
            Welcome, <strong><?php echo htmlspecialchars($currentUser['badge']); ?></strong> (<?php echo htmlspecialchars($currentUser['department']); ?>). Access verified university gazettes, download student handbooks, and track campus advisories.
          </p>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <a href="resources.php" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-download"></i> Student Handbooks
          </a>
          <a href="feedback.php" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-comment-dots"></i> Submit Inquiry
          </a>
        </div>
      </div>

      <!-- Student KPI Cards -->
      <div class="stat-card-grid">
        <div class="stat-card emerald">
          <div class="stat-info">
            <span class="stat-label">Official Campus Notices</span>
            <div class="stat-value"><?php echo $dbActiveNotices; ?></div>
            <div class="stat-trend positive">
              <i class="fa-solid fa-circle-check"></i>
              <span>Active Advisories</span>
            </div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-bullhorn"></i></div>
        </div>

        <div class="stat-card gold">
          <div class="stat-info">
            <span class="stat-label">Downloadable Handbooks</span>
            <div class="stat-value"><?php echo $dbHandbooksCount; ?></div>
            <div class="stat-trend neutral">
              <i class="fa-solid fa-file-pdf"></i>
              <span>Official University Guides</span>
            </div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-book-bookmark"></i></div>
        </div>

        <div class="stat-card purple">
          <div class="stat-info">
            <span class="stat-label">Published Research & Gazettes</span>
            <div class="stat-value"><?php echo $dbPublishedPubs; ?></div>
            <div class="stat-trend positive">
              <i class="fa-solid fa-newspaper"></i>
              <span>Open Access Catalog</span>
            </div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-book-open-reader"></i></div>
        </div>

        <div class="stat-card amber">
          <div class="stat-info">
            <span class="stat-label">My Inquiries & Feedback</span>
            <div class="stat-value"><?php echo $dbMyInquiries; ?></div>
            <div class="stat-trend positive">
              <i class="fa-solid fa-check-double"></i>
              <span><?php echo $dbMyResolved; ?> Resolved &bull; <?php echo max(0, $dbMyInquiries - $dbMyResolved); ?> Under Review</span>
            </div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-comments"></i></div>
        </div>
      </div>

      <!-- Student Two-Column Grid -->
      <div class="charts-two-col" style="grid-template-columns: 2fr 1fr; margin-bottom:24px;">
        
        <!-- Left: Verified Campus Advisories Feed -->
        <div class="card" style="margin-bottom:0;">
          <div class="card-header">
            <h3>
              <i class="fa-solid fa-newspaper" style="color:var(--accent-gold);"></i>
              Official Gazettes & Academic Advisories
            </h3>
            <a href="index.php#announcements" class="badge badge-info" style="font-size:0.7rem; text-decoration:none;">View All on Public Portal &rarr;</a>
          </div>

          <div style="display:flex; flex-direction:column; gap:16px;">
            <article style="padding:16px; border:1px solid var(--border-light); border-radius:var(--radius-md); background:#ffffff;">
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                <span class="badge badge-published">Academic & Research</span>
                <span style="font-size:0.75rem; color:var(--text-light);"><i class="fa-regular fa-clock"></i> Oct 18, 2026</span>
              </div>
              <h4 style="font-size:1.05rem; color:var(--primary-navy); margin-bottom:6px;">
                Annual University Research Colloquium 2026: Call for Papers
              </h4>
              <p style="font-size:0.83rem; color:var(--text-muted); line-height:1.5; margin-bottom:12px;">
                The Office of Research invites undergraduate and graduate students to submit abstracts on sustainable innovation, smart technologies, and community impact colloquium presentation.
              </p>
              <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border-subtle); padding-top:10px;">
                <span style="font-size:0.75rem; color:var(--text-light);"><i class="fa-solid fa-user-pen"></i> Dr. Eleanor Vance (VP Academic Affairs)</span>
                <a href="index.php" class="btn btn-outline-primary btn-sm" style="font-size:0.75rem; padding:4px 10px;">Read Abstract &rarr;</a>
              </div>
            </article>

            <article style="padding:16px; border:1px solid var(--border-light); border-radius:var(--radius-md); background:#ffffff;">
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                <span class="badge badge-published">Policy & Governance</span>
                <span style="font-size:0.75rem; color:var(--text-light);"><i class="fa-regular fa-clock"></i> Oct 16, 2026</span>
              </div>
              <h4 style="font-size:1.05rem; color:var(--primary-navy); margin-bottom:6px;">
                University Board Approves Hybrid Learning Guidelines for AY 2026-2027
              </h4>
              <p style="font-size:0.83rem; color:var(--text-muted); line-height:1.5; margin-bottom:12px;">
                New academic guidelines outlining hybrid class attendance, digital submissions, and proctored examinations have been ratified by the university academic council.
              </p>
              <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border-subtle); padding-top:10px;">
                <span style="font-size:0.75rem; color:var(--text-light);"><i class="fa-solid fa-building-columns"></i> Office of the University Registrar</span>
                <a href="index.php" class="btn btn-outline-primary btn-sm" style="font-size:0.75rem; padding:4px 10px;">Read Abstract &rarr;</a>
              </div>
            </article>

            <article style="padding:16px; border:1px solid var(--border-light); border-radius:var(--radius-md); background:#ffffff;">
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                <span class="badge badge-published">Campus Life</span>
                <span style="font-size:0.75rem; color:var(--text-light);"><i class="fa-regular fa-clock"></i> Oct 10, 2026</span>
              </div>
              <h4 style="font-size:1.05rem; color:var(--primary-navy); margin-bottom:6px;">
                Campus Wellness and Mental Health Week 2026 Schedule of Activities
              </h4>
              <p style="font-size:0.83rem; color:var(--text-muted); line-height:1.5; margin-bottom:12px;">
                Free counseling sessions, wellness seminars, and recreational student organization programs across all university campuses and colleges.
              </p>
              <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border-subtle); padding-top:10px;">
                <span style="font-size:0.75rem; color:var(--text-light);"><i class="fa-solid fa-heart-pulse"></i> Guidance & Counseling Center</span>
                <a href="index.php" class="btn btn-outline-primary btn-sm" style="font-size:0.75rem; padding:4px 10px;">Read Abstract &rarr;</a>
              </div>
            </article>
          </div>
        </div>

        <!-- Right: Essential Student Downloads & Feedback -->
        <div style="display:flex; flex-direction:column; gap:20px;">
          <!-- Downloads Card -->
          <div class="card" style="margin-bottom:0;">
            <div class="card-header">
              <h3>
                <i class="fa-solid fa-folder-arrow-down" style="color:var(--primary-navy);"></i>
                Official Downloads
              </h3>
              <a href="resources.php" class="badge badge-info" style="font-size:0.68rem; text-decoration:none;">Catalog</a>
            </div>
            
            <div style="display:flex; flex-direction:column; gap:12px;">
              <div style="display:flex; justify-content:space-between; align-items:center; padding:10px; border-radius:var(--radius-md); background:var(--bg-main);">
                <div style="display:flex; align-items:center; gap:10px;">
                  <i class="fa-solid fa-file-pdf" style="color:#ef4444; font-size:1.4rem;"></i>
                  <div>
                    <div style="font-size:0.82rem; font-weight:700; color:var(--primary-navy);">Student Handbook 2026</div>
                    <div style="font-size:0.7rem; color:var(--text-muted);">PDF &bull; 4.8 MB &bull; 3,210 DLs</div>
                  </div>
                </div>
                <a href="resources.php" class="btn btn-secondary btn-sm" style="padding:4px 8px;" title="Download Handbook"><i class="fa-solid fa-download"></i></a>
              </div>

              <div style="display:flex; justify-content:space-between; align-items:center; padding:10px; border-radius:var(--radius-md); background:var(--bg-main);">
                <div style="display:flex; align-items:center; gap:10px;">
                  <i class="fa-solid fa-file-excel" style="color:#10b981; font-size:1.4rem;"></i>
                  <div>
                    <div style="font-size:0.82rem; font-weight:700; color:var(--primary-navy);">Academic Calendar AY 26-27</div>
                    <div style="font-size:0.7rem; color:var(--text-muted);">XLSX &bull; 245 KB &bull; 4,190 DLs</div>
                  </div>
                </div>
                <a href="resources.php" class="btn btn-secondary btn-sm" style="padding:4px 8px;" title="Download Calendar"><i class="fa-solid fa-download"></i></a>
              </div>

              <div style="display:flex; justify-content:space-between; align-items:center; padding:10px; border-radius:var(--radius-md); background:var(--bg-main);">
                <div style="display:flex; align-items:center; gap:10px;">
                  <i class="fa-solid fa-file-word" style="color:#2563eb; font-size:1.4rem;"></i>
                  <div>
                    <div style="font-size:0.82rem; font-weight:700; color:var(--primary-navy);">Thesis Format Manual</div>
                    <div style="font-size:0.7rem; color:var(--text-muted);">DOCX &bull; 820 KB &bull; 1,450 DLs</div>
                  </div>
                </div>
                <a href="resources.php" class="btn btn-secondary btn-sm" style="padding:4px 8px;" title="Download Template"><i class="fa-solid fa-download"></i></a>
              </div>

              <div style="display:flex; justify-content:space-between; align-items:center; padding:10px; border-radius:var(--radius-md); background:var(--bg-main);">
                <div style="display:flex; align-items:center; gap:10px;">
                  <i class="fa-solid fa-map-location-dot" style="color:var(--accent-gold-dark); font-size:1.4rem;"></i>
                  <div>
                    <div style="font-size:0.82rem; font-weight:700; color:var(--primary-navy);">Campus Evacuation Map</div>
                    <div style="font-size:0.7rem; color:var(--text-muted);">PNG &bull; 3.2 MB &bull; 980 DLs</div>
                  </div>
                </div>
                <a href="resources.php" class="btn btn-secondary btn-sm" style="padding:4px 8px;" title="Download Map"><i class="fa-solid fa-download"></i></a>
              </div>
            </div>
          </div>

          <!-- Student Voice / Feedback Card -->
          <div class="card" style="margin-bottom:0; background:linear-gradient(135deg, #052616 0%, #0b4d2c 100%); color:#ffffff;">
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
              <div style="width:38px; height:38px; border-radius:50%; background:var(--accent-gold-soft); border:1px solid var(--accent-gold); display:flex; align-items:center; justify-content:center; color:var(--accent-gold-light); font-size:1.2rem;">
                <i class="fa-solid fa-comments"></i>
              </div>
              <div>
                <h4 style="color:#ffffff; margin:0; font-size:1rem;">Student Voice & Feedback</h4>
                <div style="font-size:0.72rem; color:#cbd5e1;">Your feedback drives institutional decisions</div>
              </div>
            </div>
            <p style="font-size:0.8rem; color:#e2e8f0; line-height:1.5; margin-bottom:14px;">
              Have questions regarding student policies, handbook clarity, or publication updates? Submit an inquiry directly to university administrators.
            </p>
            <a href="feedback.php" class="btn btn-gold btn-sm" style="width:100%; text-align:center; justify-content:center;">
              <i class="fa-solid fa-paper-plane"></i> Send Inquiry / Feedback
            </a>
          </div>
        </div>

      </div>

      <?php elseif ($currentRole === 'contributor'): ?>
      <!-- ==============================================================
           2. FACULTY CONTRIBUTOR DASHBOARD VIEW
           ============================================================== -->
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
        <div>
          <div style="display:inline-flex; align-items:center; gap:8px; padding:4px 12px; background:#fef3c7; color:#92400e; border-radius:var(--radius-full); font-size:0.75rem; font-weight:700; text-transform:uppercase; margin-bottom:8px;">
            <i class="fa-solid fa-chalkboard-user"></i> Faculty Contributor &bull; Research Author Desk
          </div>
          <h1 style="font-size:1.6rem; margin-bottom:4px; color:var(--primary-navy);">
            Faculty Submissions & Research Portfolio
          </h1>
          <p style="font-size:0.85rem; color:var(--text-muted); margin:0;">
            Welcome, <strong><?php echo htmlspecialchars($currentUser['badge']); ?></strong> (<?php echo htmlspecialchars($currentUser['department']); ?>). Manage your submitted manuscripts, track editorial review progress, and monitor reader citation reach.
          </p>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <a href="publications.php?action=create" class="btn btn-gold btn-sm">
            <i class="fa-solid fa-plus"></i> Submit New Manuscript
          </a>
        </div>
      </div>

      <!-- Contributor KPI Cards -->
      <div class="stat-card-grid">
        <div class="stat-card gold">
          <div class="stat-info">
            <span class="stat-label">My Submitted Manuscripts</span>
            <div class="stat-value"><?php echo $dbMyTotalSubs; ?></div>
            <div class="stat-trend positive"><i class="fa-solid fa-file-pen"></i><span>Total submissions</span></div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-newspaper"></i></div>
        </div>

        <div class="stat-card emerald">
          <div class="stat-info">
            <span class="stat-label">Approved & Published</span>
            <div class="stat-value"><?php echo $dbMyPublished; ?></div>
            <div class="stat-trend positive"><i class="fa-solid fa-circle-check"></i><span><?php echo $dbMyAcceptRate; ?>% Acceptance</span></div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-book-bookmark"></i></div>
        </div>

        <div class="stat-card amber">
          <div class="stat-info">
            <span class="stat-label">In Editorial Review</span>
            <div class="stat-value"><?php echo $dbMyPending; ?></div>
            <div class="stat-trend neutral"><i class="fa-solid fa-clock"></i><span>Pending approval</span></div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-clipboard-check"></i></div>
        </div>

        <div class="stat-card purple">
          <div class="stat-info">
            <span class="stat-label">My Readership & Views</span>
            <div class="stat-value"><?php echo number_format($dbMyViews); ?></div>
            <div class="stat-trend positive"><i class="fa-solid fa-eye"></i><span>Across <?php echo $dbMyPublished; ?> live articles</span></div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-chart-line"></i></div>
        </div>
      </div>

      <!-- Contributor Submissions Table -->
      <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
          <h3><i class="fa-solid fa-file-lines" style="color:var(--primary-navy);"></i> My Recent Academic Submissions</h3>
          <a href="publications.php" class="btn btn-outline-primary btn-sm">Manage All Publications &rarr;</a>
        </div>
        <div class="table-container">
          <table class="data-table">
            <thead>
              <tr>
                <th>Manuscript Title</th>
                <th>Category</th>
                <th>Submission Date</th>
                <th>Status</th>
                <th>Views</th>
                <th>Editorial Remarks</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td style="font-weight:700; color:var(--primary-navy);">Predictive Machine Learning Models for Agricultural Yield in Western Visayas</td>
                <td><span class="badge badge-published">Academic & Research</span></td>
                <td>Oct 12, 2026</td>
                <td><span class="badge badge-pending"><i class="fa-solid fa-clock"></i> In Review</span></td>
                <td>--</td>
                <td style="font-size:0.8rem; color:var(--text-muted);">Assigned to Marcus Drake (Review in progress)</td>
              </tr>
              <tr>
                <td style="font-weight:700; color:var(--primary-navy);">IoT-Based Campus Energy Management Architecture for State Universities</td>
                <td><span class="badge badge-published">Academic & Research</span></td>
                <td>Sep 28, 2026</td>
                <td><span class="badge badge-published"><i class="fa-solid fa-circle-check"></i> Published</span></td>
                <td>1,840</td>
                <td style="font-size:0.8rem; color:var(--text-muted);">Approved & Featured in Gazette Issue 4</td>
              </tr>
              <tr>
                <td style="font-weight:700; color:var(--primary-navy);">Cloud Infrastructure Security Guidelines for Academic Computer Laboratories</td>
                <td><span class="badge badge-published">Policy & Governance</span></td>
                <td>Aug 14, 2026</td>
                <td><span class="badge badge-published"><i class="fa-solid fa-circle-check"></i> Published</span></td>
                <td>2,310</td>
                <td style="font-size:0.8rem; color:var(--text-muted);">Ratified by Academic Council</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <?php elseif ($currentRole === 'personnel'): ?>
      <!-- ==============================================================
           3. PUBLICATION PERSONNEL EDITORIAL DESK VIEW
           ============================================================== -->
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
        <div>
          <div style="display:inline-flex; align-items:center; gap:8px; padding:4px 12px; background:#e0e7ff; color:#3730a3; border-radius:var(--radius-full); font-size:0.75rem; font-weight:700; text-transform:uppercase; margin-bottom:8px;">
            <i class="fa-solid fa-feather-pointed"></i> Editorial & Publications Directorate
          </div>
          <h1 style="font-size:1.6rem; margin-bottom:4px; color:var(--primary-navy);">
            Editorial Review Desk & Gazette Curation
          </h1>
          <p style="font-size:0.85rem; color:var(--text-muted); margin:0;">
            Welcome, <strong><?php echo htmlspecialchars($currentUser['badge']); ?></strong>. Manage the manuscript verification queue, conduct peer review proofing, and schedule public releases.
          </p>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <a href="approval-queue.php" class="btn btn-gold btn-sm">
            <i class="fa-solid fa-clipboard-check"></i> Open Approval Queue (<?php echo $dbPendingPubs; ?>)
          </a>
        </div>
      </div>

      <!-- Personnel KPI Cards -->
      <div class="stat-card-grid">
        <div class="stat-card amber">
          <div class="stat-info">
            <span class="stat-label">Awaiting Editorial Action</span>
            <div class="stat-value"><?php echo $dbPendingPubs; ?></div>
            <div class="stat-trend neutral"><i class="fa-solid fa-clock"></i><span>High priority queue</span></div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-clipboard-check"></i></div>
        </div>

        <div class="stat-card emerald">
          <div class="stat-info">
            <span class="stat-label">Published This Academic Year</span>
            <div class="stat-value"><?php echo $dbPublishedPubs; ?></div>
            <div class="stat-trend positive"><i class="fa-solid fa-circle-check"></i><span>Curated by your desk</span></div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-book-bookmark"></i></div>
        </div>

        <div class="stat-card gold">
          <div class="stat-info">
            <span class="stat-label">Total Publications Catalog</span>
            <div class="stat-value"><?php echo $dbTotalPubs; ?></div>
            <div class="stat-trend positive"><i class="fa-solid fa-bolt"></i><span><?php echo $dbAcceptRate; ?>% published rate</span></div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-hourglass-half"></i></div>
        </div>

        <div class="stat-card purple">
          <div class="stat-info">
            <span class="stat-label">Active Faculty Authors</span>
            <div class="stat-value"><?php echo $dbContributorsCount; ?></div>
            <div class="stat-trend positive"><i class="fa-solid fa-chalkboard-user"></i><span>Active submitters</span></div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
        </div>
      </div>

      <!-- Quick Action Queue Preview -->
      <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
          <h3><i class="fa-solid fa-list-check" style="color:var(--accent-gold);"></i> Pending Review Queue Preview</h3>
          <a href="approval-queue.php" class="btn btn-gold btn-sm">Launch Review Workspace &rarr;</a>
        </div>
        <div class="table-container">
          <table class="data-table">
            <thead>
              <tr>
                <th>Manuscript</th>
                <th>Author</th>
                <th>Category</th>
                <th>Submitted</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td style="font-weight:700; color:var(--primary-navy);">Q3 Institutional Publication Digest: Faculty Achievements</td>
                <td>Marcus Drake</td>
                <td><span class="badge badge-published">Publications</span></td>
                <td>10m ago</td>
                <td>
                  <a href="approval-queue.php" class="btn btn-primary btn-sm" style="padding:4px 10px;">Review</a>
                </td>
              </tr>
              <tr>
                <td style="font-weight:700; color:var(--primary-navy);">Enhanced Cybersecurity Protocol for Student Data Management</td>
                <td>IT Infrastructure Directorate</td>
                <td><span class="badge badge-published">Policy & Governance</span></td>
                <td>Oct 08</td>
                <td>
                  <a href="approval-queue.php" class="btn btn-primary btn-sm" style="padding:4px 10px;">Review</a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <?php else: ?>
      <!-- ==============================================================
           4. ADMINISTRATOR EXECUTIVE DASHBOARD VIEW (Full Governance)
           ============================================================== -->
      
      <!-- Welcome & Decision Support Banner -->
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
        <div>
          <div style="display:inline-flex; align-items:center; gap:8px; padding:4px 12px; background:#fee2e2; color:#991b1b; border-radius:var(--radius-full); font-size:0.75rem; font-weight:700; text-transform:uppercase; margin-bottom:8px;">
            <i class="fa-solid fa-shield"></i> Executive Academic Governance &bull; Institutional Overview
          </div>
          <h1 style="font-size:1.6rem; margin-bottom:4px; color:var(--primary-navy);">
            Academic Information & Publication Intelligence
          </h1>
          <p style="font-size:0.85rem; color:var(--text-muted); margin:0;">
            Welcome, <strong><?php echo htmlspecialchars($currentUser['badge']); ?></strong>. Overviewing institutional publication health, approval velocity, and audience readership metrics.
          </p>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <a href="reports.php" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-file-pdf"></i> Decision Report
          </a>
          <a href="publications.php?action=create" class="btn btn-gold btn-sm">
            <i class="fa-solid fa-plus"></i> Submit Publication
          </a>
        </div>
      </div>

      <!-- KPI Summary Cards -->
      <div class="stat-card-grid">
        <!-- KPI 1 -->
        <div class="stat-card gold">
          <div class="stat-info">
            <span class="stat-label">Total Publications</span>
            <div class="stat-value"><?php echo $dbTotalPubs; ?></div>
            <div class="stat-trend positive">
              <i class="fa-solid fa-arrow-trend-up"></i>
              <span>Indexed in live database</span>
            </div>
          </div>
          <div class="stat-icon">
            <i class="fa-solid fa-newspaper"></i>
          </div>
        </div>

        <!-- KPI 2 -->
        <div class="stat-card emerald">
          <div class="stat-info">
            <span class="stat-label">Published & Live</span>
            <div class="stat-value"><?php echo $dbPublishedPubs; ?></div>
            <div class="stat-trend positive">
              <i class="fa-solid fa-circle-check"></i>
              <span><?php echo $dbAcceptRate; ?>% Acceptance rate</span>
            </div>
          </div>
          <div class="stat-icon">
            <i class="fa-solid fa-book-bookmark"></i>
          </div>
        </div>

        <!-- KPI 3 -->
        <div class="stat-card amber">
          <div class="stat-info">
            <span class="stat-label">Pending Approval</span>
            <div class="stat-value" id="pendingApprovalCount"><?php echo $dbPendingPubs; ?></div>
            <div class="stat-trend neutral">
              <i class="fa-solid fa-clock"></i>
              <span>Needs editorial action</span>
            </div>
          </div>
          <div class="stat-icon">
            <i class="fa-solid fa-clipboard-check"></i>
          </div>
        </div>

        <!-- KPI 4 -->
        <div class="stat-card purple">
          <div class="stat-info">
            <span class="stat-label">Total Engagements</span>
            <div class="stat-value"><?php echo number_format($dbTotalEngagements); ?></div>
            <div class="stat-trend positive">
              <i class="fa-solid fa-eye"></i>
              <span><?php echo number_format($dbTotalViews); ?> Reads &bull; <?php echo number_format($dbTotalDownloads); ?> DLs</span>
            </div>
          </div>
          <div class="stat-icon">
            <i class="fa-solid fa-chart-line"></i>
          </div>
        </div>
      </div>

      <!-- Analytics Charts Section (2 Columns) -->
      <div class="charts-two-col" style="margin-bottom:24px;">
        <!-- Chart 1: Publication Frequency -->
        <div class="card" style="margin-bottom:0;">
          <div class="card-header">
            <h3>
              <i class="fa-solid fa-chart-column" style="color:var(--accent-gold);"></i>
              Publication & Submission Frequency
            </h3>
            <div class="card-header-actions">
              <span class="badge badge-info" style="font-size:0.7rem;">AY 2026-2027</span>
            </div>
          </div>
          <div style="height: 290px; position:relative;">
            <canvas id="pubFrequencyChart"></canvas>
          </div>
        </div>

        <!-- Chart 2: Category Distribution -->
        <div class="card" style="margin-bottom:0;">
          <div class="card-header">
            <h3>
              <i class="fa-solid fa-chart-pie" style="color:var(--primary-navy-light);"></i>
              Category Distribution
            </h3>
            <div class="card-header-actions">
              <span class="badge badge-published" style="font-size:0.7rem;">By Discipline</span>
            </div>
          </div>
          <div style="height: 290px; position:relative;">
            <canvas id="categoryTrendsChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Decision Support Insights Bar -->
      <div class="card" style="background: linear-gradient(135deg, #052616 0%, #0b4d2c 100%); color:#ffffff; padding:20px 24px; margin-bottom:24px;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
          <div style="display:flex; align-items:center; gap:16px;">
            <div style="width:44px; height:44px; border-radius:50%; background:var(--accent-gold-soft); border:1px solid var(--accent-gold); display:flex; align-items:center; justify-content:center; color:var(--accent-gold-light); font-size:1.3rem; flex-shrink:0;">
              <i class="fa-solid fa-lightbulb"></i>
            </div>
            <div>
              <h4 style="color:#ffffff; font-size:1.05rem; margin-bottom:4px;">
                Decision Support Insight: Academic & Research Engagement Surge
              </h4>
              <p style="color:#cbd5e1; font-size:0.82rem; margin:0;">
                Publications in <em>Academic & Research</em> experienced a <strong>34% increase in student citations</strong>. Editorial recommendation: Expedite pending approvals for science and engineering colloquium manuscripts.
              </p>
            </div>
          </div>
          <a href="approval-queue.php" class="btn btn-gold btn-sm">
            <span>Action Queue &rarr;</span>
          </a>
        </div>
      </div>

      <!-- Bottom Split Section: Recent Approvals & Recent Audit -->
      <div class="charts-two-col">
        <!-- Left: Quick Approval Queue Table -->
        <div class="card" style="margin-bottom:0;">
          <div class="card-header">
            <h3>
              <i class="fa-solid fa-clock-rotate-left" style="color:var(--accent-gold);"></i>
              Priority Pending Approvals
            </h3>
            <a href="approval-queue.php" class="btn btn-secondary btn-sm" style="font-size:0.75rem; padding:4px 10px;">
              View All Queue (3)
            </a>
          </div>

          <div class="table-container">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Title & Subject</th>
                  <th>Category</th>
                  <th>Author</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="dashboardApprovalTableBody">
                <!-- Dynamically populated or fallback -->
                <tr>
                  <td>
                    <span class="table-cell-title">Q3 Institutional Publication Digest</span>
                    <span class="table-cell-sub">Submitted: Oct 12, 2026</span>
                  </td>
                  <td><span class="badge badge-published">Publications</span></td>
                  <td>Marcus Drake</td>
                  <td>
                    <a href="approval-queue.php" class="btn btn-primary btn-sm" style="padding:3px 8px; font-size:0.72rem;">Review</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <span class="table-cell-title">Commercialization Grant Opportunities</span>
                    <span class="table-cell-sub">Submitted: Sep 20, 2026</span>
                  </td>
                  <td><span class="badge badge-published">Academic & Research</span></td>
                  <td>Tech Transfer Office</td>
                  <td>
                    <a href="approval-queue.php" class="btn btn-primary btn-sm" style="padding:3px 8px; font-size:0.72rem;">Review</a>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Right: Recent System Activity Trail -->
        <div class="card" style="margin-bottom:0;">
          <div class="card-header">
            <h3>
              <i class="fa-solid fa-timeline" style="color:var(--primary-navy-light);"></i>
              Recent System Activity
            </h3>
            <span class="badge badge-info" style="font-size:0.68rem;">Real-time</span>
          </div>

          <div style="display:flex; flex-direction:column; gap:16px;">
            <div style="display:flex; gap:12px; align-items:flex-start;">
              <div style="width:34px; height:34px; border-radius:50%; background:#ecfdf5; color:#059669; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:0.85rem;">
                <i class="fa-solid fa-check"></i>
              </div>
              <div style="flex-grow:1;">
                <div style="font-size:0.82rem; font-weight:600; color:var(--primary-navy);">
                  Hybrid Learning Guidelines Published
                </div>
                <div style="font-size:0.74rem; color:var(--text-muted);">
                  By Registrar &bull; Approved by Dr. Sterling
                </div>
                <div style="font-size:0.68rem; color:var(--text-light); margin-top:2px;">15 minutes ago</div>
              </div>
            </div>

            <div style="display:flex; gap:12px; align-items:flex-start;">
              <div style="width:34px; height:34px; border-radius:50%; background:#eff6ff; color:#2563eb; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:0.85rem;">
                <i class="fa-solid fa-cloud-arrow-down"></i>
              </div>
              <div style="flex-grow:1;">
                <div style="font-size:0.82rem; font-weight:600; color:var(--primary-navy);">
                  Handbook PDF Exceeded 3,000 Downloads
                </div>
                <div style="font-size:0.74rem; color:var(--text-muted);">
                  Resource milestone reached in open catalog
                </div>
                <div style="font-size:0.68rem; color:var(--text-light); margin-top:2px;">1 hour ago</div>
              </div>
            </div>

            <div style="display:flex; gap:12px; align-items:flex-start;">
              <div style="width:34px; height:34px; border-radius:50%; background:#fef3c7; color:#d97706; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:0.85rem;">
                <i class="fa-solid fa-comment-dots"></i>
              </div>
              <div style="flex-grow:1;">
                <div style="font-size:0.82rem; font-weight:600; color:var(--primary-navy);">
                  New Reader Feedback Received
                </div>
                <div style="font-size:0.74rem; color:var(--text-muted);">
                  Category: Publication Clarity & Citations
                </div>
                <div style="font-size:0.68rem; color:var(--text-light); margin-top:2px;">3 hours ago</div>
              </div>
            </div>

            <div style="display:flex; gap:12px; align-items:flex-start;">
              <div style="width:34px; height:34px; border-radius:50%; background:#ede9fe; color:#7c3aed; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:0.85rem;">
                <i class="fa-solid fa-user-plus"></i>
              </div>
              <div style="flex-grow:1;">
                <div style="font-size:0.82rem; font-weight:600; color:var(--primary-navy);">
                  New Contributor Profile Registered
                </div>
                <div style="font-size:0.74rem; color:var(--text-muted);">
                  Prof. Elena Rostova assigned to Computer Studies
                </div>
                <div style="font-size:0.68rem; color:var(--text-light); margin-top:2px;">Yesterday</div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php endif; ?>

    </div> <!-- /.page-content -->

<?php include 'includes/footer.php'; ?>
