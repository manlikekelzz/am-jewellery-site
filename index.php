<?php
$pageTitle = "Home — Beautiful Jewellery for Every Moment";
require_once 'includes/header.php';
$products = getProductsCatalog();

$featuredMain = $products[0];
$trendingSide = array_slice($products, 1, 4);
$newArrivals = array_filter($products, function($p) { return !empty($p['is_new']); });
$bestSellers = array_filter($products, function($p) { return !empty($p['is_bestseller']); });
?>

<!-- 1. HERO SECTION -->
<section class="relative bg-theme-main border-b border-theme pt-4 pb-8 lg:pt-8 lg:pb-10 px-4 sm:px-6 lg:px-8 transition-colors">
  <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
    
    <div class="lg:col-span-6 space-y-3 order-1 lg:order-2">
      <div class="relative bg-theme-card border border-theme rounded-sm overflow-hidden shadow-md h-[270px] sm:h-[340px] lg:h-[370px]">
        <div id="hero-carousel-track" class="relative w-full h-full" aria-label="Hero Products Carousel">
          
          <div class="hero-slide absolute inset-0 opacity-100 transition-opacity duration-700 ease-in-out flex flex-col">
            <img src="assets/images/imperial_pendant.png" alt="Imperial Radiance Pendant Necklace" class="w-full h-[74%] object-cover">
            <div class="p-3 sm:p-3.5 bg-theme-card border-t border-theme flex items-center justify-between">
              <div>
                <span class="text-[9px] sm:text-[10px] uppercase text-theme-gold tracking-wider font-semibold">💎 Fine Necklaces</span>
                <h4 class="font-serif-luxury text-base sm:text-lg text-theme-primary">Imperial Radiance Pendant</h4>
              </div>
              <div class="text-right">
                <span class="font-serif-luxury text-sm sm:text-base text-theme-gold font-semibold">₦28,000</span>
                <a href="<?php echo getWhatsAppUrl('Imperial Radiance Pendant', 'Necklaces', 28000); ?>" target="_blank" class="block text-[10px] sm:text-[11px] text-theme-blush hover:underline font-medium">
                  <i class="fa-brands fa-whatsapp mr-1" aria-hidden="true"></i> Order
                </a>
              </div>
            </div>
          </div>

          <div class="hero-slide absolute inset-0 opacity-0 transition-opacity duration-700 ease-in-out flex flex-col">
            <img src="assets/images/imperial_watch.png" alt="Imperial Gold Chronograph Watch" class="w-full h-[74%] object-cover">
            <div class="p-3 sm:p-3.5 bg-theme-card border-t border-theme flex items-center justify-between">
              <div>
                <span class="text-[9px] sm:text-[10px] uppercase text-theme-gold tracking-wider font-semibold">⌚ Luxury Watch</span>
                <h4 class="font-serif-luxury text-base sm:text-lg text-theme-primary">Imperial Gold Chronograph Watch</h4>
              </div>
              <div class="text-right">
                <span class="font-serif-luxury text-sm sm:text-base text-theme-gold font-semibold">₦35,000</span>
                <a href="<?php echo getWhatsAppUrl('Imperial Gold Chronograph Watch', 'Watches', 35000); ?>" target="_blank" class="block text-[10px] sm:text-[11px] text-theme-blush hover:underline font-medium">
                  <i class="fa-brands fa-whatsapp mr-1" aria-hidden="true"></i> Order
                </a>
              </div>
            </div>
          </div>

          <div class="hero-slide absolute inset-0 opacity-0 transition-opacity duration-700 ease-in-out flex flex-col">
            <img src="assets/images/gold_earrings.png" alt="Gold Crystal Drop Earrings" class="w-full h-[74%] object-cover">
            <div class="p-3 sm:p-3.5 bg-theme-card border-t border-theme flex items-center justify-between">
              <div>
                <span class="text-[9px] sm:text-[10px] uppercase text-theme-gold tracking-wider font-semibold">✨ Fine Earrings</span>
                <h4 class="font-serif-luxury text-base sm:text-lg text-theme-primary">Gold Crystal Drop Earrings</h4>
              </div>
              <div class="text-right">
                <span class="font-serif-luxury text-sm sm:text-base text-theme-gold font-semibold">₦8,500</span>
                <a href="<?php echo getWhatsAppUrl('Gold Crystal Drop Earrings', 'Earrings', 8500); ?>" target="_blank" class="block text-[10px] sm:text-[11px] text-theme-blush hover:underline font-medium">
                  <i class="fa-brands fa-whatsapp mr-1" aria-hidden="true"></i> Order
                </a>
              </div>
            </div>
          </div>

          <div class="hero-slide absolute inset-0 opacity-0 transition-opacity duration-700 ease-in-out flex flex-col">
            <img src="assets/images/nocturne_extrait.png" alt="Nocturne Extrait 50ml" class="w-full h-[74%] object-cover">
            <div class="p-3 sm:p-3.5 bg-theme-card border-t border-theme flex items-center justify-between">
              <div>
                <span class="text-[9px] sm:text-[10px] uppercase text-theme-gold tracking-wider font-semibold">🌸 Long-Lasting Perfume</span>
                <h4 class="font-serif-luxury text-base sm:text-lg text-theme-primary">Nocturne Extrait 50ml</h4>
              </div>
              <div class="text-right">
                <span class="font-serif-luxury text-sm sm:text-base text-theme-gold font-semibold">₦18,500</span>
                <a href="<?php echo getWhatsAppUrl('Nocturne Extrait 50ml', 'Perfumes', 18500); ?>" target="_blank" class="block text-[10px] sm:text-[11px] text-theme-blush hover:underline font-medium">
                  <i class="fa-brands fa-whatsapp mr-1" aria-hidden="true"></i> Order
                </a>
              </div>
            </div>
          </div>

        </div>

        <button id="hero-prev-btn" aria-label="Previous Featured Product" class="absolute left-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-theme-card/90 border border-theme text-theme-primary hover:text-theme-blush flex items-center justify-center transition-colors shadow-sm z-10">
          <i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i>
        </button>
        <button id="hero-next-btn" aria-label="Next Featured Product" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-theme-card/90 border border-theme text-theme-primary hover:text-theme-blush flex items-center justify-center transition-colors shadow-sm z-10">
          <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
        </button>
      </div>

      <div id="hero-thumb-strip" class="flex items-center space-x-2.5 overflow-x-auto scrollbar-none pb-0.5 pt-0.5">
        <button data-index="0" aria-label="View Necklace details" class="hero-thumb-card active border-2 border-theme-gold scale-105 opacity-100 transition-all duration-300 bg-theme-card p-1.5 rounded-xs flex items-center space-x-2 min-w-[125px] flex-1 text-left focus:outline-none shadow-xs">
          <img src="assets/images/imperial_pendant.png" alt="Necklace Thumbnail" class="w-8 h-8 sm:w-9 sm:h-9 object-cover rounded-xs border border-theme flex-shrink-0">
          <div class="overflow-hidden">
            <h5 class="text-[10px] font-medium text-theme-primary truncate">1. Necklace</h5>
            <span class="text-[10px] text-theme-gold font-serif-luxury font-semibold">₦28,000</span>
          </div>
        </button>

        <button data-index="1" aria-label="View Watch details" class="hero-thumb-card border border-theme opacity-60 scale-100 hover:opacity-100 transition-all duration-300 bg-theme-card p-1.5 rounded-xs flex items-center space-x-2 min-w-[125px] flex-1 text-left focus:outline-none shadow-xs">
          <img src="assets/images/imperial_watch.png" alt="Watch Thumbnail" class="w-8 h-8 sm:w-9 sm:h-9 object-cover rounded-xs border border-theme flex-shrink-0">
          <div class="overflow-hidden">
            <h5 class="text-[10px] font-medium text-theme-primary truncate">2. Watch</h5>
            <span class="text-[10px] text-theme-gold font-serif-luxury font-semibold">₦35,000</span>
          </div>
        </button>

        <button data-index="2" aria-label="View Earrings details" class="hero-thumb-card border border-theme opacity-60 scale-100 hover:opacity-100 transition-all duration-300 bg-theme-card p-1.5 rounded-xs flex items-center space-x-2 min-w-[125px] flex-1 text-left focus:outline-none shadow-xs">
          <img src="assets/images/gold_earrings.png" alt="Earrings Thumbnail" class="w-8 h-8 sm:w-9 sm:h-9 object-cover rounded-xs border border-theme flex-shrink-0">
          <div class="overflow-hidden">
            <h5 class="text-[10px] font-medium text-theme-primary truncate">3. Earrings</h5>
            <span class="text-[10px] text-theme-gold font-serif-luxury font-semibold">₦8,500</span>
          </div>
        </button>

        <button data-index="3" aria-label="View Perfume details" class="hero-thumb-card border border-theme opacity-60 scale-100 hover:opacity-100 transition-all duration-300 bg-theme-card p-1.5 rounded-xs flex items-center space-x-2 min-w-[125px] flex-1 text-left focus:outline-none shadow-xs">
          <img src="assets/images/nocturne_extrait.png" alt="Perfume Thumbnail" class="w-8 h-8 sm:w-9 sm:h-9 object-cover rounded-xs border border-theme flex-shrink-0">
          <div class="overflow-hidden">
            <h5 class="text-[10px] font-medium text-theme-primary truncate">4. Perfume</h5>
            <span class="text-[10px] text-theme-gold font-serif-luxury font-semibold">₦18,500</span>
          </div>
        </button>
      </div>

    </div>

    <div class="lg:col-span-6 space-y-4 text-center lg:text-left order-2 lg:order-1">
      <div class="inline-flex items-center space-x-2 px-3 py-1 border border-theme-blush bg-theme-card rounded-full text-[10px] sm:text-[11px] tracking-wider text-theme-blush font-medium shadow-xs">
        <i class="fa-solid fa-sparkles" aria-hidden="true"></i>
        <span>Affordable Luxury &bull; Premium Style, Fair Prices</span>
      </div>

      <h1 class="font-serif-luxury text-3xl sm:text-4xl lg:text-6xl text-theme-primary font-normal leading-tight tracking-tight">
        Beautiful Jewellery <br class="hidden sm:inline">
        <span class="text-theme-gold italic font-serif-luxury font-normal">For Every Moment.</span>
      </h1>

      <p class="text-xs sm:text-sm text-theme-secondary max-w-xl mx-auto lg:mx-0 font-light leading-relaxed">
        Discover fine gold & rose gold necklaces, luxury watches, elegant drop earrings, and long-lasting perfumes. Premium quality crafted for everyday wear, birthdays, and anniversaries—<strong class="font-semibold text-theme-primary">starting from ₦8,500</strong> with fast nationwide delivery via WhatsApp.
      </p>

      <div class="pt-1 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3">
        <a href="collections.php" class="btn-gold w-full sm:w-auto text-center shadow-sm">
          <i class="fa-solid fa-bag-shopping mr-2" aria-hidden="true"></i> Shop Collection
        </a>
        <a href="<?php echo getWhatsAppUrl(); ?>" target="_blank" class="btn-gold-outline w-full sm:w-auto text-center">
          <i class="fa-brands fa-whatsapp text-base mr-2" aria-hidden="true"></i> Order on WhatsApp
        </a>
      </div>

      <div class="pt-3 border-t border-theme/60 flex flex-wrap items-center justify-center lg:justify-start gap-2.5 text-xs">
        <div class="inline-flex items-center px-3 py-1.5 rounded-full border border-theme bg-theme-card text-theme-primary font-medium shadow-xs text-[11px]">
          <i class="fa-solid fa-circle-check text-emerald-600 mr-1.5"></i> From ₦8,500
        </div>
        <div class="inline-flex items-center px-3 py-1.5 rounded-full border border-theme bg-theme-card text-theme-primary font-medium shadow-xs text-[11px]">
          <i class="fa-solid fa-truck-fast text-theme-gold mr-1.5"></i> Nationwide Delivery
        </div>
        <div class="inline-flex items-center px-3 py-1.5 rounded-full border border-theme bg-theme-card text-theme-primary font-medium shadow-xs text-[11px]">
          <i class="fa-brands fa-whatsapp text-emerald-600 mr-1.5 text-xs"></i> Easy WhatsApp Ordering
        </div>
      </div>
    </div>

  </div>
