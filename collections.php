<?php
$pageTitle = "Collections";
require_once 'includes/header.php';
$products = getProductsCatalog();
?>

<!-- PAGE HEADER -->
<section class="py-16 bg-[#141416] border-b border-[#26262A] text-center px-4">
  <div class="max-w-3xl mx-auto space-y-4">
    <span class="text-xs uppercase tracking-[0.25em] text-[#D4AF37] font-semibold">Curated Atelier Collections</span>
    <h1 class="font-serif-luxury text-4xl sm:text-5xl text-[#F7F5F0] font-light">Explore Distinct Creations</h1>
    <p class="text-xs sm:text-sm text-[#A1A1AA] max-w-xl mx-auto font-light leading-relaxed">
      Discover fine 18K gold jewellery and high-concentration perfume extraits formulated for individual presence.
    </p>
  </div>
</section>

<!-- MAIN CONTENT -->
<section class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
  
  <!-- CATEGORY FILTER BUTTONS -->
  <div class="flex flex-wrap items-center justify-center gap-3 mb-12">
    <button class="filter-btn bg-gold text-black px-5 py-2 text-xs uppercase tracking-widest font-semibold rounded-xs border border-[#D4AF37]" data-filter="all">
      All Creations
    </button>
    <button class="filter-btn text-[#D4AF37] border border-[#D4AF37] px-5 py-2 text-xs uppercase tracking-widest font-semibold rounded-xs hover:bg-[#D4AF37] hover:text-black transition-colors" data-filter="jewellery">
      Fine Jewellery
    </button>
    <button class="filter-btn text-[#D4AF37] border border-[#D4AF37] px-5 py-2 text-xs uppercase tracking-widest font-semibold rounded-xs hover:bg-[#D4AF37] hover:text-black transition-colors" data-filter="perfume">
      Perfume Extraits
    </button>
  </div>

  <!-- PRODUCT GRID -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php foreach ($products as $product): ?>
      <div class="product-card-item bg-[#141416] border border-[#26262A] rounded-sm overflow-hidden flex flex-col justify-between group hover:border-[#D4AF37]/50 transition-all duration-300" data-category="<?php echo $product['category']; ?>">
        
        <!-- IMAGE -->
        <div class="relative h-72 overflow-hidden bg-[#0D0D0E]">
          <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['title']; ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
          <span class="absolute top-3 right-3 bg-[#0D0D0E]/80 backdrop-blur-md px-3 py-1 text-[10px] uppercase tracking-wider text-[#D4AF37] border border-[#D4AF37]/30">
            <?php echo $product['status']; ?>
          </span>
        </div>

        <!-- DETAILS -->
        <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
          <div>
            <span class="text-[10px] uppercase tracking-widest text-[#D4AF37] font-medium"><?php echo $product['collection']; ?></span>
            <h3 class="font-serif-luxury text-2xl text-[#F7F5F0] group-hover:text-[#D4AF37] transition-colors mt-1">
              <a href="product.php?slug=<?php echo $product['slug']; ?>"><?php echo $product['title']; ?></a>
            </h3>
            <p class="text-xs text-[#A1A1AA] mt-2 leading-relaxed"><?php echo $product['specs']; ?></p>
          </div>

          <div class="pt-4 border-t border-[#26262A] flex items-center justify-between">
            <span class="font-serif-luxury text-xl text-[#D4AF37] font-semibold">
              $<?php echo number_format($product['price']); ?>
            </span>
            <a href="<?php echo getWhatsAppUrl($product['title'], $product['category'], $product['price']); ?>" target="_blank" 
               class="btn-gold-outline text-[11px] py-2 px-4">
              <i class="fa-brands fa-whatsapp text-sm mr-1"></i> Inquire
            </a>
          </div>
        </div>

      </div>
    <?php endforeach; ?>
  </div>

  <!-- BESPOKE CUSTOM CALLOUT -->
  <div class="mt-20 p-8 sm:p-12 bg-[#141416] border border-[#26262A] rounded-sm text-center space-y-6 max-w-4xl mx-auto">
    <span class="text-xs uppercase tracking-[0.25em] text-[#D4AF37] font-semibold">Bespoke Atelier Commissions</span>
    <h2 class="font-serif-luxury text-3xl text-[#F7F5F0] font-light">Looking for a Custom Creation?</h2>
    <p class="text-xs text-[#A1A1AA] max-w-xl mx-auto leading-relaxed">
      Whether you require custom ring sizing, bespoke gold alloy selection, or personalized fragrance decanter engraving, our atelier is at your service.
    </p>
    <a href="<?php echo getWhatsAppUrl('Bespoke Custom Inquiry', 'Custom', null); ?>" target="_blank" class="btn-gold">
      <i class="fa-brands fa-whatsapp text-sm mr-2"></i> Inquire for Custom Order
    </a>
  </div>

</section>

<?php require_once 'includes/footer.php'; ?>
