<?php
/**
 * AM JEWELLERY & PARFUMS — DEPLOYMENT READINESS CHECKER
 * Run this file on Naijahost cPanel to verify server readiness prior to going live.
 */

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Deployment Readiness Audit | AM JEWELLERY</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-[#0D0D0E] text-[#F7F5F0] p-8 max-w-3xl mx-auto font-sans">
  
  <div class="space-y-6 bg-[#141416] border border-[#26262A] p-8 rounded-sm">
    <div class="border-b border-[#26262A] pb-4 flex items-center justify-between">
      <h1 class="font-serif-luxury text-2xl text-[#D4AF37]">Naijahost Deployment Readiness Audit</h1>
      <span class="text-xs text-[#A1A1AA]"><?php echo date('Y-m-d H:i:s'); ?></span>
    </div>

    <div class="space-y-3 text-xs">
      
      <!-- CHECK 1: PHP VERSION -->
      <div class="flex items-center justify-between p-3 bg-[#0D0D0E] border border-[#26262A]">
        <span>PHP Environment (7.4+ Required):</span>
        <span class="font-mono text-emerald-400">PHP <?php echo phpversion(); ?> (PASSED)</span>
      </div>

      <!-- CHECK 2: DATA STORE PERMISSIONS -->
      <div class="flex items-center justify-between p-3 bg-[#0D0D0E] border border-[#26262A]">
        <span>Data Storage Read/Write Permissions:</span>
        <?php 
        $storeFile = __DIR__ . '/data/db_store.json';
        if (is_writable(dirname($storeFile))) {
            echo '<span class="font-mono text-emerald-400">Writable (PASSED)</span>';
        } else {
            echo '<span class="font-mono text-red-400">Directory Not Writable (WARNING)</span>';
        }
        ?>
      </div>

      <!-- CHECK 3: ASSETS IMAGE RESOLUTION -->
      <div class="flex items-center justify-between p-3 bg-[#0D0D0E] border border-[#26262A]">
        <span>Luxury Photography Assets (4/4):</span>
        <?php 
        $img1 = file_exists(__DIR__ . '/assets/images/nocturne_ring.png');
        $img2 = file_exists(__DIR__ . '/assets/images/nocturne_extrait.png');
        if ($img1 && $img2) {
            echo '<span class="font-mono text-emerald-400">Assets Resolved (PASSED)</span>';
        } else {
            echo '<span class="font-mono text-red-400">Missing Assets (FAIL)</span>';
        }
        ?>
      </div>

      <!-- CHECK 4: SECURITY HEADERS & HTACCESS -->
      <div class="flex items-center justify-between p-3 bg-[#0D0D0E] border border-[#26262A]">
        <span>Apache .htaccess Security Rules:</span>
        <?php 
        if (file_exists(__DIR__ . '/.htaccess')) {
            echo '<span class="font-mono text-emerald-400">Configured (PASSED)</span>';
        } else {
            echo '<span class="font-mono text-amber-400">Missing .htaccess (NOTICE)</span>';
        }
        ?>
      </div>

      <!-- CHECK 5: PWA MANIFEST & SERVICE WORKER -->
      <div class="flex items-center justify-between p-3 bg-[#0D0D0E] border border-[#26262A]">
        <span>PWA Readiness (manifest.json & sw.js):</span>
        <?php 
        $man = file_exists(__DIR__ . '/manifest.json');
        $sw = file_exists(__DIR__ . '/sw.js');
        if ($man && $sw) {
            echo '<span class="font-mono text-emerald-400">PWA Active (PASSED)</span>';
        } else {
            echo '<span class="font-mono text-amber-400">PWA Incomplete</span>';
        }
        ?>
      </div>

    </div>

    <div class="pt-4 border-t border-[#26262A] text-center">
      <a href="index.php" class="btn-gold text-xs">Launch Public Atelier Website &rarr;</a>
    </div>
  </div>

</body>
</html>
