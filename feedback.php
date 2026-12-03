<?php
/**
 * Feedback Management Module (feedback.php)
 * Institutional Reader Feedback, Sentiment Tracking & Editorial Decisions
 */
$pageTitle = "Feedback Management";
$breadcrumb = "Feedback";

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
            Reader Feedback & Decision Sentiment Desk
          </h1>
          <p style="font-size:0.85rem; color:var(--text-muted);">
            Analyze user responses, publication suggestions, and policy inquiries to guide editorial iterations.
          </p>
        </div>
        <div style="display:flex; gap:10px;">
          <button type="button" class="btn btn-gold btn-sm" onclick="openModal('newFeedbackModal')">
            <i class="fa-solid fa-plus"></i> Submit Feedback / Inquiry
          </button>
          <button type="button" class="btn btn-secondary btn-sm" onclick="exportFeedbackCSV()">
            <i class="fa-solid fa-file-csv"></i> Export Feedback CSV
          </button>
        </div>
      </div>

      <!-- Feedback Summary KPI Cards -->
      <div class="stat-card-grid" style="grid-template-columns:repeat(auto-fit, minmax(210px, 1fr));">
        <div class="stat-card gold">
          <div class="stat-info">
            <span class="stat-label">Total Submissions</span>
            <div class="stat-value" id="fbTotalStat">12</div>
            <div class="stat-trend positive"><i class="fa-solid fa-comments"></i> Across 8 publications</div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-inbox"></i></div>
        </div>

        <div class="stat-card emerald">
          <div class="stat-info">
            <span class="stat-label">Addressed / Actioned</span>
            <div class="stat-value" id="fbAddressedStat">9</div>
            <div class="stat-trend positive"><i class="fa-solid fa-circle-check"></i> 75% resolution rate</div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-check-double"></i></div>
        </div>

        <div class="stat-card amber">
          <div class="stat-info">
            <span class="stat-label">Pending Review</span>
            <div class="stat-value" id="fbPendingStat">3</div>
            <div class="stat-trend neutral"><i class="fa-solid fa-clock"></i> Requires response</div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-hourglass-half"></i></div>
        </div>

        <div class="stat-card purple">
          <div class="stat-info">
            <span class="stat-label">Average Sentiment</span>
            <div class="stat-value">91%</div>
            <div class="stat-trend positive"><i class="fa-solid fa-face-smile"></i> High Reader Satisfaction</div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-heart"></i></div>
        </div>
      </div>

      <!-- Filter Toolbar -->
      <div class="toolbar-container">
        <div class="toolbar-left">
          <div class="search-box-input">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="fbSearchInput" placeholder="Filter by reader name, keyword, or publication..." oninput="renderFeedbackTable()">
          </div>

          <select id="fbStatusFilter" class="filter-select" onchange="renderFeedbackTable()">
            <option value="all">All Feedback Statuses</option>
            <option value="Pending Review">Pending Review</option>
            <option value="Addressed">Addressed & Actioned</option>
          </select>

          <select id="fbCategoryFilter" class="filter-select" onchange="renderFeedbackTable()">
            <option value="all">All Categories</option>
            <option value="Clarity">Publication Clarity</option>
            <option value="Suggestion">Research Topic Suggestion</option>
            <option value="Access">Resource Access Request</option>
            <option value="General">General Inquiries</option>
          </select>
        </div>

        <div class="toolbar-right">
          <button type="button" class="btn btn-secondary btn-sm" onclick="resetFbFilters()">
            <i class="fa-solid fa-rotate-right"></i> Reset
          </button>
        </div>
      </div>

      <!-- Feedback Table Card -->
      <div class="card" style="padding:0; overflow:hidden;">
        <div class="table-responsive" style="border:none;">
          <table class="data-table">
            <thead>
              <tr>
                <th>Submitted By</th>
                <th>Target Publication / Context</th>
                <th>Category</th>
                <th>Message Excerpt</th>
                <th>Date</th>
                <th>Status</th>
                <th style="text-align:right;">Actions</th>
              </tr>
            </thead>
            <tbody id="feedbackTableBody">
              <!-- Loaded via JavaScript -->
            </tbody>
          </table>
        </div>
      </div>
    </div> <!-- /.page-content -->

    <!-- Modal: Feedback Details & Response -->
    <div class="modal-backdrop" id="feedbackDetailModal">
      <div class="modal-window">
        <div class="modal-header">
          <h3>Reader Feedback Detail</h3>
          <button type="button" class="modal-close-btn" onclick="closeModal('feedbackDetailModal')">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="modalFbId">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; border-bottom:1px solid var(--border-light); padding-bottom:12px;">
            <div>
              <div style="font-weight:700; color:var(--primary-navy); font-size:1rem;" id="modalFbSender">Sender Name</div>
              <div style="font-size:0.75rem; color:var(--text-muted);" id="modalFbEmail">email@university.edu</div>
            </div>
            <span class="badge" id="modalFbStatusBadge">Status</span>
          </div>

          <div style="margin-bottom:14px;">
            <span style="font-size:0.75rem; text-transform:uppercase; color:var(--text-light); font-weight:700;">Context / Publication:</span>
            <div style="font-weight:600; font-size:0.9rem; color:var(--primary-navy);" id="modalFbContext">Context</div>
          </div>

          <div style="background:var(--bg-surface); padding:14px; border-radius:8px; border:1px solid var(--border-subtle); margin-bottom:16px;">
            <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-light); font-weight:700; margin-bottom:6px;">Reader Comment:</div>
            <p id="modalFbMessage" style="font-size:0.88rem; color:var(--text-main); line-height:1.6; margin:0;"></p>
          </div>

          <div class="form-group">
            <label class="form-label">Editorial Decision Response (Optional simulated dispatch)</label>
            <textarea class="form-control" id="modalFbResponse" rows="3" placeholder="Enter formal resolution or acknowledgements to the reader..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="closeModal('feedbackDetailModal')">Close</button>
          <button type="button" class="btn btn-primary" onclick="markFeedbackResolved()">
            <i class="fa-solid fa-check"></i> Mark as Addressed & Actioned
          </button>
        </div>
      </div>
    </div>

    <!-- Modal: Submit New Feedback / Inquiry -->
    <div class="modal-backdrop" id="newFeedbackModal">
      <div class="modal-window">
        <div class="modal-header">
          <h3>Submit Feedback or Inquiry</h3>
          <button type="button" class="modal-close-btn" onclick="closeModal('newFeedbackModal')">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <form id="newFeedbackForm" onsubmit="handleCreateFeedback(event)">
          <div class="modal-body">
            <div class="form-group">
              <label class="form-label required">Target Publication / Subject</label>
              <input type="text" class="form-control" id="newFbContext" placeholder="e.g. Student Handbook 2026 / Research Colloquium" required>
            </div>
            <div class="form-group">
              <label class="form-label required">Category</label>
              <select class="form-control" id="newFbCategory" required>
                <option value="Clarity">Publication Clarity</option>
                <option value="Suggestion">Research Topic Suggestion</option>
                <option value="Access">Resource Access Request</option>
                <option value="General">General Inquiry</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label required">Message / Inquiry Details</label>
              <textarea class="form-control" id="newFbMessage" rows="4" placeholder="Enter your feedback, question, or suggestion..." required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('newFeedbackModal')">Cancel</button>
            <button type="submit" class="btn btn-gold"><i class="fa-solid fa-paper-plane"></i> Submit</button>
          </div>
        </form>
      </div>
    </div>

    <script>
      let feedbackCache = [];

      async function renderFeedbackTable() {
        const tbody = document.getElementById('feedbackTableBody');
        if (!tbody) return;

        const search = (document.getElementById('fbSearchInput')?.value || '').trim();
        const status = document.getElementById('fbStatusFilter')?.value || 'all';
        const category = document.getElementById('fbCategoryFilter')?.value || 'all';
        const params = new URLSearchParams({ search, status, category });

        try {
          const res = await apiRequest(`api/feedback.php?${params.toString()}`);
          feedbackCache = res.data || [];
          if (res.stats) {
            document.getElementById('fbTotalStat').innerText = res.stats.total;
            document.getElementById('fbPendingStat').innerText = res.stats.pending;
            document.getElementById('fbAddressedStat').innerText = res.stats.addressed;
          }
        } catch (err) {
          showToast(err.message, 'danger', 'Feedback Error');
          return;
        }

        if (feedbackCache.length === 0) {
          tbody.innerHTML = `
            <tr>
              <td colspan="7" class="empty-state">
                <i class="fa-solid fa-comments" style="font-size:2rem; color:var(--text-light); margin-bottom:8px;"></i>
                <div style="font-weight:700; color:var(--primary-navy);">No Matching Feedback</div>
                <div style="font-size:0.8rem; color:var(--text-muted);">Adjust status or keyword search filters.</div>
              </td>
            </tr>
          `;
          return;
        }

        const canResolve = window.SIPMS_CURRENT_USER && ['admin', 'personnel'].includes(window.SIPMS_CURRENT_USER.roleKey);

        tbody.innerHTML = feedbackCache.map(f => `
          <tr>
            <td>
              <span class="table-cell-title">${escapeHtml(f.sender)}</span>
              <span class="table-cell-sub">${escapeHtml(f.email)}</span>
            </td>
            <td>
              <span style="font-weight:600; font-size:0.82rem; color:var(--primary-navy);">${escapeHtml(f.context)}</span>
            </td>
            <td><span class="badge badge-info">${escapeHtml(f.category)}</span></td>
            <td>
              <span style="font-size:0.82rem; color:var(--text-main); display:inline-block; max-width:280px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                ${escapeHtml(f.message)}
              </span>
            </td>
            <td><span style="font-size:0.8rem; color:var(--text-light);">${escapeHtml(f.date)}</span></td>
            <td>
              <span class="badge ${f.status === 'Addressed' ? 'badge-published' : 'badge-pending'}">
                ${escapeHtml(f.status)}
              </span>
            </td>
            <td>
              <div style="display:flex; justify-content:flex-end; gap:6px;">
                <button class="btn btn-secondary btn-icon" onclick="openFeedbackDetailModal('${escapeHtml(f.id)}')" title="View Full Feedback">
                  <i class="fa-regular fa-comment-dots"></i>
                </button>
                ${canResolve ? `
                <button class="btn btn-secondary btn-icon" onclick="toggleFeedbackState('${escapeHtml(f.id)}')" title="Toggle Status">
                  <i class="fa-solid fa-check"></i>
                </button>` : ''}
              </div>
            </td>
          </tr>
        `).join('');
      }

      async function handleCreateFeedback(e) {
        e.preventDefault();
        try {
          const res = await apiRequest('api/feedback.php?action=submit', {
            method: 'POST',
            body: JSON.stringify({
              context: document.getElementById('newFbContext').value.trim(),
              category: document.getElementById('newFbCategory').value,
              message: document.getElementById('newFbMessage').value.trim()
            })
          });
          closeModal('newFeedbackModal');
          document.getElementById('newFeedbackForm').reset();
          showToast(res.message, 'success', 'Feedback Logged');
          renderFeedbackTable();
        } catch (err) {
          showToast(err.message, 'danger', 'Submit Error');
        }
      }

      function openFeedbackDetailModal(id) {
        const item = feedbackCache.find(f => f.id === id);
        if (!item) return;

        document.getElementById('modalFbId').value = item.id;
        document.getElementById('modalFbSender').innerText = item.sender;
        document.getElementById('modalFbEmail').innerText = item.email;
        document.getElementById('modalFbContext').innerText = item.context;
        document.getElementById('modalFbMessage').innerText = item.message;
        document.getElementById('modalFbStatusBadge').innerText = item.status;
        document.getElementById('modalFbStatusBadge').className = `badge ${item.status === 'Addressed' ? 'badge-published' : 'badge-pending'}`;
        document.getElementById('modalFbResponse').value = item.response || '';

        openModal('feedbackDetailModal');
      }

      async function markFeedbackResolved() {
        const id = document.getElementById('modalFbId').value;
        const response = document.getElementById('modalFbResponse').value.trim();
        try {
          const res = await apiRequest('api/feedback.php?action=resolve', {
            method: 'POST',
            body: JSON.stringify({ id, status: 'Addressed', response })
          });
          closeModal('feedbackDetailModal');
          showToast(res.message, "success", "Feedback Resolved");
          renderFeedbackTable();
        } catch (err) {
          showToast(err.message, "danger", "Action Error");
        }
      }

      async function toggleFeedbackState(id) {
        try {
          const res = await apiRequest('api/feedback.php?action=resolve', {
            method: 'POST',
            body: JSON.stringify({ id, status: 'toggle' })
          });
          showToast(res.message, "info", "Feedback Status");
          renderFeedbackTable();
        } catch (err) {
          showToast(err.message, "danger", "Status Error");
        }
      }

      function resetFbFilters() {
        document.getElementById('fbSearchInput').value = '';
        document.getElementById('fbStatusFilter').value = 'all';
        document.getElementById('fbCategoryFilter').value = 'all';
        renderFeedbackTable();
      }

      function exportFeedbackCSV() {
        window.location.href = 'api/feedback.php?action=export';
      }

      document.addEventListener('DOMContentLoaded', () => {
        renderFeedbackTable();
      });
    </script>

<?php include 'includes/footer.php'; ?>
