<?php
/**
 * Public Homepage (index.php)
 * Institutional Portal - Research, Gazettes, Announcements & Public Notice
 */
$pageTitle = "University Information & Publications Portal";
include 'includes/public-header.php';
?>

<!-- Hero Banner & Intelligent Search Section -->
<section class="hero-section">
  <div class="hero-content">
    <div class="hero-badge">
      <i class="fa-solid fa-certificate"></i> Official Institutional Information Portal
    </div>
    <h1 class="hero-title">Empowering Academic Excellence Through Accessible Knowledge & Publications</h1>
    <p class="hero-desc">
      Access verified university gazettes, peer-reviewed research outputs, institutional policy updates, digital handbooks, and official announcements in one unified platform.
    </p>

    <!-- Search Bar with Live Filter Simulation -->
    <div class="hero-search-bar">
      <i class="fa-solid fa-magnifying-glass" style="color:var(--text-light); margin-right:8px;"></i>
      <input type="text" id="publicSearchInput" placeholder="Search by publication title, author, keyword, or topic...">
      <select id="publicCategorySelect">
        <option value="all">All Categories</option>
        <option value="Academic & Research">Academic & Research</option>
        <option value="Policy & Governance">Policy & Governance</option>
        <option value="Campus Life">Campus Life</option>
        <option value="Announcements">Announcements</option>
      </select>
      <button type="button" class="btn btn-gold btn-sm" id="btnFilterPublic" onclick="filterPublicPublications()">
        <span>Search Portal</span>
      </button>
    </div>
  </div>
</section>

<!-- Important Notices Banner -->
<section style="background:#fff; border-bottom:1px solid var(--border-light); padding:16px 40px;">
  <div style="max-width:1320px; margin:0 auto; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px;">
    <div style="display:flex; align-items:center; gap:12px;">
      <span class="badge badge-pending" style="font-size:0.75rem; padding:4px 10px;">
        <i class="fa-solid fa-bullhorn"></i> URGENT ADVISORY
      </span>
      <span style="font-size:0.88rem; color:var(--text-main); font-weight:600;">
        Midterm Examination Schedule & Submission of Academic Deficiencies for Term 1 AY 2026-2027
      </span>
    </div>
    <a href="#notices" class="btn btn-secondary btn-sm" style="font-size:0.75rem;">
      <span>Read Notice</span> <i class="fa-solid fa-arrow-right"></i>
    </a>
  </div>
</section>

