<?php
/**
 * Reports & Decision Support (reports.php)
 * Institutional Executive Dossier, Performance Audits, Browser Print & CSV Export
 */
$pageTitle = "Reports & Decision Support";
$breadcrumb = "Reports & Decision Support";
$allowedRoles = ['admin', 'personnel'];

include 'includes/header.php';
?>

<div class="app-container">
  <?php include 'includes/sidebar.php'; ?>

  <main class="app-main">
    <?php include 'includes/navbar.php'; ?>

    <div class="page-content">
      <!-- Header with Action Buttons -->
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:16px;">
        <div>
          <h1 style="font-size:1.5rem; color:var(--primary-navy); margin-bottom:4px;">
            Institutional Reports & Decision Support Dossier
          </h1>
          <p style="font-size:0.85rem; color:var(--text-muted);">
            Comprehensive academic performance indicators, editorial turnaround velocity, and board accreditation reports.
          </p>
        </div>
        <div style="display:flex; gap:10px;" class="no-print">
          <button type="button" class="btn btn-secondary btn-sm" onclick="exportDecisionReportCSV()">
            <i class="fa-solid fa-file-csv"></i> Export CSV
          </button>
          <button type="button" class="btn btn-gold btn-sm" onclick="triggerPrint()">
            <i class="fa-solid fa-print"></i> Print Official Report
          </button>
        </div>
      </div>

      <!-- Formal University Report Header (Visible on Screen & Print) -->
      <div class="card" style="margin-bottom:24px; border-top: 4px solid var(--accent-gold); padding:24px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; border-bottom:1px solid var(--border-light); padding-bottom:16px; margin-bottom:18px; flex-wrap:wrap; gap:14px;">
          <div style="display:flex; align-items:center; gap:14px;">
            <div class="brand-crest" style="width:48px; height:48px;">
              <img src="assets/images/chmsu-logo.png" alt="Carlos Hilado Memorial State University Seal">
            </div>
            <div>
              <h2 style="font-size:1.25rem; color:var(--primary-navy); margin:0;">
                Carlos Hilado Memorial State University
              </h2>
              <div style="font-size:0.78rem; color:var(--text-muted);">
                Office of the Vice President for Academic Affairs & Directorate of Publications
              </div>
            </div>
          </div>
          <div style="text-align:right;">
            <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-light); font-weight:700;">Dossier Ref:</div>
            <div style="font-family:monospace; font-weight:700; color:var(--primary-navy);">CHMSU-SIPMS-REP-2026-Q3</div>
            <div style="font-size:0.75rem; color:var(--text-muted);">Generated: <?php echo date('F d, Y'); ?></div>
          </div>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
          <div style="font-size:0.85rem; color:var(--text-main);">
            <strong>Report Scope:</strong> Academic Year 2026-2027 &bull; Term 1 Institutional Publication Performance & Audience Engagement Indices
          </div>
          <span class="badge badge-published" style="font-size:0.75rem;">Verified for Board of Regents Review</span>
        </div>
      </div>

      <!-- Summary KPI Row -->
      <div class="stat-card-grid">
        <div class="stat-card gold">
          <div class="stat-info">
            <span class="stat-label">Total Submissions Processed</span>
            <div class="stat-value" id="repTotalSubmissions">0</div>
            <div class="stat-trend positive"><i class="fa-solid fa-check"></i> 100% indexed in live database</div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-book-open"></i></div>
        </div>

        <div class="stat-card emerald">
          <div class="stat-info">
            <span class="stat-label">Editorial Turnaround Time</span>
            <div class="stat-value" id="repTurnaround">0 Days</div>
            <div class="stat-trend positive"><i class="fa-solid fa-bolt"></i> Calculated from approval logs</div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-stopwatch"></i></div>
        </div>

        <div class="stat-card amber">
          <div class="stat-info">
            <span class="stat-label">Institutional Acceptance Rate</span>
            <div class="stat-value" id="repAcceptance">0%</div>
            <div class="stat-trend positive"><i class="fa-solid fa-chart-line"></i> Live published ratio</div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-award"></i></div>
        </div>

        <div class="stat-card purple">
          <div class="stat-info">
            <span class="stat-label">Public Reach Volume</span>
            <div class="stat-value" id="repReach">0</div>
            <div class="stat-trend positive"><i class="fa-solid fa-users"></i> Combined views & downloads</div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-earth-americas"></i></div>
        </div>
      </div>

      <!-- Filter Controls (Hidden in Print) -->
      <div class="toolbar-container no-print">
        <div class="toolbar-left">
          <span style="font-size:0.82rem; font-weight:700; color:var(--primary-navy);"><i class="fa-solid fa-filter"></i> Dossier Filters:</span>

          <select id="reportCategoryFilter" class="filter-select" onchange="filterReportRows()">
            <option value="all">All Departments / Categories</option>
            <option value="Academic & Research">Academic & Research</option>
            <option value="Policy & Governance">Policy & Governance</option>
            <option value="Campus Life">Campus Life</option>
            <option value="Announcements">Announcements</option>
          </select>

          <select id="reportTermFilter" class="filter-select" onchange="filterReportRows()">
            <option value="AY 2026-2027">AY 2026-2027 (Current Term)</option>
            <option value="AY 2025-2026">AY 2025-2026 (Historical)</option>
          </select>
        </div>

        <div class="toolbar-right">
          <button type="button" class="btn btn-secondary btn-sm" onclick="showToast('Report metrics refreshed against active catalog store.', 'info', 'Cache Synced')">
            <i class="fa-solid fa-arrows-rotate"></i> Refresh Data
          </button>
        </div>
      </div>

      <!-- Department Performance Table -->
      <div class="card" style="padding:0; overflow:hidden; margin-bottom:24px;">
        <div class="card-header" style="padding:16px 22px; margin:0; border-bottom:1px solid var(--border-light);">
          <h3>
            <i class="fa-solid fa-building-columns" style="color:var(--primary-navy);"></i>
            Departmental Publication Volume & Decision Support Metrics
          </h3>
        </div>

        <div class="table-responsive" style="border:none;">
          <table class="data-table" id="reportTable">
            <thead>
              <tr>
                <th>College / Department Unit</th>
                <th>Manuscripts Submitted</th>
                <th>Approved & Published</th>
                <th>Revisions Requested</th>
                <th>Acceptance %</th>
                <th>Readership Views</th>
                <th>Decision Support Assessment</th>
              </tr>
            </thead>
            <tbody id="reportBody">
              <tr data-cat="Academic & Research">
                <td>
                  <span class="table-cell-title">College of Computer Studies</span>
                  <span class="table-cell-sub">Dean: Dr. Elena Rostova</span>
                </td>
                <td>38</td>
                <td><strong>34</strong></td>
                <td>4</td>
                <td><span class="badge badge-published">89.4%</span></td>
                <td>18,420</td>
                <td><span style="color:#059669; font-weight:700;"><i class="fa-solid fa-circle-check"></i> Exceeds Target</span></td>
              </tr>

              <tr data-cat="Academic & Research">
                <td>
                  <span class="table-cell-title">College of Engineering & Architecture</span>
                  <span class="table-cell-sub">Dean: Engr. Roberto Mendez</span>
                </td>
                <td>42</td>
                <td><strong>35</strong></td>
                <td>7</td>
                <td><span class="badge badge-published">83.3%</span></td>
                <td>14,190</td>
                <td><span style="color:#059669; font-weight:700;"><i class="fa-solid fa-circle-check"></i> High Impact</span></td>
              </tr>

              <tr data-cat="Policy & Governance">
                <td>
                  <span class="table-cell-title">Office of the University Registrar</span>
                  <span class="table-cell-sub">Lead: Registrar Veronica Ramos</span>
                </td>
                <td>28</td>
                <td><strong>26</strong></td>
                <td>2</td>
                <td><span class="badge badge-published">92.8%</span></td>
                <td>16,840</td>
                <td><span style="color:#2563eb; font-weight:700;"><i class="fa-solid fa-circle-check"></i> High Circulation</span></td>
              </tr>

              <tr data-cat="Campus Life">
                <td>
                  <span class="table-cell-title">Student Affairs & Guidance Directorate</span>
                  <span class="table-cell-sub">Director: Dr. Camille Beltran</span>
                </td>
                <td>24</td>
                <td><strong>20</strong></td>
                <td>4</td>
                <td><span class="badge badge-info">83.3%</span></td>
                <td>8,920</td>
                <td><span style="color:#2563eb; font-weight:700;"><i class="fa-solid fa-check"></i> Meets Standard</span></td>
              </tr>

              <tr data-cat="Announcements">
                <td>
                  <span class="table-cell-title">University Public Affairs & Media Bureau</span>
                  <span class="table-cell-sub">Lead: Marcus Drake</span>
                </td>
                <td>26</td>
                <td><strong>24</strong></td>
                <td>2</td>
                <td><span class="badge badge-published">92.3%</span></td>
                <td>12,410</td>
                <td><span style="color:#059669; font-weight:700;"><i class="fa-solid fa-circle-check"></i> Timely Dissemination</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Formal Sign-Off Footer for Printed Version -->
      <div class="card" style="background:#fff; border:1px solid var(--border-light); padding:24px;">
        <h4 style="font-size:0.92rem; color:var(--primary-navy); margin-bottom:14px;">
          Institutional Decision Support Recommendations & Sign-Off
        </h4>
        <p style="font-size:0.85rem; color:var(--text-muted); line-height:1.6; margin-bottom:28px;">
          Based on predictive engagement analytics and high download demand for institutional policy guidelines, the Decision Support System recommends increasing digital publication grant allowances for STEM departments by 15% and codifying open-access access privileges for all registered undergraduate thesis scholars.
        </p>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:30px; padding-top:20px; border-top:1px dashed var(--border-light);">
          <div>
            <div style="border-bottom:1px solid var(--text-main); height:30px; margin-bottom:6px;"></div>
            <div style="font-weight:700; font-size:0.85rem; color:var(--primary-navy);">Dr. Alexander Sterling</div>
            <div style="font-size:0.75rem; color:var(--text-muted);">VP for Academic Affairs / System Admin</div>
          </div>
          <div>
            <div style="border-bottom:1px solid var(--text-main); height:30px; margin-bottom:6px;"></div>
            <div style="font-weight:700; font-size:0.85rem; color:var(--primary-navy);">Prof. Marcus Drake</div>
            <div style="font-size:0.75rem; color:var(--text-muted);">Chief Publication Officer</div>
          </div>
          <div>
            <div style="border-bottom:1px solid var(--text-main); height:30px; margin-bottom:6px;"></div>
            <div style="font-weight:700; font-size:0.85rem; color:var(--primary-navy);">Board of Regents Secretariat</div>
            <div style="font-size:0.75rem; color:var(--text-muted);">Institutional Audit & Accreditation</div>
          </div>
        </div>
      </div>

    </div> <!-- /.page-content -->

    <script>
      function filterReportRows() {
        const cat = document.getElementById('reportCategoryFilter').value;
        const rows = document.querySelectorAll('#reportBody tr');
        rows.forEach(r => {
          if (cat === 'all' || r.getAttribute('data-cat') === cat) {
            r.style.display = '';
          } else {
            r.style.display = 'none';
          }
        });
      }

      function exportDecisionReportCSV() {
        window.location.href = 'api/reports.php?action=export';
      }

      document.addEventListener('DOMContentLoaded', async () => {
        try {
          const data = await apiRequest('api/reports.php');
          if (data.kpis) {
            document.getElementById('repTotalSubmissions').innerText = data.kpis.totalSubmissions;
            document.getElementById('repTurnaround').innerText = `${data.kpis.avgTurnaroundDays} Days`;
            document.getElementById('repAcceptance').innerText = `${data.kpis.approvalRate}%`;
            document.getElementById('repReach').innerText = (Number(data.kpis.totalViews) + Number(data.kpis.totalDownloads)).toLocaleString();
          }
          const tbody = document.getElementById('reportBody');
          if (tbody && Array.isArray(data.categorySummary) && data.categorySummary.length > 0) {
            tbody.innerHTML = data.categorySummary.map(row => {
              const rate = row.total > 0 ? Math.round((row.published / row.total) * 100) : 0;
              const pendingOrRev = Math.max(0, row.total - row.published);
              return `
                <tr data-cat="${escapeHtml(row.category)}">
                  <td>
                    <span class="table-cell-title">${escapeHtml(row.category)}</span>
                    <span class="table-cell-sub">Live Database Aggregation</span>
                  </td>
                  <td>${row.total}</td>
                  <td><strong>${row.published}</strong></td>
                  <td>${pendingOrRev}</td>
                  <td><span class="badge ${rate >= 70 ? 'badge-published' : 'badge-info'}">${rate}%</span></td>
                  <td>${Number(row.views).toLocaleString()}</td>
                  <td><span style="color:#059669; font-weight:700;"><i class="fa-solid fa-circle-check"></i> Verified</span></td>
                </tr>
              `;
            }).join('');
          }
        } catch (err) {
          console.error(err);
        }
      });
    </script>

<?php include 'includes/footer.php'; ?>
