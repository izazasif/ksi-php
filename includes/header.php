<?php
// Expects $pageTitle, $pageDescription and $activePage to be set by the including page.
if (!isset($pageTitle)) { $pageTitle = 'KSI Bangladesh'; }
if (!isset($pageDescription)) { $pageDescription = "KSI Bangladesh — multi-sector company serving First Class Contractor, Supplier, Digital Content and IT across Bangladesh."; }
if (!isset($activePage)) { $activePage = ''; }

function navClass($page, $active) {
    return $page === $active ? 'nav-link active' : 'nav-link';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($pageTitle); ?> | KSI Bangladesh</title>
<meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="top-bar">
  🇧🇩 KSI Bangladesh — First Class Contractor · Supplier · Digital Content · IT
  <a href="contact.php">Get in touch →</a>
</div>

<header class="site-header">
  <div class="nav-inner">
    <a href="index.php" class="logo">
      <svg width="40" height="40" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M22 68 C13 54 13 46 22 32" stroke="#1e293b" stroke-width="10" stroke-linecap="round"/>
        <path d="M36 75 C27 58 27 42 36 25" stroke="#1A56DB" stroke-width="10" stroke-linecap="round"/>
        <path d="M50 78 C50 59 50 41 50 22" stroke="#1A56DB" stroke-width="10" stroke-linecap="round"/>
        <path d="M64 75 C73 58 73 42 64 25" stroke="#1A56DB" stroke-width="10" stroke-linecap="round"/>
      </svg>
      <div>
        <p class="logo-text-ksi">KSI</p>
        <p class="logo-text-bd">Bangladesh</p>
      </div>
    </a>

    <nav class="nav-links">
      <a href="index.php" class="<?php echo navClass('home', $activePage); ?>">Home</a>
      <a href="services.php" class="<?php echo navClass('services', $activePage); ?>">Services</a>

      <div class="dropdown">
        <button type="button" id="businessDropdownToggle" class="dropdown-toggle">
          Business Unit
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div id="businessDropdownMenu" class="dropdown-menu">
          <a href="business-unit.php#contractor">
            <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 11 12 4 20 11"/><path d="M6 10v10h12V10"/></svg></span>
            First Class Contractor
          </a>
          <a href="business-unit.php#supplier">
            <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="7" width="16" height="13" rx="1.5"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="12" y1="7" x2="12" y2="20"/></svg></span>
            Supplier
          </a>
          <a href="business-unit.php#it">
            <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="12" rx="2"/><line x1="8" y1="20" x2="16" y2="20"/><line x1="12" y1="16" x2="12" y2="20"/></svg></span>
            IT &amp; Technology
          </a>
          <a href="business-unit.php#digital-content">
            <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polygon points="10 8 16 12 10 16" fill="currentColor" stroke="none"/></svg></span>
            Digital Content
          </a>
        </div>
      </div>

      <a href="about.php" class="<?php echo navClass('about', $activePage); ?>">About Us</a>
      <a href="contact.php" class="<?php echo navClass('contact', $activePage); ?>">Contact Us</a>
    </nav>

    <button type="button" id="mobileToggle" class="mobile-toggle">
      <span class="toggle-label">Menu</span>
    </button>
  </div>

  <div id="mobileMenu" class="mobile-menu">
    <a href="index.php" class="mobile-link">Home</a>
    <a href="services.php" class="mobile-link">Services</a>
    <a href="about.php" class="mobile-link">About Us</a>
    <a href="contact.php" class="mobile-link">Contact Us</a>

    <div class="mobile-group">
      <p class="mobile-group-title">Business Unit</p>
      <a href="business-unit.php#contractor" class="mobile-link">
        <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 11 12 4 20 11"/><path d="M6 10v10h12V10"/></svg></span>
        First Class Contractor
      </a>
      <a href="business-unit.php#supplier" class="mobile-link">
        <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="7" width="16" height="13" rx="1.5"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="12" y1="7" x2="12" y2="20"/></svg></span>
        Supplier
      </a>
      <a href="business-unit.php#it" class="mobile-link">
        <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="12" rx="2"/><line x1="8" y1="20" x2="16" y2="20"/><line x1="12" y1="16" x2="12" y2="20"/></svg></span>
        IT &amp; Technology
      </a>
      <a href="business-unit.php#digital-content" class="mobile-link">
        <span class="menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polygon points="10 8 16 12 10 16" fill="currentColor" stroke="none"/></svg></span>
        Digital Content
      </a>
    </div>
  </div>
</header>
