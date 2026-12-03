/**
 * Engagement Analytics Controller (assets/js/analytics.js)
 * Backed by live api/analytics.php
 */

let engagementLineChart = null;
let categoryBarChart = null;

async function initAnalyticsCharts(range = '30d') {
  let currentData;
  try {
    currentData = await apiRequest(`api/analytics.php?range=${encodeURIComponent(range)}`);
  } catch (err) {
    showToast(err.message, 'danger', 'Analytics Load Error');
    return;
  }

  document.getElementById('metricViews').innerText = currentData.views;
  document.getElementById('metricViewsTrend').innerText = currentData.viewsTrend;
  document.getElementById('metricDownloads').innerText = currentData.downloads;
  document.getElementById('metricDownloadsTrend').innerText = currentData.downloadsTrend;
  document.getElementById('metricFeedback').innerText = currentData.feedback;
  document.getElementById('metricFeedbackTrend').innerText = currentData.feedbackTrend;
  document.getElementById('metricRate').innerText = currentData.rate;
  document.getElementById('metricRateTrend').innerText = currentData.rateTrend;

  const ctxLine = document.getElementById('engagementLineChart');
  if (ctxLine) {
    if (engagementLineChart) engagementLineChart.destroy();
    engagementLineChart = new Chart(ctxLine, {
      type: 'line',
      data: {
        labels: currentData.timelineLabels,
        datasets: [
          {
            label: 'Total Views & Reads',
            data: currentData.viewsSeries,
            borderColor: '#0b4d2c',
            backgroundColor: 'rgba(11, 77, 44, 0.08)',
            borderWidth: 3,
            tension: 0.35,
            fill: true,
            pointBackgroundColor: '#0b4d2c',
            pointRadius: 5,
          },
          {
            label: 'Resource Downloads',
            data: currentData.downloadsSeries,
            borderColor: '#c59b27',
            backgroundColor: 'rgba(197, 155, 39, 0.08)',
            borderWidth: 3,
            tension: 0.35,
            fill: true,
            pointBackgroundColor: '#c59b27',
            pointRadius: 5,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'top', labels: { font: { family: 'Plus Jakarta Sans', size: 12 } } },
          tooltip: { backgroundColor: '#052616', padding: 10, cornerRadius: 8 },
        },
        scales: {
          x: { grid: { display: false } },
          y: { grid: { color: '#e2e8f0' }, beginAtZero: true, ticks: { precision: 0 } },
        },
      },
    });
  }

  const ctxBar = document.getElementById('categoryPerformanceChart');
  if (ctxBar) {
    if (categoryBarChart) categoryBarChart.destroy();
    categoryBarChart = new Chart(ctxBar, {
      type: 'bar',
      data: {
        labels: currentData.catLabels,
        datasets: [
          {
            label: 'Engagement Events',
            data: currentData.catSeries,
            backgroundColor: ['#0b4d2c', '#c59b27', '#10b981', '#3b82f6', '#8b5cf6'],
            borderRadius: 6,
          },
        ],
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: { backgroundColor: '#052616', padding: 10, cornerRadius: 8 },
        },
        scales: {
          x: { beginAtZero: true, grid: { color: '#e2e8f0' }, ticks: { precision: 0 } },
          y: { grid: { display: false } },
        },
      },
    });
  }
}

function handleDateRangeChange() {
  const range = document.getElementById('analyticsDateRange').value;
  initAnalyticsCharts(range);
  showToast(`Loaded live analytics for time window: "${range.toUpperCase()}".`, 'info', 'Analytics Updated');
}

function exportAnalyticsCSV() {
  const range = document.getElementById('analyticsDateRange')?.value || '30d';
  window.location.href = `api/analytics.php?action=export&range=${encodeURIComponent(range)}`;
}

document.addEventListener('DOMContentLoaded', () => {
  initAnalyticsCharts('30d');
});