<!-- Featured Announcements Section -->
<section class="public-section" id="announcements">
  <div class="section-title-wrap">
    <span class="section-subtitle">Official Announcements</span>
    <h2 class="section-main-title">Highlighted Institutional Updates</h2>
    <p style="color:var(--text-muted); max-width:600px; margin:8px auto 0;">
      Curated institutional communiqués from the University President, Board of Regents, and Academic Councils.
    </p>
  </div>

  <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(340px, 1fr)); gap:24px;">
    <!-- Announcement 1 -->
    <div class="card" style="border-top: 4px solid var(--accent-gold); display:flex; flex-direction:column;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <span class="badge badge-info">Executive Bulletin</span>
        <span style="font-size:0.74rem; color:var(--text-light);"><i class="fa-regular fa-clock"></i> 2 days ago</span>
      </div>
      <h3 style="font-size:1.15rem; margin-bottom:10px;">
        Ratification of Modernized Campus AI Utilization Policy for Academic Integrity
      </h3>
      <p style="font-size:0.85rem; color:var(--text-muted); line-height:1.6; margin-bottom:18px; flex-grow:1;">
        The Academic Senate has codified transparent standards governing ethical artificial intelligence assistance in research, dissertations, and examinations across all undergraduate and post-graduate colleges.
      </p>
      <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border-subtle); padding-top:14px;">
        <span style="font-size:0.76rem; color:var(--text-muted);"><i class="fa-solid fa-user-tie"></i> Office of the Provost</span>
        <button type="button" class="btn btn-secondary btn-sm" onclick="showAnnouncementModal('Ratification of Modernized Campus AI Utilization Policy', 'Full text of Policy Memorandum #2026-088 approved by the Senate.')">
          View Memorandum
        </button>
      </div>
    </div>

    <!-- Announcement 2 -->
    <div class="card" style="border-top: 4px solid #10b981; display:flex; flex-direction:column;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <span class="badge badge-published">Accreditation</span>
        <span style="font-size:0.74rem; color:var(--text-light);"><i class="fa-regular fa-clock"></i> 4 days ago</span>
      </div>
      <h3 style="font-size:1.15rem; margin-bottom:10px;">
        College of Engineering & Computer Studies Achieves Level IV Re-Accreditation
      </h3>
      <p style="font-size:0.85rem; color:var(--text-muted); line-height:1.6; margin-bottom:18px; flex-grow:1;">
        The national accrediting body conferred premier status upon seven bachelor degree programs, citing stellar laboratory infrastructure, high faculty citation metrics, and strong industry linkages.
      </p>
      <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border-subtle); padding-top:14px;">
        <span style="font-size:0.76rem; color:var(--text-muted);"><i class="fa-solid fa-award"></i> Quality Assurance Office</span>
        <button type="button" class="btn btn-secondary btn-sm" onclick="showAnnouncementModal('Engineering Level IV Re-Accreditation Conferred', 'Official certification and evaluation rubric released by the accrediting agency.')">
          View Certificate
        </button>
      </div>
    </div>

    <!-- Announcement 3 -->
    <div class="card" style="border-top: 4px solid #3b82f6; display:flex; flex-direction:column;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <span class="badge badge-info">Financial Aid</span>
        <span style="font-size:0.74rem; color:var(--text-light);"><i class="fa-regular fa-clock"></i> 1 week ago</span>
      </div>
      <h3 style="font-size:1.15rem; margin-bottom:10px;">
        Opening of Applications: Presidential Academic Merit Scholarship 2026
      </h3>
      <p style="font-size:0.85rem; color:var(--text-muted); line-height:1.6; margin-bottom:18px; flex-grow:1;">
        Full tuition waivers, book subsidies, and research honoraria are now open for outstanding tertiary scholars with a cumulative GPA of 3.80 or higher.
      </p>
      <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border-subtle); padding-top:14px;">
        <span style="font-size:0.76rem; color:var(--text-muted);"><i class="fa-solid fa-hand-holding-dollar"></i> Student Financial Assistance</span>
        <button type="button" class="btn btn-secondary btn-sm" onclick="showAnnouncementModal('Presidential Academic Merit Scholarship Opening', 'Application guidelines, documentary requirements, and deadline dates.')">
          View Guidelines
        </button>
      </div>
    </div>
  </div>
</section>

<!-- Latest School Publications & Research Section -->
<section style="background-color:#ffffff; padding:60px 40px; border-top:1px solid var(--border-light); border-bottom:1px solid var(--border-light);" id="publications">
  <div style="max-width:1320px; margin:0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:34px; flex-wrap:wrap; gap:16px;">
      <div>
        <span class="section-subtitle">Knowledge Repository</span>
        <h2 class="section-main-title">Latest Publications & Scholarly Output</h2>
      </div>
      <!-- Category Quick Filter Pills -->
      <div style="display:flex; gap:8px; flex-wrap:wrap;" id="filterPills">
        <button type="button" class="btn btn-primary btn-sm pill-filter active" onclick="setPublicPillFilter('all', this)">All Content</button>
        <button type="button" class="btn btn-secondary btn-sm pill-filter" onclick="setPublicPillFilter('Academic & Research', this)">Academic & Research</button>
        <button type="button" class="btn btn-secondary btn-sm pill-filter" onclick="setPublicPillFilter('Policy & Governance', this)">Policy & Governance</button>
        <button type="button" class="btn btn-secondary btn-sm pill-filter" onclick="setPublicPillFilter('Campus Life', this)">Campus Life</button>
      </div>
    </div>

    <!-- Publications Dynamic Grid -->
    <div class="pub-cards-grid" id="publicPubGrid">
      <!-- Populated via JavaScript dynamically from mock store -->
    </div>
  </div>
</section>

