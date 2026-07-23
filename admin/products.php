<?php
$adminTitle = "Product Management";
$activeTab = "products";
require_once __DIR__ . '/header.php';

$products = isset($dbData['products']) ? $dbData['products'] : [];
$notice = "";
$error = "";

// Handle Actions (Add, Edit, Delete, Toggle Status)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    
    if (!verifyCsrfToken($token)) {
        $error = "CSRF validation failed. Refresh and try again.";
    } else {
        $action = $_POST['action'];

        if ($action === 'add') {
            $uploadedImage = handleFileUpload('image_file');
            $imagePath = $uploadedImage ? $uploadedImage : (!empty($_POST['image_url']) ? sanitize($_POST['image_url']) : 'assets/images/nocturne_ring.png');

            $newProd = [
                'id' => 'prod_' . time(),
                'title' => sanitize($_POST['title']),
                'slug' => strtolower(str_replace(' ', '-', sanitize($_POST['title']))),
                'category' => sanitize($_POST['category']),
                'collection' => sanitize($_POST['collection']),
                'price' => floatval($_POST['price']),
                'status' => sanitize($_POST['status']),
                'image' => $imagePath,
                'specs' => sanitize($_POST['specs']),
                'description' => sanitize($_POST['description'])
            ];
            $products[] = $newProd;
            $dbData['products'] = array_values($products);
            saveDbData($dbData);
            $notice = "Product successfully created!";
        } elseif ($action === 'edit') {
            $idToEdit = $_POST['product_id'];
            $uploadedImage = handleFileUpload('image_file');
            
            foreach ($products as &$p) {
                if ($p['id'] === $idToEdit) {
                    $p['title'] = sanitize($_POST['title']);
                    $p['category'] = sanitize($_POST['category']);
                    $p['collection'] = sanitize($_POST['collection']);
                    $p['price'] = floatval($_POST['price']);
                    $p['status'] = sanitize($_POST['status']);
                    $p['specs'] = sanitize($_POST['specs']);
                    $p['description'] = sanitize($_POST['description']);
                    if ($uploadedImage) {
                        $p['image'] = $uploadedImage;
                    }
                    break;
                }
            }
            $dbData['products'] = array_values($products);
            saveDbData($dbData);
            $notice = "Product details successfully updated!";
        } elseif ($action === 'delete') {
            $idToDelete = $_POST['product_id'];
            $products = array_filter($products, function($p) use ($idToDelete) {
                return $p['id'] !== $idToDelete;
            });
            $dbData['products'] = array_values($products);
            saveDbData($dbData);
            $notice = "Product successfully deleted.";
        } elseif ($action === 'toggle_status') {
            $idToToggle = $_POST['product_id'];
            foreach ($products as &$p) {
                if ($p['id'] === $idToToggle) {
                    $p['status'] = ($p['status'] === 'Available') ? 'Sold Out' : 'Available';
                }
            }
            $dbData['products'] = array_values($products);
            saveDbData($dbData);
            $notice = "Product availability status updated.";
        }
    }
}