</section>

<!-- 2. FEATURED PRODUCTS -->
<section class="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-b border-theme">
  <div class="flex items-center justify-between mb-6">
    <div>
      <span class="text-xs uppercase tracking-widest text-theme-blush font-semibold">Handpicked Selection</span>
      <h2 class="font-serif-luxury text-2xl sm:text-3xl text-theme-primary font-normal">Featured Products</h2>
    </div>
    <a href="collections.php" class="text-xs text-theme-blush hover:underline font-medium">View All Products &rarr;</a>
  </div>

  <div class="flex space-x-6 overflow-x-auto scrollbar-none pb-4">
    <?php foreach ($products as $p): ?>
      <div class="min-w-[250px] max-w-[250px] bg-theme-card border border-theme rounded-sm overflow-hidden flex flex-col justify-between group hover:border-theme-blush transition-all shadow-xs flex-shrink-0">
        <div class="relative h-60 overflow-hidden bg-theme-secondary">
          <img src="<?php echo $p['image']; ?>" alt="<?php echo $p['title']; ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
          <?php if (!empty($p['is_new'])): ?>
            <span class="absolute top-2.5 left-2.5 badge-blush">NEW</span>
          <?php endif; ?>
          <?php if (!empty($p['is_bestseller'])): ?>
            <span class="absolute top-2.5 right-2.5 bg-emerald-950/80 border border-emerald-800/40 text-emerald-400 text-[9px] uppercase px-2 py-0.5 rounded-xs">POPULAR</span>
          <?php endif; ?>
        </div>
        <div class="p-4 space-y-3 flex-grow flex flex-col justify-between">
          <div>
            <span class="text-[9px] uppercase tracking-wider text-theme-secondary"><?php echo $p['category']; ?></span>
            <h4 class="font-serif-luxury text-base text-theme-primary truncate mt-0.5">
              <a href="product.php?slug=<?php echo $p['slug']; ?>"><?php echo $p['title']; ?></a>
            </h4>
          </div>
          <div class="pt-2.5 border-t border-theme flex items-center justify-between">
            <span class="font-serif-luxury text-base text-theme-gold font-semibold">₦<?php echo number_format($p['price']); ?></span>
            <a href="<?php echo getWhatsAppUrl($p['title'], $p['category'], $p['price']); ?>" target="_blank" aria-label="Order <?php echo $p['title']; ?> on WhatsApp" class="btn-gold text-[10px] py-1 px-3">
              <i class="fa-brands fa-whatsapp text-xs mr-1" aria-hidden="true"></i> Order
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- 3. SHOP BY CATEGORY -->
<section class="py-14 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-b border-theme">
  <div class="text-center max-w-2xl mx-auto space-y-2 mb-10">
    <span class="text-xs uppercase tracking-widest text-theme-blush font-semibold">Explore Departments</span>
    <h2 class="font-serif-luxury text-3xl sm:text-4xl text-theme-primary font-normal">Shop By Category</h2>
  </div>

  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-5">
    <a href="jewellery.php" class="group relative h-64 rounded-sm overflow-hidden border border-theme block shadow-xs">
      <img src="assets/images/rose_gold_ring.png" alt="Fine Jewellery Category" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
      <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
      <div class="absolute bottom-4 left-3 right-3 text-center space-y-0.5 text-white">
        <span class="text-[9px] uppercase tracking-widest text-pink-200 font-semibold">✨ Rose Gold</span>
        <h3 class="font-serif-luxury text-lg">Jewellery</h3>
      </div>
    </a>

    <a href="watches.php" class="group relative h-64 rounded-sm overflow-hidden border border-theme block shadow-xs">
      <img src="assets/images/imperial_watch.png" alt="Watches Category" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
      <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
      <div class="absolute bottom-4 left-3 right-3 text-center space-y-0.5 text-white">
        <span class="text-[9px] uppercase tracking-widest text-pink-200 font-semibold">⌚ Timepieces</span>
        <h3 class="font-serif-luxury text-lg">Watches</h3>
      </div>
    </a>

    <a href="jewellery.php" class="group relative h-64 rounded-sm overflow-hidden border border-theme block shadow-xs">
      <img src="assets/images/gold_earrings.png" alt="Earrings Category" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
      <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
      <div class="absolute bottom-4 left-3 right-3 text-center space-y-0.5 text-white">
        <span class="text-[9px] uppercase tracking-widest text-pink-200 font-semibold">From ₦8,500</span>
        <h3 class="font-serif-luxury text-lg">Earrings</h3>
      </div>
    </a>

    <a href="jewellery.php" class="group relative h-64 rounded-sm overflow-hidden border border-theme block shadow-xs">
      <img src="assets/images/imperial_pendant.png" alt="Necklaces Category" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
      <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
      <div class="absolute bottom-4 left-3 right-3 text-center space-y-0.5 text-white">
        <span class="text-[9px] uppercase tracking-widest text-pink-200 font-semibold">From ₦10,000</span>
        <h3 class="font-serif-luxury text-lg">Necklaces</h3>
      </div>
    </a>

    <a href="perfumes.php" class="group relative h-64 rounded-sm overflow-hidden border border-theme block shadow-xs">
      <img src="assets/images/nocturne_extrait.png" alt="Perfumes Category" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
      <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
      <div class="absolute bottom-4 left-3 right-3 text-center space-y-0.5 text-white">
        <span class="text-[9px] uppercase tracking-widest text-pink-200 font-semibold">🌸 35% Sillage</span>
        <h3 class="font-serif-luxury text-lg">Perfumes</h3>
      </div>
    </a>

    <a href="collections.php" class="group relative h-64 rounded-sm overflow-hidden border border-theme block shadow-xs">
      <img src="assets/images/blush_gift_box.png" alt="Gift Sets Category" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
      <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
      <div class="absolute bottom-4 left-3 right-3 text-center space-y-0.5 text-white">
        <span class="text-[9px] uppercase tracking-widest text-pink-200 font-semibold">🎁 Velvet Gift Box</span>
        <h3 class="font-serif-luxury text-lg">Gift Sets</h3>
      </div>
    </a>
  </div>