<!-- Digital Resources Section -->
<section class="public-section" id="resources">
  <div class="section-title-wrap">
    <span class="section-subtitle">Open Access Repository</span>
    <h2 class="section-main-title">Institutional Digital Resources</h2>
    <p style="color:var(--text-muted); max-width:600px; margin:8px auto 0;">
      Official downloadable handbooks, institutional manuals, academic templates, and administrative forms.
    </p>
  </div>

  <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:20px;">
    <!-- Resource 1 -->
    <div class="card" style="padding:20px; display:flex; gap:16px; align-items:flex-start;">
      <div style="width:48px; height:48px; border-radius:10px; background:#fee2e2; color:#ef4444; display:flex; align-items:center; justify-content:center; font-size:1.4rem; flex-shrink:0;">
        <i class="fa-solid fa-file-pdf"></i>
      </div>
      <div style="flex-grow:1;">
        <h4 style="font-size:0.95rem; margin-bottom:4px; color:var(--primary-navy);">Student Handbook 2026</h4>
        <div style="font-size:0.75rem; color:var(--text-light); margin-bottom:10px;">PDF &bull; 4.8 MB &bull; 3,210 downloads</div>
        <button type="button" class="btn btn-secondary btn-sm" onclick="simulateDownload('University_Student_Handbook_2026.pdf')">
          <i class="fa-solid fa-download"></i> Download
        </button>
      </div>
    </div>

    <!-- Resource 2 -->
    <div class="card" style="padding:20px; display:flex; gap:16px; align-items:flex-start;">
      <div style="width:48px; height:48px; border-radius:10px; background:#dbeafe; color:#2563eb; display:flex; align-items:center; justify-content:center; font-size:1.4rem; flex-shrink:0;">
        <i class="fa-solid fa-file-word"></i>
      </div>
      <div style="flex-grow:1;">
        <h4 style="font-size:0.95rem; margin-bottom:4px; color:var(--primary-navy);">Faculty IEEE Template</h4>
        <div style="font-size:0.75rem; color:var(--text-light); margin-bottom:10px;">DOCX &bull; 820 KB &bull; 1,450 downloads</div>
        <button type="button" class="btn btn-secondary btn-sm" onclick="simulateDownload('Faculty_Publication_Template_IEEE.docx')">
          <i class="fa-solid fa-download"></i> Download
        </button>
      </div>
    </div>

    <!-- Resource 3 -->
    <div class="card" style="padding:20px; display:flex; gap:16px; align-items:flex-start;">
      <div style="width:48px; height:48px; border-radius:10px; background:#dcfce7; color:#16a34a; display:flex; align-items:center; justify-content:center; font-size:1.4rem; flex-shrink:0;">
        <i class="fa-solid fa-file-excel"></i>
      </div>
      <div style="flex-grow:1;">
        <h4 style="font-size:0.95rem; margin-bottom:4px; color:var(--primary-navy);">Academic Calendar AY26-27</h4>
        <div style="font-size:0.75rem; color:var(--text-light); margin-bottom:10px;">XLSX &bull; 245 KB &bull; 4,190 downloads</div>
        <button type="button" class="btn btn-secondary btn-sm" onclick="simulateDownload('Academic_Calendar_AY2026_2027.xlsx')">
          <i class="fa-solid fa-download"></i> Download
        </button>
      </div>
    </div>

    <!-- Resource 4 -->
    <div class="card" style="padding:20px; display:flex; gap:16px; align-items:flex-start;">
      <div style="width:48px; height:48px; border-radius:10px; background:#fef3c7; color:#d97706; display:flex; align-items:center; justify-content:center; font-size:1.4rem; flex-shrink:0;">
        <i class="fa-solid fa-image"></i>
      </div>
      <div style="flex-grow:1;">
        <h4 style="font-size:0.95rem; margin-bottom:4px; color:var(--primary-navy);">Campus Evacuation Map</h4>
        <div style="font-size:0.75rem; color:var(--text-light); margin-bottom:10px;">PNG &bull; 3.2 MB &bull; 980 downloads</div>
        <button type="button" class="btn btn-secondary btn-sm" onclick="simulateDownload('Campus_Emergency_Map.png')">
          <i class="fa-solid fa-download"></i> Download
        </button>
      </div>
    </div>
  </div>
</section>

