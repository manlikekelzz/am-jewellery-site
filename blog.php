<?php
$pageTitle = "Blog — Style Guides, Jewellery Care & Perfume Tips";
require_once 'includes/header.php';

$articles = [
    [
        'id' => 1,
        'title' => 'How to Choose the Perfect Birthday Gift Jewellery',
        'category' => 'Gift Guides',
        'date' => 'July 20, 2026',
        'read_time' => '4 min read',
        'image' => 'assets/images/imperial_pendant.png',
        'excerpt' => 'Discover how to select fine gold necklaces and matching earrings that suit your loved one’s personal style and daily wardrobe.',
        'author' => 'AM Style Atelier'
    ],
    [
        'id' => 2,
        'title' => 'Secrets to Making Your Perfume Last All Day in Nigeria',
        'category' => 'Fragrance Care',
        'date' => 'July 15, 2026',
        'read_time' => '5 min read',
        'image' => 'assets/images/nocturne_extrait.png',
        'excerpt' => 'Learn how 35% oil concentration extraits interact with pulse points and humidity to deliver long-lasting fragrance projection.',
        'author' => 'Fragrance Specialist'
    ],
    [
        'id' => 3,
        'title' => 'The Ultimate Ring Sizing & Fine Gold Care Guide',
        'category' => 'Jewellery Care',
        'date' => 'July 10, 2026',
        'read_time' => '6 min read',
        'image' => 'assets/images/nocturne_ring.png',
        'excerpt' => 'Simple step-by-step methods to measure your ring size at home before placing a WhatsApp order, plus gold maintenance tips.',
        'author' => 'Master Jeweller'
    ],
    [
        'id' => 4,
        'title' => 'Why Quartz Watches are the Perfect Everyday Accessory',
        'category' => 'Watch Style',
        'date' => 'July 05, 2026',
        'read_time' => '3 min read',
        'image' => 'assets/images/imperial_watch.png',
        'excerpt' => 'Explore the durability, precision timekeeping, and timeless aesthetic of gold chronograph watches for men and women.',
        'author' => 'Timepiece Atelier'
    ]
];
?>

<!-- BLOG HERO SECTION -->
<section class="bg-theme-main border-b border-theme py-14 px-4 sm:px-6 lg:px-8 text-center">
  <div class="max-w-3xl mx-auto space-y-4">
    <span class="text-xs uppercase tracking-[0.2em] text-theme-gold font-semibold">AM JEWELLERY JOURNAL</span>
    <h1 class="font-serif-luxury text-4xl sm:text-5xl text-theme-primary font-normal">Style Guides & Care Tips</h1>
    <p class="text-sm text-theme-secondary font-light max-w-xl mx-auto leading-relaxed">
      Expert advice on jewellery styling, gift recommendations, ring sizing guides, and fragrance longevity tips for Nigerian fashion enthusiasts.
    </p>
  </div>
</section>

<!-- ARTICLES GRID SECTION -->
<section class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <?php foreach ($articles as $article): ?>
      <article class="bg-theme-card border border-theme rounded-sm overflow-hidden flex flex-col justify-between group hover:border-theme-gold/50 transition-all shadow-xs">
        <div class="relative h-64 overflow-hidden bg-theme-secondary">
          <img src="<?php echo $article['image']; ?>" alt="<?php echo $article['title']; ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
          <span class="absolute top-4 left-4 bg-theme-card border border-theme-gold/40 text-theme-gold text-[10px] uppercase font-semibold px-3 py-1 rounded-xs">
            <?php echo $article['category']; ?>
          </span>
        </div>

        <div class="p-6 space-y-4 flex-grow flex flex-col justify-between">
          <div class="space-y-2">
            <div class="flex items-center space-x-3 text-[11px] text-theme-secondary">
              <span><i class="fa-regular fa-calendar text-theme-gold mr-1"></i><?php echo $article['date']; ?></span>
              <span>&bull;</span>
              <span><i class="fa-regular fa-clock text-theme-gold mr-1"></i><?php echo $article['read_time']; ?></span>
            </div>
            <h2 class="font-serif-luxury text-2xl text-theme-primary group-hover:text-theme-gold transition-colors leading-snug">
              <a href="#"><?php echo $article['title']; ?></a>
            </h2>
            <p class="text-xs text-theme-secondary leading-relaxed pt-1">
              <?php echo $article['excerpt']; ?>
            </p>
          </div>

          <div class="pt-4 border-t border-theme flex items-center justify-between text-xs">
            <span class="text-theme-secondary font-medium"><i class="fa-solid fa-user-pen text-theme-gold mr-1.5"></i><?php echo $article['author']; ?></span>
            <a href="https://wa.me/<?php echo WHATSAPP_PHONE; ?>?text=<?php echo urlencode('Hello AM Jewellery, I read your article "' . $article['title'] . '" and have a question.'); ?>" 
               target="_blank" class="text-theme-gold font-semibold hover:underline flex items-center space-x-1">
              <span>Read & Inquire</span>
              <i class="fa-brands fa-whatsapp ml-1"></i>
            </a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<!-- NEWSLETTER / WHATSAPP ADVISOR CTA -->
<section class="py-16 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto border-t border-theme text-center space-y-6">
  <div class="inline-block p-4 border border-theme-gold/40 rounded-full bg-theme-card text-theme-gold text-3xl shadow-xs">
    <i class="fa-solid fa-gem"></i>
  </div>
  <div class="space-y-2">
    <h3 class="font-serif-luxury text-3xl text-theme-primary font-normal">Need Personal Styling Advice?</h3>
    <p class="text-xs text-theme-secondary max-w-lg mx-auto leading-relaxed">
      Chat directly with our jewelry advisors on WhatsApp for custom ring sizing, gift recommendations, or live video product previews.
    </p>
  </div>
  <div class="pt-2">
    <a href="<?php echo getWhatsAppUrl('Personal Styling Assistance', 'Journal', null); ?>" target="_blank" class="btn-gold text-xs px-8 py-3.5 shadow-sm">
      <i class="fa-brands fa-whatsapp text-base mr-2"></i> Speak with a Style Advisor
    </a>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