</section>

<!-- 4. TRENDING PRODUCTS -->
<section class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-b border-theme">
  <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-10 gap-4">
    <div>
      <span class="text-xs uppercase tracking-widest text-theme-blush font-semibold">🔥 High Demand</span>
      <h2 class="font-serif-luxury text-3xl sm:text-4xl text-theme-primary font-normal">Trending Products</h2>
    </div>
    <a href="collections.php" class="btn-gold-outline text-xs py-2 px-4">
      View Entire Collection &rarr;
    </a>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
    <div class="lg:col-span-5 bg-theme-card border border-theme rounded-sm overflow-hidden flex flex-col justify-between group shadow-sm">
      <div class="relative h-80 overflow-hidden bg-theme-secondary">
        <img src="<?php echo $featuredMain['image']; ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
        <span class="absolute top-4 left-4 badge-blush">🔥 TRENDING #1</span>
      </div>
      <div class="p-6 space-y-4 flex-grow flex flex-col justify-between">
        <div>
          <span class="text-[10px] uppercase tracking-widest text-theme-blush font-medium"><?php echo $featuredMain['collection']; ?></span>
          <h3 class="font-serif-luxury text-2xl text-theme-primary mt-1"><?php echo $featuredMain['title']; ?></h3>
          <p class="text-xs text-theme-secondary mt-2 leading-relaxed"><?php echo $featuredMain['description']; ?></p>
        </div>
        <div class="pt-4 border-t border-theme flex items-center justify-between">
          <span class="font-serif-luxury text-2xl text-theme-gold font-semibold">₦<?php echo number_format($featuredMain['price']); ?></span>
          <a href="<?php echo getWhatsAppUrl($featuredMain['title'], $featuredMain['category'], $featuredMain['price']); ?>" target="_blank" class="btn-gold text-xs py-2.5 px-5">
            <i class="fa-brands fa-whatsapp text-sm mr-1.5"></i> Order Now
          </a>
        </div>
      </div>
    </div>

    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6">
      <?php foreach ($trendingSide as $p): ?>
        <div class="bg-theme-card border border-theme rounded-sm overflow-hidden flex flex-col justify-between group hover:border-theme-blush transition-all shadow-xs">
          <div class="relative h-44 overflow-hidden bg-theme-secondary">
            <img src="<?php echo $p['image']; ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <span class="absolute top-2 right-2 text-[9px] bg-emerald-950/80 border border-emerald-800/40 text-emerald-400 px-2 py-0.5 rounded-xs">✓ In Stock</span>
          </div>
          <div class="p-4 space-y-3 flex-grow flex flex-col justify-between">
            <div>
              <span class="text-[9px] uppercase tracking-wider text-theme-secondary"><?php echo $p['category']; ?></span>
              <h4 class="font-serif-luxury text-base text-theme-primary truncate"><a href="product.php?slug=<?php echo $p['slug']; ?>"><?php echo $p['title']; ?></a></h4>
            </div>
            <div class="pt-2 border-t border-theme flex items-center justify-between">
              <span class="font-serif-luxury text-base text-theme-gold font-semibold">₦<?php echo number_format($p['price']); ?></span>
              <a href="<?php echo getWhatsAppUrl($p['title'], $p['category'], $p['price']); ?>" target="_blank" class="btn-gold-outline text-[10px] py-1 px-3">
                <i class="fa-brands fa-whatsapp text-xs mr-1"></i> Order
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 7. SHOP BY OCCASION -->
<section class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-b border-theme bg-theme-secondary/20">
  <div class="text-center max-w-2xl mx-auto space-y-2 mb-12">
    <span class="text-xs uppercase tracking-widest text-theme-blush font-semibold">Gift & Celebration Collections</span>
    <h2 class="font-serif-luxury text-3xl sm:text-4xl text-theme-primary font-normal">Shop By Occasion</h2>
  </div>

  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
    <a href="<?php echo getWhatsAppUrl('Birthday Gift Inquiry', 'Occasions', null); ?>" target="_blank" class="p-6 bg-theme-card border border-theme rounded-sm text-center space-y-3 group hover:border-theme-blush transition-all shadow-xs">
      <div class="w-12 h-12 border border-theme-blush rounded-full flex items-center justify-center text-theme-blush text-xl mx-auto group-hover:scale-110 transition-transform">🎁</div>
      <h4 class="font-serif-luxury text-base text-theme-primary">Birthday Gifts</h4>
      <span class="text-[10px] text-theme-blush block">Gift Boxes &rarr;</span>
    </a>
    <a href="<?php echo getWhatsAppUrl('Wedding & Bridal Inquiry', 'Occasions', null); ?>" target="_blank" class="p-6 bg-theme-card border border-theme rounded-sm text-center space-y-3 group hover:border-theme-blush transition-all shadow-xs">
      <div class="w-12 h-12 border border-theme-blush rounded-full flex items-center justify-center text-theme-blush text-xl mx-auto group-hover:scale-110 transition-transform">💍</div>
      <h4 class="font-serif-luxury text-base text-theme-primary">Wedding</h4>
      <span class="text-[10px] text-theme-blush block">Bridal Bands &rarr;</span>
    </a>
    <a href="<?php echo getWhatsAppUrl('Anniversary Gift Inquiry', 'Occasions', null); ?>" target="_blank" class="p-6 bg-theme-card border border-theme rounded-sm text-center space-y-3 group hover:border-theme-blush transition-all shadow-xs">
      <div class="w-12 h-12 border border-theme-blush rounded-full flex items-center justify-center text-theme-blush text-xl mx-auto group-hover:scale-110 transition-transform">❤️</div>
      <h4 class="font-serif-luxury text-base text-theme-primary">Anniversary</h4>
      <span class="text-[10px] text-theme-blush block">Special Sets &rarr;</span>
    </a>
    <a href="<?php echo getWhatsAppUrl('Gifts for Her Inquiry', 'Occasions', null); ?>" target="_blank" class="p-6 bg-theme-card border border-theme rounded-sm text-center space-y-3 group hover:border-theme-blush transition-all shadow-xs">
      <div class="w-12 h-12 border border-theme-blush rounded-full flex items-center justify-center text-theme-blush text-xl mx-auto group-hover:scale-110 transition-transform">👩</div>
      <h4 class="font-serif-luxury text-base text-theme-primary">Gifts For Her</h4>
      <span class="text-[10px] text-theme-blush block">Pendants & Sets &rarr;</span>
    </a>
    <a href="<?php echo getWhatsAppUrl('Gifts for Him Inquiry', 'Occasions', null); ?>" target="_blank" class="p-6 bg-theme-card border border-theme rounded-sm text-center space-y-3 group hover:border-theme-blush transition-all shadow-xs">
      <div class="w-12 h-12 border border-theme-blush rounded-full flex items-center justify-center text-theme-blush text-xl mx-auto group-hover:scale-110 transition-transform">👨</div>
      <h4 class="font-serif-luxury text-base text-theme-primary">Gifts For Him</h4>
      <span class="text-[10px] text-theme-blush block">Watches & Rings &rarr;</span>
    </a>
    <a href="<?php echo getWhatsAppUrl('Everyday Wear Inquiry', 'Occasions', null); ?>" target="_blank" class="p-6 bg-theme-card border border-theme rounded-sm text-center space-y-3 group hover:border-theme-blush transition-all shadow-xs">
      <div class="w-12 h-12 border border-theme-blush rounded-full flex items-center justify-center text-theme-blush text-xl mx-auto group-hover:scale-110 transition-transform">✨</div>
      <h4 class="font-serif-luxury text-base text-theme-primary">Everyday Wear</h4>
      <span class="text-[10px] text-theme-blush block">Chic Basics &rarr;</span>
    </a>
  </div>
