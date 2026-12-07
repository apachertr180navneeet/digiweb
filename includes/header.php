<?php
$pageTitle = $pageTitle ?? 'Digiyog Technosoft — Digital Marketing & Technology Agency';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css?v=<?= filemtime(__DIR__ . '/../assets/css/styles.css') ?>">
</head>
<body>

  <!-- 1. Header / Navbar -->
  <header class="sticky-top bg-white border-bottom">
    <nav class="navbar navbar-expand-lg py-2" id="mainNavbar">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 me-lg-4" href="index.php#hero">
          <img src="assets/images/logo-digiyog-d.png" alt="Digiyog" width="38" height="38" class="flex-shrink-0">
          <span class="lh-1">
            <span class="d-block fw-bold font-display" style="font-size: 1.15rem; color: #0B1B36; letter-spacing: 0.01em;">DIGIYOG<sup style="font-size: 0.55rem; font-weight: 600;">&reg;</sup></span>
            <span class="d-block fw-semibold text-dark" style="font-size: 0.58rem; letter-spacing: 0.14em;">TECHNOSOFT</span>
          </span>
          <span class="d-none d-xl-inline-block border-start border-secondary-subtle ps-3 ms-2 text-dark" style="font-size: 0.78rem; line-height: 1.25;">
            Digital Marketing &amp;<br>Technology Agency
          </span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse pt-2 pt-lg-0 pb-3 pb-lg-0" id="navbarNav">
          <ul class="navbar-nav mx-auto mb-3 mb-lg-0 gap-lg-1">
            <li class="nav-item"><a class="nav-link active" href="index.php#hero">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="index.php#about">About Us</a></li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="index.php#services" role="button" data-bs-toggle="dropdown" aria-expanded="false">Services</a>
              <ul class="dropdown-menu border-0 shadow-sm rounded-3">
                <li><a class="dropdown-item" href="index.php#services">Performance Marketing</a></li>
                <li><a class="dropdown-item" href="index.php#services">SEO Optimization</a></li>
                <li><a class="dropdown-item" href="index.php#services">Web App Development</a></li>
                <li><a class="dropdown-item" href="index.php#services">Video Production</a></li>
                <li><a class="dropdown-item" href="index.php#services">Social Media Management</a></li>
                <li><a class="dropdown-item" href="index.php#services">Graphics &amp; Print Media</a></li>
              </ul>
            </li>
            <li class="nav-item"><a class="nav-link" href="index.php#case-studies">Case Studies</a></li>
            <li class="nav-item"><a class="nav-link" href="index.php#insights">Insights</a></li>
            <li class="nav-item"><a class="nav-link" href="index.php#footer">Contact</a></li>
          </ul>

          <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-2 gap-lg-3 ms-lg-3">
            <a href="tel:+918860183175" class="text-decoration-none fw-bold d-flex align-items-center gap-2 text-nowrap" style="font-size: 0.9rem; color: #0B1B36;">
              <i class="bi bi-telephone text-muted"></i> +91 88601 83175
            </a>
            <button type="button" class="btn btn-pill btn-dy-yellow btn-nav-cta fw-bold" data-bs-toggle="modal" data-bs-target="#proposalModal">
              Let's Talk Growth <i class="bi bi-arrow-up-right" style="font-size: 0.78rem;"></i>
            </button>
          </div>
        </div>
      </div>
    </nav>
  </header>