<!-- Upcoming Events Section -->
<section style="background-color:#ffffff; padding:60px 40px; border-top:1px solid var(--border-light);" id="events">
  <div style="max-width:1320px; margin:0 auto;">
    <div class="section-title-wrap">
      <span class="section-subtitle">University Calendar</span>
      <h2 class="section-main-title">Upcoming Academic & Institutional Events</h2>
    </div>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:24px;">
      <!-- Event 1 -->
      <div class="card" style="display:flex; gap:16px; padding:20px;">
        <div style="background:var(--primary-navy); color:#fff; border-radius:12px; padding:12px 16px; text-align:center; min-width:70px; display:flex; flex-direction:column; justify-content:center;">
          <span style="font-size:0.75rem; text-transform:uppercase; color:var(--accent-gold-light); font-weight:700;">NOV</span>
          <span style="font-size:1.8rem; font-weight:800; line-height:1;">12</span>
        </div>
        <div>
          <span class="badge badge-info" style="margin-bottom:6px;">Symposium</span>
          <h4 style="font-size:1rem; margin-bottom:6px;">Annual University Research Colloquium 2026</h4>
          <p style="font-size:0.8rem; color:var(--text-muted); margin-bottom:10px;">
            <i class="fa-solid fa-location-pin" style="color:var(--accent-gold);"></i> University Grand Auditorium & Virtual Stream
          </p>
          <button type="button" class="btn btn-outline-primary btn-sm" onclick="showToast('Event reminder added to browser calendar session.', 'success', 'Event Bookmarked')">
            <i class="fa-regular fa-calendar-plus"></i> Add to Calendar
          </button>
        </div>
      </div>

      <!-- Event 2 -->
      <div class="card" style="display:flex; gap:16px; padding:20px;">
        <div style="background:var(--primary-navy); color:#fff; border-radius:12px; padding:12px 16px; text-align:center; min-width:70px; display:flex; flex-direction:column; justify-content:center;">
          <span style="font-size:0.75rem; text-transform:uppercase; color:var(--accent-gold-light); font-weight:700;">NOV</span>
          <span style="font-size:1.8rem; font-weight:800; line-height:1;">25</span>
        </div>
        <div>
          <span class="badge badge-published" style="margin-bottom:6px;">Campus Life</span>
          <h4 style="font-size:1rem; margin-bottom:6px;">University Alumni Grand Homecoming Gala</h4>
          <p style="font-size:0.8rem; color:var(--text-muted); margin-bottom:10px;">
            <i class="fa-solid fa-location-pin" style="color:var(--accent-gold);"></i> Alumni Quadrangle & Convention Center
          </p>
          <button type="button" class="btn btn-outline-primary btn-sm" onclick="showToast('Event reminder added to browser calendar session.', 'success', 'Event Bookmarked')">
            <i class="fa-regular fa-calendar-plus"></i> Add to Calendar
          </button>
        </div>
      </div>

      <!-- Event 3 -->
      <div class="card" style="display:flex; gap:16px; padding:20px;">
        <div style="background:var(--primary-navy); color:#fff; border-radius:12px; padding:12px 16px; text-align:center; min-width:70px; display:flex; flex-direction:column; justify-content:center;">
          <span style="font-size:0.75rem; text-transform:uppercase; color:var(--accent-gold-light); font-weight:700;">DEC</span>
          <span style="font-size:1.8rem; font-weight:800; line-height:1;">08</span>
        </div>
        <div>
          <span class="badge badge-pending" style="margin-bottom:6px;">Academic</span>
          <h4 style="font-size:1rem; margin-bottom:6px;">Graduate School Thesis Defense Colloquia</h4>
          <p style="font-size:0.8rem; color:var(--text-muted); margin-bottom:10px;">
            <i class="fa-solid fa-location-pin" style="color:var(--accent-gold);"></i> Graduate Learning Center & Boardroom
          </p>
          <button type="button" class="btn btn-outline-primary btn-sm" onclick="showToast('Event reminder added to browser calendar session.', 'success', 'Event Bookmarked')">
            <i class="fa-regular fa-calendar-plus"></i> Add to Calendar
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Feedback Submission Callout for Decision Support -->
<section style="background:linear-gradient(135deg, var(--primary-navy-dark) 0%, var(--primary-navy) 100%); color:#fff; padding:60px 40px;" id="feedback-section">
  <div style="max-width:960px; margin:0 auto; text-align:center;">
    <div class="badge badge-published" style="background:rgba(16,185,129,0.2); color:#a7f3d0; border-color:#10b981; margin-bottom:14px;">
      <i class="fa-solid fa-comments"></i> Reader Engagement & Decision Support
    </div>
    <h2 style="color:#fff; font-size:2.2rem; margin-bottom:14px;">Help Us Enhance Institutional Information Delivery</h2>
    <p style="color:#cbd5e1; font-size:1rem; margin-bottom:28px; line-height:1.6;">
      Your suggestions and assessments directly inform editorial decisions and communication policies reviewed by our Academic Senate.
    </p>
    <div style="display:flex; justify-content:center; gap:14px; flex-wrap:wrap;">
      <button type="button" class="btn btn-gold btn-lg" onclick="openModal('publicFeedbackModal')">
        <i class="fa-solid fa-pen-nib"></i> Submit Reader Feedback
      </button>
      <a href="login.php" class="btn btn-secondary btn-lg" style="background:rgba(255,255,255,0.1); color:#fff; border-color:rgba(255,255,255,0.2);">
        <i class="fa-solid fa-shield-halved"></i> Contributor Portal
      </a>
    </div>
  </div>
