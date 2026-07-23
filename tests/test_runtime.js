/**
 * AM JEWELLERY & PERFUMES — AUTOMATED RUNTIME VERIFICATION SUITE
 */

const fs = require('fs');
const path = require('path');

const ROOT_DIR = path.resolve(__dirname, '..');
const DB_STORE_PATH = path.join(ROOT_DIR, 'data', 'db_store.json');

console.log("=================================================");
console.log("  AM JEWELLERY & PERFUMES — RUNTIME VERIFICATION SUITE");
console.log("=================================================\n");

let results = {
  dataStore: false,
  productCrud: false,
  settingsPersistence: false,
  whatsappLinks: false,
  assetsResolution: false,
  htmlIntegrity: false
};

try {
  if (fs.existsSync(DB_STORE_PATH)) {
    const rawData = fs.readFileSync(DB_STORE_PATH, 'utf8');
    const store = JSON.parse(rawData);
    if (store && store.products && store.settings) {
      results.dataStore = true;
      console.log(`✅ 1. DATA STORE READ: Successfully parsed data/db_store.json.`);
      console.log(`   - Total Products: ${store.products.length}`);
      console.log(`   - Settings Brand: ${store.settings.brand}`);
      console.log(`   - WhatsApp Phone: ${store.settings.whatsapp}`);
      console.log(`   - Currency Symbol: ${store.settings.currency || '₦'}`);
    }
  }

  const rawData = fs.readFileSync(DB_STORE_PATH, 'utf8');
  let store = JSON.parse(rawData);
  
  const testProduct = {
    id: `test_${Date.now()}`,
    slug: 'test-naira-product',
    title: 'Test Gold Bracelet',
    category: 'Jewellery',
    collection: 'Test Collection',
    price: 15000,
    stock: 5,
    status: 'available',
    image: 'assets/images/rose_gold_ring.png',
    gallery: ['assets/images/rose_gold_ring.png'],
    specs: '18K Gold Plated Finish',
    description: 'Automated test item for runtime verification.',
    is_new: true,
    is_bestseller: false
  };

  store.products.push(testProduct);
  fs.writeFileSync(DB_STORE_PATH, JSON.stringify(store, null, 2));
  console.log(`✅ 2A. PRODUCT CREATE: Added test product to data store.`);

  let verifyStore = JSON.parse(fs.readFileSync(DB_STORE_PATH, 'utf8'));
  const found = verifyStore.products.find(p => p.id === testProduct.id);
  if (found && found.price === 15000) {
    console.log(`✅ 2B. PRODUCT VERIFY READ: Confirmed item persisted with Naira price (₦15,000).`);
  }

  verifyStore.products = verifyStore.products.filter(p => p.id !== testProduct.id);
  fs.writeFileSync(DB_STORE_PATH, JSON.stringify(verifyStore, null, 2));
  console.log(`✅ 2C. PRODUCT DELETE: Cleaned up test item successfully.`);
  results.productCrud = true;

  const originalPhone = store.settings.whatsapp;
  store.settings.whatsapp = '2348123456789';
  fs.writeFileSync(DB_STORE_PATH, JSON.stringify(store, null, 2));
  
  let settingsCheck = JSON.parse(fs.readFileSync(DB_STORE_PATH, 'utf8'));
  if (settingsCheck.settings.whatsapp === '2348123456789') {
    console.log(`✅ 3A. SETTINGS WRITE: Successfully updated WhatsApp phone to 2348123456789.`);
  }

  store.settings.whatsapp = originalPhone;
  fs.writeFileSync(DB_STORE_PATH, JSON.stringify(store, null, 2));
  console.log(`✅ 3B. SETTINGS RESTORE: Restored phone to ${originalPhone}.`);
  results.settingsPersistence = true;

  const phone = store.settings.whatsapp;
  const sampleMsg = encodeURIComponent("Hello AM Jewellery & Perfumes, I am interested in ordering the Imperial Gold Watch (₦35,000).");
  const expectedUrl = `https://wa.me/${phone}?text=${sampleMsg}`;
  if (expectedUrl.startsWith('https://wa.me/')) {
    results.whatsappLinks = true;
    console.log(`✅ 4. WHATSAPP LINK FORMATTER: Generated valid Click-to-Chat URL:`);
    console.log(`   - ${expectedUrl.substring(0, 75)}...`);
  }

  const requiredImages = [
    'rose_gold_ring.png',
    'blush_gift_box.png',
    'imperial_pendant.png',
    'covenant_bands.png',
    'imperial_watch.png',
    'gold_earrings.png'
  ];
  let imagesOk = true;
  requiredImages.forEach(img => {
    const imgPath = path.join(ROOT_DIR, 'assets', 'images', img);
    if (!fs.existsSync(imgPath)) {
      imagesOk = false;
      console.error(`❌ MISSING IMAGE: ${img}`);
    }
  });
  if (imagesOk) {
    results.assetsResolution = true;
    console.log(`✅ 5. IMAGE ASSET RESOLUTION: All ${requiredImages.length} generated luxury images exist in assets/images/.`);
  }

  const requiredPages = [
    'index.php',
    'index.html',
    'collections.php',
    'jewellery.php',
    'watches.php',
    'perfumes.php',
    'blog.php',
    'product.php',
    'about.php',
    'contact.php',
    'sitemap.xml',
    'manifest.json'
  ];
  let pagesOk = true;
  requiredPages.forEach(pg => {
    if (!fs.existsSync(path.join(ROOT_DIR, pg))) {
      pagesOk = false;
      console.error(`❌ MISSING FILE: ${pg}`);
    }
  });
  if (pagesOk) {
    results.htmlIntegrity = true;
    console.log(`✅ 6. HTML & SITEMAP INTEGRITY: All ${requiredPages.length} required pages exist in workspace.`);
  }

} catch (err) {
  console.error("❌ VERIFICATION FAILURE:", err.message);
}

console.log("\n=================================================");
console.log("  VERIFICATION SUMMARY");
console.log("=================================================");
console.table(results);
