# AM JEWELLERY & PARFUMS — WEBSITE & TECHNICAL PLAN
**Document ID:** `DOC-02-PLAN`  
**Scope:** Tech Stack, Sitemap, Owner Admin Dashboard (CMS), WhatsApp Click-to-Chat, & Deployment Plan  
**Target Architecture:** Simple, Fast, Scalable Business Asset  
**Version:** 5.0.0 (Complete Admin CMS Alignment)  
**Last Updated:** 2026-07-23  

---

## 1. Tech Stack (Simple, Practical, Reliable)

```text
Frontend
- HTML5
- Tailwind CSS
- JavaScript

Backend
- PHP 8

Database
- MySQL

Hosting
- Naijahost
```

---

## 2. Business Owner Admin Dashboard (CMS Core Feature)

The admin panel allows the business owner to manage the website completely without editing code:

```text
Admin Dashboard (CMS)

├── Secure Login (admin/login.php)
├── Dashboard Overview (admin/index.php)
│   ├── Total Creations Count
│   ├── Active Listed Items
│   ├── Total Catalog Value
│   └── WhatsApp Channel Status
│
├── Product Management (admin/products.php)
│   ├── Add Product
│   ├── Edit Product
│   ├── Delete Product
│   ├── Product Images & Thumbnails
│   ├── Price & Currency
│   ├── Availability Status (Available / Sold Out / Pre-Order)
│   ├── Categories (jewellery, perfume, dual-set)
│   └── Collections (Nocturne, Imperial Radiance, Covenant)
│
├── Enquiries & Orders (admin/enquiries.php)
│   ├── Web Inquiry Messages
│   ├── WhatsApp Concierge Logs
│   └── Direct WhatsApp Reply Actions
│
├── Gallery & Hero Management (admin/gallery.php)
│   ├── Homepage Hero Background Image
│   └── Featured Collection Showcase Toggles
│
├── Site Settings & Branding (admin/settings.php)
│   ├── Business Name & Branding Slogan
│   ├── WhatsApp Phone Number (Global Site Parameter)
│   ├── Social Media Links (Instagram & Snapchat)
│   └── SEO Title & Meta Descriptions
│
└── Administrator Profile (admin/profile.php)
    └── Security Password Management
```

---

## 3. Streamlined Website Sitemap

1. **Homepage (`index.php` / `index.html`):** 8-Act narrative experience driving trust, discovery, and WhatsApp Click-to-Chat enquiries.
2. **About (`about.php` / `about.html`):** Maison story, fine gold craft, and bespoke fragrance philosophy.
3. **Collections (`collections.php` / `collections.html`):** Curated themes (*Nocturne, Imperial Radiance, Covenant*).
4. **Jewellery (`jewellery.php`):** Fine jewellery gallery with gold karat & gemstone filters.
5. **Perfumes (`perfumes.php`):** Haute Parfumerie decanter gallery.
6. **Product Details (`product.php?slug=...`):** Magazine-style PDP with dual-talisman scent pairing & direct WhatsApp Click-to-Chat button.
7. **Contact (`contact.php`):** WhatsApp Click-to-Chat & enquiry portal.
8. **Admin Panel (`/admin/`):** Password-protected owner CMS dashboard.

---

## 4. WhatsApp Click-to-Chat Integration

Clicking "Inquire via WhatsApp" opens a simple `wa.me` link with a prefilled message:

```php
<?php
function getWhatsAppLink($productTitle, $productCategory, $productPrice) {
    $phone = WHATSAPP_PHONE; // Owner's WhatsApp Phone Number from Settings
    $message = urlencode("Hello AM Jewellery, I am interested in acquiring the " . $productTitle . " (" . strtoupper($productCategory) . " - $" . number_format($productPrice) . "). Please let me know if it is available.");
    return "https://wa.me/" . $phone . "?text=" . $message;
}
?>
```

---

## 5. Version Control & Changelog

| Version | Date | Author | Description of Changes |
| :--- | :--- | :--- | :--- |
| **5.0.0** | 2026-07-23 | Lead Architect & Marketing Manager | Fully integrated Admin Dashboard (CMS) as a core feature covering login, dashboard overview, product CRUD, enquiries, gallery, site settings, and admin profile. |