</section>

<!-- Modal: Publication Details Preview -->
<div class="modal-backdrop" id="publicPubModal">
  <div class="modal-window modal-lg">
    <div class="modal-header">
      <h3 id="pubModalTitle">Publication Title</h3>
      <button type="button" class="modal-close-btn" onclick="closeModal('publicPubModal')">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="modal-body">
      <div style="display:flex; gap:10px; align-items:center; margin-bottom:16px; flex-wrap:wrap;">
        <span class="badge badge-published" id="pubModalCategory">Academic & Research</span>
        <span style="font-size:0.8rem; color:var(--text-muted);"><i class="fa-regular fa-calendar"></i> <span id="pubModalDate">Date</span></span>
        <span style="font-size:0.8rem; color:var(--text-muted);"><i class="fa-solid fa-user-pen"></i> <span id="pubModalAuthor">Author</span></span>
      </div>

      <div style="background:var(--bg-surface); padding:16px; border-radius:8px; border:1px solid var(--border-light); margin-bottom:20px;">
        <h4 style="font-size:0.9rem; color:var(--primary-navy); margin-bottom:6px;">Executive Abstract / Summary</h4>
        <p id="pubModalSummary" style="font-size:0.88rem; color:var(--text-main); line-height:1.6;">Summary content...</p>
      </div>

      <div style="line-height:1.7; font-size:0.9rem; color:var(--text-main);">
        <p style="margin-bottom:14px;">
          <strong>Institutional Archival Reference:</strong> All publications in this repository undergo standard peer or editorial scrutiny in accordance with University Executive Order No. 44 (Series of 2026).
        </p>
        <p style="margin-bottom:14px;">
          The full article includes verified citations, methodology annexes, administrative resolutions, and digital signatures from respective department deans.
        </p>
      </div>

      <!-- Engagement Counter Stats -->
      <div style="display:flex; gap:20px; border-top:1px solid var(--border-light); padding-top:16px; margin-top:20px;">
        <div style="font-size:0.82rem; color:var(--text-muted);">
          <i class="fa-solid fa-eye" style="color:var(--primary-navy);"></i> <span id="pubModalViews">0</span> Views
        </div>
        <div style="font-size:0.82rem; color:var(--text-muted);">
          <i class="fa-solid fa-download" style="color:var(--accent-gold-dark);"></i> <span id="pubModalDownloads">0</span> Downloads
        </div>
        <div style="font-size:0.82rem; color:var(--text-muted);">
          <i class="fa-solid fa-comment-dots" style="color:#10b981;"></i> <span id="pubModalComments">0</span> Feedback Responses
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" onclick="closeModal('publicPubModal')">Close</button>
      <button type="button" class="btn btn-primary" onclick="simulateDownload('University_Publication_Document.pdf')">
        <i class="fa-solid fa-file-pdf"></i> Download Official Copy
      </button>
    </div>
  </div>
</div>

