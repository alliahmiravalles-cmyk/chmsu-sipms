<?php
/**
 * Notifications Center (notifications.php)
 * System Alerts, Workflow Triggers, Read/Unread Status Management
 */
$pageTitle = "Notifications Center";
$breadcrumb = "Notifications";

include 'includes/header.php';
?>

<div class="app-container">
  <?php include 'includes/sidebar.php'; ?>

  <main class="app-main">
    <?php include 'includes/navbar.php'; ?>

    <div class="page-content">
      <!-- Header -->
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:16px;">
        <div>
          <h1 style="font-size:1.5rem; color:var(--primary-navy); margin-bottom:4px;">
            Notifications & System Alerts Center
          </h1>
          <p style="font-size:0.85rem; color:var(--text-muted);">
            Real-time administrative alerts, workflow triggers, milestone achievements, and editorial tasks.
          </p>
        </div>
        <div style="display:flex; gap:10px;">
          <button type="button" class="btn btn-secondary btn-sm" onclick="markAllNotificationsAsRead()">
            <i class="fa-solid fa-check-double"></i> Mark All as Read
          </button>
          <button type="button" class="btn btn-gold btn-sm" onclick="simulateNewNotification()">
            <i class="fa-solid fa-bell"></i> Simulate Incoming Alert
          </button>
        </div>
      </div>

      <!-- Category Filter Pills -->
      <div style="display:flex; gap:8px; margin-bottom:20px; flex-wrap:wrap;">
        <button type="button" class="btn btn-primary btn-sm notif-tab active" onclick="filterNotifs('all', this)">All Notifications</button>
        <button type="button" class="btn btn-secondary btn-sm notif-tab" onclick="filterNotifs('unread', this)">Unread Only (<span id="unreadCountBadge">2</span>)</button>
        <button type="button" class="btn btn-secondary btn-sm notif-tab" onclick="filterNotifs('Approval', this)">Approval Triggers</button>
        <button type="button" class="btn btn-secondary btn-sm notif-tab" onclick="filterNotifs('Analytics', this)">Analytics Milestones</button>
        <button type="button" class="btn btn-secondary btn-sm notif-tab" onclick="filterNotifs('Feedback', this)">Feedback Logs</button>
      </div>

      <!-- Notifications List Container -->
      <div id="notificationsContainer" style="display:flex; flex-direction:column; gap:12px;">
        <!-- Populated via JavaScript -->
      </div>
    </div> <!-- /.page-content -->

    <!-- Modal: Notification Preview -->
    <div class="modal-backdrop" id="notifPreviewModal">
      <div class="modal-window">
        <div class="modal-header">
          <h3 id="notifModalTitle">Notification Alert</h3>
          <button type="button" class="modal-close-btn" onclick="closeModal('notifPreviewModal')">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="modal-body">
          <div style="display:flex; gap:10px; align-items:center; margin-bottom:12px;">
            <span class="badge" id="notifModalCatBadge">Category</span>
            <span style="font-size:0.75rem; color:var(--text-light);"><i class="fa-regular fa-clock"></i> <span id="notifModalTimestamp">Time</span></span>
          </div>

          <p id="notifModalMessage" style="font-size:0.92rem; color:var(--text-main); line-height:1.6; margin-bottom:16px;">
            Message
          </p>

          <div style="background:var(--bg-surface); padding:12px; border-radius:8px; border:1px solid var(--border-light); font-size:0.8rem; color:var(--text-muted);">
            <i class="fa-solid fa-circle-info" style="color:var(--primary-navy);"></i> 
            This notification is tracked by the Institutional Decision Support audit trail.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="closeModal('notifPreviewModal')">Close</button>
          <a href="#" id="notifModalActionBtn" class="btn btn-primary">Take Action &rarr;</a>
        </div>
      </div>
    </div>

    <script>
      let currentNotifFilter = 'all';
      let notifCache = [];

      async function renderNotifications() {
        const container = document.getElementById('notificationsContainer');
        if (!container) return;

        try {
          const res = await apiRequest(`api/notifications.php?filter=${encodeURIComponent(currentNotifFilter)}`);
          notifCache = res.data || [];
          const countBadge = document.getElementById('unreadCountBadge');
          if (countBadge) countBadge.innerText = res.unreadCount ?? 0;
          const navBadge = document.getElementById('navbarNotifCount');
          if (navBadge) navBadge.innerText = res.unreadCount ?? 0;
        } catch (err) {
          showToast(err.message, 'danger', 'Notifications Error');
          return;
        }

        if (notifCache.length === 0) {
          container.innerHTML = `
            <div class="card empty-state" style="padding:48px;">
              <div class="empty-state-icon"><i class="fa-regular fa-bell-slash"></i></div>
              <h3 class="empty-state-title">No Notifications In This Category</h3>
              <p class="empty-state-desc">You are completely up to date with all administrative and editorial events.</p>
            </div>
          `;
          return;
        }

        container.innerHTML = notifCache.map(n => {
          let bgStyle = n.read ? 'background:#ffffff;' : 'background:#fbfcfe; border-left:4px solid var(--accent-gold);';
          let iconBg = '#eff6ff';
          let iconColor = '#2563eb';
          if (n.category === 'Approval') { iconBg = '#fef3c7'; iconColor = '#d97706'; }
          else if (n.category === 'Analytics') { iconBg = '#dcfce7'; iconColor = '#16a34a'; }

          return `
            <div class="card" style="margin-bottom:0; padding:16px 20px; ${bgStyle} transition:var(--transition);">
              <div style="display:flex; gap:16px; align-items:flex-start;">
                <div style="width:42px; height:42px; border-radius:50%; background:${iconBg}; color:${iconColor}; display:flex; align-items:center; justify-content:center; font-size:1.1rem; flex-shrink:0;">
                  <i class="fa-solid ${escapeHtml(n.icon)}"></i>
                </div>

                <div style="flex-grow:1;">
                  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px; flex-wrap:wrap; gap:8px;">
                    <div style="display:flex; align-items:center; gap:8px;">
                      <span class="badge ${n.category === 'Approval' ? 'badge-pending' : (n.category === 'Analytics' ? 'badge-published' : 'badge-info')}">
                        ${escapeHtml(n.category)}
                      </span>
                      <h4 style="font-size:0.95rem; color:var(--primary-navy); margin:0;">${escapeHtml(n.title)}</h4>
                      ${!n.read ? '<span style="width:7px; height:7px; border-radius:50%; background:#ef4444;" title="Unread"></span>' : ''}
                    </div>
                    <span style="font-size:0.75rem; color:var(--text-light);"><i class="fa-regular fa-clock"></i> ${escapeHtml(n.timestamp)}</span>
                  </div>

                  <p style="font-size:0.85rem; color:var(--text-muted); margin-bottom:12px; line-height:1.5;">
                    ${escapeHtml(n.message)}
                  </p>

                  <div style="display:flex; gap:8px; align-items:center;">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="previewNotification('${escapeHtml(n.id)}')">
                      View Details
                    </button>
                    ${!n.read ? `
                    <button type="button" class="btn btn-secondary btn-sm" onclick="markSingleRead('${escapeHtml(n.id)}')">
                      <i class="fa-solid fa-envelope-open"></i>
                      <span>Mark as Read</span>
                    </button>` : ''}
                  </div>
                </div>
              </div>
            </div>
          `;
        }).join('');
      }

      function filterNotifs(cat, btn) {
        currentNotifFilter = cat;
        document.querySelectorAll('.notif-tab').forEach(b => {
          b.className = 'btn btn-secondary btn-sm notif-tab';
        });
        btn.className = 'btn btn-primary btn-sm notif-tab active';
        renderNotifications();
      }

      async function markSingleRead(id) {
        try {
          await apiRequest('api/notifications.php?action=read', {
            method: 'POST',
            body: JSON.stringify({ id })
          });
          renderNotifications();
        } catch (err) {
          showToast(err.message, 'danger', 'Error');
        }
      }

      async function markAllNotificationsAsRead() {
        try {
          const res = await apiRequest('api/notifications.php?action=read_all', {
            method: 'POST',
            body: JSON.stringify({})
          });
          showToast(res.message, "success", "Notifications Cleared");
          renderNotifications();
        } catch (err) {
          showToast(err.message, 'danger', 'Error');
        }
      }

      async function previewNotification(id) {
        const n = notifCache.find(item => item.id === id);
        if (!n) return;

        if (!n.read) {
          await markSingleRead(id);
        }

        document.getElementById('notifModalTitle').innerText = n.title;
        document.getElementById('notifModalMessage').innerText = n.message;
        document.getElementById('notifModalTimestamp').innerText = n.timestamp;
        document.getElementById('notifModalCatBadge').innerText = n.category;

        const actionBtn = document.getElementById('notifModalActionBtn');
        actionBtn.href = n.actionUrl || 'dashboard.php';
        actionBtn.innerText = 'Open Module →';

        openModal('notifPreviewModal');
      }

      async function simulateNewNotification() {
        try {
          const res = await apiRequest('api/notifications.php?action=test_alert', {
            method: 'POST',
            body: JSON.stringify({})
          });
          showToast(res.message, "info", "Alert Logged");
          renderNotifications();
        } catch (err) {
          showToast(err.message, 'danger', 'Error');
        }
      }

      document.addEventListener('DOMContentLoaded', () => {
        renderNotifications();
      });
    </script>

<?php include 'includes/footer.php'; ?>