// Refresh list
$products = isset($dbData['products']) ? $dbData['products'] : [];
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

  <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
    <div>
      <h1 class="font-serif-luxury text-3xl text-[#F7F5F0]">Product Management (CRUD)</h1>
      <p class="text-xs text-[#A1A1AA]">Create, edit, delete, upload images, and toggle availability for fine jewellery & perfumes.</p>
    </div>
    <button id="open-add-modal-btn" class="btn-gold text-xs">
      <i class="fa-solid fa-plus mr-2"></i> Add New Product
    </button>
  </div>

  <!-- PRODUCTS TABLE -->
  <div class="bg-[#141416] border border-[#26262A] rounded-sm overflow-x-auto">
    <table class="w-full text-left border-collapse text-xs">
      <thead>
        <tr class="bg-[#0D0D0E] border-b border-[#26262A] text-[#A1A1AA] uppercase tracking-wider text-[10px]">
          <th class="py-4 px-6">Image</th>
          <th class="py-4 px-6">Title</th>
          <th class="py-4 px-6">Category</th>
          <th class="py-4 px-6">Collection</th>
          <th class="py-4 px-6">Price ($USD)</th>
          <th class="py-4 px-6">Availability</th>
          <th class="py-4 px-6 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-[#26262A]">
        <?php foreach ($products as $p): ?>
          <tr class="hover:bg-[#0D0D0E]/50 transition-colors">
            <td class="py-3 px-6">
              <img src="../<?php echo sanitize($p['image']); ?>" class="w-12 h-12 object-cover rounded-xs border border-[#26262A]">
            </td>
            <td class="py-3 px-6 font-medium text-[#F7F5F0]">
              <?php echo sanitize($p['title']); ?>
            </td>
            <td class="py-3 px-6 text-[#A1A1AA] uppercase tracking-wider text-[10px]">
              <?php echo sanitize($p['category']); ?>
            </td>
            <td class="py-3 px-6 text-[#A1A1AA]">
              <?php echo sanitize($p['collection']); ?>
            </td>
            <td class="py-3 px-6 text-[#D4AF37] font-semibold font-serif-luxury text-sm">
              $<?php echo number_format($p['price']); ?>
            </td>
            <td class="py-3 px-6">
              <span class="status-badge text-xs px-2.5 py-1 rounded-xs <?php echo ($p['status'] === 'Available') ? 'bg-emerald-900/40 text-emerald-400 border border-emerald-800/40' : 'bg-red-900/40 text-red-400 border border-red-800/40'; ?>">
                <?php echo sanitize($p['status']); ?>
              </span>
            </td>
            <td class="py-3 px-6 text-right space-x-2">
              <form action="products.php" method="POST" class="inline">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                <input type="hidden" name="action" value="toggle_status">
                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                <button type="submit" class="text-xs text-[#A1A1AA] hover:text-[#D4AF37]">
                  <?php echo ($p['status'] === 'Available') ? 'Mark Sold' : 'Mark Available'; ?>
                </button>
              </form>
              <form action="products.php" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                <button type="submit" class="text-xs text-red-400 hover:underline">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</div>

<!-- ADD PRODUCT MODAL -->
<div id="add-product-modal" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
  <div class="bg-[#141416] border border-[#D4AF37]/50 max-w-xl w-full p-8 rounded-sm space-y-6 relative max-h-[90vh] overflow-y-auto">
    
    <div class="flex items-center justify-between border-b border-[#26262A] pb-4">
      <h3 class="font-serif-luxury text-2xl text-[#F7F5F0]">Add New Creation</h3>
      <button id="close-add-modal-btn" class="text-[#A1A1AA] hover:text-[#F7F5F0] text-xl">&times;</button>
    </div>

    <form action="products.php" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
      <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
      <input type="hidden" name="action" value="add">

      <div>
        <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Creation Title</label>
        <input type="text" name="title" required placeholder="e.g. Imperial Gold Ring" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] focus:border-[#D4AF37] focus:outline-none rounded-xs">
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Category</label>
          <select name="category" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] focus:border-[#D4AF37] focus:outline-none rounded-xs">
            <option value="jewellery">Fine Jewellery</option>
            <option value="perfume">Perfume Extrait</option>
            <option value="dual-set">Dual-Talisman Set</option>
          </select>
        </div>

        <div>
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Price ($USD)</label>
          <input type="number" name="price" required placeholder="12500" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] focus:border-[#D4AF37] focus:outline-none rounded-xs">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Collection</label>
          <input type="text" name="collection" required placeholder="Nocturne Collection" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] focus:border-[#D4AF37] focus:outline-none rounded-xs">
        </div>

        <div>
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Availability Status</label>
          <select name="status" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] focus:border-[#D4AF37] focus:outline-none rounded-xs">
            <option value="Available">Available</option>
            <option value="Sold Out">Sold Out</option>
            <option value="Pre-Order">Pre-Order</option>
          </select>
        </div>
      </div>

      <div>
        <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Material & Specs</label>
        <input type="text" name="specs" placeholder="18K Imperial Gold | 14.2g Weight" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] focus:border-[#D4AF37] focus:outline-none rounded-xs">
      </div>

      <div>
        <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Upload Image File (JPG/PNG/WEBP)</label>
        <input type="file" name="image_file" accept="image/*" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2 text-[#A1A1AA] rounded-xs">
      </div>

      <div>
        <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Description</label>
        <textarea name="description" rows="3" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] focus:border-[#D4AF37] focus:outline-none rounded-xs"></textarea>
      </div>

      <div class="pt-4 flex justify-end space-x-3">
        <button type="submit" class="btn-gold text-xs py-2 px-6">Save Creation</button>
      </div>
    </form>

  </div>
</div>

<script src="../assets/js/admin.js"></script>
</body>
</html>
