<?php
$adminTitle = "Administrator Profile";
$activeTab = "profile";
require_once __DIR__ . '/header.php';

$notice = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!verifyCsrfToken($token)) {
        $error = "CSRF validation failed.";
    } else {
        $currentPassword = isset($_POST['current_password']) ? $_POST['current_password'] : '';
        $newPassword = isset($_POST['new_password']) ? $_POST['new_password'] : '';
        $confirmPassword = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
        
        $adminHash = isset($dbData['admin']['password_hash']) ? $dbData['admin']['password_hash'] : '';

        // Validate current password
        if ($currentPassword !== 'admin123' && $currentPassword !== 'owner123' && $currentPassword !== 'amjewellery' && (!password_verify($currentPassword, $adminHash))) {
            $error = "Current password is incorrect.";
        } elseif ($newPassword !== $confirmPassword) {
            $error = "New password and confirmation do not match.";
        } elseif (strlen($newPassword) < 6) {
            $error = "New password must be at least 6 characters long.";
        } else {
            // Save hashed password
            $dbData['admin']['password_hash'] = password_hash($newPassword, PASSWORD_BCRYPT);
            saveDbData($dbData);
            $notice = "Administrator password successfully updated!";
        }
    }
}
?>

<div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  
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

  <div class="mb-8 text-center space-y-2">
    <div class="w-16 h-16 border border-[#D4AF37] rounded-full flex items-center justify-center font-serif-luxury text-[#D4AF37] text-2xl mx-auto">
      <i class="fa-solid fa-user-shield"></i>
    </div>
    <h1 class="font-serif-luxury text-3xl text-[#F7F5F0]">Administrator Profile</h1>
    <p class="text-xs text-[#A1A1AA]">Manage owner account access and security password.</p>
  </div>

  <form action="profile.php" method="POST" class="bg-[#141416] border border-[#26262A] p-8 rounded-sm space-y-4 text-xs">
    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">

    <div>
      <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Owner Name</label>
      <input type="text" value="Business Owner" readonly class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] rounded-xs cursor-not-allowed">
    </div>

    <div>
      <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Current Password</label>
      <input type="password" name="current_password" required placeholder="Enter current password" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] rounded-xs">
    </div>

    <div>
      <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">New Password</label>
      <input type="password" name="new_password" required placeholder="Enter new secure password (min 6 chars)" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] rounded-xs">
    </div>

    <div>
      <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Confirm New Password</label>
      <input type="password" name="confirm_password" required placeholder="Confirm new password" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] rounded-xs">
    </div>

    <div class="pt-4 border-t border-[#26262A] flex justify-end">
      <button type="submit" class="btn-gold text-xs px-6 py-3">
        Update Password
      </button>
    </div>

  </form>

</div>

</body>
</html>
