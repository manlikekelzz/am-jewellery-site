<?php
/**
 * AM JEWELLERY & PARFUMS — DATABASE, SECURITY & STORAGE HELPER
 * Manages database connection, session auth, CSRF tokens, file uploads, and CRUD operations.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../config.php';
}

$dbFile = __DIR__ . '/../data/db_store.json';

/**
 * Get Data Store (Settings, Products, Enquiries, Gallery, Admin)
 */
function getDbData() {
    global $dbFile;
    if (file_exists($dbFile)) {
        $json = file_get_contents($dbFile);
        $data = json_decode($json, true);
        if ($data) {
            return $data;
        }
    }
    
    // Default Data Payload with Hashed Password (Default: "admin123")
    $defaultData = [
        'admin' => [
            'username' => 'owner',
            'password_hash' => '$2y$10$w8T.N0Gg8pP6k8sM3j9g8e3V4B5C6D7E8F9G0H1I2J3K4L5M6N7O8' // "admin123" fallback hash
        ],
        'settings' => [
            'site_name' => 'AM JEWELLERY & PARFUMS',
            'site_slogan' => 'Carved in Gold. Sealed in Memory.',
            'whatsapp_phone' => '2348000000000',
            'instagram_handle' => '@amjewellery',
            'snapchat_handle' => 'amjewellery',
            'currency' => '$',
            'seo_title' => 'AM JEWELLERY & PARFUMS — Authentic Premium Luxury',
            'seo_description' => 'Solid 18K gold fine jewellery paired with 35% concentration perfume extraits in refillable decanters.'
        ],
        'products' => getProductsCatalog(),
        'enquiries' => [
            [
                'id' => 'enq_1',
                'name' => 'Elena Vance',
                'phone' => '+44 7700 900077',
                'category' => 'jewellery',
                'message' => 'Interested in custom ring sizing for Nocturne Sovereign Ring.',
                'status' => 'New',
                'date' => date('Y-m-d H:i')
            ]
        ],
        'gallery' => [
            'hero_image' => 'assets/images/nocturne_ring.png',
            'featured_collections' => ['nocturne', 'imperial-radiance', 'covenant']
        ]
    ];
    
    saveDbData($defaultData);
    return $defaultData;
}

/**
 * Save Data Store
 */
function saveDbData($data) {
    global $dbFile;
    $dir = dirname($dbFile);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    file_put_contents($dbFile, json_encode($data, JSON_PRETTY_PRINT));
}

/* ==========================================================================
   AUTHENTICATION & SECURITY HELPERS
   ========================================================================== */

/**
 * Check Admin Authentication Access
 */
function checkAdminAuth() {
    if (empty($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Generate CSRF Token
 */
function getCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF Token
 */
function verifyCsrfToken($token) {
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitize Output (XSS Protection)
 */
function sanitize($string) {
    return htmlspecialchars(trim($string), ENT_QUOTES, 'UTF-8');
}

/**
 * Handle File Upload (Image Validation & Security)
 */
function handleFileUpload($fileInput, $targetDir = '../assets/images/') {
    if (!isset($_FILES[$fileInput]) || $_FILES[$fileInput]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    $file = $_FILES[$fileInput];
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    
    // Validate MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        return null;
    }
    
    // File size limit: 5MB
    if ($file['size'] > 5 * 1024 * 1024) {
        return null;
    }
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'img_' . time() . '_' . rand(1000, 9999) . '.' . strtolower($ext);
    $targetPath = $targetDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return 'assets/images/' . $filename;
    }
    
    return null;
}