</section>

<!-- 8. WHY CHOOSE AM JEWELLERY -->
<section class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-b border-theme">
  <div class="text-center max-w-2xl mx-auto space-y-2 mb-12">
    <span class="text-xs uppercase tracking-widest text-theme-blush font-semibold">The AM Difference</span>
    <h2 class="font-serif-luxury text-3xl sm:text-4xl text-theme-primary font-normal">Why Choose AM Jewellery</h2>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="p-6 bg-theme-card border border-theme rounded-sm space-y-3 text-center">
      <div class="w-12 h-12 border border-theme-gold rounded-full flex items-center justify-center text-theme-gold text-xl mx-auto"><i class="fa-solid fa-gem"></i></div>
      <h3 class="font-serif-luxury text-xl">Curated Quality</h3>
      <p class="text-xs text-theme-secondary leading-relaxed">Every necklace, watch, and perfume bottle is hand-inspected to guarantee lasting durability and shine.</p>
    </div>
    <div class="p-6 bg-theme-card border border-theme rounded-sm space-y-3 text-center">
      <div class="w-12 h-12 border border-theme-gold rounded-full flex items-center justify-center text-theme-gold text-xl mx-auto"><i class="fa-solid fa-tag"></i></div>
      <h3 class="font-serif-luxury text-xl">Accessible Prices</h3>
      <p class="text-xs text-theme-secondary leading-relaxed">Luxury aesthetics starting from ₦8,500 without astronomical retail markups.</p>
    </div>
    <div class="p-6 bg-theme-card border border-theme rounded-sm space-y-3 text-center">
      <div class="w-12 h-12 border border-theme-gold rounded-full flex items-center justify-center text-theme-gold text-xl mx-auto"><i class="fa-solid fa-truck-fast"></i></div>
      <h3 class="font-serif-luxury text-xl">Nationwide Delivery</h3>
      <p class="text-xs text-theme-secondary leading-relaxed">Fast, insured delivery to all 36 states across Nigeria in velvet presentation boxes.</p>
    </div>
  </div>
