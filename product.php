<?php
$pageTitle = "Creation Details";
require_once 'includes/header.php';
$products = getProductsCatalog();

$slug = isset($_GET['slug']) ? $_GET['slug'] : 'nocturne-sovereign-ring';
$product = null;

foreach ($products as $p) {
    if ($p['slug'] === $slug) {
        $product = $p;
        break;
    }
}

if (!$product) {
    $product = $products[0];
}

$pageTitle = $product['title'];
?>

<div class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-16">
  
  <!-- PRODUCT STAGE GRID -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
    
    <!-- LEFT GALLERY MEDIA -->
    <div class="space-y-4">
      <div class="border border-[#26262A] rounded-sm overflow-hidden bg-[#141416] h-[480px]">
        <img id="main-product-img" src="<?php echo $product['image']; ?>" alt="<?php echo $product['title']; ?>" class="w-full h-full object-cover">
      </div>

      <div class="grid grid-cols-3 gap-4">
        <button class="border border-[#D4AF37] rounded-sm overflow-hidden h-24 focus:outline-none">
          <img src="<?php echo $product['image']; ?>" class="w-full h-full object-cover">
        </button>
        <button class="border border-[#26262A] rounded-sm overflow-hidden h-24 hover:border-[#D4AF37] focus:outline-none">
          <img src="assets/images/nocturne_extrait.png" class="w-full h-full object-cover opacity-80 hover:opacity-100">
        </button>
        <button class="border border-[#26262A] rounded-sm overflow-hidden h-24 hover:border-[#D4AF37] focus:outline-none">
          <img src="assets/images/imperial_pendant.png" class="w-full h-full object-cover opacity-80 hover:opacity-100">
        </button>
      </div>
    </div>

    <!-- RIGHT SPECIFICATIONS & DIRECT WHATSAPP ACTION -->
    <div class="space-y-6">
      
      <div class="border-b border-[#26262A] pb-4">
        <span class="text-xs uppercase tracking-[0.2em] text-[#D4AF37] font-semibold"><?php echo $product['collection']; ?></span>
        <h1 class="font-serif-luxury text-3xl sm:text-4xl text-[#F7F5F0] font-light mt-1"><?php echo $product['title']; ?></h1>
        <div class="mt-3 flex items-center justify-between">
          <span class="font-serif-luxury text-3xl text-[#D4AF37] font-semibold">$<?php echo number_format($product['price']); ?></span>
          <span class="text-xs bg-emerald-950/60 border border-emerald-800/40 text-emerald-400 px-3 py-1 rounded-xs">
            ✓ Available
          </span>
        </div>
      </div>

      <p class="text-xs sm:text-sm text-[#A1A1AA] leading-relaxed">
        <?php echo $product['description']; ?>
      </p>

      <!-- SPECIFICATION CHIPS -->
      <div class="p-4 bg-[#141416] border border-[#26262A] rounded-sm space-y-2 text-xs">
        <div class="flex justify-between border-b border-[#26262A] pb-2">
          <span class="text-[#A1A1AA]">Material & Specs:</span>
          <span class="text-[#F7F5F0] font-medium"><?php echo $product['specs']; ?></span>
        </div>
        <div class="flex justify-between border-b border-[#26262A] pb-2">
          <span class="text-[#A1A1AA]">Category:</span>
          <span class="text-[#D4AF37] uppercase font-semibold"><?php echo $product['category']; ?></span>
        </div>
        <div class="flex justify-between">
          <span class="text-[#A1A1AA]">Packaging:</span>
          <span class="text-[#F7F5F0]">Velvet Luxury Gift Box Included</span>
        </div>
      </div>

      <!-- TRUST BADGES -->
      <div class="grid grid-cols-2 gap-3 text-xs text-[#A1A1AA]">
        <div class="flex items-center space-x-2 p-3 bg-[#141416] border border-[#26262A] rounded-xs">
          <i class="fa-solid fa-truck-fast text-[#D4AF37]"></i>
          <span>Nationwide Delivery</span>
        </div>
        <div class="flex items-center space-x-2 p-3 bg-[#141416] border border-[#26262A] rounded-xs">
          <i class="fa-solid fa-gift text-[#D4AF37]"></i>
          <span>Ready to Gift</span>
        </div>
        <div class="flex items-center space-x-2 p-3 bg-[#141416] border border-[#26262A] rounded-xs">
          <i class="fa-solid fa-gem text-[#D4AF37]"></i>
          <span>Solid 18K Gold</span>
        </div>
        <div class="flex items-center space-x-2 p-3 bg-[#141416] border border-[#26262A] rounded-xs">
          <i class="fa-solid fa-shield-check text-[#D4AF37]"></i>
          <span>Custom Sizing</span>
        </div>
      </div>

      <!-- WHATSAPP CTA -->
      <div class="space-y-3 pt-2">
        <a href="<?php echo getWhatsAppUrl($product['title'], $product['category'], $product['price']); ?>" target="_blank" 
           class="btn-gold w-full text-center text-sm py-4">
          <i class="fa-brands fa-whatsapp text-lg mr-2"></i> Order / Inquire on WhatsApp
        </a>
        <p class="text-[11px] text-center text-[#A1A1AA]">
          <i class="fa-solid fa-shield-halved text-[#D4AF37] mr-1"></i> Fast response & nationwide delivery across all states in Nigeria.
        </p>
      </div>

    </div>

  </div>

  <!-- DUAL TALISMAN PAIRING MODULE -->
  <?php if (isset($product['paired_product'])): ?>
    <div class="p-8 bg-[#141416] border border-[#D4AF37]/30 rounded-sm space-y-6">
      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-[#26262A] pb-4">
        <div>
          <span class="text-xs uppercase tracking-widest text-[#D4AF37] font-semibold">Dual Concept Pairing</span>
          <h3 class="font-serif-luxury text-2xl text-[#F7F5F0]">Complete Your Set</h3>
        </div>
        <span class="text-xs bg-[#D4AF37]/10 text-[#D4AF37] border border-[#D4AF37]/30 px-3 py-1 rounded-full">
          Sight & Scent Pairing
        </span>
      </div>

      <div class="flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-6">
        <img src="<?php echo $product['paired_product']['image']; ?>" class="w-24 h-24 object-cover rounded-xs border border-[#26262A]">
        <div class="space-y-1 text-center sm:text-left flex-grow">
          <h4 class="font-serif-luxury text-xl text-[#F7F5F0]"><?php echo $product['paired_product']['title']; ?></h4>
          <p class="text-xs text-[#A1A1AA]"><?php echo $product['paired_product']['notes']; ?></p>
          <span class="font-serif-luxury text-lg text-[#D4AF37] font-semibold">$<?php echo number_format($product['paired_product']['price']); ?></span>
        </div>
        <a href="<?php echo getWhatsAppUrl('Dual Set: ' . $product['title'] . ' + ' . $product['paired_product']['title'], 'Dual Set', $product['price'] + $product['paired_product']['price']); ?>" 
           target="_blank" class="btn-gold-outline text-xs whitespace-nowrap">
          <i class="fa-brands fa-whatsapp text-sm mr-1"></i> Order Pair Set
        </a>
      </div>
    </div>
  <?php endif; ?>

</div>

<!-- STICKY MOBILE CONVERSION BAR -->
<div class="sm:hidden fixed bottom-0 left-0 right-0 z-50 bg-[#141416] border-t border-[#26262A] p-3 flex items-center justify-between">
  <div>
    <span class="text-[10px] text-[#A1A1AA] uppercase">Price</span>
    <span class="block font-serif-luxury text-lg text-[#D4AF37] font-semibold">$<?php echo number_format($product['price']); ?></span>
  </div>
  <a href="<?php echo getWhatsAppUrl($product['title'], $product['category'], $product['price']); ?>" target="_blank" class="btn-gold text-xs py-2.5 px-6">
    <i class="fa-brands fa-whatsapp text-sm mr-1"></i> Order WhatsApp
  </a>
</div>

<?php require_once 'includes/footer.php'; ?>
