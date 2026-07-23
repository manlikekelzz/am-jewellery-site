<?php
$pageTitle = "About Us";
require_once 'includes/header.php';
?>

<!-- HERO SECTION -->
<section class="py-20 bg-[#141416] border-b border-[#26262A] text-center px-4">
  <div class="max-w-3xl mx-auto space-y-4">
    <span class="text-xs uppercase tracking-[0.25em] text-[#D4AF37] font-semibold">Our Story & Value</span>
    <h1 class="font-serif-luxury text-4xl sm:text-5xl text-[#F7F5F0] font-light">Luxury Made Accessible</h1>
    <p class="text-sm text-[#A1A1AA] max-w-xl mx-auto font-light leading-relaxed">
      At AM Jewellery & Perfumes, we believe that elegance, quality craftsmanship, and lasting fragrance shouldn't come with extreme retail markups.
    </p>
  </div>
</section>

<!-- MAISON HERITAGE & CORE VALUES -->
<section class="py-20 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto space-y-16">
  
  <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
    <div class="space-y-4">
      <span class="text-xs uppercase tracking-widest text-[#D4AF37] font-semibold">Craft & Integrity</span>
      <h2 class="font-serif-luxury text-3xl text-[#F7F5F0]">Fine Gold & Signature Fragrance</h2>
      <p class="text-xs text-[#A1A1AA] leading-relaxed">
        Founded in Nigeria, AM Jewellery & Perfumes was built to offer women and men beautiful, authentic fine gold pieces and long-lasting perfumes that they can wear with pride or give as cherished gifts.
      </p>
      <p class="text-xs text-[#A1A1AA] leading-relaxed">
        We specialize in solid 18-karat gold rings, pendants, and wedding bands paired with 35% oil-concentration perfume extraits formulated to last throughout the day.
      </p>
    </div>
    <div class="border border-[#26262A] rounded-sm overflow-hidden bg-[#141416]">
      <img src="assets/images/nocturne_ring.png" alt="AM Jewellery Craftsmanship" class="w-full h-80 object-cover">
    </div>
  </div>

  <!-- THE 4 FOUNDATIONAL PROMISES -->
  <div class="pt-12 border-t border-[#26262A] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    <div class="p-6 bg-[#141416] border border-[#26262A] rounded-sm space-y-2">
      <h4 class="font-serif-luxury text-lg text-[#D4AF37]">1. Genuine Quality</h4>
      <p class="text-xs text-[#A1A1AA]">Solid 18K gold and rich oil concentration formulations made for daily durability.</p>
    </div>

    <div class="p-6 bg-[#141416] border border-[#26262A] rounded-sm space-y-2">
      <h4 class="font-serif-luxury text-lg text-[#D4AF37]">2. Accessible Pricing</h4>
      <p class="text-xs text-[#A1A1AA]">No artificial markups or exaggerated prestige—just honest, fair luxury pricing.</p>
    </div>

    <div class="p-6 bg-[#141416] border border-[#26262A] rounded-sm space-y-2">
      <h4 class="font-serif-luxury text-lg text-[#D4AF37]">3. Nationwide Delivery</h4>
      <p class="text-xs text-[#A1A1AA]">Fast, secure door-to-door delivery to Lagos, Abuja, Port Harcourt, and all states.</p>
    </div>

    <div class="p-6 bg-[#141416] border border-[#26262A] rounded-sm space-y-2">
      <h4 class="font-serif-luxury text-lg text-[#D4AF37]">4. Friendly Service</h4>
      <p class="text-xs text-[#A1A1AA]">Instant WhatsApp communication, custom ring sizing, and personalized support.</p>
    </div>
  </div>

  <div class="text-center pt-8">
    <a href="<?php echo getWhatsAppUrl(); ?>" target="_blank" class="btn-gold">
      <i class="fa-brands fa-whatsapp text-sm mr-2"></i> Chat with Us on WhatsApp
    </a>
  </div>

</section>

<?php require_once 'includes/footer.php'; ?>
