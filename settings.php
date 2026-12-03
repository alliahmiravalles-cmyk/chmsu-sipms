<?php
/**
 * System Settings & Decision Support Configuration (settings.php)
 * Institutional Preferences, Workflow Automation Parameters & Session Reset
 */
$pageTitle = "System Settings";
$breadcrumb = "Settings";
$allowedRoles = ['admin'];

include 'includes/header.php';
?>

<div class="app-container">
  <?php include 'includes/sidebar.php'; ?>

  <main class="app-main">
    <?php include 'includes/navbar.php'; ?>

    <div class="page-content">
      <!-- Header -->
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
        <div>
          <h1 style="font-size:1.5rem; color:var(--primary-navy); margin-bottom:4px;">
            System Settings & Decision Support Governance
          </h1>
          <p style="font-size:0.85rem; color:var(--text-muted);">
            Configure institutional publishing thresholds, automation triggers, notification protocols, and UI preferences.
          </p>
        </div>
        <div style="display:flex; gap:10px;">
          <button type="button" class="btn btn-secondary btn-sm" onclick="resetPrototypeData()">
            <i class="fa-solid fa-rotate-left"></i> Restore Prototype Mock Data
          </button>
        </div>
      </div>

      <!-- Settings Layout (Two Column) -->
      <div class="charts-two-col">
        <!-- Left: General System Settings Form -->
        <div style="display:flex; flex-direction:column; gap:24px;">
          <div class="card" style="margin-bottom:0;">
            <div class="card-header">
              <h3>
                <i class="fa-solid fa-sliders" style="color:var(--accent-gold);"></i>
                General Institutional Identity
              </h3>
            </div>

            <form onsubmit="handleSaveSettings(event)">
              <div class="form-group">
                <label class="form-label required">University / Institutional Name</label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($portalSettings['institution_name'] ?? 'Carlos Hilado Memorial State University'); ?>" required>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label class="form-label required">Current Academic Year</label>
                  <?php $ay = $portalSettings['academic_year'] ?? '2026-2027'; ?>
                  <select class="form-control">
                    <option value="2026-2027" <?php echo $ay === '2026-2027' ? 'selected' : ''; ?>>AY 2026-2027 (Active Term 1)</option>
                    <option value="2027-2028" <?php echo $ay === '2027-2028' ? 'selected' : ''; ?>>AY 2027-2028</option>
                  </select>
                </div>
                <div class="form-group">
                  <label class="form-label required">Default Catalog License</label>
                  <input type="text" class="form-control" value="<?php echo htmlspecialchars($portalSettings['default_license'] ?? 'Open Access Institutional License'); ?>" required>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label">Official Publication Desk Email</label>
                <input type="email" class="form-control" value="<?php echo htmlspecialchars($portalSettings['desk_email'] ?? 'publications.review@university.edu'); ?>" required>
              </div>

              <div style="display:flex; justify-content:flex-end;">
                <button type="submit" class="btn btn-primary btn-sm">
                  <i class="fa-solid fa-floppy-disk"></i> Save Identity Settings
                </button>
              </div>
            </form>
          </div>

          <!-- Decision Support Automation Thresholds -->
          <div class="card" style="margin-bottom:0;">
            <div class="card-header">
              <h3>
                <i class="fa-solid fa-robot" style="color:var(--primary-navy-light);"></i>
                Decision Support Thresholds & Automation
              </h3>
            </div>

            <form onsubmit="handleSaveSettings(event)">
              <?php $simVal = (int) ($portalSettings['max_similarity_index'] ?? 15); $turnVal = (string) ($portalSettings['turnaround_target_days'] ?? '5'); ?>
              <div class="form-group">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                  <label class="form-label" style="margin-bottom:0;">Maximum Permissible Similarity Index</label>
                  <span style="font-weight:700; color:var(--primary-navy);" id="similarityValue"><?php echo $simVal; ?>%</span>
                </div>
                <input type="range" class="form-control" min="5" max="30" value="<?php echo $simVal; ?>" oninput="document.getElementById('similarityValue').innerText = this.value + '%'">
                <div class="form-hint">Submissions above this threshold trigger automatic similarity inspection notices.</div>
              </div>

              <div class="form-group">
                <label class="form-label">Expected Editorial Turnaround Target</label>
                <select class="form-control">
                  <option value="3" <?php echo $turnVal === '3' ? 'selected' : ''; ?>>3 Working Days (Fast Track)</option>
                  <option value="5" <?php echo $turnVal === '5' ? 'selected' : ''; ?>>5 Working Days (Standard Academic Review)</option>
                  <option value="10" <?php echo $turnVal === '10' ? 'selected' : ''; ?>>10 Working Days (Double Blind Peer Scrutiny)</option>
                </select>
              </div>

              <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 0; border-top:1px solid var(--border-subtle);">
                <div>
                  <div style="font-size:0.85rem; font-weight:700; color:var(--primary-navy);">Auto-Archive Superseded Editions</div>
                  <div style="font-size:0.75rem; color:var(--text-muted);">Automatically move older policy editions to Archived status upon new release.</div>
                </div>
                <label class="toggle-switch">
                  <input type="checkbox" checked>
                  <span class="toggle-slider"></span>
                </label>
              </div>

              <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 0; border-top:1px solid var(--border-subtle);">
                <div>
                  <div style="font-size:0.85rem; font-weight:700; color:var(--primary-navy);">Automated Reader Feedback Routing</div>
                  <div style="font-size:0.75rem; color:var(--text-muted);">Forward constructive reader feedback directly to lead author email.</div>
                </div>
                <label class="toggle-switch">
                  <input type="checkbox" checked>
                  <span class="toggle-slider"></span>
                </label>
              </div>

              <div style="display:flex; justify-content:flex-end; margin-top:14px;">
                <button type="submit" class="btn btn-gold btn-sm">
                  <i class="fa-solid fa-check"></i> Update Automation Policies
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- Right: UI Preferences, Maintenance & Prototype Management -->
        <div style="display:flex; flex-direction:column; gap:24px;">
          <!-- Security & Maintenance Card -->
          <div class="card" style="margin-bottom:0;">
            <div class="card-header">
              <h3>
                <i class="fa-solid fa-shield-halved" style="color:#10b981;"></i>
                Portal Governance & Public State
              </h3>
            </div>

            <div style="display:flex; flex-direction:column; gap:16px;">
              <div style="display:flex; justify-content:space-between; align-items:center;">
                <div>
                  <div style="font-weight:700; font-size:0.85rem; color:var(--primary-navy);">Public Access Portal</div>
                  <div style="font-size:0.75rem; color:var(--text-muted);">Controls live visibility for anonymous readers.</div>
                </div>
                <span class="badge badge-published">Live & Active</span>
              </div>

              <div style="display:flex; justify-content:space-between; align-items:center;">
                <div>
                  <div style="font-weight:700; font-size:0.85rem; color:var(--primary-navy);">Maintenance Mode Mode</div>
                  <div style="font-size:0.75rem; color:var(--text-muted);">Restricts public access with an advisory splash.</div>
                </div>
                <label class="toggle-switch">
                  <input type="checkbox" onchange="showToast(this.checked ? 'Maintenance Mode simulated (Enabled)' : 'Maintenance Mode disabled. Public portal open.', 'info', 'Maintenance Mode')">
                  <span class="toggle-slider"></span>
                </label>
              </div>

              <div style="display:flex; justify-content:space-between; align-items:center;">
                <div>
                  <div style="font-weight:700; font-size:0.85rem; color:var(--primary-navy);">SSL / TLS Enforcement</div>
                  <div style="font-size:0.75rem; color:var(--text-muted);">Enforce HTTPS encryption on institutional links.</div>
                </div>
                <label class="toggle-switch">
                  <input type="checkbox" checked disabled>
                  <span class="toggle-slider"></span>
                </label>
              </div>
            </div>
          </div>

          <!-- Prototype Session Storage Manager -->
          <div class="card" style="margin-bottom:0; border:1px solid #fecaca; background:#fffafa;">
            <div class="card-header" style="border-bottom-color:#fed7d7;">
              <h3 style="color:#991b1b;">
                <i class="fa-solid fa-database" style="color:#ef4444;"></i>
                Prototype Demonstration Session State
              </h3>
            </div>

            <p style="font-size:0.82rem; color:var(--text-muted); line-height:1.5; margin-bottom:16px;">
              All temporary changes (such as newly added publications, editorial approvals, status changes, and deleted items) are stored in your browser's <code>localStorage</code>.
            </p>

            <div style="display:flex; flex-direction:column; gap:10px;">
              <button type="button" class="btn btn-secondary btn-sm" onclick="checkStorageSize()">
                <i class="fa-solid fa-chart-pie"></i> Inspect Session Cache Size
              </button>
              <button type="button" class="btn btn-danger btn-sm" onclick="resetPrototypeData()">
                <i class="fa-solid fa-trash-can"></i> Clear & Reload Default Mock Data
              </button>
            </div>
          </div>
        </div>
      </div>
    </div> <!-- /.page-content -->

    <script>
      async function handleSaveSettings(e) {
        e.preventDefault();
        const form = e.target;
        const inputs = form.querySelectorAll('input, select');
        const payload = {};

        inputs.forEach(el => {
          const label = el.closest('.form-group')?.querySelector('label')?.innerText?.toLowerCase() || '';
          if (label.includes('university')) payload.institution_name = el.value.trim();
          else if (label.includes('academic year')) payload.academic_year = el.value;
          else if (label.includes('license') || label.includes('currency')) payload.default_license = el.value.trim();
          else if (label.includes('email')) payload.desk_email = el.value.trim();
          else if (label.includes('similarity')) payload.max_similarity_index = el.value;
          else if (label.includes('turnaround')) payload.turnaround_target_days = el.value;
        });

        try {
          const res = await apiRequest('api/settings.php', {
            method: 'POST',
            body: JSON.stringify(payload)
          });
          showToast(res.message, "success", "Configuration Saved");
        } catch (err) {
          showToast(err.message, "danger", "Save Error");
        }
      }

      async function checkStorageSize() {
        try {
          const res = await apiRequest('api/settings.php');
          const db = res.database;
          showToast(
            `Live ${db.driver.toUpperCase()} DB (${db.sizeKb} KB): ${db.counts.users} users, ${db.counts.publications} publications, ${db.counts.resources} resources, ${db.counts.feedback} feedback logs.`,
            "info",
            "Database Inspection"
          );
        } catch (err) {
          showToast(err.message, "danger", "Inspection Error");
        }
      }

      async function resetPrototypeData() {
        if (!confirm("Reset database records back to initial CHMSU institutional seed data?")) return;
        try {
          const res = await apiRequest('api/settings.php?action=reset_seed', {
            method: 'POST',
            body: JSON.stringify({ action: 'reset_seed' })
          });
          showToast(res.message, "success", "Database Reset");
          setTimeout(() => window.location.reload(), 600);
        } catch (err) {
          showToast(err.message, "danger", "Reset Error");
        }
      }
    </script>

<?php include 'includes/footer.php'; ?>
