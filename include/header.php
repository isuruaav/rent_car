<?php
// Current page detect
$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?? 'Jaya Cab Lanka — Premium Travel Across Sri Lanka' ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garant:ital,wght@0,300;0,400;0,600;0,700;1,300;1,600&family=Syne:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="web/css/main.css">
</head>

<body <?= isset($cursorTargets) ? 'data-cursor-targets="' . $cursorTargets . '"' : '' ?>>

  <div id="progress-bar"></div>
  <div class="cur" id="cur"></div>
  <div class="cur-r" id="curR"></div>

  <!-- NAV -->
  <nav id="nav">
    <div class="nav-inner">
      <a href="index.php" class="logo">
        <img src="web/image/logo.png" alt="Jaya Cab Lanka Logo">
      </a>

      <div class="nav-links">
        <a href="index.php" class="<?= $page === 'index.php'    ? 'active' : '' ?>">Home</a>
        <a href="fleet.php" class="<?= $page === 'fleet.php'    ? 'active' : '' ?>">Fleet</a>
        <a href="services.php" class="<?= $page === 'services.php' ? 'active' : '' ?>">Services</a>
        <a href="tours.php" class="<?= $page === 'tours.php'    ? 'active' : '' ?>">Tours</a>
        <a href="contact.php" class="<?= $page === 'contact.php'  ? 'active' : '' ?>">Contact</a>
      </div>

      <div class="nav-right">
        <a href="tel:0752819224" class="btn-nav-call">
          <i class="fas fa-phone"></i>0752 819 224
        </a>
        <a href="https://wa.me/94741869224" target="_blank" class="btn-g">
          <i class="fab fa-whatsapp"></i>Book Now
        </a>
      </div>

      <button class="hamburger" onclick="openMenu()">
        <i class="fas fa-bars"></i>
      </button>
    </div>
  </nav>

  <!-- MOBILE MENU -->
  <div id="mob-menu">
    <button class="mob-close" onclick="closeMenu()"><i class="fas fa-times"></i></button>
    <a href="index.php" onclick="closeMenu()">Home</a>
    <a href="fleet.php" onclick="closeMenu()">Fleet</a>
    <a href="services.php" onclick="closeMenu()">Services</a>
    <a href="tours.php" onclick="closeMenu()">Tours</a>
    <a href="contact.php" onclick="closeMenu()">Contact</a>
    <div class="mob-actions">
      <a href="https://wa.me/94741869224" target="_blank" class="btn-g" style="justify-content:center">
        <i class="fab fa-whatsapp"></i>WhatsApp Us
      </a>
      <a href="tel:0752819224" class="btn-o" style="justify-content:center">
        <i class="fas fa-phone"></i>0752 819 224
      </a>
    </div>
  </div>