<?php
$pageTitle = "Contact & Orders";
require_once 'includes/header.php';
?>

<!-- HERO SECTION -->
<section class="py-20 bg-[#141416] border-b border-[#26262A] text-center px-4">
  <div class="max-w-3xl mx-auto space-y-4">
    <span class="text-xs uppercase tracking-[0.25em] text-[#D4AF37] font-semibold">Direct Concierge</span>
    <h1 class="font-serif-luxury text-4xl sm:text-5xl text-[#F7F5F0] font-light">We’re Here to Help</h1>
    <p class="text-sm text-[#A1A1AA] max-w-xl mx-auto font-light leading-relaxed">
      Have questions about pricing, custom ring sizing, product availability, or nationwide delivery across Nigeria? Reach out directly via WhatsApp for quick, friendly assistance.
    </p>
  </div>
</section>

<section class="py-20 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
    
    <!-- WHATSAPP DIRECT BOX -->
    <div class="bg-[#141416] border border-[#D4AF37]/40 p-8 rounded-sm space-y-6 flex flex-col justify-between">
      <div class="space-y-4">
        <div class="w-12 h-12 border border-[#D4AF37] rounded-full flex items-center justify-center text-[#D4AF37] text-2xl">
          <i class="fa-brands fa-whatsapp"></i>
        </div>
        <h3 class="font-serif-luxury text-2xl text-[#F7F5F0]">Chat Directly on WhatsApp</h3>
        <p class="text-xs text-[#A1A1AA] leading-relaxed">
          WhatsApp is the fastest way to get pricing details, view live video previews of products, request custom ring sizing, or place your order for nationwide delivery in Nigeria.
        </p>
        
        <div class="space-y-2 text-xs text-[#F7F5F0] pt-2">
          <p class="flex items-center"><i class="fa-solid fa-clock text-[#D4AF37] mr-2"></i> <strong>Business Hours:</strong> Mon - Sat: 9:00 AM - 7:00 PM</p>
          <p class="flex items-center"><i class="fa-solid fa-truck-fast text-[#D4AF37] mr-2"></i> <strong>Nationwide Delivery:</strong> All 36 States in Nigeria</p>
          <p class="flex items-center"><i class="fa-brands fa-instagram text-[#D4AF37] mr-2"></i> <strong>Instagram:</strong> @amjewellery</p>
        </div>
      </div>

      <div class="pt-4 border-t border-[#26262A]">
        <a href="<?php echo getWhatsAppUrl(); ?>" target="_blank" class="btn-gold w-full text-center text-xs py-4">
          <i class="fa-brands fa-whatsapp text-base mr-2"></i> Open WhatsApp Chat
        </a>
      </div>
    </div>

    <!-- WEB INQUIRY FORM -->
    <div class="bg-[#141416] border border-[#26262A] p-8 rounded-sm space-y-4 text-xs">
      <h3 class="font-serif-luxury text-2xl text-[#F7F5F0]">Send a Web Inquiry</h3>
      <p class="text-xs text-[#A1A1AA]">Prefer to send a message here? Fill out your details below and our team will get back to you promptly.</p>

      <form action="contact.php" method="POST" class="space-y-4 pt-2">
        <div>
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Your Full Name</label>
          <input type="text" name="name" required placeholder="e.g. Blessing Adeleke" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] focus:border-[#D4AF37] focus:outline-none rounded-xs">
        </div>

        <div>
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Phone Number / WhatsApp</label>
          <input type="text" name="phone" required placeholder="e.g. +234 801 234 5678" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] focus:border-[#D4AF37] focus:outline-none rounded-xs">
        </div>

        <div>
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Category of Interest</label>
          <select name="category" class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] focus:border-[#D4AF37] focus:outline-none rounded-xs">
            <option value="jewellery">Fine Gold Jewellery</option>
            <option value="perfume">Long-Lasting Perfume Extraits</option>
            <option value="custom">Custom Ring Sizing / Gold Order</option>
            <option value="delivery">Delivery Inquiry</option>
          </select>
        </div>

        <div>
          <label class="block text-[#A1A1AA] uppercase tracking-wider mb-1">Message / Special Request</label>
          <textarea name="message" rows="3" placeholder="Tell us what piece you are looking for..." class="w-full bg-[#0D0D0E] border border-[#26262A] px-4 py-2.5 text-[#F7F5F0] focus:border-[#D4AF37] focus:outline-none rounded-xs"></textarea>
        </div>

        <button type="submit" class="btn-gold-outline w-full py-3">
          Submit Web Inquiry
        </button>
      </form>
    </div>

  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