<!-- Modal: Announcement Detail -->
<div class="modal-backdrop" id="announcementModal">
  <div class="modal-window">
    <div class="modal-header">
      <h3 id="announcementModalTitle">Announcement Details</h3>
      <button type="button" class="modal-close-btn" onclick="closeModal('announcementModal')">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="modal-body">
      <p id="announcementModalContent" style="font-size:0.92rem; color:var(--text-main); line-height:1.6; margin-bottom:16px;">Content...</p>
      <div style="background:var(--bg-surface); border-left:3px solid var(--accent-gold); padding:12px; font-size:0.8rem; color:var(--text-muted);">
        Verified by University Information & Public Affairs Office. Stored in institutional registry records.
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-primary" onclick="closeModal('announcementModal')">Acknowledge</button>
    </div>
  </div>
</div>

<!-- Modal: Public Feedback Submission -->
<div class="modal-backdrop" id="publicFeedbackModal">
  <div class="modal-window">
    <div class="modal-header">
      <h3>Submit Reader Feedback & Suggestions</h3>
      <button type="button" class="modal-close-btn" onclick="closeModal('publicFeedbackModal')">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="modal-body">
      <form id="publicFeedbackForm" onsubmit="handlePublicFeedback(event)">
        <div class="form-group">
          <label class="form-label required">Your Name / Affiliation</label>
          <input type="text" class="form-control" id="fbName" placeholder="e.g. Alliah Miravalles (Student / Faculty / Alumni)" required>
        </div>
        <div class="form-group">
          <label class="form-label required">Email Address</label>
          <input type="email" class="form-control" id="fbEmail" placeholder="a.miravalles@student.university.edu" required>
        </div>
        <div class="form-group">
          <label class="form-label required">Feedback Category</label>
          <select class="form-control" id="fbCategory" required>
            <option value="Publication Clarity">Publication Clarity & Formatting</option>
            <option value="Research Suggestion">Research Topic Suggestion</option>
            <option value="Resource Request">Digital Resource Access Request</option>
            <option value="General Feedback">General Institutional Feedback</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label required">Comments / Detailed Feedback</label>
          <textarea class="form-control" id="fbComments" rows="4" placeholder="Share your suggestions, remarks, or inquiries..." required></textarea>
        </div>
        <button type="submit" class="btn btn-gold" style="width:100%;">
          <i class="fa-solid fa-paper-plane"></i> Submit Feedback to Decision Desk
        </button>
      </form>
    </div>
  </div>
</div>

