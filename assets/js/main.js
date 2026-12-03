/**
 * CHMSU SIPMS - Core Frontend Utilities & Live API Client (assets/js/main.js)
 */

function getCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

async function apiRequest(url, options = {}) {
  const isFormData = options.body instanceof FormData;
  const headers = {
    Accept: 'application/json',
    'X-CSRF-TOKEN': getCsrfToken(),
    ...(isFormData ? {} : { 'Content-Type': 'application/json' }),
    ...(options.headers || {}),
  };

  const response = await fetch(url, {
    credentials: 'same-origin',
    ...options,
    headers,
  });

  const payload = await response.json().catch(() => ({}));

  if (!response.ok) {
    if (response.status === 401 && !window.location.pathname.endsWith('login.php')) {
      window.location.href = 'login.php';
    }
    throw new Error(payload.error || payload.message || `Request failed (${response.status})`);
  }

  return payload;
}

async function switchPersona(roleKey) {
  try {
    await apiRequest('api/auth.php?action=switch_persona', {
      method: 'POST',
      body: JSON.stringify({ role: roleKey }),
    });
    window.location.href = 'dashboard.php';
  } catch (err) {
    showToast(err.message, 'danger', 'Switch Failed');
  }
}

function escapeHtml(str) {
  return String(str ?? '').replace(/[&<>"']/g, (m) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;',
  }[m]));
}

// Toast Notification Engine
function showToast(message, type = 'info', title = 'Notification') {
  let container = document.getElementById('toastContainer');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container';
    document.body.appendChild(container);
  }

  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;

  let iconClass = 'fa-circle-info';
  if (type === 'success') iconClass = 'fa-circle-check';
  if (type === 'danger') iconClass = 'fa-circle-exclamation';
  if (type === 'warning') iconClass = 'fa-triangle-exclamation';

  toast.innerHTML = `
    <i class="fa-solid ${iconClass} toast-icon"></i>
    <div class="toast-content">
      <div class="toast-title">${escapeHtml(title)}</div>
      <div class="toast-message">${escapeHtml(message)}</div>
    </div>
    <button type="button" style="background:none;border:none;color:#94a3b8;cursor:pointer;margin-left:auto;padding:2px;" onclick="this.parentElement.remove()">
      <i class="fa-solid fa-xmark"></i>
    </button>
  `;

  container.appendChild(toast);
  setTimeout(() => toast.classList.add('show'), 20);
  setTimeout(() => {
    toast.classList.remove('show');
    setTimeout(() => toast.remove(), 300);
  }, 4500);
}

// Modal Management
function openModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }
}

function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.remove('active');
    document.body.style.overflow = '';
  }
}

function triggerPrint() {
  window.print();
}

document.addEventListener('DOMContentLoaded', () => {
  // Sidebar Mobile Toggle
  const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
  const sidebar = document.querySelector('.app-sidebar');
  const backdrop = document.getElementById('sidebarBackdrop');

  if (sidebarToggleBtn && sidebar) {
    sidebarToggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('mobile-open');
      if (backdrop) backdrop.classList.toggle('active');
    });
  }

  if (backdrop && sidebar) {
    backdrop.addEventListener('click', () => {
      sidebar.classList.remove('mobile-open');
      backdrop.classList.remove('active');
    });
  }

  // Generic Dropdown Toggle
  document.querySelectorAll('.dropdown-toggle-trigger').forEach((trigger) => {
    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      const parent = trigger.closest('.dropdown-wrapper');
      document.querySelectorAll('.dropdown-wrapper').forEach((w) => {
        if (w !== parent) w.classList.remove('open');
      });
      if (parent) parent.classList.toggle('open');
    });
  });

  document.addEventListener('click', () => {
    document.querySelectorAll('.dropdown-wrapper').forEach((w) => w.classList.remove('open'));
  });

  // Modal Backdrop Close
  document.querySelectorAll('.modal-backdrop').forEach((backdropElem) => {
    backdropElem.addEventListener('click', (e) => {
      if (e.target === backdropElem) {
        closeModal(backdropElem.id);
      }
    });
  });

  // ESC key closes modals
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.querySelectorAll('.modal-backdrop.active').forEach((m) => closeModal(m.id));
    }
  });

  // Global Search Bar -> Navigate to Publications search (or Resources for students)
  const globalSearchInput = document.getElementById('globalSearchInput');
  if (globalSearchInput) {
    globalSearchInput.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        const query = globalSearchInput.value.trim();
        if (query) {
          const isStudent = window.SIPMS_CURRENT_USER?.roleKey === 'student';
          const target = isStudent ? 'resources.php' : 'publications.php';
          window.location.href = `${target}?search=${encodeURIComponent(query)}`;
        }
      }
    });
  }
});
