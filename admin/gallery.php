<?php
$adminTitle = "Gallery & Featured Content";
$activeTab = "gallery";
require_once __DIR__ . '/header.php';

$notice = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!verifyCsrfToken($token)) {
        $error = "CSRF validation failed.";
    } else {
        $uploadedHero = handleFileUpload('hero_file');
        if ($uploadedHero) {
            $dbData['gallery']['hero_image'] = $uploadedHero;
            saveDbData($dbData);
            $notice = "Homepage hero banner image successfully updated!";
        } elseif (!empty($_POST['hero_url'])) {
            $dbData['gallery']['hero_image'] = sanitize($_POST['hero_url']);
            saveDbData($dbData);
            $notice = "Homepage hero banner image path updated!";
        }
    }
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  
  <?php if ($notice): ?>
    <div class="mb-6 p-4 bg-emerald-950/60 border border-emerald-500 text-xs text-emerald-300 rounded-xs">
      <?php echo sanitize($notice); ?>
    </div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="mb-6 p-4 bg-red-950/60 border border-red-800 text-xs text-red-300 rounded-xs">
      <?php echo sanitize($error); ?>
    </div>
  <?php endif; ?>

  <div class="mb-8">
    <h1 class="font-serif-luxury text-3xl text-[#F7F5F0]">Gallery & Hero Banner Management</h1>
    <p class="text-xs text-[#A1A1AA]">Manage homepage banner images, hero showcases, and editorial gallery spotlights.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    
    <!-- HERO MEDIA SETTINGS -->
    <form action="gallery.php" method="POST" enctype="multipart/form-data" class="bg-[#141416] border border-[#26262A] p-6 rounded-sm space-y-4">
      <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
      
      <h3 class="font-serif-luxury text-xl text-[#F7F5F0]">Homepage Hero Media</h3>
      <p class="text-xs text-[#A1A1AA]">Update the featured hero background image displayed on the homepage.</p>
      
      <div class="space-y-3 text-xs">
        <div>
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Current Hero Image</label>
          <img src="../<?php echo sanitize(isset($dbData['gallery']['hero_image']) ? $dbData['gallery']['hero_image'] : 'assets/images/nocturne_ring.png'); ?>" class="w-full h-32 object-cover rounded-xs border border-[#26262A] mb-2">
        </div>
        <div>
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Upload New Hero Image (JPG/PNG/WEBP)</label>
          <input type="file" name="hero_file" accept="image/*" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2 text-[#A1A1AA] rounded-xs">
        </div>
        <button type="submit" class="btn-gold text-xs py-2 px-4">Update Hero Media</button>
      </div>
    </form>

    <!-- GALLERY SHOWCASE ITEMS -->
    <div class="bg-[#141416] border border-[#26262A] p-6 rounded-sm space-y-4">
      <h3 class="font-serif-luxury text-xl text-[#F7F5F0]">Featured Collection Spotlights</h3>
      <p class="text-xs text-[#A1A1AA]">Active collections featured on the homepage gallery showcase.</p>
      
      <div class="space-y-3 text-xs pt-2">
        <div class="p-3 bg-[#0D0D0E] border border-[#26262A] rounded-xs flex items-center justify-between">
          <span class="font-medium text-[#F7F5F0]">The Nocturne Collection</span>
          <span class="text-emerald-400 text-[10px] uppercase">Active</span>
        </div>
        <div class="p-3 bg-[#0D0D0E] border border-[#26262A] rounded-xs flex items-center justify-between">
          <span class="font-medium text-[#F7F5F0]">The Imperial Radiance Collection</span>
          <span class="text-emerald-400 text-[10px] uppercase">Active</span>
        </div>
        <div class="p-3 bg-[#0D0D0E] border border-[#26262A] rounded-xs flex items-center justify-between">
          <span class="font-medium text-[#F7F5F0]">The Covenant Collection</span>
          <span class="text-emerald-400 text-[10px] uppercase">Active</span>
        </div>
      </div>
    </div>

  </div>

</div>

</body>
</html>
