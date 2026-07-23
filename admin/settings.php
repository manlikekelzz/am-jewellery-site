<?php
$adminTitle = "Site Settings & Branding";
$activeTab = "settings";
require_once __DIR__ . '/header.php';

$notice = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!verifyCsrfToken($token)) {
        $error = "CSRF validation failed.";
    } else {
        $dbData['settings']['site_name'] = sanitize($_POST['site_name']);
        $dbData['settings']['site_slogan'] = sanitize($_POST['site_slogan']);
        $dbData['settings']['whatsapp_phone'] = sanitize($_POST['whatsapp_phone']);
        $dbData['settings']['instagram_handle'] = sanitize($_POST['instagram_handle']);
        $dbData['settings']['snapchat_handle'] = sanitize($_POST['snapchat_handle']);
        $dbData['settings']['currency'] = sanitize($_POST['currency']);
        $dbData['settings']['seo_title'] = sanitize($_POST['seo_title']);
        $dbData['settings']['seo_description'] = sanitize($_POST['seo_description']);
        
        saveDbData($dbData);
        $settings = $dbData['settings'];
        $notice = "Site settings and WhatsApp number successfully updated across the site!";
    }
}
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  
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
    <h1 class="font-serif-luxury text-3xl text-[#F7F5F0]">Site Settings & Business Details</h1>
    <p class="text-xs text-[#A1A1AA]">Manage your WhatsApp phone number, social handles, branding, and SEO details without touching code.</p>
  </div>

  <form action="settings.php" method="POST" class="bg-[#141416] border border-[#26262A] p-8 rounded-sm space-y-6 text-xs">
    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">

    <!-- BRANDING & BUSINESS -->
    <div class="space-y-4">
      <h3 class="font-serif-luxury text-xl text-[#F7F5F0] border-b border-[#26262A] pb-2">Business Details & Branding</h3>
      
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Business / Brand Name</label>
          <input type="text" name="site_name" value="<?php echo sanitize($settings['site_name']); ?>" required class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] rounded-xs">
        </div>

        <div>
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Master Slogan / Tagline</label>
          <input type="text" name="site_slogan" value="<?php echo sanitize($settings['site_slogan']); ?>" required class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] rounded-xs">
        </div>
      </div>
    </div>

    <!-- CONCIERGE & SOCIAL -->
    <div class="space-y-4 pt-4">
      <h3 class="font-serif-luxury text-xl text-[#F7F5F0] border-b border-[#26262A] pb-2">WhatsApp & Social Channels</h3>
      
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-[#D4AF37] uppercase tracking-wider mb-1"><i class="fa-brands fa-whatsapp mr-1"></i> WhatsApp Phone Number</label>
          <input type="text" name="whatsapp_phone" value="<?php echo sanitize($settings['whatsapp_phone']); ?>" required placeholder="e.g. 2348000000000" class="w-full bg-[#0D0D0E] border border-[#D4AF37]/50 px-4 py-2.5 text-[#F7F5F0] font-mono rounded-xs">
          <span class="text-[10px] text-[#A1A1AA] mt-1 block">Include country code without '+' sign.</span>
        </div>

        <div>
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1"><i class="fa-brands fa-instagram mr-1"></i> Instagram Handle</label>
          <input type="text" name="instagram_handle" value="<?php echo sanitize($settings['instagram_handle']); ?>" required class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] rounded-xs">
        </div>

        <div>
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1"><i class="fa-brands fa-snapchat mr-1"></i> Snapchat Handle</label>
          <input type="text" name="snapchat_handle" value="<?php echo sanitize($settings['snapchat_handle']); ?>" required class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] rounded-xs">
        </div>
      </div>
    </div>

    <!-- CURRENCY & SEO -->
    <div class="space-y-4 pt-4">
      <h3 class="font-serif-luxury text-xl text-[#F7F5F0] border-b border-[#26262A] pb-2">Currency & SEO Parameters</h3>
      
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Currency Symbol</label>
          <input type="text" name="currency" value="<?php echo sanitize($settings['currency']); ?>" required class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] rounded-xs">
        </div>

        <div class="sm:col-span-2">
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">SEO Title Tag</label>
          <input type="text" name="seo_title" value="<?php echo sanitize($settings['seo_title']); ?>" required class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] rounded-xs">
        </div>
      </div>

      <div>
        <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Meta Description</label>
        <textarea name="seo_description" rows="2" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] rounded-xs"><?php echo sanitize($settings['seo_description']); ?></textarea>
      </div>
    </div>

    <div class="pt-4 border-t border-[#26262A] flex justify-end">
      <button type="submit" class="btn-gold text-xs px-8 py-3">
        Save All Settings
      </button>
    </div>

  </form>

</div>

</body>
</html>
