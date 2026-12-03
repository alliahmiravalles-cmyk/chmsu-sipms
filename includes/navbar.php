<?php
/**
 * Dashboard Top Navbar Include (includes/navbar.php)
 * Live DB Notifications, Real Auth Profile, & Persona Switcher
 */
if (!isset($breadcrumb)) {
    $breadcrumb = "Dashboard Overview";
}
$unreadNotifCount = (int) ($navCounts['unreadNotifications'] ?? 0);
$recentNotifs = $navCounts['recentNotifications'] ?? [];
?>
<div class="prototype-notice-bar no-print">
  <span class="badge">Live Full-Stack System</span>
  <span><strong><?php echo htmlspecialchars($portalSettings['institution_name'] ?? 'CHMSU'); ?></strong> &bull; School Information & Publication Management System (AY <?php echo htmlspecialchars($portalSettings['academic_year'] ?? '2026-2027'); ?>)</span>
  <a href="index.php"><i class="fa-solid fa-house"></i> Public Portal</a>
</div>

<header class="app-navbar no-print">
  <!-- Left Side: Toggle & Breadcrumb -->
  <div class="navbar-left">
    <button type="button" class="sidebar-toggle-btn" id="sidebarToggleBtn" aria-label="Toggle Sidebar Navigation">
      <i class="fa-solid fa-bars"></i>
    </button>
    <div class="navbar-page-title">
      <h2><?php echo htmlspecialchars($pageTitle ?? 'Dashboard'); ?></h2>
      <div class="navbar-breadcrumbs">
        <a href="dashboard.php"><i class="fa-solid fa-house"></i> SIPMS</a>
        <span>/</span>
        <span><?php echo htmlspecialchars($breadcrumb); ?></span>
      </div>
    </div>
  </div>

  <!-- Center: Quick Search Bar -->
  <div class="navbar-search">
    <i class="fa-solid fa-magnifying-glass"></i>
    <input type="text" id="globalSearchInput" placeholder="Search publications, records, files..." aria-label="Search">
  </div>

  <!-- Right Side: Role Switcher, Quick Action, Notifications & Profile -->
  <div class="navbar-right">
    <!-- Quick Role Switcher (switches real authenticated DB session for easy testing) -->
    <div class="dropdown-wrapper">
      <button type="button" class="btn btn-secondary btn-sm dropdown-toggle-trigger" style="font-size:0.75rem; padding:6px 12px; gap:6px; background:rgba(0,0,0,0.04); border:1px solid var(--border-light);" title="Switch Active Account">
        <i class="fa-solid fa-user-gear" style="color:var(--accent-gold);"></i>
        <span style="font-size:0.75rem;">Role: <strong><?php echo htmlspecialchars($currentUser['badge']); ?></strong></span>
        <i class="fa-solid fa-angle-down" style="font-size:0.65rem; color:var(--text-light);"></i>
      </button>
      <div class="dropdown-menu" style="width: 250px;">
        <div class="dropdown-header">
          <h4>Switch Institutional Account</h4>
          <span style="font-size:0.7rem; color:var(--text-muted);">Live Session Switcher</span>
        </div>
        <div class="dropdown-list">
          <a href="#" onclick="switchPersona('admin'); return false;" class="dropdown-item <?php echo $currentRole === 'admin' ? 'active' : ''; ?>">
            <i class="fa-solid fa-shield" style="color:#991b1b;"></i>
            <div>
              <div style="font-weight:700;">Administrator</div>
              <div style="font-size:0.7rem; color:var(--text-muted);">System Governance</div>
            </div>
          </a>
          <a href="#" onclick="switchPersona('personnel'); return false;" class="dropdown-item <?php echo $currentRole === 'personnel' ? 'active' : ''; ?>">
            <i class="fa-solid fa-feather-pointed" style="color:#3730a3;"></i>
            <div>
              <div style="font-weight:700;">Publication Staff</div>
              <div style="font-size:0.7rem; color:var(--text-muted);">Editorial & Review Desk</div>
            </div>
          </a>
          <a href="#" onclick="switchPersona('contributor'); return false;" class="dropdown-item <?php echo $currentRole === 'contributor' ? 'active' : ''; ?>">
            <i class="fa-solid fa-chalkboard-user" style="color:#92400e;"></i>
            <div>
              <div style="font-weight:700;">Faculty Contributor</div>
              <div style="font-size:0.7rem; color:var(--text-muted);">Research & Submissions</div>
            </div>
          </a>
          <a href="#" onclick="switchPersona('student'); return false;" class="dropdown-item <?php echo $currentRole === 'student' ? 'active' : ''; ?>">
            <i class="fa-solid fa-graduation-cap" style="color:#166534;"></i>
            <div>
              <div style="font-weight:700;">Student User</div>
              <div style="font-size:0.7rem; color:var(--text-muted);">Student Information Portal</div>
            </div>
          </a>
        </div>
      </div>
    </div>

    <!-- Quick Action Button -->
    <?php if ($currentRole !== 'student'): ?>
    <a href="publications.php?action=create" class="btn btn-gold btn-sm" onclick="if(window.location.pathname.includes('publications.php')){ openModal('createPubModal'); return false; }">
      <i class="fa-solid fa-plus"></i>
      <span><?php echo ($currentRole === 'contributor') ? 'Submit Manuscript' : 'New Content'; ?></span>
    </a>
    <?php else: ?>
    <a href="resources.php" class="btn btn-primary btn-sm">
      <i class="fa-solid fa-book-bookmark"></i>
      <span>Download Handbooks</span>
    </a>
    <?php endif; ?>

    <!-- Notifications Dropdown -->
    <div class="dropdown-wrapper">
      <button type="button" class="nav-action-icon dropdown-toggle-trigger" aria-label="View Notifications">
        <i class="fa-regular fa-bell"></i>
        <?php if ($unreadNotifCount > 0): ?>
          <span class="badge-count" id="navbarNotifCount"><?php echo $unreadNotifCount; ?></span>
        <?php endif; ?>
      </button>

      <div class="dropdown-menu" style="width: 320px;">
        <div class="dropdown-header">
          <h4>Notifications Center</h4>
          <span class="badge badge-pending"><?php echo $unreadNotifCount; ?> Unread</span>
        </div>
        <div class="dropdown-list">
          <?php if (empty($recentNotifs)): ?>
            <div class="dropdown-item" style="justify-content:center; color:var(--text-muted); font-size:0.8rem;">
              All caught up! No recent alerts.
            </div>
          <?php else: ?>
            <?php foreach ($recentNotifs as $n): ?>
              <a href="<?php echo htmlspecialchars($n['action_url'] ?: 'notifications.php'); ?>" class="dropdown-item">
                <div style="background:#fef3c7; color:#b45309; width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                  <i class="fa-solid <?php echo htmlspecialchars($n['icon'] ?: 'fa-bell'); ?>"></i>
                </div>
                <div>
                  <div style="font-weight:<?php echo $n['is_read'] ? '500' : '700'; ?>; font-size:0.8rem; color:var(--primary-navy);">
                    <?php echo htmlspecialchars($n['title']); ?>
                  </div>
                  <div style="font-size:0.74rem; color:var(--text-muted);">
                    <?php echo htmlspecialchars(mb_strimwidth($n['message'], 0, 75, '...')); ?>
                  </div>
                  <div style="font-size:0.68rem; color:var(--text-light); margin-top:2px;">
                    <?php echo htmlspecialchars(time_ago($n['created_at'])); ?>
                  </div>
                </div>
              </a>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
        <div class="dropdown-footer">
          <a href="notifications.php">View All Notifications &rarr;</a>
        </div>
      </div>
    </div>

    <!-- User Profile Dropdown -->
    <div class="dropdown-wrapper">
      <button type="button" class="user-dropdown-btn dropdown-toggle-trigger" <?php echo empty($currentUser['avatar']) ? 'style="padding: 6px 14px;"' : ''; ?>>
        <?php if (!empty($currentUser['avatar'])): ?>
          <img src="<?php echo htmlspecialchars($currentUser['avatar']); ?>" alt="Avatar" class="user-avatar">
        <?php endif; ?>
        <div class="user-info">
          <span class="user-name"><?php echo htmlspecialchars($currentUser['badge']); ?></span>
        </div>
        <i class="fa-solid fa-angle-down" style="font-size: 0.7rem; color: var(--text-light); margin-left: 2px;"></i>
      </button>

      <div class="dropdown-menu" style="width: 250px;">
        <div class="dropdown-header">
          <div>
            <div style="font-weight:700; color:var(--primary-navy);"><?php echo htmlspecialchars($currentUser['badge']); ?></div>
            <div style="font-size:0.72rem; color:var(--text-muted);"><?php echo htmlspecialchars($currentUser['email']); ?></div>
            <div style="font-size:0.68rem; color:var(--accent-gold-dark); font-weight:600; margin-top:2px;"><?php echo htmlspecialchars($currentUser['department']); ?></div>
          </div>
        </div>
        <div class="dropdown-list">
          <?php if ($currentRole === 'admin'): ?>
          <a href="users.php" class="dropdown-item">
            <i class="fa-regular fa-user" style="color:var(--primary-navy-light);"></i>
            <span>User Management</span>
          </a>
          <a href="settings.php" class="dropdown-item">
            <i class="fa-solid fa-gear" style="color:var(--primary-navy-light);"></i>
            <span>System Settings</span>
          </a>
          <?php endif; ?>
          <a href="feedback.php" class="dropdown-item">
            <i class="fa-regular fa-comments" style="color:var(--primary-navy-light);"></i>
            <span>Feedback & Inquiries</span>
          </a>
          <a href="index.php" class="dropdown-item">
            <i class="fa-solid fa-globe" style="color:var(--accent-gold-dark);"></i>
            <span>Public Portal</span>
          </a>
          <div style="border-top:1px solid var(--border-subtle); margin:4px 0;"></div>
          <a href="logout.php" class="dropdown-item" style="color:#ef4444;">
            <i class="fa-solid fa-right-from-bracket" style="color:#ef4444;"></i>
            <span>Sign Out</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</header>
