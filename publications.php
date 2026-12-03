<?php
/**
 * Publication Management Module (publications.php)
 * Complete publication repository, filtering, author tracking, and status controls
 */
$pageTitle = "Publication Management";
$breadcrumb = "Publications";
$allowedRoles = ['admin', 'personnel', 'contributor'];
$extraScripts = ['assets/js/publications.js'];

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
            Institutional Publication Repository
          </h1>
          <p style="font-size:0.85rem; color:var(--text-muted);">
            Manage peer-reviewed articles, administrative gazettes, student periodicals, and policy circulars.
          </p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <button type="button" class="btn btn-secondary btn-sm" onclick="exportPubsCSV()">
            <i class="fa-solid fa-file-csv"></i> Export CSV
          </button>
          <button type="button" class="btn btn-gold btn-sm" onclick="openModal('createPubModal')">
            <i class="fa-solid fa-plus"></i> New Publication
          </button>
        </div>
      </div>

      <!-- Filter & Search Toolbar -->
      <div class="toolbar-container">
        <div class="toolbar-left">
          <!-- Search Box -->
          <div class="search-box-input">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="pubSearchInput" placeholder="Filter by title, author, keyword...">
          </div>

          <!-- Status Filter -->
          <select id="pubStatusFilter" class="filter-select" onchange="currentPage=1; renderPublicationsTable();">
            <option value="all">All Statuses</option>
            <option value="Published">Published</option>
            <option value="Pending Approval">Pending Approval</option>
            <option value="Draft">Draft</option>
            <option value="Rejected">Rejected</option>
            <option value="Archived">Archived</option>
          </select>

          <!-- Category Filter -->
          <select id="pubCategoryFilter" class="filter-select" onchange="currentPage=1; renderPublicationsTable();">
            <option value="all">All Categories</option>
            <option value="Academic & Research">Academic & Research</option>
            <option value="Policy & Governance">Policy & Governance</option>
            <option value="Campus Life">Campus Life</option>
            <option value="Announcements">Announcements</option>
            <option value="Student Affairs">Student Affairs</option>
          </select>
        </div>

        <div class="toolbar-right">
          <span style="font-size:0.8rem; color:var(--text-muted);">
            Total Records: <strong id="totalPubCount" style="color:var(--primary-navy);">0</strong>
          </span>
          <button type="button" class="btn btn-secondary btn-sm" onclick="resetPubFilters()" title="Reset Filters">
            <i class="fa-solid fa-rotate-right"></i> Reset
          </button>
        </div>
      </div>

      <!-- Publications Data Table Card -->
      <div class="card" style="padding:0; overflow:hidden;">
        <div class="table-responsive" style="border:none;">
          <table class="data-table">
            <thead>
              <tr>
                <th class="sortable" onclick="handleSort('id')">
                  ID <i class="fa-solid fa-sort" style="font-size:0.65rem; margin-left:4px;"></i>
                </th>
                <th class="sortable" onclick="handleSort('title')">
                  Publication Title <i class="fa-solid fa-sort" style="font-size:0.65rem; margin-left:4px;"></i>
                </th>
                <th class="sortable" onclick="handleSort('category')">Category</th>
                <th class="sortable" onclick="handleSort('author')">Lead Author / Office</th>
                <th class="sortable" onclick="handleSort('date')">Date</th>
                <th>Status</th>
                <th style="text-align:right;">Actions</th>
              </tr>
            </thead>
            <tbody id="publicationsTableBody">
              <!-- Dynamically populated via publications.js -->
            </tbody>
          </table>
        </div>

        <!-- Table Pagination Toolbar -->
        <div class="pagination-wrapper">
          <div id="paginationInfo">Showing 0 of 0 records</div>
          <div class="pagination-pages" id="paginationPagesContainer"></div>
        </div>
      </div>
    </div> <!-- /.page-content -->

    <!-- Modal: Create Publication -->
    <div class="modal-backdrop" id="createPubModal">
      <div class="modal-window modal-lg">
        <div class="modal-header">
          <h3>Create Institutional Publication</h3>
          <button type="button" class="modal-close-btn" onclick="closeModal('createPubModal')">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <form id="createPubForm" onsubmit="handleCreatePublication(event)">
          <div class="modal-body">
            <div class="form-group">
              <label class="form-label required">Publication Title</label>
              <input type="text" class="form-control" id="newPubTitle" placeholder="e.g. Annual Strategic Academic Development Report 2026-2030" required>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label required">Academic / Department Category</label>
                <select class="form-control" id="newPubCategory" required>
                  <option value="Academic & Research">Academic & Research</option>
                  <option value="Policy & Governance">Policy & Governance</option>
                  <option value="Campus Life">Campus Life</option>
                  <option value="Announcements">Announcements</option>
                  <option value="Student Affairs">Student Affairs</option>
                </select>
              </div>

              <div class="form-group">
                <label class="form-label required">Lead Author / Issuing Office</label>
                <input type="text" class="form-control" id="newPubAuthor" value="Office of Academic Affairs" required>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label required">Initial Workflow Status</label>
                <select class="form-control" id="newPubStatus" required>
                  <option value="Pending Approval">Pending Approval (Send to Editorial Queue)</option>
                  <option value="Draft">Draft (Internal Working Copy)</option>
                  <option value="Published">Published (Make Publicly Visible)</option>
                </select>
              </div>

              <div class="form-group">
                <label class="form-label">Digital Manuscript File (PDF, DOCX, XLSX)</label>
                <input type="file" id="newPubFile" class="form-control" accept=".pdf,.doc,.docx,.xlsx">
              </div>
            </div>

            <div class="form-group">
              <label class="form-label required">Executive Abstract / Summary</label>
              <textarea class="form-control" id="newPubSummary" rows="4" placeholder="Summarize key scholarly findings, institutional directives, or guidelines..." required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('createPubModal')">Cancel</button>
            <button type="submit" class="btn btn-gold">
              <i class="fa-solid fa-cloud-arrow-up"></i> Save & Stage Publication
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal: Edit Publication -->
    <div class="modal-backdrop" id="editPubModal">
      <div class="modal-window modal-lg">
        <div class="modal-header">
          <h3>Edit Publication Metadata</h3>
          <button type="button" class="modal-close-btn" onclick="closeModal('editPubModal')">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <form id="editPubForm" onsubmit="handleUpdatePublication(event)">
          <div class="modal-body">
            <input type="hidden" id="editPubId">
            <div class="form-group">
              <label class="form-label required">Publication Title</label>
              <input type="text" class="form-control" id="editPubTitle" required>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label required">Category</label>
                <select class="form-control" id="editPubCategory" required>
                  <option value="Academic & Research">Academic & Research</option>
                  <option value="Policy & Governance">Policy & Governance</option>
                  <option value="Campus Life">Campus Life</option>
                  <option value="Announcements">Announcements</option>
                  <option value="Student Affairs">Student Affairs</option>
                </select>
              </div>

              <div class="form-group">
                <label class="form-label required">Author / Issuing Body</label>
                <input type="text" class="form-control" id="editPubAuthor" required>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label required">Status</label>
              <select class="form-control" id="editPubStatus" required>
                <option value="Published">Published</option>
                <option value="Pending Approval">Pending Approval</option>
                <option value="Draft">Draft</option>
                <option value="Rejected">Rejected</option>
                <option value="Archived">Archived</option>
              </select>
            </div>

            <div class="form-group">
              <label class="form-label required">Abstract / Summary</label>
              <textarea class="form-control" id="editPubSummary" rows="4" required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('editPubModal')">Cancel</button>
            <button type="submit" class="btn btn-primary">
              <i class="fa-solid fa-floppy-disk"></i> Update Publication
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal: Preview Publication -->
    <div class="modal-backdrop" id="previewPubModal">
      <div class="modal-window modal-lg">
        <div class="modal-header">
          <h3 id="previewPubTitle">Publication Preview</h3>
          <button type="button" class="modal-close-btn" onclick="closeModal('previewPubModal')">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="modal-body">
          <div style="display:flex; gap:12px; align-items:center; margin-bottom:16px; flex-wrap:wrap;">
            <span id="previewPubId" style="font-family:monospace; font-weight:700; color:var(--text-light);"></span>
            <span id="previewPubStatus" class="badge"></span>
            <span id="previewPubCategory" class="badge badge-info"></span>
            <span style="font-size:0.8rem; color:var(--text-muted);"><i class="fa-regular fa-calendar"></i> <span id="previewPubDate"></span></span>
          </div>

          <div style="margin-bottom:16px;">
            <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-light); font-weight:700;">Author / Directorate</div>
            <div id="previewPubAuthor" style="font-size:0.95rem; font-weight:600; color:var(--primary-navy);"></div>
          </div>

          <div style="background:var(--bg-surface); border:1px solid var(--border-light); border-radius:8px; padding:16px; margin-bottom:20px;">
            <h4 style="font-size:0.88rem; color:var(--primary-navy); margin-bottom:6px;">Executive Abstract & Methodology</h4>
            <p id="previewPubSummary" style="font-size:0.88rem; color:var(--text-main); line-height:1.6;"></p>
          </div>

          <div style="display:flex; gap:24px; border-top:1px solid var(--border-light); padding-top:16px;">
            <div>
              <span style="font-size:0.75rem; color:var(--text-light); text-transform:uppercase;">Readership Views</span>
              <div id="previewPubViews" style="font-size:1.2rem; font-weight:800; color:var(--primary-navy);">0</div>
            </div>
            <div>
              <span style="font-size:0.75rem; color:var(--text-light); text-transform:uppercase;">Digital Downloads</span>
              <div id="previewPubDownloads" style="font-size:1.2rem; font-weight:800; color:var(--accent-gold-dark);">0</div>
            </div>
            <div>
              <span style="font-size:0.75rem; color:var(--text-light); text-transform:uppercase;">Integrity Check</span>
              <div style="font-size:1.2rem; font-weight:800; color:#10b981;"><i class="fa-solid fa-shield-check"></i> Passed</div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="closeModal('previewPubModal')">Close</button>
          <button type="button" class="btn btn-primary" onclick="downloadPreviewManuscript()">
            <i class="fa-solid fa-download"></i> Download Manuscript
          </button>
        </div>
      </div>
    </div>

<?php include 'includes/footer.php'; ?>
