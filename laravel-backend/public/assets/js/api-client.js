/**
 * CHMSU SIPMS - Laravel API Client (public/assets/js/api-client.js)
 * Drop-in replacement for localStorage mock helpers in main.js.
 * Automatically attaches Laravel's X-CSRF-TOKEN header and Accept: application/json.
 */

const SIPMS_API = (() => {
  function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  }

  async function request(url, options = {}) {
    const isFormData = options.body instanceof FormData;
    const headers = {
      Accept: 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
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
      const errorMsg =
        payload.message ||
        (payload.errors ? Object.values(payload.errors).flat().join(' ') : 'Request failed.');
      throw new Error(errorMsg);
    }

    return payload;
  }

  return {
    // Dashboard
    getDashboardSummary: () => request('/dashboard/summary'),

    // Publications
    listPublications: (params = {}) => {
      const qs = new URLSearchParams(params).toString();
      return request(`/publications${qs ? `?${qs}` : ''}`);
    },
    createPublication: (data) =>
      request('/publications', {
        method: 'POST',
        body: data instanceof FormData ? data : JSON.stringify(data),
      }),
    updatePublication: (dbId, data) =>
      request(`/publications/${dbId}`, {
        method: 'PATCH',
        body: JSON.stringify(data),
      }),
    toggleArchivePublication: (dbId) =>
      request(`/publications/${dbId}/archive`, { method: 'POST' }),
    deletePublication: (dbId) =>
      request(`/publications/${dbId}`, { method: 'DELETE' }),

    // Approval Queue
    listPendingApprovals: () => request('/approval-queue'),
    approvePublication: (dbId, notes = '') =>
      request(`/approval-queue/${dbId}/approve`, {
        method: 'POST',
        body: JSON.stringify({ notes }),
      }),
    decidePublication: (dbId, decision, notes) =>
      request(`/approval-queue/${dbId}/decide`, {
        method: 'POST',
        body: JSON.stringify({ decision, notes }),
      }),

    // Digital Resources
    listResources: (params = {}) => {
      const qs = new URLSearchParams(params).toString();
      return request(`/resources${qs ? `?${qs}` : ''}`);
    },
    uploadResource: (formData) =>
      request('/resources', {
        method: 'POST',
        body: formData,
      }),
    archiveResource: (dbId) =>
      request(`/resources/${dbId}/archive`, { method: 'POST' }),
    deleteResource: (dbId) =>
      request(`/resources/${dbId}`, { method: 'DELETE' }),

    // Feedback
    listFeedback: (params = {}) => {
      const qs = new URLSearchParams(params).toString();
      return request(`/feedback${qs ? `?${qs}` : ''}`);
    },
    submitFeedback: (data) =>
      request('/feedback', {
        method: 'POST',
        body: JSON.stringify(data),
      }),
    resolveFeedback: (dbId, status, response = '') =>
      request(`/feedback/${dbId}/resolve`, {
        method: 'POST',
        body: JSON.stringify({ status, response }),
      }),

    // Analytics & Reports
    getAnalytics: (range = '30d') => request(`/analytics/metrics?range=${encodeURIComponent(range)}`),
    getReportDossier: () => request('/reports'),

    // Users (Admin)
    listUsers: (params = {}) => {
      const qs = new URLSearchParams(params).toString();
      return request(`/users${qs ? `?${qs}` : ''}`);
    },
    createUser: (data) =>
      request('/users', { method: 'POST', body: JSON.stringify(data) }),
    updateUser: (dbId, data) =>
      request(`/users/${dbId}`, { method: 'PATCH', body: JSON.stringify(data) }),
    toggleUserStatus: (dbId) =>
      request(`/users/${dbId}/toggle-status`, { method: 'POST' }),
    deleteUser: (dbId) =>
      request(`/users/${dbId}`, { method: 'DELETE' }),

    // Notifications
    listNotifications: (filter = 'all') =>
      request(`/notifications?filter=${encodeURIComponent(filter)}`),
    markNotificationRead: (uuid) =>
      request(`/notifications/${uuid}/read`, { method: 'POST' }),
    markAllNotificationsRead: () =>
      request('/notifications/read-all', { method: 'POST' }),

    // System Settings (Admin)
    getSettings: () => request('/settings'),
    saveSettings: (data) =>
      request('/settings', { method: 'POST', body: JSON.stringify(data) }),
  };
})();
