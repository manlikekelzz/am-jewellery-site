# AM JEWELLERY & PERFUMES — Luxury Reseller E-Commerce Storefront & CMS

> **Affordable Luxury • Fine Gold & Rose Gold Jewellery • Swiss & Quartz Watches • Long-Lasting Fragrances**

AM Jewellery & Perfumes is a modern, mobile-responsive e-commerce storefront and owner CMS designed specifically for Nigerian jewellery resellers. The platform prioritizes high product discovery, Nigerian Naira (`₦`) pricing starting from ₦8,500, seamless WhatsApp click-to-chat order conversions, dual-theme switching, and full PWA offline capabilities.

---

## 🌟 Key Features

* **Synchronized Hero Showcase:** 4-stage autoplay hero carousel (Necklace, Watch, Earrings, Perfume) with synchronized mini thumbnail cards and scale animations.
* **Direct WhatsApp Click-to-Chat Ordering:** Every product card and detail page dynamically formats order pre-filled messages with product titles, categories, and prices.
* **Dual-Theme System (Soft Luxury & Midnight):**
  * **Soft Luxury (Default):** Warm Greige (`#F5F2EC`), Soft Off-White (`#FCFAF7`), Champagne Gold (`#C8A45A`), and Muted Luxury Blush Pink (`#D9A5B3`).
  * **Midnight Luxury:** Rich Black (`#0D0D0E`), Dark Charcoal (`#141416`), and Imperial Gold (`#D4AF37`).
  * Instant switcher saved in `localStorage`.
* **Complete E-Commerce Sections:**
  1. Hero Product Carousel & Thumbnail Strip
  2. Handpicked Featured Products (Horizontal Carousel)
  3. Department Categories (Fine Jewellery, Watches, Earrings, Necklaces, Perfumes, Gift Sets)
  4. Trending Spotlight & Grid
  5. New Arrivals Grid
  6. Best Sellers Grid
  7. Shop By Occasion (Birthdays, Weddings, Anniversaries, Gifts for Her/Him)
  8. Brand Benefit Cards (Quality, Pricing, Velvet Boxes)
  9. Customer Reviews & Ratings
  10. Instagram Gallery (`@amjewellery`)
  11. Final WhatsApp Conversion Banner
  12. 5-Column Expanded Footer
* **Editorial Style Journal ([blog.php](blog.php)):** Articles on ring sizing guides, gift selection, and 35% oil concentration perfume sillage tips.
* **Owner Admin CMS ([admin/](admin/)):** Light JSON datastore backend for managing products, prices, stock levels, photo galleries, and WhatsApp numbers without heavy SQL database overhead.
* **PWA & SEO Infrastructure:** Web App Manifest (`manifest.json`), Service Worker (`sw.js`), offline page (`offline.html`), `sitemap.xml`, `robots.txt`, and `.htaccess` URL rewriting rules.

---

## 🏗️ Tech Stack

* **Frontend:** HTML5, Tailwind CSS (CDN), Custom CSS Variables (`assets/css/style.css`), Vanilla JavaScript (`assets/js/main.js`), FontAwesome 6.4.
* **Backend:** PHP 8.0+ (Native Execution, compatible with Apache / Nginx / XAMPP / Naijahost).
* **Data Storage:** Lightweight JSON database (`data/db_store.json`).
* **Icons & Fonts:** Google Fonts (`Playfair Display` + `Inter`), FontAwesome 6.

---

## 🚀 Quick Start & Local Setup

### Prerequisites
* **PHP 8.0 or higher** (installed via CLI, XAMPP, WampServer, or Laragon).
* **Node.js** (optional, for running automated test suites).

### Running Locally with PHP Built-in Server
1. Clone the repository:
   ```bash
   git clone https://github.com/your-username/am-jewellery-site.git
   cd am-jewellery-site
   ```
2. Start the development server using `npm`:
   ```bash
   npm run dev
   ```
   *Alternatively, start PHP directly via CLI:*
   ```bash
   php -S localhost:3000
   ```
3. Open your browser and navigate to:
   ```text
   http://localhost:3000
   ```

---

## 📦 Naijahost / CPanel Production Deployment

1. **Upload Files:** Upload all repository files directly to `public_html` or a subfolder on your cPanel host.
2. **PHP Version:** Ensure cPanel is set to **PHP 8.0 or PHP 8.2**.
3. **Permissions:** Ensure `data/db_store.json` has read/write permissions (`0644` or `0666`).
4. **HTTPS:** Secure the site with a free SSL certificate (Let's Encrypt / cPanel AutoSSL).

---

## 📂 Directory Structure

```text
am-jewellery-site/
├── admin/                 # Owner CMS Admin Panel
│   ├── enquiries.php      # Customer WhatsApp Inquiries Log
│   ├── gallery.php        # Photo Gallery Manager
│   ├── index.php          # Admin Dashboard Overview
│   ├── login.php          # Admin Authentication
│   ├── products.php       # Product Catalog CRUD
│   ├── profile.php        # Owner Security Settings
│   └── settings.php       # WhatsApp Number & Brand Config
├── api/                   # REST Endpoints for Admin Actions
│   └── store.php          # JSON Data Store Controller
├── assets/                # Design Tokens, Styles, JS & Photography
│   ├── css/
│   │   └── style.css      # Luxury Theme System & Typography
│   ├── images/            # High-Resolution Luxury Product Assets
│   └── js/
│       └── main.js        # Theme Toggle & Interactivity
├── data/                  # Lightweight File Database
│   └── db_store.json      # Product Catalog, Settings & Enquiries
├── docs/                  # Brand & Architectural Strategy Docs
│   ├── 01_brand_strategy.md
│   ├── 02_website_plan.md
│   ├── 03_design_system.md
│   ├── 04_content.md
│   └── 05_wireframes.md
├── includes/              # Shared Modular Components
│   ├── footer.php         # 5-Column Expanded Footer
│   └── header.php         # Sticky Header & Navigation Bar
├── tests/                 # Automated Test Suites
│   ├── test_qa.js         # Complete QA Audit Runner
│   └── test_runtime.js    # Runtime Data Verification
├── .gitignore             # Production Git Exclusions
├── .htaccess              # Apache URL Rewriting Rules
├── about.php              # About Us Page
├── blog.php               # Style & Care Journal
├── collections.php        # Full E-Commerce Catalog
├── config.php             # Global Site Settings & WhatsApp URL Formatter
├── contact.php            # Contact & Support Page
├── index.php              # Dynamic Homepage (12 Complete Sections)
├── jewellery.php          # Fine Jewellery Department Page
├── manifest.json          # PWA Web App Manifest
├── perfumes.php           # Fragrance Department Page
├── product.php            # Single Product Detail Page
├── robots.txt             # Search Engine Crawler Guidance
├── sitemap.xml            # SEO XML Sitemap
├── sw.js                  # PWA Offline Service Worker
└── watches.php            # Timepieces Department Page
```

---

## 🧪 Running Automated QA Tests

To run the automated QA audit and verify link integrity, image resolution, and PHP syntax:

```bash
node tests/test_qa.js
node tests/test_runtime.js
```

---

## 📄 License

Distributed under the ISC License. Designed and built by **Antigravity AI**.
