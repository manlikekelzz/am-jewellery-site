<?php
require_once __DIR__ . '/../includes/db.php';

// Enforce session authentication protection across all admin pages
checkAdminAuth();

$dbData = getDbData();
$settings = $dbData['settings'];
$csrfToken = getCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo isset($adminTitle) ? sanitize($adminTitle) : 'Admin Dashboard'; ?> | <?php echo sanitize($settings['site_name']); ?></title>
  
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#0D0D0E] text-[#F7F5F0] antialiased min-h-screen flex flex-col">

  <!-- ADMIN TOP BAR -->
  <header class="bg-[#141416] border-b border-[#26262A] px-4 sm:px-8 py-4 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
      
      <!-- LOGO -->
      <a href="index.php" class="flex items-center space-x-3">
        <div class="w-8 h-8 border border-[#D4AF37] flex items-center justify-center font-serif-luxury text-[#D4AF37] text-lg font-bold">
          AM
        </div>
        <span class="font-serif-luxury text-base sm:text-lg tracking-widest text-[#F7F5F0]">OWNER CMS</span>
      </a>

      <!-- NAVIGATION LINKS -->
      <nav class="hidden md:flex items-center space-x-6 text-xs uppercase tracking-widest font-medium text-[#A1A1AA]">
        <a href="index.php" class="hover:text-[#D4AF37] <?php echo (isset($activeTab) && $activeTab == 'dashboard') ? 'text-[#D4AF37] border-b border-[#D4AF37] pb-1' : ''; ?>">Dashboard</a>
        <a href="products.php" class="hover:text-[#D4AF37] <?php echo (isset($activeTab) && $activeTab == 'products') ? 'text-[#D4AF37] border-b border-[#D4AF37] pb-1' : ''; ?>">Products</a>
        <a href="enquiries.php" class="hover:text-[#D4AF37] <?php echo (isset($activeTab) && $activeTab == 'enquiries') ? 'text-[#D4AF37] border-b border-[#D4AF37] pb-1' : ''; ?>">Enquiries</a>
        <a href="gallery.php" class="hover:text-[#D4AF37] <?php echo (isset($activeTab) && $activeTab == 'gallery') ? 'text-[#D4AF37] border-b border-[#D4AF37] pb-1' : ''; ?>">Gallery</a>
        <a href="settings.php" class="hover:text-[#D4AF37] <?php echo (isset($activeTab) && $activeTab == 'settings') ? 'text-[#D4AF37] border-b border-[#D4AF37] pb-1' : ''; ?>">Site Settings</a>
        <a href="profile.php" class="hover:text-[#D4AF37] <?php echo (isset($activeTab) && $activeTab == 'profile') ? 'text-[#D4AF37] border-b border-[#D4AF37] pb-1' : ''; ?>">Profile</a>
      </nav>

      <!-- RIGHT UTILITIES -->
      <div class="flex items-center space-x-3">
        <a href="../index.php" target="_blank" class="btn-gold-outline py-1.5 px-3 text-[10px]">
          <i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> Live Site
        </a>
        <a href="login.php?logout=1" class="text-xs text-[#A1A1AA] hover:text-red-400 p-1" title="Log Out">
          <i class="fa-solid fa-power-off"></i>
        </a>
      </div>

    </div>

    <!-- MOBILE NAVIGATION MENU -->
    <div class="md:hidden flex items-center justify-around border-t border-[#26262A] mt-3 pt-3 text-[10px] uppercase tracking-widest text-[#A1A1AA]">
      <a href="index.php" class="<?php echo (isset($activeTab) && $activeTab == 'dashboard') ? 'text-[#D4AF37]' : ''; ?>">Dashboard</a>
      <a href="products.php" class="<?php echo (isset($activeTab) && $activeTab == 'products') ? 'text-[#D4AF37]' : ''; ?>">Products</a>
      <a href="enquiries.php" class="<?php echo (isset($activeTab) && $activeTab == 'enquiries') ? 'text-[#D4AF37]' : ''; ?>">Enquiries</a>
      <a href="gallery.php" class="<?php echo (isset($activeTab) && $activeTab == 'gallery') ? 'text-[#D4AF37]' : ''; ?>">Gallery</a>
      <a href="settings.php" class="<?php echo (isset($activeTab) && $activeTab == 'settings') ? 'text-[#D4AF37]' : ''; ?>">Settings</a>
    </div>
  </header>
  <main class="flex-grow">
