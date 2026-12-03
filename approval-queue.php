<?php
/**
 * Approval Queue & Decision Support Desk (approval-queue.php)
 * Institutional Editorial Workflow, Ethics Verification & Decision Support
 */
$pageTitle = "Publication Approval Queue";
$breadcrumb = "Approval Queue";
$allowedRoles = ['admin', 'personnel'];

include 'includes/header.php';
?>

<div class="app-container">
  <?php include 'includes/sidebar.php'; ?>

  <main class="app-main">
    <?php include 'includes/navbar.php'; ?>

    <div class="page-content">
      <!-- Page Header -->
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:16px;">
        <div>
          <h1 style="font-size:1.5rem; color:var(--primary-navy); margin-bottom:4px;">
            Editorial Approval & Decision Support Desk
          </h1>
          <p style="font-size:0.85rem; color:var(--text-muted);">
            Scrutinize incoming submissions with automated compliance metrics, ethics clearances, and institutional readiness indexes.
          </p>
        </div>
        <div style="display:flex; gap:10px;">
          <button type="button" class="btn btn-secondary btn-sm" onclick="showToast('Simulating batch approval audit for pending manuscripts.', 'info', 'Audit Synchronized')">
            <i class="fa-solid fa-arrows-rotate"></i> Sync Workflow
          </button>
        </div>
      </div>

      <!-- Decision Support Policy Advisory Card -->
      <div class="card" style="border-left: 4px solid var(--accent-gold); padding: 18px 24px;">
        <div style="display:flex; gap:14px; align-items:flex-start;">
          <div style="font-size:1.4rem; color:var(--accent-gold); margin-top:2px;">
            <i class="fa-solid fa-scale-balanced"></i>
          </div>
          <div>
            <h4 style="font-size:0.95rem; margin-bottom:4px; color:var(--primary-navy);">
              Institutional Publishing Criteria & Decision Matrix
            </h4>
            <p style="font-size:0.82rem; color:var(--text-muted); margin:0; line-height:1.5;">
              Approval requires: (1) Similarity Index below 15%, (2) Verified department affiliation, and (3) Compliance with University Intellectual Property Code of 2026. Items approved here are automatically posted to the Public Portal.
            </p>
          </div>
        </div>
      </div>

      <!-- Approval Queue Cards -->
      <div id="queueContainer" style="display:flex; flex-direction:column; gap:18px;">
        <!-- Populated via script below -->
      </div>
    </div> <!-- /.page-content -->

    <!-- Modal: Decision Support Reason Dialog -->
    <div class="modal-backdrop" id="decisionModal">
      <div class="modal-window">
        <div class="modal-header">
          <h3 id="decisionModalTitle">Editorial Decision</h3>
          <button type="button" class="modal-close-btn" onclick="closeModal('decisionModal')">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="decisionPubId">
          <input type="hidden" id="decisionType">
          <p id="decisionModalDesc" style="font-size:0.85rem; color:var(--text-muted); margin-bottom:14px;"></p>

          <div class="form-group">
            <label class="form-label required">Editorial Board Notes & Recommendations</label>
            <textarea class="form-control" id="decisionNotes" rows="4" placeholder="Specify required amendments, citation corrections, or clearance instructions..." required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="closeModal('decisionModal')">Cancel</button>
          <button type="button" class="btn btn-primary" id="decisionSubmitBtn" onclick="submitEditorialDecision()">Confirm Decision</button>
        </div>
      </div>
    </div>

    <script>
      async function renderQueue() {
        const container = document.getElementById('queueContainer');
        if (!container) return;

        let pending = [];
        try {
          const res = await apiRequest('api/approvals.php');
          pending = res.data || [];
        } catch (err) {
          showToast(err.message, 'danger', 'Queue Error');
          return;
        }

        if (pending.length === 0) {
          container.innerHTML = `
            <div class="card empty-state" style="padding: 48px;">
              <div class="empty-state-icon"><i class="fa-solid fa-circle-check" style="color:#10b981;"></i></div>
              <h3 class="empty-state-title">Approval Queue is Clear</h3>
              <p class="empty-state-desc">There are currently no publication manuscripts waiting for editorial review or decision action.</p>
              <a href="publications.php" class="btn btn-primary btn-sm">Browse All Publications</a>
            </div>
          `;
          return;
        }

        container.innerHTML = pending.map(item => {
          const safeTitle = escapeHtml(item.title).replace(/'/g, "\\'");
          return `
          <div class="card" style="margin-bottom:0;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:14px; flex-wrap:wrap; gap:10px;">
              <div>
                <div style="display:flex; gap:8px; align-items:center; margin-bottom:6px;">
                  <span class="badge badge-pending">Pending Review</span>
                  <span class="badge badge-info">${escapeHtml(item.category)}</span>
                  <span style="font-family:monospace; font-size:0.75rem; color:var(--text-light);">${escapeHtml(item.id)}</span>
                </div>
                <h3 style="font-size:1.15rem; color:var(--primary-navy); margin-bottom:4px;">${escapeHtml(item.title)}</h3>
                <div style="font-size:0.8rem; color:var(--text-muted);">
                  <span><i class="fa-solid fa-user-pen"></i> Submitted by: <strong>${escapeHtml(item.author)}</strong></span>
                  <span style="margin:0 8px;">&bull;</span>
                  <span><i class="fa-regular fa-clock"></i> Date: ${escapeHtml(item.date)}</span>
                </div>
              </div>

              <div style="background:var(--bg-surface); padding:8px 14px; border-radius:8px; border:1px solid var(--border-light); display:flex; gap:16px;">
                <div style="text-align:center;">
                  <div style="font-size:0.68rem; text-transform:uppercase; color:var(--text-light); font-weight:700;">Similarity</div>
                  <div style="font-weight:800; font-size:0.95rem; color:#10b981;">${item.similarityIndex}% <i class="fa-solid fa-check"></i></div>
                </div>
                <div style="text-align:center;">
                  <div style="font-size:0.68rem; text-transform:uppercase; color:var(--text-light); font-weight:700;">Dean Signoff</div>
                  <div style="font-weight:800; font-size:0.95rem; color:#10b981;">${item.deanVerified ? 'Verified' : 'Pending'}</div>
                </div>
                <div style="text-align:center;">
                  <div style="font-size:0.68rem; text-transform:uppercase; color:var(--text-light); font-weight:700;">Readership Score</div>
                  <div style="font-weight:800; font-size:0.95rem; color:var(--accent-gold-dark);">${item.readershipScore}/10</div>
                </div>
              </div>
            </div>

            <div style="background:var(--bg-surface); padding:14px; border-radius:8px; border:1px solid var(--border-subtle); margin-bottom:18px;">
              <div style="font-size:0.78rem; font-weight:700; color:var(--primary-navy); text-transform:uppercase; margin-bottom:4px;">Abstract Submission:</div>
              <p style="font-size:0.86rem; color:var(--text-main); line-height:1.6; margin:0;">${escapeHtml(item.summary)}</p>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border-subtle); padding-top:14px; flex-wrap:wrap; gap:12px;">
              <div style="font-size:0.78rem; color:var(--text-muted);">
                <i class="fa-solid fa-circle-info" style="color:var(--primary-navy-light);"></i> Decision Support Suggestion: <strong>Recommended for Publication Approval</strong>
              </div>
              <div style="display:flex; gap:8px;">
                <button type="button" class="btn btn-secondary btn-sm" onclick="openDecisionModal('${escapeHtml(item.id)}', 'Revision', '${safeTitle}')">
                  <i class="fa-solid fa-rotate-left"></i> Request Revision
                </button>
                <button type="button" class="btn btn-secondary btn-sm" onclick="openDecisionModal('${escapeHtml(item.id)}', 'Rejected', '${safeTitle}')" style="color:#ef4444;">
                  <i class="fa-solid fa-xmark"></i> Reject
                </button>
                <button type="button" class="btn btn-primary btn-sm" onclick="approveDirect('${escapeHtml(item.id)}', '${safeTitle}')">
                  <i class="fa-solid fa-check"></i> Approve & Publish to Portal
                </button>
              </div>
            </div>
          </div>`;
        }).join('');
      }

      async function approveDirect(id, title) {
        try {
          const res = await apiRequest('api/approvals.php', {
            method: 'POST',
            body: JSON.stringify({ id, decision: 'Approve', notes: 'Approved via Editorial Decision Support Desk.' })
          });
          showToast(res.message, "success", "Approval Granted");
          renderQueue();
        } catch (err) {
          showToast(err.message, "danger", "Approval Error");
        }
      }

      function openDecisionModal(id, type, title) {
        document.getElementById('decisionPubId').value = id;
        document.getElementById('decisionType').value = type;
        document.getElementById('decisionModalTitle').innerText = `${type} Publication: ${title}`;
        document.getElementById('decisionModalDesc').innerText = `You are issuing an editorial ${type.toLowerCase()} for manuscript ID ${id}. Please provide actionable remarks.`;
        document.getElementById('decisionNotes').value = type === 'Revision'
          ? "Please provide additional citations in Section 3 and verify Dean endorsement signature."
          : "Manuscript scope does not align with current institutional publication priorities.";

        const submitBtn = document.getElementById('decisionSubmitBtn');
        if (type === 'Rejected') {
          submitBtn.className = "btn btn-danger";
          submitBtn.innerText = "Confirm Rejection";
        } else {
          submitBtn.className = "btn btn-primary";
          submitBtn.innerText = "Send Revision Notice";
        }

        openModal('decisionModal');
      }

      async function submitEditorialDecision() {
        const id = document.getElementById('decisionPubId').value;
        const decision = document.getElementById('decisionType').value;
        const notes = document.getElementById('decisionNotes').value.trim();

        if (!notes) {
          showToast("Please enter remarks for the author.", "danger", "Validation Error");
          return;
        }

        try {
          const res = await apiRequest('api/approvals.php', {
            method: 'POST',
            body: JSON.stringify({ id, decision, notes })
          });
          closeModal('decisionModal');
          showToast(res.message, "info", "Decision Saved");
          renderQueue();
        } catch (err) {
          showToast(err.message, "danger", "Decision Error");
        }
      }

      document.addEventListener('DOMContentLoaded', () => {
        renderQueue();
      });
    </script>

<?php include 'includes/footer.php'; ?>
