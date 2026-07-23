<?php
// Configuration File for AM JEWELLERY & PERFUMES

define('SITE_NAME', 'AM JEWELLERY & PERFUMES');
define('WHATSAPP_PHONE', '2348000000000');
define('WHATSAPP_MESSAGE_PREFIX', 'Hello AM Jewellery, I am interested in: ');
define('CURRENCY_SYMBOL', '₦');

function getWhatsAppUrl($productName = '', $category = '', $price = null) {
    $phone = WHATSAPP_PHONE;
    
    $dataFile = __DIR__ . '/data/db_store.json';
    if (file_exists($dataFile)) {
        $json = json_decode(file_get_contents($dataFile), true);
        if (!empty($json['settings']['whatsapp'])) {
            $phone = preg_replace('/[^0-9]/', '', $json['settings']['whatsapp']);
        }
    }

    if (!empty($productName)) {
        $msg = "Hello AM Jewellery & Perfumes, I would like to inquire about ordering:\n";
        $msg .= "• Product: " . $productName . "\n";
        if (!empty($category)) {
            $msg .= "• Category: " . $category . "\n";
        }
        if ($price !== null) {
            $msg .= "• Price: ₦" . number_format($price) . "\n";
        }
        $msg .= "\nPlease confirm availability and payment details for delivery across Nigeria.";
    } else {
        $msg = "Hello AM Jewellery & Perfumes, I would like to make an inquiry about your products and nationwide delivery across Nigeria.";
    }

    return "https://wa.me/" . $phone . "?text=" . urlencode($msg);
}

function getProductsCatalog() {
    return [
        [
            'id' => 1,
            'slug' => 'rose-gold-gemstone-ring',
            'title' => 'Rose Gold Morganite Gemstone Ring',
            'category' => 'Jewellery',
            'collection' => 'Radiance Collection',
            'price' => 24500,
            'specs' => '18K Solid Rose Gold | Pink Morganite Gem',
            'description' => 'Elegant rose gold ring featuring a cushion-cut soft pink morganite gemstone on warm silk.',
            'image' => 'assets/images/rose_gold_ring.png',
            'is_new' => true,
            'is_bestseller' => true
        ],
        [
            'id' => 2,
            'slug' => 'blush-velvet-gift-set',
            'title' => 'Blush Velvet Gift Box & Jewellery Set',
            'category' => 'Gift Sets',
            'collection' => 'Gift Collection',
            'price' => 38000,
            'specs' => 'Velvet Blush Packaging | Gold Chain & Earrings',
            'description' => 'Luxury blush pink velvet gift box ready for birthday or anniversary gifting.',
            'image' => 'assets/images/blush_gift_box.png',
            'is_new' => true,
            'is_bestseller' => true
        ],
        [
            'id' => 3,
            'slug' => 'imperial-radiance-pendant',
            'title' => 'Imperial Radiance Pendant',
            'category' => 'Jewellery',
            'collection' => 'Imperial Radiance',
            'price' => 28000,
            'specs' => '18K Gold Plated Chain | Cubic Zirconia Pendant',
            'description' => 'A delicate gold pendant necklace engineered to complement any outfit.',
            'image' => 'assets/images/imperial_pendant.png',
            'is_new' => false,
            'is_bestseller' => true
        ],
        [
            'id' => 4,
            'slug' => 'nocturne-extrait-parfum',
            'title' => 'Nocturne Extrait 50ml',
            'category' => 'Perfumes',
            'collection' => 'Nocturne Collection',
            'price' => 18500,
            'specs' => '35% Oil Concentration | All-Day Sillage',
            'description' => 'Rich, warm fragrance extrait formulated for all-day projection in tropical climates.',
            'image' => 'assets/images/nocturne_extrait.png',
            'is_new' => true,
            'is_bestseller' => true
        ],
        [
            'id' => 5,
            'slug' => 'imperial-gold-watch',
            'title' => 'Imperial Gold Chronograph Watch',
            'category' => 'Watches',
            'collection' => 'Imperial Collection',
            'price' => 35000,
            'specs' => 'Japanese Quartz Movement | Water-Resistant Gold Strap',
            'description' => 'Classic gold timepiece engineered with quartz accuracy and luxury styling.',
            'image' => 'assets/images/imperial_watch.png',
            'is_new' => true,
            'is_bestseller' => true
        ],
        [
            'id' => 6,
            'slug' => 'gold-crystal-earrings',
            'title' => 'Gold Crystal Drop Earrings',
            'category' => 'Jewellery',
            'collection' => 'Radiance Collection',
            'price' => 8500,
            'specs' => 'Hypoallergenic Gold Post | Crystal Accents',
            'description' => 'Lightweight gold drop earrings perfect for daily wear or special evenings.',
            'image' => 'assets/images/gold_earrings.png',
            'is_new' => true,
            'is_bestseller' => false
        ]
    ];
}
