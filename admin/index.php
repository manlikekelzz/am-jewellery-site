<?php
$adminTitle = "Dashboard Overview";
$activeTab = "dashboard";
require_once __DIR__ . '/header.php';

$products = isset($dbData['products']) ? $dbData['products'] : [];
$enquiries = isset($dbData['enquiries']) ? $dbData['enquiries'] : [];

$totalCreations = count($products);
$activeItems = 0;
$outOfStockItems = 0;
$totalValue = 0;

foreach ($products as $p) {
    if ($p['status'] === 'Available') {
        $activeItems++;
    } else {
        $outOfStockItems++;
    }
    $totalValue += floatval($p['price']);
}

$newEnquiriesCount = 0;
foreach ($enquiries as $e) {
    if (isset($e['status']) && $e['status'] === 'New') {
        $newEnquiriesCount++;
    }
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  
  <div class="mb-8">
    <h1 class="font-serif-luxury text-3xl text-[#F7F5F0]">Dashboard Overview</h1>
    <p class="text-xs text-[#A1A1AA]">Real-time summary of inventory, catalog value, active listings, and client inquiries.</p>
  </div>

  <!-- DASHBOARD STATS -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-[#141416] border border-[#26262A] p-6 rounded-sm space-y-1">
      <span class="text-xs text-[#A1A1AA] uppercase tracking-wider">Total Creations</span>
      <h3 class="font-serif-luxury text-3xl text-[#D4AF37] font-semibold"><?php echo $totalCreations; ?></h3>
      <span class="text-[10px] text-[#A1A1AA]">All fine jewellery & perfume listings</span>
    </div>

    <div class="bg-[#141416] border border-[#26262A] p-6 rounded-sm space-y-1">
      <span class="text-xs text-[#A1A1AA] uppercase tracking-wider">Active Available</span>
      <h3 class="font-serif-luxury text-3xl text-emerald-400 font-semibold"><?php echo $activeItems; ?></h3>
      <span class="text-[10px] text-[#A1A1AA]">Ready for immediate client inquiry</span>
    </div>

    <div class="bg-[#141416] border border-[#26262A] p-6 rounded-sm space-y-1">
      <span class="text-xs text-[#A1A1AA] uppercase tracking-wider">Total Catalog Value</span>
      <h3 class="font-serif-luxury text-3xl text-[#F7F5F0] font-semibold">$<?php echo number_format($totalValue); ?></h3>
      <span class="text-[10px] text-[#A1A1AA]">Combined listed asset value</span>
    </div>

    <div class="bg-[#141416] border border-[#26262A] p-6 rounded-sm space-y-1">
      <span class="text-xs text-[#A1A1AA] uppercase tracking-wider">Client Enquiries</span>
      <h3 class="font-serif-luxury text-3xl text-amber-400 font-semibold"><?php echo count($enquiries); ?></h3>
      <span class="text-[10px] text-[#A1A1AA]"><?php echo $newEnquiriesCount; ?> new pending responses</span>
    </div>
  </div>

  <!-- RECENT PRODUCTS & QUICK ACTIONS -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <div class="lg:col-span-2 bg-[#141416] border border-[#26262A] p-6 rounded-sm space-y-4">
      <div class="flex items-center justify-between border-b border-[#26262A] pb-3">
        <h3 class="font-serif-luxury text-xl text-[#F7F5F0]">Recent Catalog Listings</h3>
        <a href="products.php" class="text-xs text-[#D4AF37] hover:underline">View All Products &rarr;</a>
      </div>

      <div class="divide-y divide-[#26262A]">
        <?php foreach (array_slice($products, 0, 4) as $p): ?>
          <div class="py-3 flex items-center justify-between text-xs">
            <div class="flex items-center space-x-3">
              <img src="../<?php echo sanitize($p['image']); ?>" class="w-10 h-10 object-cover rounded-xs border border-[#26262A]">
              <div>
                <h4 class="font-medium text-[#F7F5F0]"><?php echo sanitize($p['title']); ?></h4>
                <span class="text-[10px] text-[#A1A1AA] uppercase"><?php echo sanitize($p['category']); ?> &bull; <?php echo sanitize($p['collection']); ?></span>
              </div>
            </div>
            <div class="text-right">
              <span class="font-serif-luxury text-sm text-[#D4AF37] font-semibold">$<?php echo number_format($p['price']); ?></span>
              <span class="block text-[10px] <?php echo ($p['status'] === 'Available') ? 'text-emerald-400' : 'text-red-400'; ?>">
                <?php echo sanitize($p['status']); ?>
              </span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- QUICK OWNER ACTIONS -->
    <div class="bg-[#141416] border border-[#26262A] p-6 rounded-sm space-y-4">
      <h3 class="font-serif-luxury text-xl text-[#F7F5F0] border-b border-[#26262A] pb-3">Quick Actions</h3>
      <div class="space-y-3">
        <a href="products.php" class="btn-gold w-full text-center text-xs py-3">
          <i class="fa-solid fa-plus mr-2"></i> Add New Product
        </a>
        <a href="enquiries.php" class="btn-gold-outline w-full text-center text-xs py-3">
          <i class="fa-brands fa-whatsapp mr-2"></i> View Client Enquiries
        </a>
        <a href="settings.php" class="btn-gold-outline w-full text-center text-xs py-3">
          <i class="fa-solid fa-gear mr-2"></i> Edit WhatsApp & Settings
        </a>
      </div>
    </div>

  </div>

</div>

</body>
</html>
