<?php
/**
 * Digital Resource Management (resources.php)
 * Institutional Handbooks, Academic Templates & Digital Library
 */
$pageTitle = "Digital Resource Management";
$breadcrumb = "Digital Resources";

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
            Digital Resource Repository
          </h1>
          <p style="font-size:0.85rem; color:var(--text-muted);">
            Manage verifiable institutional media, student manuals, academic syllabi templates, and emergency maps.
          </p>
        </div>
        <div style="display:flex; gap:10px;">
          <button type="button" class="btn btn-secondary btn-sm" onclick="exportResourcesCSV()">
            <i class="fa-solid fa-file-csv"></i> Export Index
          </button>
          <button type="button" class="btn btn-gold btn-sm" onclick="openModal('uploadResourceModal')">
            <i class="fa-solid fa-cloud-arrow-up"></i> Upload Resource
          </button>
        </div>
      </div>

      <!-- Quick Metrics Grid -->
      <div class="stat-card-grid" style="grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); margin-bottom:22px;">
        <div class="stat-card gold" style="padding:16px;">
          <div class="stat-info">
            <span class="stat-label">Total Documents</span>
            <div class="stat-value" id="resTotalCount">5</div>
          </div>
          <div class="stat-icon" style="width:40px; height:40px; font-size:1.1rem;"><i class="fa-solid fa-folder-open"></i></div>
        </div>
        <div class="stat-card emerald" style="padding:16px;">
          <div class="stat-info">
            <span class="stat-label">Total Downloads</span>
            <div class="stat-value" id="resDownloadsCount">10.7K</div>
          </div>
          <div class="stat-icon" style="width:40px; height:40px; font-size:1.1rem;"><i class="fa-solid fa-download"></i></div>
        </div>
        <div class="stat-card amber" style="padding:16px;">
          <div class="stat-info">
            <span class="stat-label">Storage Allocated</span>
            <div class="stat-value">21.4 MB</div>
          </div>
          <div class="stat-icon" style="width:40px; height:40px; font-size:1.1rem;"><i class="fa-solid fa-hard-drive"></i></div>
        </div>
      </div>

      <!-- Search & Category Filters -->
      <div class="toolbar-container">
        <div class="toolbar-left">
          <div class="search-box-input">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="resSearchInput" placeholder="Filter by document name, author, format..." oninput="renderResources()">
          </div>

          <select id="resCategoryFilter" class="filter-select" onchange="renderResources()">
            <option value="all">All Resource Categories</option>
            <option value="Handbook">Handbooks & Manuals</option>
            <option value="Academic">Academic Templates</option>
            <option value="Branding">Branding & Media</option>
            <option value="Schedules">Schedules & Calendars</option>
            <option value="Campus">Campus Infrastructure</option>
          </select>
        </div>

        <div class="toolbar-right">
          <button type="button" class="btn btn-secondary btn-sm" onclick="resetResFilters()">
            <i class="fa-solid fa-rotate-right"></i> Reset
          </button>
        </div>
      </div>

      <!-- Resources Table Card -->
      <div class="card" style="padding:0; overflow:hidden;">
        <div class="table-responsive" style="border:none;">
          <table class="data-table">
            <thead>
              <tr>
                <th>Format</th>
                <th>Document / Resource Name</th>
                <th>Category</th>
                <th>Uploaded By</th>
                <th>Upload Date</th>
                <th>File Size</th>
                <th>Downloads</th>
                <th style="text-align:right;">Actions</th>
              </tr>
            </thead>
            <tbody id="resourcesTableBody">
              <!-- Dynamically populated via JavaScript -->
            </tbody>
          </table>
        </div>
      </div>
    </div> <!-- /.page-content -->

    <!-- Modal: Upload Resource -->
    <div class="modal-backdrop" id="uploadResourceModal">
      <div class="modal-window">
        <div class="modal-header">
          <h3>Upload Institutional Resource</h3>
          <button type="button" class="modal-close-btn" onclick="closeModal('uploadResourceModal')">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <form id="uploadResourceForm" onsubmit="handleUploadResource(event)">
          <div class="modal-body">
            <div class="form-group">
              <label class="form-label required">Document Display Name</label>
              <input type="text" class="form-control" id="newResName" placeholder="e.g. University_Faculty_Manual_2026_Final.pdf" required>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label required">Resource Category</label>
                <select class="form-control" id="newResCategory" required>
                  <option value="Handbook">Handbooks & Manuals</option>
                  <option value="Academic">Academic Templates</option>
                  <option value="Branding">Branding & Media</option>
                  <option value="Schedules">Schedules & Calendars</option>
                  <option value="Campus">Campus Infrastructure</option>
                </select>
              </div>

              <div class="form-group">
                <label class="form-label required">Issuing Office / Unit</label>
                <input type="text" class="form-control" id="newResAuthor" value="Office of Academic Affairs" required>
              </div>
            </div>

            <!-- Simulated Visual Dropzone -->
            <div class="form-group">
              <label class="form-label required">Select Institutional File</label>
              <div style="border:2px dashed var(--border-light); border-radius:10px; padding:24px; text-align:center; background:var(--bg-surface); cursor:pointer;" onclick="document.getElementById('resFileInput').click()">
                <i class="fa-solid fa-cloud-arrow-up" style="font-size:2rem; color:var(--primary-navy-light); margin-bottom:8px;"></i>
                <div style="font-weight:600; font-size:0.88rem; color:var(--primary-navy);">Drag & drop document here or click to browse</div>
                <div style="font-size:0.75rem; color:var(--text-muted); margin-top:4px;">Supported formats: PDF, DOCX, XLSX, PNG, ZIP (Max: 50MB)</div>
                <input type="file" id="resFileInput" style="display:none;" onchange="handleFileSelected(this)">
                <div id="selectedFileName" style="margin-top:10px; font-weight:700; color:var(--accent-gold-dark); font-size:0.85rem;"></div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('uploadResourceModal')">Cancel</button>
            <button type="submit" class="btn btn-gold">
              <i class="fa-solid fa-upload"></i> Upload to Open Catalog
            </button>
          </div>
        </form>
      </div>
    </div>

    <script>
      function getFileIcon(type) {
        if (type === 'pdf') return '<div style="width:36px; height:36px; border-radius:8px; background:#fee2e2; color:#ef4444; display:flex; align-items:center; justify-content:center; font-size:1.1rem;"><i class="fa-solid fa-file-pdf"></i></div>';
        if (type === 'docx' || type === 'doc') return '<div style="width:36px; height:36px; border-radius:8px; background:#dbeafe; color:#2563eb; display:flex; align-items:center; justify-content:center; font-size:1.1rem;"><i class="fa-solid fa-file-word"></i></div>';
        if (type === 'xlsx' || type === 'xls') return '<div style="width:36px; height:36px; border-radius:8px; background:#dcfce7; color:#16a34a; display:flex; align-items:center; justify-content:center; font-size:1.1rem;"><i class="fa-solid fa-file-excel"></i></div>';
        if (type === 'image' || type === 'png' || type === 'jpg') return '<div style="width:36px; height:36px; border-radius:8px; background:#fef3c7; color:#d97706; display:flex; align-items:center; justify-content:center; font-size:1.1rem;"><i class="fa-solid fa-image"></i></div>';
        return '<div style="width:36px; height:36px; border-radius:8px; background:#ede9fe; color:#7c3aed; display:flex; align-items:center; justify-content:center; font-size:1.1rem;"><i class="fa-solid fa-file-lines"></i></div>';
      }

      async function renderResources() {
        const tbody = document.getElementById('resourcesTableBody');
        if (!tbody) return;

        const search = (document.getElementById('resSearchInput')?.value || '').trim();
        const category = document.getElementById('resCategoryFilter')?.value || 'all';
        const params = new URLSearchParams({ search, category });

        let filtered = [];
        try {
          const res = await apiRequest(`api/resources.php?${params.toString()}`);
          filtered = res.data || [];
          if (res.stats) {
            const totalCountEl = document.getElementById('resTotalCount');
            if (totalCountEl) totalCountEl.innerText = res.stats.totalDocuments;
            const dlCountEl = document.getElementById('resDownloadsCount');
            if (dlCountEl) dlCountEl.innerText = res.stats.totalDownloads.toLocaleString();
          }
        } catch (err) {
          showToast(err.message, 'danger', 'Resources Error');
          return;
        }

        if (filtered.length === 0) {
          tbody.innerHTML = `
            <tr>
              <td colspan="8" class="empty-state">
                <i class="fa-solid fa-folder-open" style="font-size:2rem; color:var(--text-light); margin-bottom:8px;"></i>
                <div style="font-weight:700; color:var(--primary-navy);">No Matching Resources</div>
                <div style="font-size:0.8rem; color:var(--text-muted);">Adjust search terms or category filter.</div>
              </td>
            </tr>
          `;
          return;
        }

        const canManage = window.SIPMS_CURRENT_USER && window.SIPMS_CURRENT_USER.roleKey !== 'student';

        tbody.innerHTML = filtered.map(r => {
          const safeName = escapeHtml(r.name).replace(/'/g, "\\'");
          return `
          <tr>
            <td style="width:50px;">${getFileIcon(r.type)}</td>
            <td>
              <span class="table-cell-title" style="font-family:monospace; font-size:0.85rem;">${escapeHtml(r.name)}</span>
              <span class="table-cell-sub">ID: ${escapeHtml(r.id)}</span>
            </td>
            <td><span class="badge badge-info">${escapeHtml(r.category)}</span></td>
            <td><span style="font-size:0.82rem; color:var(--text-main);">${escapeHtml(r.uploadedBy)}</span></td>
            <td><span style="font-size:0.8rem; color:var(--text-light);">${escapeHtml(r.uploadDate)}</span></td>
            <td><span style="font-size:0.82rem; font-weight:600; color:var(--text-main);">${escapeHtml(r.size)}</span></td>
            <td><span style="font-size:0.82rem; font-weight:700; color:var(--accent-gold-dark);">${r.downloads.toLocaleString()}</span></td>
            <td>
              <div style="display:flex; justify-content:flex-end; gap:6px;">
                <button class="btn btn-secondary btn-icon" onclick="downloadResource('${safeName}', '${escapeHtml(r.id)}')" title="Download Resource">
                  <i class="fa-solid fa-download"></i>
                </button>
                ${canManage ? `
                <button class="btn btn-secondary btn-icon" onclick="archiveResource('${escapeHtml(r.id)}', '${safeName}')" title="Archive Resource">
                  <i class="fa-solid fa-box-archive"></i>
                </button>
                <button class="btn btn-secondary btn-icon" onclick="deleteResource('${escapeHtml(r.id)}', '${safeName}')" title="Delete" style="color:#ef4444;">
                  <i class="fa-regular fa-trash-can"></i>
                </button>` : ''}
              </div>
            </td>
          </tr>`;
        }).join('');
      }

      function handleFileSelected(input) {
        if (input.files && input.files[0]) {
          const file = input.files[0];
          document.getElementById('selectedFileName').innerText = `Selected File: ${file.name} (${(file.size / (1024*1024)).toFixed(2)} MB)`;
          if (!document.getElementById('newResName').value) {
            document.getElementById('newResName').value = file.name;
          }
        }
      }

      async function handleUploadResource(e) {
        e.preventDefault();
        const formData = new FormData();
        formData.append('name', document.getElementById('newResName').value.trim());
        formData.append('category', document.getElementById('newResCategory').value);
        formData.append('uploaded_by', document.getElementById('newResAuthor').value.trim());

        const fileInput = document.getElementById('resFileInput');
        if (fileInput.files && fileInput.files[0]) {
          formData.append('file', fileInput.files[0]);
        }

        try {
          const res = await apiRequest('api/resources.php', {
            method: 'POST',
            body: formData
          });
          closeModal('uploadResourceModal');
          document.getElementById('uploadResourceForm').reset();
          document.getElementById('selectedFileName').innerText = '';
          showToast(res.message, "success", "Resource Stored");
          renderResources();
        } catch (err) {
          showToast(err.message, "danger", "Upload Error");
        }
      }

      function downloadResource(name, id) {
        window.location.href = `api/resources.php?action=download&id=${encodeURIComponent(id)}`;
        showToast(`Downloading "${name}"...`, "success", "Download Started");
        setTimeout(() => renderResources(), 800);
      }

      async function archiveResource(id, name) {
        try {
          const res = await apiRequest('api/resources.php?action=archive', {
            method: 'POST',
            body: JSON.stringify({ id })
          });
          showToast(res.message, "info", "Resource Archived");
          renderResources();
        } catch (err) {
          showToast(err.message, "danger", "Archive Error");
        }
      }

      async function deleteResource(id, name) {
        if (!confirm(`Permanently delete digital resource "${name}" (${id})?`)) return;
        try {
          const res = await apiRequest('api/resources.php', {
            method: 'DELETE',
            body: JSON.stringify({ id })
          });
          showToast(res.message, "warning", "Resource Deleted");
          renderResources();
        } catch (err) {
          showToast(err.message, "danger", "Delete Error");
        }
      }

      function resetResFilters() {
        document.getElementById('resSearchInput').value = '';
        document.getElementById('resCategoryFilter').value = 'all';
        renderResources();
      }

      function exportResourcesCSV() {
        window.location.href = 'api/resources.php?action=export';
      }

      document.addEventListener('DOMContentLoaded', () => {
        const searchParam = new URLSearchParams(window.location.search).get('search');
        if (searchParam && document.getElementById('resSearchInput')) {
          document.getElementById('resSearchInput').value = searchParam;
        }
        renderResources();
      });
    </script>

<?php include 'includes/footer.php'; ?>
