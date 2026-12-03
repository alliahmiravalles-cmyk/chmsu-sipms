<?php
/**
 * User & Role Management Module (users.php)
 * Role-Based Access Control Mockup, Persona Assignment & Activity Monitoring
 */
$pageTitle = "User & Role Management";
$breadcrumb = "User Management";
$allowedRoles = ['admin'];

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
            Institutional Users & Role Governance
          </h1>
          <p style="font-size:0.85rem; color:var(--text-muted);">
            Manage editorial permissions, author publishing quotas, and institutional directory privileges.
          </p>
        </div>
        <div style="display:flex; gap:10px;">
          <button type="button" class="btn btn-secondary btn-sm" onclick="exportUsersCSV()">
            <i class="fa-solid fa-file-csv"></i> Export Directory
          </button>
          <button type="button" class="btn btn-gold btn-sm" onclick="openModal('addUserModal')">
            <i class="fa-solid fa-user-plus"></i> Add New User
          </button>
        </div>
      </div>

      <!-- Role Distribution Cards -->
      <div class="stat-card-grid" style="grid-template-columns:repeat(auto-fit, minmax(210px, 1fr));">
        <div class="stat-card" style="padding:16px; border-left:4px solid #991b1b;">
          <div class="stat-info">
            <span class="stat-label">Administrators</span>
            <div class="stat-value" id="roleCountAdmin">0</div>
            <div style="font-size:0.75rem; color:var(--text-muted);">Full Governance Access</div>
          </div>
          <div class="stat-icon" style="background:#fee2e2; color:#991b1b;"><i class="fa-solid fa-shield"></i></div>
        </div>

        <div class="stat-card" style="padding:16px; border-left:4px solid #3730a3;">
          <div class="stat-info">
            <span class="stat-label">Publication Personnel</span>
            <div class="stat-value" id="roleCountPersonnel">0</div>
            <div style="font-size:0.75rem; color:var(--text-muted);">Editorial & Review Rights</div>
          </div>
          <div class="stat-icon" style="background:#e0e7ff; color:#3730a3;"><i class="fa-solid fa-feather-pointed"></i></div>
        </div>

        <div class="stat-card" style="padding:16px; border-left:4px solid #92400e;">
          <div class="stat-info">
            <span class="stat-label">Faculty Contributors</span>
            <div class="stat-value" id="roleCountContributor">0</div>
            <div style="font-size:0.75rem; color:var(--text-muted);">Manuscript Submission</div>
          </div>
          <div class="stat-icon" style="background:#fef3c7; color:#92400e;"><i class="fa-solid fa-chalkboard-user"></i></div>
        </div>

        <div class="stat-card" style="padding:16px; border-left:4px solid #166534;">
          <div class="stat-info">
            <span class="stat-label">Student Users</span>
            <div class="stat-value" id="roleCountStudent">0</div>
            <div style="font-size:0.75rem; color:var(--text-muted);">Catalog Access & Feedback</div>
          </div>
          <div class="stat-icon" style="background:#dcfce7; color:#166534;"><i class="fa-solid fa-graduation-cap"></i></div>
        </div>
      </div>

      <!-- Filters & Search Toolbar -->
      <div class="toolbar-container">
        <div class="toolbar-left">
          <div class="search-box-input">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="userSearchInput" placeholder="Filter by user name, email, department..." oninput="renderUsersTable()">
          </div>

          <select id="userRoleFilter" class="filter-select" onchange="renderUsersTable()">
            <option value="all">All Institutional Roles</option>
            <option value="Administrator">Administrator</option>
            <option value="Publication Personnel">Publication Personnel</option>
            <option value="Faculty/Staff Contributor">Faculty/Staff Contributor</option>
            <option value="Student/Information User">Student/Information User</option>
          </select>

          <select id="userStatusFilter" class="filter-select" onchange="renderUsersTable()">
            <option value="all">All Account Statuses</option>
            <option value="Active">Active Accounts</option>
            <option value="Inactive">Inactive / Suspended</option>
          </select>
        </div>

        <div class="toolbar-right">
          <button type="button" class="btn btn-secondary btn-sm" onclick="resetUserFilters()">
            <i class="fa-solid fa-rotate-right"></i> Reset
          </button>
        </div>
      </div>

      <!-- Users Table Card -->
      <div class="card" style="padding:0; overflow:hidden;">
        <div class="table-responsive" style="border:none;">
          <table class="data-table">
            <thead>
              <tr>
                <th>Institutional User</th>
                <th>Assigned Role</th>
                <th>Department / Faculty Office</th>
                <th>Last Active</th>
                <th>Publications</th>
                <th>Status (Active Toggle)</th>
                <th style="text-align:right;">Actions</th>
              </tr>
            </thead>
            <tbody id="usersTableBody">
              <!-- Dynamically populated via JavaScript -->
            </tbody>
          </table>
        </div>
      </div>
    </div> <!-- /.page-content -->

    <!-- Modal: Add New User -->
    <div class="modal-backdrop" id="addUserModal">
      <div class="modal-window">
        <div class="modal-header">
          <h3>Register Institutional User</h3>
          <button type="button" class="modal-close-btn" onclick="closeModal('addUserModal')">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <form id="addUserForm" onsubmit="handleAddUser(event)">
          <div class="modal-body">
            <div class="form-group">
              <label class="form-label required">Full Name with Title</label>
              <input type="text" class="form-control" id="newUserName" placeholder="e.g. Dr. Marianne Cruz" required>
            </div>

            <div class="form-group">
              <label class="form-label required">Institutional Email Address</label>
              <input type="email" class="form-control" id="newUserEmail" placeholder="m.cruz@university.edu" required>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label required">Assigned Institutional Role</label>
                <select class="form-control" id="newUserRole" required>
                  <option value="Administrator">Administrator</option>
                  <option value="Publication Personnel">Publication Personnel</option>
                  <option value="Faculty/Staff Contributor" selected>Faculty/Staff Contributor</option>
                  <option value="Student/Information User">Student/Information User</option>
                </select>
              </div>

              <div class="form-group">
                <label class="form-label required">Department / College</label>
                <input type="text" class="form-control" id="newUserDepartment" value="College of Science" required>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('addUserModal')">Cancel</button>
            <button type="submit" class="btn btn-gold">
              <i class="fa-solid fa-user-check"></i> Register Account
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal: Edit User -->
    <div class="modal-backdrop" id="editUserModal">
      <div class="modal-window">
        <div class="modal-header">
          <h3>Edit User Account</h3>
          <button type="button" class="modal-close-btn" onclick="closeModal('editUserModal')">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <form id="editUserForm" onsubmit="handleUpdateUser(event)">
          <div class="modal-body">
            <input type="hidden" id="editUserId">
            <div class="form-group">
              <label class="form-label required">User Name</label>
              <input type="text" class="form-control" id="editUserName" required>
            </div>
            <div class="form-group">
              <label class="form-label required">Institutional Email</label>
              <input type="email" class="form-control" id="editUserEmail" required>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label class="form-label required">Role</label>
                <select class="form-control" id="editUserRole" required>
                  <option value="Administrator">Administrator</option>
                  <option value="Publication Personnel">Publication Personnel</option>
                  <option value="Faculty/Staff Contributor">Faculty/Staff Contributor</option>
                  <option value="Student/Information User">Student/Information User</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label required">Department</label>
                <input type="text" class="form-control" id="editUserDepartment" required>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('editUserModal')">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Changes</button>
          </div>
        </form>
      </div>
    </div>

    <script>
      function getRoleBadge(role) {
        if (role === 'Administrator') return '<span class="role-badge role-admin">Administrator</span>';
        if (role === 'Publication Personnel') return '<span class="role-badge role-personnel">Publication Personnel</span>';
        if (role === 'Faculty/Staff Contributor') return '<span class="role-badge role-contributor">Faculty Contributor</span>';
        return '<span class="role-badge role-student">Student User</span>';
      }

      let usersCache = [];

      async function renderUsersTable() {
        const tbody = document.getElementById('usersTableBody');
        if (!tbody) return;

        const search = (document.getElementById('userSearchInput')?.value || '').trim();
        const role = document.getElementById('userRoleFilter')?.value || 'all';
        const status = document.getElementById('userStatusFilter')?.value || 'all';
        const params = new URLSearchParams({ search, role, status });

        try {
          const res = await apiRequest(`api/users.php?${params.toString()}`);
          usersCache = res.data || [];
          if (res.roleCounts) {
            document.getElementById('roleCountAdmin').innerText = res.roleCounts.admin ?? 0;
            document.getElementById('roleCountPersonnel').innerText = res.roleCounts.personnel ?? 0;
            document.getElementById('roleCountContributor').innerText = res.roleCounts.contributor ?? 0;
            document.getElementById('roleCountStudent').innerText = res.roleCounts.student ?? 0;
          }
        } catch (err) {
          showToast(err.message, 'danger', 'Users Load Error');
          return;
        }

        if (usersCache.length === 0) {
          tbody.innerHTML = `
            <tr>
              <td colspan="7" class="empty-state">
                <i class="fa-solid fa-users" style="font-size:2rem; color:var(--text-light); margin-bottom:8px;"></i>
                <div style="font-weight:700; color:var(--primary-navy);">No Matching Users Found</div>
                <div style="font-size:0.8rem; color:var(--text-muted);">Adjust search terms or role filters.</div>
              </td>
            </tr>
          `;
          return;
        }

        tbody.innerHTML = usersCache.map(u => {
          const safeName = escapeHtml(u.name).replace(/'/g, "\\'");
          return `
          <tr>
            <td>
              <div style="display:flex; align-items:center; gap:12px;">
                <div style="width:36px; height:36px; border-radius:50%; background:var(--primary-navy-light); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.85rem; flex-shrink:0;">
                  ${escapeHtml(u.name.charAt(0))}
                </div>
                <div>
                  <span class="table-cell-title">${escapeHtml(u.name)}</span>
                  <span class="table-cell-sub">${escapeHtml(u.email)}</span>
                </div>
              </div>
            </td>
            <td>${getRoleBadge(u.role)}</td>
            <td><span style="font-size:0.82rem; color:var(--text-main);">${escapeHtml(u.department)}</span></td>
            <td><span style="font-size:0.8rem; color:var(--text-light);">${escapeHtml(u.lastActive)}</span></td>
            <td><span style="font-weight:700; font-size:0.85rem; color:var(--primary-navy);">${u.publicationsCount}</span></td>
            <td>
              <div style="display:flex; align-items:center; gap:8px;">
                <label class="toggle-switch">
                  <input type="checkbox" ${u.status === 'Active' ? 'checked' : ''} onchange="toggleUserStatus('${escapeHtml(u.id)}', this.checked)">
                  <span class="toggle-slider"></span>
                </label>
                <span style="font-size:0.75rem; font-weight:600; color:${u.status === 'Active' ? '#059669' : '#94a3b8'};">
                  ${escapeHtml(u.status)}
                </span>
              </div>
            </td>
            <td>
              <div style="display:flex; justify-content:flex-end; gap:6px;">
                <button class="btn btn-secondary btn-icon" onclick="openEditUserModal('${escapeHtml(u.id)}')" title="Edit User">
                  <i class="fa-regular fa-pen-to-square"></i>
                </button>
                <button class="btn btn-secondary btn-icon" onclick="deleteUser('${escapeHtml(u.id)}', '${safeName}')" title="Delete" style="color:#ef4444;">
                  <i class="fa-regular fa-trash-can"></i>
                </button>
              </div>
            </td>
          </tr>`;
        }).join('');
      }

      async function toggleUserStatus(id) {
        try {
          const res = await apiRequest('api/users.php?action=toggle_status', {
            method: 'POST',
            body: JSON.stringify({ id })
          });
          showToast(res.message, "info", "Account Status Updated");
          renderUsersTable();
        } catch (err) {
          showToast(err.message, "danger", "Status Error");
          renderUsersTable();
        }
      }

      async function handleAddUser(e) {
        e.preventDefault();
        try {
          const res = await apiRequest('api/users.php', {
            method: 'POST',
            body: JSON.stringify({
              name: document.getElementById('newUserName').value.trim(),
              email: document.getElementById('newUserEmail').value.trim(),
              role: document.getElementById('newUserRole').value,
              department: document.getElementById('newUserDepartment').value.trim()
            })
          });
          closeModal('addUserModal');
          document.getElementById('addUserForm').reset();
          showToast(res.message, "success", "User Registered");
          renderUsersTable();
        } catch (err) {
          showToast(err.message, "danger", "Registration Error");
        }
      }

      function openEditUserModal(id) {
        const u = usersCache.find(item => item.id === id);
        if (!u) return;

        document.getElementById('editUserId').value = u.id;
        document.getElementById('editUserName').value = u.name;
        document.getElementById('editUserEmail').value = u.email;
        document.getElementById('editUserRole').value = u.role;
        document.getElementById('editUserDepartment').value = u.department;

        openModal('editUserModal');
      }

      async function handleUpdateUser(e) {
        e.preventDefault();
        try {
          const res = await apiRequest('api/users.php', {
            method: 'PUT',
            body: JSON.stringify({
              id: document.getElementById('editUserId').value,
              name: document.getElementById('editUserName').value.trim(),
              email: document.getElementById('editUserEmail').value.trim(),
              role: document.getElementById('editUserRole').value,
              department: document.getElementById('editUserDepartment').value.trim()
            })
          });
          closeModal('editUserModal');
          showToast(res.message, "success", "User Updated");
          renderUsersTable();
        } catch (err) {
          showToast(err.message, "danger", "Update Error");
        }
      }

      async function deleteUser(id, name) {
        if (!confirm(`Permanently delete user "${name}" (${id})?`)) return;
        try {
          const res = await apiRequest('api/users.php', {
            method: 'DELETE',
            body: JSON.stringify({ id })
          });
          showToast(res.message, "warning", "User Deleted");
          renderUsersTable();
        } catch (err) {
          showToast(err.message, "danger", "Delete Error");
        }
      }

      function resetUserFilters() {
        document.getElementById('userSearchInput').value = '';
        document.getElementById('userRoleFilter').value = 'all';
        document.getElementById('userStatusFilter').value = 'all';
        renderUsersTable();
      }

      function exportUsersCSV() {
        window.location.href = 'api/users.php?action=export';
      }

      document.addEventListener('DOMContentLoaded', () => {
        renderUsersTable();
      });
    </script>

<?php include 'includes/footer.php'; ?>
