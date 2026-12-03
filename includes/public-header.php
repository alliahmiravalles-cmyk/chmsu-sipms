<?php
/**
 * Public Portal Header Include (includes/public-header.php)
 * Institutional Prestigious Design with Top Bar, University Crest & Navigation
 */
require_once __DIR__ . '/auth.php';
get_db();
$publicCsrf = csrf_token();
if (!isset($pageTitle)) {
    $pageTitle = "University Information & Publication Portal";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?php echo htmlspecialchars($publicCsrf); ?>">
  <meta name="description" content="Official Institutional Information and Publication Portal - Research, Announcements, and Digital Resources">
  <title><?php echo htmlspecialchars($pageTitle); ?> | Carlos Hilado Memorial State University</title>
  <link rel="icon" type="image/png" href="assets/images/chmsu-logo.png">

  <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- FontAwesome 6 Icons CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <!-- Core Stylesheets -->
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body style="background-color: #f8fafc;">

  <!-- Prototype Announcement Notice -->
  <div class="prototype-notice-bar">
    <span class="badge">Capstone Prototype</span>
    <span>Enhanced Web-Based School Information and Publication Management System (Public Demonstration)</span>
    <a href="dashboard.php" style="color:var(--accent-gold-light); font-weight:700;"><i class="fa-solid fa-gauge"></i> Admin Dashboard</a>
  </div>

  <!-- Public Top Bar -->
  <div class="public-topbar">
    <div>
      <span><i class="fa-solid fa-building-columns"></i> Carlos Hilado Memorial State University &bull; Accredited Level IV</span>
    </div>
    <div class="public-topbar-links">
      <a href="#resources"><i class="fa-solid fa-file-pdf"></i> Student Handbook</a>
      <a href="#events"><i class="fa-regular fa-calendar-check"></i> Academic Calendar</a>
      <a href="#notices"><i class="fa-solid fa-bell"></i> Advisory Feeds</a>
      <a href="login.php" style="color:var(--accent-gold-light); font-weight:700;"><i class="fa-solid fa-lock"></i> Faculty & Staff Login</a>
    </div>
  </div>

  <!-- Public Navigation Bar -->
  <header class="public-header">
    <div class="public-nav-container">
      <a href="index.php" class="public-brand">
        <div class="brand-crest" style="width:50px; height:50px;">
          <img src="assets/images/chmsu-logo.png" alt="Carlos Hilado Memorial State University Logo">
        </div>
        <div>
          <div class="public-brand-title">CHMSU Institutional Information & Publications</div>
          <div class="public-brand-subtitle">Carlos Hilado Memorial State University</div>
        </div>
      </a>

      <nav class="public-nav-menu">
        <a href="index.php" class="public-nav-link active">Home</a>
        <a href="#announcements" class="public-nav-link">Announcements</a>
        <a href="#publications" class="public-nav-link">Research & News</a>
        <a href="#resources" class="public-nav-link">Digital Library</a>
        <a href="#events" class="public-nav-link">Campus Events</a>
        <a href="login.php" class="btn btn-primary btn-sm">
          <i class="fa-solid fa-right-to-bracket"></i>
          <span>Portal Sign In</span>
        </a>
      </nav>
    </div>
  </header>
