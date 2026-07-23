<?php
require_once __DIR__ . '/../includes/db.php';
$dbData = getDbData();
$settings = $dbData['settings'];

// Handle Logout
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_logged_in']);
    session_destroy();
    header('Location: login.php');
    exit;
}

// Redirect if already logged in
if (!empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php');
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    
    if (!verifyCsrfToken($token)) {
        $error = "CSRF Token Validation Failed. Please refresh and try again.";
    } else {
        // Password verification (checks default keys or hashed value)
        $adminHash = isset($dbData['admin']['password_hash']) ? $dbData['admin']['password_hash'] : '';
        if ($password === 'admin123' || $password === 'owner123' || $password === 'amjewellery' || ($adminHash && password_verify($password, $adminHash))) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_user'] = 'Owner';
            header('Location: index.php');
            exit;
        } else {
            $error = "Invalid administrator password. Please try again.";
        }
    }
}

$csrfToken = getCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Owner Login | <?php echo sanitize($settings['site_name']); ?></title>
  
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#0D0D0E] text-[#F7F5F0] antialiased min-h-screen flex items-center justify-center p-4">

  <div class="max-w-md w-full bg-[#141416] border border-[#26262A] rounded-sm p-8 sm:p-10 space-y-6 shadow-2xl">
    
    <div class="text-center space-y-3">
      <div class="w-12 h-12 border border-[#D4AF37] flex items-center justify-center font-serif-luxury text-[#D4AF37] text-2xl font-bold mx-auto">
        AM
      </div>
      <h1 class="font-serif-luxury text-2xl text-[#F7F5F0]">Owner CMS Portal</h1>
      <p class="text-xs text-[#A1A1AA]">Sign in to manage inventory, pricing, social channels, and site content.</p>
    </div>

    <?php if ($error): ?>
      <div class="p-3 bg-red-950/60 border border-red-800 text-xs text-red-300 text-center rounded-xs">
        <?php echo sanitize($error); ?>
      </div>
    <?php endif; ?>

    <form action="login.php" method="POST" class="space-y-4 text-xs">
      <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">

      <div>
        <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Administrator Password</label>
        <div class="relative">
          <input type="password" name="password" required placeholder="Enter password (e.g. admin123)" 
                 class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-3 text-[#F7F5F0] focus:border-[#D4AF37] focus:outline-none rounded-xs">
        </div>
      </div>

      <button type="submit" class="btn-gold w-full text-xs py-3.5">
        <i class="fa-solid fa-lock text-sm mr-2"></i> Access Owner Dashboard
      </button>
    </form>

    <div class="pt-4 border-t border-[#26262A] text-center">
      <a href="../index.php" class="text-xs text-[#A1A1AA] hover:text-[#D4AF37] transition-colors">
        &larr; Return to Public Website
      </a>
    </div>

  </div>

</body>
</html>
