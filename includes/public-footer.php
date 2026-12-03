<?php
/**
 * Public Portal Footer Include (includes/public-footer.php)
 */
?>
  <!-- Public Footer -->
  <footer class="public-footer">
    <div class="footer-grid">
      <div class="footer-col">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
          <div class="brand-crest" style="width:40px; height:40px;">
            <img src="assets/images/chmsu-logo.png" alt="Carlos Hilado Memorial State University Logo">
          </div>
          <span style="font-size:1.15rem; font-weight:800; color:#fff;">Carlos Hilado Memorial State University</span>
        </div>
        <p style="font-size:0.85rem; color:#94a3b8; line-height:1.6; margin-bottom:18px;">
          The official web-based School Information & Publication Management System (SIPMS) facilitates institutional research dissemination, administrative transparency, student engagement, and data-driven academic governance.
        </p>
        <div style="display:flex; gap:12px;">
          <a href="#" class="btn btn-secondary btn-icon" style="background:rgba(255,255,255,0.08); border-color:transparent; color:#fff;" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" class="btn btn-secondary btn-icon" style="background:rgba(255,255,255,0.08); border-color:transparent; color:#fff;" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
          <a href="#" class="btn btn-secondary btn-icon" style="background:rgba(255,255,255,0.08); border-color:transparent; color:#fff;" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="#" class="btn btn-secondary btn-icon" style="background:rgba(255,255,255,0.08); border-color:transparent; color:#fff;" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
        </div>
      </div>

      <div class="footer-col">
        <h4>Publication Channels</h4>
        <ul class="footer-links">
          <li><a href="#publications"><i class="fa-solid fa-angle-right" style="font-size:0.7rem; margin-right:6px;"></i> Academic Journals</a></li>
          <li><a href="#publications"><i class="fa-solid fa-angle-right" style="font-size:0.7rem; margin-right:6px;"></i> Administrative Gazettes</a></li>
          <li><a href="#announcements"><i class="fa-solid fa-angle-right" style="font-size:0.7rem; margin-right:6px;"></i> Board Resolutions</a></li>
          <li><a href="#publications"><i class="fa-solid fa-angle-right" style="font-size:0.7rem; margin-right:6px;"></i> Student Periodicals</a></li>
          <li><a href="#resources"><i class="fa-solid fa-angle-right" style="font-size:0.7rem; margin-right:6px;"></i> Annual Research Digest</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Digital Services</h4>
        <ul class="footer-links">
          <li><a href="login.php"><i class="fa-solid fa-angle-right" style="font-size:0.7rem; margin-right:6px;"></i> Contributor Portal</a></li>
          <li><a href="login.php"><i class="fa-solid fa-angle-right" style="font-size:0.7rem; margin-right:6px;"></i> Editorial Approval Desk</a></li>
          <li><a href="#resources"><i class="fa-solid fa-angle-right" style="font-size:0.7rem; margin-right:6px;"></i> Institutional Repository</a></li>
          <li><a href="#resources"><i class="fa-solid fa-angle-right" style="font-size:0.7rem; margin-right:6px;"></i> Student Handbook (PDF)</a></li>
          <li><a href="#notices"><i class="fa-solid fa-angle-right" style="font-size:0.7rem; margin-right:6px;"></i> Verified Public Notices</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Campus Information</h4>
        <p style="font-size:0.82rem; color:#cbd5e1; margin-bottom:10px;">
          <i class="fa-solid fa-location-dot" style="color:var(--accent-gold); margin-right:8px;"></i>
          Main Academic Campus, University Avenue, Metro District 1000
        </p>
        <p style="font-size:0.82rem; color:#cbd5e1; margin-bottom:10px;">
          <i class="fa-solid fa-envelope" style="color:var(--accent-gold); margin-right:8px;"></i>
          publications@university.edu
        </p>
        <p style="font-size:0.82rem; color:#cbd5e1; margin-bottom:14px;">
          <i class="fa-solid fa-phone" style="color:var(--accent-gold); margin-right:8px;"></i>
          +1 (800) 555-CHMSU
        </p>
        <div style="padding:10px; border-radius:6px; background:rgba(255,255,255,0.05); font-size:0.75rem; color:#94a3b8;">
          <i class="fa-solid fa-shield-halved" style="color:#10b981; margin-right:6px;"></i>
          SSL Secured & ISO 27001 Information Security Compliant
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <div>
        &copy; <?php echo date('Y'); ?> Carlos Hilado Memorial State University. All institutional publications and rights reserved.
      </div>
      <div style="display:flex; gap:18px;">
        <a href="#" style="color:#94a3b8;">Privacy Policy</a>
        <a href="#" style="color:#94a3b8;">Terms of Electronic Publication</a>
        <a href="login.php" style="color:var(--accent-gold-light); font-weight:600;">System Login</a>
      </div>
    </div>
  </footer>

  <!-- Global Toast Notification Container -->
  <div id="toastContainer" class="toast-container" aria-live="polite"></div>

  <!-- Scripts -->
  <script src="assets/js/main.js"></script>
</body>
</html>
