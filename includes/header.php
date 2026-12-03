<?php
/**
 * Global Header Include (includes/header.php)
 * CHMSU Institutional Green & Gold Academic Design — Backed by Live Database & Auth
 */
require_once __DIR__ . '/auth.php';

$pdo = get_db();
$currentUser = require_web_auth($allowedRoles ?? []);
$currentRole = $currentUser['roleKey'];
$navCounts = get_nav_counts($pdo, $currentUser);
$portalSettings = get_all_settings($pdo);
$csrfToken = csrf_token();

if (!isset($pageTitle)) {
    $pageTitle = ($currentRole === 'student')
        ? "Student Portal & Academic Feed"
        : "School Information & Publication Management System";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?php echo htmlspecialchars($csrfToken); ?>">
  <meta name="description" content="Enhanced Web-Based School Information and Publication Management System with Engagement Analytics and Decision Support">
  <meta name="author" content="University Information Systems Group">
  <title><?php echo htmlspecialchars($pageTitle); ?> | <?php echo htmlspecialchars($portalSettings['institution_name'] ?? 'CHMSU Institutional Portal'); ?></title>
  <link rel="icon" type="image/png" href="assets/images/chmsu-logo.png">

  <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- FontAwesome 6 Icons CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Chart.js CDN for Interactive Analytics -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <!-- Core Stylesheets -->
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <script>
    window.SIPMS_CURRENT_USER = <?php echo json_encode([
      'id' => $currentUser['id'],
      'db_id' => $currentUser['db_id'],
      'name' => $currentUser['name'],
      'shortName' => $currentUser['shortName'],
      'email' => $currentUser['email'],
      'roleKey' => $currentUser['roleKey'],
      'badge' => $currentUser['badge'],
      'department' => $currentUser['department'],
    ]); ?>;
  </script>
</head>
<body>
