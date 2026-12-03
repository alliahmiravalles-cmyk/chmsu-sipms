/**
 * Publication Management Module (assets/js/publications.js)
 * Backed by live api/publications.php (CRUD, Filter, Sort, Pagination, CSV Export)
 */

let currentPage = 1;
const PAGE_SIZE = 5;
let currentSortField = 'date';
let currentSortOrder = 'desc';
let cachedPublications = [];

async function renderPublicationsTable() {
  const tbody = document.getElementById('publicationsTableBody');
  if (!tbody) return;

  const search = (document.getElementById('pubSearchInput')?.value || '').trim();
  const status = document.getElementById('pubStatusFilter')?.value || 'all';
  const category = document.getElementById('pubCategoryFilter')?.value || 'all';

  const params = new URLSearchParams({
    search,
    status,
    category,
    sort: currentSortField,
    order: currentSortOrder,
  });

  try {
    const res = await apiRequest(`api/publications.php?${params.toString()}`);
    cachedPublications = res.data || [];
  } catch (err) {
    showToast(err.message, 'danger', 'Load Error');
    return;
  }

  const totalItems = cachedPublications.length;
  const totalPages = Math.ceil(totalItems / PAGE_SIZE) || 1;
  if (currentPage > totalPages) currentPage = totalPages;

  const startIndex = (currentPage - 1) * PAGE_SIZE;
  const paginatedItems = cachedPublications.slice(startIndex, startIndex + PAGE_SIZE);

  const totalCountEl = document.getElementById('totalPubCount');
  if (totalCountEl) totalCountEl.innerText = totalItems;

  const pageInfoEl = document.getElementById('paginationInfo');
  if (pageInfoEl) {
    const endCount = Math.min(startIndex + PAGE_SIZE, totalItems);
    pageInfoEl.innerText =
      totalItems > 0 ? `Showing ${startIndex + 1} - ${endCount} of ${totalItems} records` : '0 records found';
  }

  if (paginatedItems.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="7" class="empty-state">
          <div class="empty-state-icon"><i class="fa-solid fa-folder-open"></i></div>
          <h3 class="empty-state-title">No Publications Found</h3>
          <p class="empty-state-desc">No publications match your current search criteria or filters.</p>
          <button class="btn btn-secondary btn-sm" onclick="resetPubFilters()">Reset Filters</button>
        </td>
      </tr>
    `;
    renderPaginationControls(totalPages);
    return;
  }

  tbody.innerHTML = paginatedItems
    .map((pub) => {
      let badgeClass = 'badge-draft';
      if (pub.status === 'Published') badgeClass = 'badge-published';
      else if (pub.status === 'Pending Approval') badgeClass = 'badge-pending';
      else if (pub.status === 'Rejected') badgeClass = 'badge-rejected';
      else if (pub.status === 'Archived') badgeClass = 'badge-archived';

      const safeTitle = escapeHtml(pub.title).replace(/'/g, "\\'");

      return `
      <tr>
        <td>
          <span style="font-family: monospace; font-size:0.75rem; color:var(--text-light); font-weight:700;">${escapeHtml(pub.id)}</span>
        </td>
        <td>
          <span class="table-cell-title" style="max-width:320px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
            ${escapeHtml(pub.title)}
          </span>
          <span class="table-cell-sub">
            <i class="fa-solid fa-eye" style="margin-right:3px;"></i> ${pub.views.toLocaleString()} views &bull;
            <i class="fa-solid fa-download" style="margin-right:3px;"></i> ${pub.downloads} downloads
          </span>
        </td>
        <td><span style="font-weight:600; font-size:0.8rem; color:var(--primary-navy);">${escapeHtml(pub.category)}</span></td>
        <td><span style="font-size:0.82rem; color:var(--text-muted);">${escapeHtml(pub.author)}</span></td>
        <td><span style="font-size:0.8rem; color:var(--text-light);">${escapeHtml(pub.date)}</span></td>
        <td><span class="badge ${badgeClass}">${escapeHtml(pub.status)}</span></td>
        <td>
          <div style="display:flex; gap:6px; justify-content:flex-end;">
            <button class="btn btn-secondary btn-icon" onclick="previewPublication('${escapeHtml(pub.id)}')" title="Preview Details">
              <i class="fa-regular fa-eye"></i>
            </button>
            <button class="btn btn-secondary btn-icon" onclick="openEditPubModal('${escapeHtml(pub.id)}')" title="Edit Publication">
              <i class="fa-regular fa-pen-to-square"></i>
            </button>
            <button class="btn btn-secondary btn-icon" onclick="confirmArchivePub('${escapeHtml(pub.id)}', '${safeTitle}')" title="Archive / Restore">
              <i class="fa-solid fa-box-archive"></i>
            </button>
            <button class="btn btn-secondary btn-icon" onclick="confirmDeletePub('${escapeHtml(pub.id)}', '${safeTitle}')" title="Delete" style="color:#ef4444;">
              <i class="fa-regular fa-trash-can"></i>
            </button>
          </div>
        </td>
      </tr>
    `;
    })
    .join('');

  renderPaginationControls(totalPages);
}

function renderPaginationControls(totalPages) {
  const container = document.getElementById('paginationPagesContainer');
  if (!container) return;

  let html = `
    <button class="page-btn" onclick="goToPubPage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}>
      <i class="fa-solid fa-angle-left"></i>
    </button>
  `;

  for (let p = 1; p <= totalPages; p++) {
    html += `
      <button class="page-btn ${p === currentPage ? 'active' : ''}" onclick="goToPubPage(${p})">
        ${p}
      </button>
    `;
  }

  html += `
    <button class="page-btn" onclick="goToPubPage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}>
      <i class="fa-solid fa-angle-right"></i>
    </button>
  `;

  container.innerHTML = html;
}

function goToPubPage(page) {
  if (page < 1) return;
  currentPage = page;
  renderPublicationsTable();
}

function resetPubFilters() {
  document.getElementById('pubSearchInput').value = '';
  document.getElementById('pubStatusFilter').value = 'all';
  document.getElementById('pubCategoryFilter').value = 'all';
  currentPage = 1;
  renderPublicationsTable();
}

function handleSort(field) {
  if (currentSortField === field) {
    currentSortOrder = currentSortOrder === 'asc' ? 'desc' : 'asc';
  } else {
    currentSortField = field;
    currentSortOrder = 'desc';
  }
  renderPublicationsTable();
}

let currentPreviewPubId = null;

async function handleCreatePublication(e) {
  e.preventDefault();
  const formData = new FormData();
  formData.append('title', document.getElementById('newPubTitle').value.trim());
  formData.append('category', document.getElementById('newPubCategory').value);
  formData.append('author', document.getElementById('newPubAuthor').value.trim());
  formData.append('summary', document.getElementById('newPubSummary').value.trim());
  formData.append('status', document.getElementById('newPubStatus').value);

  const fileInput = document.getElementById('newPubFile');
  if (fileInput && fileInput.files && fileInput.files[0]) {
    formData.append('manuscript', fileInput.files[0]);
  }

  try {
    const res = await apiRequest('api/publications.php', {
      method: 'POST',
      body: formData,
    });
    closeModal('createPubModal');
    document.getElementById('createPubForm').reset();
    showToast(res.message, 'success', 'Publication Saved');
    renderPublicationsTable();
  } catch (err) {
    showToast(err.message, 'danger', 'Save Error');
  }
}

function openEditPubModal(id) {
  const pub = cachedPublications.find((p) => p.id === id);
  if (!pub) return;

  document.getElementById('editPubId').value = pub.id;
  document.getElementById('editPubTitle').value = pub.title;
  document.getElementById('editPubCategory').value = pub.category;
  document.getElementById('editPubAuthor').value = pub.author;
  document.getElementById('editPubStatus').value = pub.status;
  document.getElementById('editPubSummary').value = pub.summary;

  openModal('editPubModal');
}

async function handleUpdatePublication(e) {
  e.preventDefault();
  const payload = {
    id: document.getElementById('editPubId').value,
    title: document.getElementById('editPubTitle').value.trim(),
    category: document.getElementById('editPubCategory').value,
    author: document.getElementById('editPubAuthor').value.trim(),
    status: document.getElementById('editPubStatus').value,
    summary: document.getElementById('editPubSummary').value.trim(),
  };

  try {
    const res = await apiRequest('api/publications.php', {
      method: 'PUT',
      body: JSON.stringify(payload),
    });
    closeModal('editPubModal');
    showToast(res.message, 'success', 'Record Updated');
    renderPublicationsTable();
  } catch (err) {
    showToast(err.message, 'danger', 'Update Error');
  }
}

function previewPublication(id) {
  const pub = cachedPublications.find((p) => p.id === id);
  if (!pub) return;

  currentPreviewPubId = pub.id;
  document.getElementById('previewPubTitle').innerText = pub.title;
  document.getElementById('previewPubId').innerText = pub.id;
  document.getElementById('previewPubStatus').innerText = pub.status;
  document.getElementById('previewPubStatus').className = `badge badge-${pub.status.toLowerCase().replace(/\s+/g, '-')}`;
  document.getElementById('previewPubCategory').innerText = pub.category;
  document.getElementById('previewPubAuthor').innerText = pub.author;
  document.getElementById('previewPubDate').innerText = pub.date;
  document.getElementById('previewPubSummary').innerText = pub.summary;
  document.getElementById('previewPubViews').innerText = pub.views.toLocaleString();
  document.getElementById('previewPubDownloads').innerText = pub.downloads.toLocaleString();

  openModal('previewPubModal');
}

function downloadPreviewManuscript() {
  if (!currentPreviewPubId) return;
  window.location.href = `api/publications.php?action=download&id=${encodeURIComponent(currentPreviewPubId)}`;
  showToast(`Downloading institutional copy for ${currentPreviewPubId}...`, 'success', 'Download Started');
  setTimeout(() => renderPublicationsTable(), 800);
}

async function confirmArchivePub(id, title) {
  if (!confirm(`Toggle archive status for "${title}" (${id})?`)) return;
  try {
    const res = await apiRequest('api/publications.php?action=archive', {
      method: 'POST',
      body: JSON.stringify({ id }),
    });
    showToast(res.message, 'info', 'Archival Updated');
    renderPublicationsTable();
  } catch (err) {
    showToast(err.message, 'danger', 'Action Failed');
  }
}

async function confirmDeletePub(id, title) {
  if (!confirm(`Permanently delete publication "${title}" (${id}) from the database?`)) return;
  try {
    const res = await apiRequest('api/publications.php', {
      method: 'DELETE',
      body: JSON.stringify({ id }),
    });
    showToast(res.message, 'warning', 'Publication Deleted');
    renderPublicationsTable();
  } catch (err) {
    showToast(err.message, 'danger', 'Delete Error');
  }
}

function exportPubsCSV() {
  window.location.href = 'api/publications.php?action=export';
}

document.addEventListener('DOMContentLoaded', () => {
  const urlParams = new URLSearchParams(window.location.search);
  const initialSearch = urlParams.get('search');
  if (initialSearch && document.getElementById('pubSearchInput')) {
    document.getElementById('pubSearchInput').value = initialSearch;
  }

  renderPublicationsTable();

  const searchInput = document.getElementById('pubSearchInput');
  if (searchInput) {
    let debounceTimer;
    searchInput.addEventListener('input', () => {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(() => {
        currentPage = 1;
        renderPublicationsTable();
      }, 220);
    });
  }

  if (urlParams.get('action') === 'create') {
    openModal('createPubModal');
  }
});
