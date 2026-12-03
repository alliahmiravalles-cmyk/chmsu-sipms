/**
 * Dashboard Analytics & Charts Controller (assets/js/dashboard.js)
 * Backed by live api/dashboard.php & api/approvals.php
 */

let pubFrequencyChart = null;
let categoryTrendsChart = null;

async function loadDashboardData() {
  try {
    const data = await apiRequest('api/dashboard.php');
    renderDashboardCharts(data.charts);
    renderDashboardPendingTable(data.pendingPublications || []);
  } catch (err) {
    console.error('Dashboard load error:', err);
  }
}

function renderDashboardCharts(charts) {
  const ctxFreq = document.getElementById('pubFrequencyChart');
  if (ctxFreq && charts?.frequency) {
    if (pubFrequencyChart) pubFrequencyChart.destroy();
    pubFrequencyChart = new Chart(ctxFreq, {
      type: 'bar',
      data: {
        labels: charts.frequency.labels,
        datasets: [
          {
            label: 'Approved & Published',
            data: charts.frequency.published,
            backgroundColor: '#0b4d2c',
            borderRadius: 6,
          },
          {
            label: 'Drafted / Submitted',
            data: charts.frequency.submitted,
            backgroundColor: '#c59b27',
            borderRadius: 6,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'top',
            labels: { font: { family: 'Plus Jakarta Sans', size: 12 }, boxWidth: 14 },
          },
          tooltip: {
            backgroundColor: '#052616',
            titleFont: { family: 'Outfit', size: 13 },
            bodyFont: { family: 'Plus Jakarta Sans', size: 12 },
            padding: 10,
            cornerRadius: 8,
          },
        },
        scales: {
          x: { grid: { display: false } },
          y: { beginAtZero: true, grid: { color: '#e2e8f0' }, ticks: { precision: 0 } },
        },
      },
    });
  }

  const ctxCat = document.getElementById('categoryTrendsChart');
  if (ctxCat && charts?.categories) {
    if (categoryTrendsChart) categoryTrendsChart.destroy();
    categoryTrendsChart = new Chart(ctxCat, {
      type: 'doughnut',
      data: {
        labels: charts.categories.labels,
        datasets: [
          {
            data: charts.categories.counts,
            backgroundColor: ['#0b4d2c', '#c59b27', '#10b981', '#3b82f6', '#8b5cf6', '#f59e0b'],
            borderWidth: 2,
            borderColor: '#ffffff',
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: { font: { family: 'Plus Jakarta Sans', size: 11 }, padding: 14, boxWidth: 12 },
          },
        },
        cutout: '70%',
      },
    });
  }
}

async function approvePendingPub(pubId, title) {
  try {
    const res = await apiRequest('api/approvals.php', {
      method: 'POST',
      body: JSON.stringify({ id: pubId, decision: 'Approve', notes: 'Quick approved from dashboard.' }),
    });
    showToast(res.message || `Publication "${title}" approved and published.`, 'success', 'Approved & Published');
    loadDashboardData();
  } catch (err) {
    showToast(err.message, 'danger', 'Approval Failed');
  }
}

async function rejectPendingPub(pubId, title) {
  const reason = prompt(`Please specify the editorial revision reason for "${title}":`, 'Incomplete citations / Needs Department Chair signoff');
  if (!reason) return;

  try {
    const res = await apiRequest('api/approvals.php', {
      method: 'POST',
      body: JSON.stringify({ id: pubId, decision: 'Rejected', notes: reason }),
    });
    showToast(res.message || `Publication "${title}" marked as Rejected.`, 'warning', 'Status Updated');
    loadDashboardData();
  } catch (err) {
    showToast(err.message, 'danger', 'Action Failed');
  }
}

function renderDashboardPendingTable(pubs) {
  const tbody = document.getElementById('dashboardPendingTbody');
  if (!tbody) return;

  const countBadge = document.getElementById('pendingApprovalCount');
  if (countBadge) countBadge.innerText = pubs.length;

  if (pubs.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="5" class="empty-state" style="padding: 28px;">
          <i class="fa-solid fa-circle-check" style="font-size: 2rem; color: #10b981; margin-bottom: 8px;"></i>
          <div style="font-weight: 700; color: var(--primary-navy);">All Publications Reviewed</div>
          <div style="font-size: 0.8rem; color: var(--text-muted);">No pending items awaiting editorial decision.</div>
        </td>
      </tr>
    `;
    return;
  }

  tbody.innerHTML = pubs
    .map(
      (p) => `
    <tr>
      <td>
        <span class="table-cell-title">${escapeHtml(p.title)}</span>
        <span class="table-cell-sub">${escapeHtml(p.id)} &bull; ${escapeHtml(p.category)}</span>
      </td>
      <td>${escapeHtml(p.author)}</td>
      <td>${escapeHtml(p.date)}</td>
      <td><span class="badge badge-pending">Pending Approval</span></td>
      <td>
        <div style="display:flex; gap:6px;">
          <button class="btn btn-primary btn-sm" onclick="approvePendingPub('${escapeHtml(p.id)}', '${escapeHtml(p.title).replace(/'/g, "\\'")}')" title="Approve & Publish">
            <i class="fa-solid fa-check"></i>
          </button>
          <button class="btn btn-secondary btn-sm" onclick="rejectPendingPub('${escapeHtml(p.id)}', '${escapeHtml(p.title).replace(/'/g, "\\'")}')" title="Request Revision">
            <i class="fa-solid fa-rotate-left"></i>
          </button>
        </div>
      </td>
    </tr>
  `
    )
    .join('');
}

document.addEventListener('DOMContentLoaded', () => {
  loadDashboardData();
});
