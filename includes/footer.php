<?php
/**
 * Global Footer Include (includes/footer.php)
 */
?>
      <!-- Dashboard Page Footer -->
      <footer class="app-footer no-print">
        <div>
          &copy; <?php echo date('Y'); ?> <strong>University School Information & Publication Management System (SIPMS)</strong>. Capstone Project.
        </div>
        <div>
          <span>Institutional Decision Support Engine v2.4</span> &bull; 
          <a href="reports.php">System Audit Log</a>
        </div>
      </footer>
    </main>
  </div> <!-- /.app-container -->

  <!-- Global Toast Notification Container -->
  <div id="toastContainer" class="toast-container" aria-live="polite"></div>

  <!-- Core JavaScript Dependencies -->
  <script src="assets/js/main.js"></script>

  <?php if (isset($extraScripts) && is_array($extraScripts)): ?>
    <?php foreach ($extraScripts as $script): ?>
      <script src="<?php echo htmlspecialchars($script); ?>"></script>
    <?php endforeach; ?>
  <?php endif; ?>
</body>
</html>
