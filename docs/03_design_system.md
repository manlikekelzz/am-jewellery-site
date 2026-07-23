# AM JEWELLERY & PARFUMS — DESIGN SYSTEM SPECIFICATION
**Document ID:** `DOC-03-DESIGN`  
**Scope:** Aesthetic Style, Visual Tokens, Typography, & UI Components  
**Design Philosophy:** Dark Cinematic Luxury (`#0D0D0E`), 18K Imperial Gold (`#D4AF37`), Museum Elegance  
**Version:** 4.0.0 (Pragmatic Business Asset)  
**Last Updated:** 2026-07-23  

---

## 1. Aesthetic Direction

The design style is **Editorial, Fine Art, Architecture, and High-End Perfumery**.

Visitors should not feel like they are on a generic shopping website. They should feel like they have entered an exclusive luxury salon.

* **Feel:** Luxury, Confidence, Mystery, Elegance, Craftsmanship, Exclusivity, Timelessness, Quiet Power.
* **Rules:** Never look like a template. Never look cheap. Everything breathes with generous spacing.

---

## 2. Color Palette & Visual Tokens (Tailwind Integration)

```css
/* Color Palette */
.bg-nocturne-obsidian  { background-color: #0D0D0E; } /* Dark Void Canvas */
.bg-nocturne-card      { background-color: #141416; } /* Card & Modal Surface */
.border-nocturne       { border-color:     #26262A; } /* Subtle Divider Lines */

.text-gold-imperial    { color: #D4AF37; } /* 18K Imperial Gold */
.text-gold-champagne   { color: #C5A059; } /* Soft Muted Gold Accent */

.text-silk-alabaster   { color: #F7F5F0; } /* Primary Text & Light Canvas */
.text-silk-muted       { color: #A1A1AA; } /* Subdued Meta Specs */
```

---

## 3. Typography Hierarchy

- **Primary Headings:** *Cormorant Garamond* / *Didot* (Serif, High Contrast, Regal).
- **Body & Specs Text:** *Inter* / *System Sans* (Clean legibility, subtle line-height).

---

## 4. Key UI Components

1. **`Navbar`:** Fixed translucent top bar with gold logo, navigation links, and direct WhatsApp Click-to-Chat button.
2. **`LuxuryHero`:** Narrative full-viewport section with ambient video background and quiet serif title.
3. **`ProductCard`:** Minimalist card displaying photography, gold karat/volume specs, dual-talisman link, price, and "Inquire via WhatsApp" button.
4. **`DualTalismanSection`:** Editorial split section pairing fine jewellery with matching perfume decanters on product pages.
5. **`ContactModal`:** Direct enquiry popup pre-filled for WhatsApp Click-to-Chat.
6. **`Footer`:** Architectural footer with trust seals and social media links.

---

## 5. Version Control & Changelog

| Version | Date | Author | Description of Changes |
| :--- | :--- | :--- | :--- |
| **4.0.0** | 2026-07-23 | Art Director & Marketing Manager | Cleaned up design system specs, updated to WhatsApp Click-to-Chat, and removed extraneous fluff. |
