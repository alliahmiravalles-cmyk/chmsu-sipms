<?php
/**
 * Dashboard Sidebar Include (includes/sidebar.php)
 * Live DB Badge Counts & Role-Based Navigation
 */
$currentPage = basename($_SERVER['PHP_SELF']);
$pubBadge = (int) ($navCounts['publications'] ?? 0);
$approvalBadge = (int) ($navCounts['pendingApprovals'] ?? 0);
$feedbackBadge = (int) ($navCounts['pendingFeedback'] ?? 0);
$notifBadge = (int) ($navCounts['unreadNotifications'] ?? 0);
?>
<aside class="app-sidebar">
  <!-- University Brand Area -->
  <a href="dashboard.php" class="sidebar-brand">
    <div class="brand-crest">
      <img src="assets/images/chmsu-logo.png" alt="CHMSU Seal">
    </div>
    <div class="brand-info">
      <span class="brand-title">CHMSU Portal</span>
      <span class="brand-subtitle">Carlos Hilado Memorial State Univ.</span>
    </div>
  </a>

  <!-- Navigation Links -->
  <nav class="sidebar-nav">
    <?php if ($currentRole === 'student'): ?>
      <div class="nav-section-title">Student Portal</div>

      <a href="dashboard.php" class="nav-item <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-house-chimney-window"></i>
        <span>Student Feed</span>
      </a>

      <a href="resources.php" class="nav-item <?php echo ($currentPage == 'resources.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-book-bookmark"></i>
        <span>Handbooks & Syllabi</span>
      </a>

      <div class="nav-section-title">Engagement & Voice</div>

      <a href="feedback.php" class="nav-item <?php echo ($currentPage == 'feedback.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-comments"></i>
        <span>Submit Feedback</span>
      </a>

      <a href="notifications.php" class="nav-item <?php echo ($currentPage == 'notifications.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-bell"></i>
        <span>Campus Notices</span>
        <?php if ($notifBadge > 0): ?><span class="nav-badge"><?php echo $notifBadge; ?></span><?php endif; ?>
      </a>

    <?php elseif ($currentRole === 'contributor'): ?>
      <div class="nav-section-title">Academic Submissions</div>

      <a href="dashboard.php" class="nav-item <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-gauge-high"></i>
        <span>Author Dashboard</span>
      </a>

      <a href="publications.php" class="nav-item <?php echo ($currentPage == 'publications.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-file-pen"></i>
        <span>My Manuscripts</span>
        <span class="nav-badge"><?php echo $pubBadge; ?></span>
      </a>

      <a href="resources.php" class="nav-item <?php echo ($currentPage == 'resources.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-folder-open"></i>
        <span>Research Templates</span>
      </a>

      <div class="nav-section-title">Reader Engagement</div>

      <a href="feedback.php" class="nav-item <?php echo ($currentPage == 'feedback.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-comments"></i>
        <span>Reader Comments</span>
      </a>

      <a href="notifications.php" class="nav-item <?php echo ($currentPage == 'notifications.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-bell"></i>
        <span>Review Alerts</span>
        <?php if ($notifBadge > 0): ?><span class="nav-badge danger"><?php echo $notifBadge; ?></span><?php endif; ?>
      </a>

    <?php elseif ($currentRole === 'personnel'): ?>
      <div class="nav-section-title">Editorial Management</div>

      <a href="dashboard.php" class="nav-item <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-gauge-high"></i>
        <span>Editorial Desk</span>
      </a>

      <a href="publications.php" class="nav-item <?php echo ($currentPage == 'publications.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-newspaper"></i>
        <span>Publications Master</span>
        <span class="nav-badge"><?php echo $pubBadge; ?></span>
      </a>

      <a href="approval-queue.php" class="nav-item <?php echo ($currentPage == 'approval-queue.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-clipboard-check"></i>
        <span>Approval Queue</span>
        <?php if ($approvalBadge > 0): ?><span class="nav-badge danger"><?php echo $approvalBadge; ?></span><?php endif; ?>
      </a>

      <a href="resources.php" class="nav-item <?php echo ($currentPage == 'resources.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-folder-open"></i>
        <span>Digital Library</span>
      </a>

      <div class="nav-section-title">Metrics & Feedback</div>

      <a href="feedback.php" class="nav-item <?php echo ($currentPage == 'feedback.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-comments"></i>
        <span>Feedback Queue</span>
        <?php if ($feedbackBadge > 0): ?><span class="nav-badge"><?php echo $feedbackBadge; ?></span><?php endif; ?>
      </a>

      <a href="notifications.php" class="nav-item <?php echo ($currentPage == 'notifications.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-bell"></i>
        <span>Editorial Alerts</span>
        <?php if ($notifBadge > 0): ?><span class="nav-badge danger"><?php echo $notifBadge; ?></span><?php endif; ?>
      </a>

      <a href="analytics.php" class="nav-item <?php echo ($currentPage == 'analytics.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-chart-line"></i>
        <span>Readership Trends</span>
      </a>

      <a href="reports.php" class="nav-item <?php echo ($currentPage == 'reports.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-file-invoice-dollar"></i>
        <span>Executive Dossiers</span>
      </a>

    <?php else: ?>
      <div class="nav-section-title">Core Operations</div>

      <a href="dashboard.php" class="nav-item <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-gauge-high"></i>
        <span>Executive Dashboard</span>
      </a>

      <a href="publications.php" class="nav-item <?php echo ($currentPage == 'publications.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-newspaper"></i>
        <span>Publications</span>
        <span class="nav-badge"><?php echo $pubBadge; ?></span>
      </a>

      <a href="approval-queue.php" class="nav-item <?php echo ($currentPage == 'approval-queue.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-clipboard-check"></i>
        <span>Approval Queue</span>
        <?php if ($approvalBadge > 0): ?><span class="nav-badge danger"><?php echo $approvalBadge; ?></span><?php endif; ?>
      </a>

      <a href="resources.php" class="nav-item <?php echo ($currentPage == 'resources.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-folder-open"></i>
        <span>Digital Resources</span>
      </a>

      <div class="nav-section-title">Engagement & Analytics</div>

      <a href="feedback.php" class="nav-item <?php echo ($currentPage == 'feedback.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-comments"></i>
        <span>Feedback Management</span>
        <?php if ($feedbackBadge > 0): ?><span class="nav-badge"><?php echo $feedbackBadge; ?></span><?php endif; ?>
      </a>

      <a href="notifications.php" class="nav-item <?php echo ($currentPage == 'notifications.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-bell"></i>
        <span>System Alerts</span>
        <?php if ($notifBadge > 0): ?><span class="nav-badge danger"><?php echo $notifBadge; ?></span><?php endif; ?>
      </a>

      <a href="analytics.php" class="nav-item <?php echo ($currentPage == 'analytics.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-chart-line"></i>
        <span>Engagement Analytics</span>
      </a>

      <a href="reports.php" class="nav-item <?php echo ($currentPage == 'reports.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-file-invoice-dollar"></i>
        <span>Executive Dossiers</span>
      </a>

      <div class="nav-section-title">Administration</div>

      <a href="users.php" class="nav-item <?php echo ($currentPage == 'users.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-users-gear"></i>
        <span>User & Role Governance</span>
      </a>

      <a href="settings.php" class="nav-item <?php echo ($currentPage == 'settings.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-sliders"></i>
        <span>Portal Settings</span>
      </a>
    <?php endif; ?>

    <a href="index.php" class="nav-item" target="_blank" style="margin-top: 14px; border: 1px dashed rgba(255,255,255,0.2);">
      <i class="fa-solid fa-arrow-up-right-from-square"></i>
      <span>Public Portal</span>
    </a>
  </nav>

  <!-- Sidebar Footer / Current User Profile -->
  <div class="sidebar-footer">
    <div class="user-quick-profile">
      <?php if (!empty($currentUser['avatar'])): ?>
        <img src="<?php echo htmlspecialchars($currentUser['avatar']); ?>" alt="Avatar" class="avatar">
      <?php else: ?>
        <div class="avatar" style="display:flex; align-items:center; justify-content:center; background:rgba(255,255,255,0.15); color:#ffffff; border-radius:50%; width:36px; height:36px; flex-shrink:0;">
          <i class="fa-solid fa-graduation-cap" style="font-size:0.9rem;"></i>
        </div>
      <?php endif; ?>
      <div class="user-meta">
        <div class="name"><?php echo htmlspecialchars($currentUser['badge']); ?></div>
      </div>
      <a href="logout.php" title="Sign Out" style="color: rgba(255,255,255,0.6); margin-left: auto;">
        <i class="fa-solid fa-right-from-bracket"></i>
      </a>
    </div>
  </div>
</aside>

<!-- Mobile Sidebar Backdrop -->
<div id="sidebarBackdrop" class="sidebar-backdrop"></div>
