<?php
/**
 * Engagement Analytics & Decision Support (analytics.php)
 * Deep-dive Readership Metrics, Audience Segmentation & Predictive Indices
 */
$pageTitle = "Engagement Analytics";
$breadcrumb = "Engagement Analytics";
$allowedRoles = ['admin', 'personnel'];
$extraScripts = ['assets/js/analytics.js'];

include 'includes/header.php';
?>

<div class="app-container">
  <?php include 'includes/sidebar.php'; ?>

  <main class="app-main">
    <?php include 'includes/navbar.php'; ?>

    <div class="page-content">
      <!-- Header with Date Filter -->
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:16px;">
        <div>
          <h1 style="font-size:1.5rem; color:var(--primary-navy); margin-bottom:4px;">
            Audience Engagement Analytics & Decision Support
          </h1>
          <p style="font-size:0.85rem; color:var(--text-muted);">
            Evaluate reader retention, circulation velocity, feedback sentiment, and resource consumption.
          </p>
        </div>

        <div style="display:flex; gap:10px; align-items:center;">
          <div style="display:flex; align-items:center; gap:8px; background:#fff; padding:6px 14px; border-radius:var(--radius-md); border:1px solid var(--border-light);">
            <i class="fa-regular fa-calendar-days" style="color:var(--accent-gold-dark);"></i>
            <span style="font-size:0.8rem; font-weight:600; color:var(--text-muted);">Time Range:</span>
            <select id="analyticsDateRange" class="filter-select" style="border:none; padding:4px 8px; font-weight:700; color:var(--primary-navy);" onchange="handleDateRangeChange()">
              <option value="30d">Last 30 Days (Monthly Cycle)</option>
              <option value="7d">Last 7 Days (Weekly Flash)</option>
              <option value="90d">Last 90 Days (Quarterly Audit)</option>
            </select>
          </div>

          <button type="button" class="btn btn-secondary btn-sm" onclick="exportAnalyticsCSV()">
            <i class="fa-solid fa-file-csv"></i> Export Metrics
          </button>
        </div>
      </div>

      <!-- 4 Core Engagement Metric Cards -->
      <div class="stat-card-grid">
        <div class="stat-card gold">
          <div class="stat-info">
            <span class="stat-label">Total Verified Views</span>
            <div class="stat-value" id="metricViews">48.2K</div>
            <div class="stat-trend positive">
              <i class="fa-solid fa-arrow-trend-up"></i>
              <span id="metricViewsTrend">+18.4%</span>
              <span style="color:var(--text-light); font-weight:normal;">vs previous</span>
            </div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-eye"></i></div>
        </div>

        <div class="stat-card emerald">
          <div class="stat-info">
            <span class="stat-label">Resource Downloads</span>
            <div class="stat-value" id="metricDownloads">14.6K</div>
            <div class="stat-trend positive">
              <i class="fa-solid fa-cloud-arrow-down"></i>
              <span id="metricDownloadsTrend">+12.1%</span>
              <span style="color:var(--text-light); font-weight:normal;">vs previous</span>
            </div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-file-arrow-down"></i></div>
        </div>

        <div class="stat-card amber">
          <div class="stat-info">
            <span class="stat-label">Reader Feedback Logs</span>
            <div class="stat-value" id="metricFeedback">342</div>
            <div class="stat-trend positive">
              <i class="fa-solid fa-comments"></i>
              <span id="metricFeedbackTrend">+9.5%</span>
              <span style="color:var(--text-light); font-weight:normal;">constructive index</span>
            </div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-comment-dots"></i></div>
        </div>

        <div class="stat-card purple">
          <div class="stat-info">
            <span class="stat-label">Engagement Completion</span>
            <div class="stat-value" id="metricRate">76.4%</div>
            <div class="stat-trend positive">
              <i class="fa-solid fa-chart-pie"></i>
              <span id="metricRateTrend">+3.2%</span>
              <span style="color:var(--text-light); font-weight:normal;">retention rate</span>
            </div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-gauge"></i></div>
        </div>
      </div>

      <!-- Two Big Charts Section -->
      <div class="charts-equal-col" style="margin-bottom:24px;">
        <!-- Chart 1: Timeline -->
        <div class="card" style="margin-bottom:0;">
          <div class="card-header">
            <h3>
              <i class="fa-solid fa-chart-line" style="color:var(--primary-navy-light);"></i>
              Readership & Download Trajectory
            </h3>
            <span class="badge badge-published" style="font-size:0.68rem;">Continuous Flow</span>
          </div>
          <div style="height: 300px; position:relative;">
            <canvas id="engagementLineChart"></canvas>
          </div>
        </div>

        <!-- Chart 2: Category Performance -->
        <div class="card" style="margin-bottom:0;">
          <div class="card-header">
            <h3>
              <i class="fa-solid fa-bars-progress" style="color:var(--accent-gold);"></i>
              Category Performance & Reach Index
            </h3>
            <span class="badge badge-info" style="font-size:0.68rem;">Ranked</span>
          </div>
          <div style="height: 300px; position:relative;">
            <canvas id="categoryPerformanceChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Top Publications Ranked by Engagement Table -->
      <div class="card" style="padding:0; overflow:hidden;">
        <div class="card-header" style="padding:18px 24px; margin:0; border-bottom:1px solid var(--border-light);">
          <h3>
            <i class="fa-solid fa-trophy" style="color:var(--accent-gold);"></i>
            Top Institutional Publications by Composite Engagement Index
          </h3>
          <span style="font-size:0.75rem; color:var(--text-muted);">Weighted by Views (40%), Downloads (40%), and Reader Feedback (20%)</span>
        </div>

        <div class="table-responsive" style="border:none;">
          <table class="data-table">
            <thead>
              <tr>
                <th style="width:50px;">Rank</th>
                <th>Publication Title</th>
                <th>Category</th>
                <th>Views</th>
                <th>Downloads</th>
                <th>Reader Feedback</th>
                <th>Engagement Index</th>
                <th>Decision Support Recommendation</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><span style="font-weight:800; color:var(--accent-gold-dark); font-size:1rem;">#1</span></td>
                <td>
                  <span class="table-cell-title">Annual University Research Colloquium 2026: Call for Papers</span>
                  <span class="table-cell-sub">PUB-2026-001 &bull; VP Academic Affairs</span>
                </td>
                <td><span class="badge badge-published">Academic & Research</span></td>
                <td><strong>3,120</strong></td>
                <td>1,250</td>
                <td>89</td>
                <td>
                  <div style="display:flex; align-items:center; gap:8px;">
                    <div style="flex-grow:1; height:8px; border-radius:4px; background:#e2e8f0; width:70px; overflow:hidden;">
                      <div style="width:96%; height:100%; background:var(--accent-gold);"></div>
                    </div>
                    <span style="font-weight:700; font-size:0.8rem; color:var(--primary-navy);">96%</span>
                  </div>
                </td>
                <td><span class="badge badge-published">Recommend for Annual Gazette Feature</span></td>
              </tr>

              <tr>
                <td><span style="font-weight:800; color:var(--accent-gold-dark); font-size:1rem;">#2</span></td>
                <td>
                  <span class="table-cell-title">University Board Approves Hybrid Learning Guidelines</span>
                  <span class="table-cell-sub">PUB-2026-002 &bull; University Registrar</span>
                </td>
                <td><span class="badge badge-info">Policy & Governance</span></td>
                <td><strong>2,680</strong></td>
                <td>720</td>
                <td>42</td>
                <td>
                  <div style="display:flex; align-items:center; gap:8px;">
                    <div style="flex-grow:1; height:8px; border-radius:4px; background:#e2e8f0; width:70px; overflow:hidden;">
                      <div style="width:84%; height:100%; background:#10b981;"></div>
                    </div>
                    <span style="font-weight:700; font-size:0.8rem; color:var(--primary-navy);">84%</span>
                  </div>
                </td>
                <td><span class="badge badge-info">Maintain Pinned Visibility</span></td>
              </tr>

              <tr>
                <td><span style="font-weight:800; color:var(--accent-gold-dark); font-size:1rem;">#3</span></td>
                <td>
                  <span class="table-cell-title">Campus Wellness and Mental Health Week 2026 Schedule</span>
                  <span class="table-cell-sub">PUB-2026-005 &bull; Guidance Office</span>
                </td>
                <td><span class="badge badge-published">Campus Life</span></td>
                <td><strong>1,850</strong></td>
                <td>510</td>
                <td>38</td>
                <td>
                  <div style="display:flex; align-items:center; gap:8px;">
                    <div style="flex-grow:1; height:8px; border-radius:4px; background:#e2e8f0; width:70px; overflow:hidden;">
                      <div style="width:72%; height:100%; background:#3b82f6;"></div>
                    </div>
                    <span style="font-weight:700; font-size:0.8rem; color:var(--primary-navy);">72%</span>
                  </div>
                </td>
                <td><span class="badge badge-published">Positive Audience Engagement</span></td>
              </tr>

              <tr>
                <td><span style="font-weight:800; color:var(--accent-gold-dark); font-size:1rem;">#4</span></td>
                <td>
                  <span class="table-cell-title">Guidelines for Institutional Digital Resource Access</span>
                  <span class="table-cell-sub">PUB-2026-003 &bull; Library Services</span>
                </td>
                <td><span class="badge badge-info">Student Affairs</span></td>
                <td><strong>1,420</strong></td>
                <td>388</td>
                <td>24</td>
                <td>
                  <div style="display:flex; align-items:center; gap:8px;">
                    <div style="flex-grow:1; height:8px; border-radius:4px; background:#e2e8f0; width:70px; overflow:hidden;">
                      <div style="width:61%; height:100%; background:#8b5cf6;"></div>
                    </div>
                    <span style="font-weight:700; font-size:0.8rem; color:var(--primary-navy);">61%</span>
                  </div>
                </td>
                <td><span class="badge badge-pending">Needs Additional Student Orientation</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div> <!-- /.page-content -->

    <script>
      function exportAnalyticsCSV() {
        const rows = [
          { Publication: "Annual Research Colloquium 2026", Category: "Academic & Research", Views: 3120, Downloads: 1250, Feedback: 89, Score: "96%" },
          { Publication: "Hybrid Learning Guidelines", Category: "Policy & Governance", Views: 2680, Downloads: 720, Feedback: 42, Score: "84%" },
          { Publication: "Campus Wellness Week Schedule", Category: "Campus Life", Views: 1850, Downloads: 510, Feedback: 38, Score: "72%" },
          { Publication: "Digital Resource Access Guidelines", Category: "Student Affairs", Views: 1420, Downloads: 388, Feedback: 24, Score: "61%" }
        ];
        exportTableToCSV(`SIPMS_Engagement_Analytics_${new Date().toISOString().split('T')[0]}.csv`, rows);
      }
    </script>

<?php include 'includes/footer.php'; ?>