<!-- Public Page Script Logic -->
<script>
  let activePillCategory = 'all';
  let publicPubCache = [];

  async function renderPublicPublications(filterCat = 'all', searchQuery = '') {
    const pubGrid = document.getElementById('publicPubGrid');
    if (!pubGrid) return;

    const params = new URLSearchParams({ action: 'public', category: filterCat, search: searchQuery });
    try {
      const res = await apiRequest(`api/publications.php?${params.toString()}`);
      publicPubCache = res.data || [];
    } catch (err) {
      pubGrid.innerHTML = `<div class="empty-state" style="grid-column:1/-1;"><p>Could not load publications: ${escapeHtml(err.message)}</p></div>`;
      return;
    }

    if (publicPubCache.length === 0) {
      pubGrid.innerHTML = `
        <div class="empty-state" style="grid-column: 1 / -1;">
          <div class="empty-state-icon"><i class="fa-solid fa-book-open"></i></div>
          <h3 class="empty-state-title">No Matching Publications Found</h3>
          <p class="empty-state-desc">Try clearing your search query or selecting a different publication category.</p>
          <button class="btn btn-secondary btn-sm" onclick="setPublicPillFilter('all')">Reset Filter</button>
        </div>
      `;
      return;
    }

    pubGrid.innerHTML = publicPubCache.map(pub => `
      <article class="pub-card">
        <div class="pub-card-cover" style="background: linear-gradient(135deg, #052616 0%, #0b4d2c 100%);">
          <span class="badge badge-published">${escapeHtml(pub.category)}</span>
          <span style="color:#cbd5e1; font-size:0.75rem;"><i class="fa-regular fa-eye"></i> ${pub.views.toLocaleString()}</span>
        </div>
        <div class="pub-card-body">
          <div class="pub-meta-row">
            <span><i class="fa-regular fa-calendar"></i> ${escapeHtml(pub.date)}</span>
            <span>&bull;</span>
            <span style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:180px;"><i class="fa-solid fa-user-pen"></i> ${escapeHtml(pub.author)}</span>
          </div>
          <h3 class="pub-card-title">${escapeHtml(pub.title)}</h3>
          <p class="pub-card-excerpt">${escapeHtml(pub.summary)}</p>
          <div class="pub-card-footer">
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="viewPublicPubDetails('${escapeHtml(pub.id)}')">
              <span>Read Abstract</span> <i class="fa-solid fa-arrow-right"></i>
            </button>
            <div class="pub-engagement-stats">
              <span title="Downloads"><i class="fa-solid fa-download"></i> ${pub.downloads}</span>
              <span title="Comments"><i class="fa-solid fa-comment-dots"></i> ${pub.comments}</span>
            </div>
          </div>
        </div>
      </article>
    `).join('');
  }

  function filterPublicPublications() {
    const query = document.getElementById('publicSearchInput').value.trim();
    const cat = document.getElementById('publicCategorySelect').value;
    activePillCategory = cat;
    updatePillButtons(cat);
    renderPublicPublications(cat, query);
  }

  function setPublicPillFilter(category, btnElement) {
    activePillCategory = category;
    document.getElementById('publicCategorySelect').value = category;
    updatePillButtons(category);
    renderPublicPublications(category, document.getElementById('publicSearchInput').value.trim());
  }

  function updatePillButtons(category) {
    document.querySelectorAll('.pill-filter').forEach(btn => {
      if (btn.innerText.includes(category) || (category === 'all' && btn.innerText.includes('All Content'))) {
        btn.className = 'btn btn-primary btn-sm pill-filter active';
      } else {
        btn.className = 'btn btn-secondary btn-sm pill-filter';
      }
    });
  }

  async function viewPublicPubDetails(id) {
    let pub = publicPubCache.find(p => p.id === id);
    if (!pub) return;

    try {
      const res = await apiRequest('api/publications.php?action=view', {
        method: 'POST',
        body: JSON.stringify({ id })
      });
      if (res.data) pub = res.data;
    } catch (e) {}

    document.getElementById('pubModalTitle').innerText = pub.title;
    document.getElementById('pubModalCategory').innerText = pub.category;
    document.getElementById('pubModalDate').innerText = pub.date;
    document.getElementById('pubModalAuthor').innerText = pub.author;
    document.getElementById('pubModalSummary').innerText = pub.summary;
    document.getElementById('pubModalViews').innerText = pub.views.toLocaleString();
    document.getElementById('pubModalDownloads').innerText = pub.downloads.toLocaleString();
    document.getElementById('pubModalComments').innerText = pub.comments;

    openModal('publicPubModal');
  }

  function showAnnouncementModal(title, content) {
    document.getElementById('announcementModalTitle').innerText = title;
    document.getElementById('announcementModalContent').innerText = content;
    openModal('announcementModal');
  }

  function simulateDownload(filename) {
    showToast(`Preparing institutional copy of "${filename}"...`, "success", "Download Started");
  }

  async function handlePublicFeedback(e) {
    e.preventDefault();
    const sender_name = document.getElementById('fbName').value.trim();
    const sender_email = document.getElementById('fbEmail').value.trim();
    const rawCat = document.getElementById('fbCategory').value;
    const message = document.getElementById('fbComments').value.trim();

    const catMap = {
      'Publication Clarity': 'Clarity',
      'Research Suggestion': 'Suggestion',
      'Resource Request': 'Access',
      'General Feedback': 'General'
    };

    try {
      const res = await apiRequest('api/feedback.php?action=submit', {
        method: 'POST',
        body: JSON.stringify({
          sender_name,
          sender_email,
          context: `Public Portal (${rawCat})`,
          category: catMap[rawCat] || 'General',
          message
        })
      });
      closeModal('publicFeedbackModal');
      showToast(res.message, "success", "Feedback Saved");
      document.getElementById('publicFeedbackForm').reset();
    } catch (err) {
      showToast(err.message, "danger", "Submission Error");
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    renderPublicPublications();

    const input = document.getElementById('publicSearchInput');
    if (input) {
      input.addEventListener('keyup', (e) => {
        if (e.key === 'Enter') filterPublicPublications();
      });
    }
  });
</script>

<?php include 'includes/public-footer.php'; ?>