</section>

<!-- 11. FINAL WHATSAPP CONVERSION CTA -->
<section class="py-16 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto text-center space-y-6">
  <div class="inline-block p-4 border border-theme-blush rounded-full bg-theme-card text-theme-blush text-3xl shadow-xs">
    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
  </div>
  
  <div class="space-y-3">
    <span class="text-xs uppercase tracking-widest text-theme-blush font-semibold">Have Questions or Ready to Order?</span>
    <h2 class="font-serif-luxury text-3xl sm:text-4xl text-theme-primary font-normal">Chat Directly With Us on WhatsApp</h2>
    <p class="text-sm text-theme-secondary max-w-xl mx-auto font-light leading-relaxed">
      Inquire about product availability, prices, custom ring sizing, or nationwide delivery across Nigeria.
    </p>
  </div>

  <div class="pt-2">
    <a href="<?php echo getWhatsAppUrl(); ?>" target="_blank" aria-label="Start WhatsApp Order Chat with AM Jewellery" class="btn-gold text-sm px-8 py-4 shadow-sm">
      <i class="fa-brands fa-whatsapp text-lg mr-2" aria-hidden="true"></i> Start WhatsApp Order Chat
    </a>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const slides = document.querySelectorAll('.hero-slide');
  const thumbs = document.querySelectorAll('.hero-thumb-card');
  let currentSlide = 0;

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.style.opacity = (i === index) ? '1' : '0';
      slide.style.pointerEvents = (i === index) ? 'auto' : 'none';
    });

    thumbs.forEach((thumb, i) => {
      if (i === index) {
        thumb.className = 'hero-thumb-card active border-2 border-theme-gold scale-105 opacity-100 transition-all duration-300 bg-theme-card p-1.5 rounded-xs flex items-center space-x-2 min-w-[125px] flex-1 text-left focus:outline-none shadow-xs';
      } else {
        thumb.className = 'hero-thumb-card border border-theme opacity-60 scale-100 hover:opacity-100 transition-all duration-300 bg-theme-card p-1.5 rounded-xs flex items-center space-x-2 min-w-[125px] flex-1 text-left focus:outline-none shadow-xs';
      }
    });

    currentSlide = index;
  }

  function nextSlide() {
    let next = (currentSlide + 1) % slides.length;
    showSlide(next);
  }

  function prevSlide() {
    let prev = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(prev);
  }

  let interval = setInterval(nextSlide, 4500);

  document.getElementById('hero-next-btn')?.addEventListener('click', () => {
    clearInterval(interval);
    nextSlide();
    interval = setInterval(nextSlide, 4500);
  });

  document.getElementById('hero-prev-btn')?.addEventListener('click', () => {
    clearInterval(interval);
    prevSlide();
    interval = setInterval(nextSlide, 4500);
  });

  thumbs.forEach((thumb) => {
    thumb.addEventListener('click', () => {
      const idx = parseInt(thumb.getAttribute('data-index'), 10);
      clearInterval(interval);
      showSlide(idx);
      interval = setInterval(nextSlide, 4500);
    });
  });
});
</script>

<?php require_once 'includes/footer.php'; ?>
