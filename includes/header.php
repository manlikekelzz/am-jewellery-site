<?php
require_once __DIR__ . '/../config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo isset($pageTitle) ? $pageTitle . ' — ' . SITE_NAME : SITE_NAME . ' — Quality Jewellery, Watches & Perfumes in Nigeria'; ?></title>
  <meta name="description" content="AM Jewellery & Perfumes: Premium quality fine jewellery, luxury watches, and long-lasting perfumes starting from ₦8,500. Delivered nationwide across Nigeria via WhatsApp.">
  <meta name="theme-color" content="#C8A45A">

  <link rel="manifest" href="manifest.json">
  <link rel="apple-touch-icon" href="assets/images/imperial_pendant.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-theme-main text-theme-primary antialiased flex flex-col min-h-screen">

  <!-- TOP ANNOUNCEMENT BAR (AFFORDABILITY FIRST) -->
  <div class="bg-theme-secondary border-b border-theme py-2 text-center text-[11px] sm:text-xs tracking-wider text-theme-gold font-medium px-4">
    <i class="fa-solid fa-tag mr-1" aria-hidden="true"></i> Affordable Luxury From ₦8,500 &bull; <i class="fa-solid fa-gem mr-1" aria-hidden="true"></i> Premium Quality &bull; <i class="fa-solid fa-truck-fast mr-1" aria-hidden="true"></i> Fast Nationwide Delivery Across Nigeria &bull; <i class="fa-brands fa-whatsapp mr-1" aria-hidden="true"></i> Instant WhatsApp Ordering
  </div>

  <!-- NAVIGATION HEADER -->
  <header class="sticky top-0 z-50 bg-theme-main/95 backdrop-blur-md border-b border-theme transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
      
      <!-- LOGO -->
      <a href="index.php" class="flex items-center space-x-3 group" aria-label="AM Jewellery & Perfumes Home Page">
        <div class="w-9 h-9 border border-theme-gold flex items-center justify-center font-serif-luxury text-theme-gold text-xl font-bold tracking-tighter rounded-xs group-hover:bg-theme-gold group-hover:text-white transition-colors">
          AM
        </div>
        <div class="flex flex-col">
          <span class="font-serif-luxury text-lg tracking-widest text-theme-primary font-semibold">AM JEWELLERY</span>
          <span class="text-[9px] tracking-[0.2em] text-theme-gold uppercase">& PERFUMES</span>
        </div>
      </a>

      <!-- MAIN NAVIGATION MENU -->
      <nav class="hidden lg:flex items-center space-x-6 text-xs tracking-widest uppercase font-medium text-theme-secondary" aria-label="Main Navigation">
        <a href="index.php" class="hover:text-theme-blush transition-colors">Home</a>
        <a href="jewellery.php" class="hover:text-theme-blush transition-colors">Jewellery</a>
        <a href="watches.php" class="hover:text-theme-blush transition-colors">Watches</a>
        <a href="perfumes.php" class="hover:text-theme-blush transition-colors">Perfumes</a>
        <a href="collections.php" class="hover:text-theme-blush transition-colors">Collections</a>
        <a href="blog.php" class="hover:text-theme-blush transition-colors">Blog</a>
        <a href="about.php" class="hover:text-theme-blush transition-colors">About</a>
        <a href="contact.php" class="hover:text-theme-blush transition-colors">Contact</a>
      </nav>

      <!-- HEADER CONTROLS -->
      <div class="flex items-center space-x-3">
        <!-- THEME SWITCHER -->
        <button id="theme-toggle-btn" aria-label="Toggle Dark/Light Luxury Theme" class="px-3 py-1.5 border border-theme rounded-full text-xs text-theme-primary hover:border-theme-blush transition-colors flex items-center shadow-xs">
          <i class="fa-solid fa-moon text-indigo-400 mr-1.5" aria-hidden="true"></i> Midnight
        </button>

        <!-- WHATSAPP FAST ORDER CTA -->
        <a href="<?php echo getWhatsAppUrl(); ?>" target="_blank" aria-label="Chat with AM Jewellery on WhatsApp" class="btn-gold hidden sm:flex items-center space-x-2">
          <i class="fa-brands fa-whatsapp text-sm" aria-hidden="true"></i>
          <span>Chat on WhatsApp</span>
        </a>
      </div>
    </div>
  </header>

  <main class="flex-grow">
