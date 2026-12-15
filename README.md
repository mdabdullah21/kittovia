# Kittovia – Custom WooCommerce & Standalone WordPress Theme

**Kittovia** is a custom, ultra-fast, and lightweight WordPress theme engineered for premium cat-accessories dropshipping stores (UK market first). It delivers a playful, tactile, and premium brand aesthetic with zero third-party parent theme dependencies, zero page-builder bloat, and full native visual customizer controls.

---

## 🎨 Design Tokens & Aesthetic Standards

- **Colors**:
  - `ink`: `#1E1B2E` (Deep contrasting outlines, buttons & primary typography)
  - `tangerine`: `#FF6B35` (Signature playful brand accent)
  - `tangerine-dark`: `#C94E22` (Active/hover state)
  - `butter`: `#FFD166` (Warm sunny tags & highlights)
  - `blush`: `#F9DDD6` (Soft velvet backgrounds)
  - `lilac`: `#D9CCF5` (Gentle lavender pastel accents)
  - `paper`: `#FFF8EF` (Warm background tone)
  - `body-text`: `#4A4658` (Accessible high-contrast reading text)
  - `white`: `#FFFFFF`
- **Typography** (100% Self-Hosted WOFF2 with `font-display: swap`):
  - **Headings**: *Bricolage Grotesque* 700 / 800
  - **Body**: *DM Sans* 400 / 500 / 700
  - **Handwritten Notes**: *Caveat* 600
- **Graphic Style**:
  - `2.5px solid #1E1B2E` ink borders
  - Hard offset shadows: `4px 4px 0 #1E1B2E` (or tangerine)
  - Border radii: `14px` to `32px` (varied corner radii on cards)
  - Tilted stickers & tags (`-3.5deg` to `+3deg`)

---

## 🚀 Homepage Sections (In Exact Sequence)

1. **Scrolling announcement marquee**: Ink bar with continuous smooth ticker (`✦ FREE UK DELIVERY OVER £35 ✦`).
2. **Header**: Logo (cat-ear mark + "kittovia" wordmark), navigation menu, search modal, and live bag button with real-time AJAX cart badge.
3. **Hero**: Headline *"Small joys for big personalities."* with hand-drawn SVG underline under *"big"*, organic blob cat image with hard offset shadow, rotated *"New winter drop"* sticker, floating best-seller card, and handwritten Caveat note *"nap-tested, obviously"*.
4. **Big tangerine marquee band**: *"PLAY ✦ NAP ✦ PURR ✦ REPEAT"*.
5. **"What's your cat in the mood for?" Bento Grid**: 4 category tiles (Play / Nap / Snack / Groom) with custom pastel accents.
6. **Best sellers**: 8 products grid with varied corner radii, tilted tags, and instant AJAX `+` add-to-cart buttons.
7. **Two spotlight sections (01 / 02)**: Sleep Architecture & Play Essentials with tilted visual frames, badges, and primary CTAs.
8. **Parallax banner**: *"Made for the way cats really live."* (desktop fixed parallax, automatically switches to standard scroll under 900px).
9. **Reviews**: Taped-note cards displaying approved 4★+ reviews with authentic washi tape graphic. Gracefully hides if no reviews exist.
10. **Founder note & 3 promises**: Lined paper pattern note in Caveat font with paw seal + 3 promise cards (Whisker-Safe, Chew-Safe, [X]-day nap trial).
11. **Newsletter block**: Organic cat-ear silhouette top shape with newsletter subscription form.
12. **Footer**: Giant fluid *"kittovia"* wordmark, UK dispatch badge, quick links, and payment method icons.

---

## 🐾 Signature Interaction: Paw-Print Cursor Trail

- **Location**: `assets/js/paw-trail.js` and `assets/css/paw-trail.css`
- **Behavior**:
  - Active only on desktop devices (`(pointer: fine)`).
  - Automatically disabled when `prefers-reduced-motion: reduce` is detected.
  - Drops a crisp vector paw print every **~64px of mouse travel**.
  - Alternates left and right of the trajectory for an authentic walking gait.
  - Rotates dynamically to match mouse movement direction.
  - Alternates between ink (`#1E1B2E`) and tangerine (`#FF6B35`).
  - Fades out smoothly from `0.6` opacity over **2.4 seconds**.
  - Uses a **ring buffer of max 12 reusable DOM nodes** with `requestAnimationFrame` and passive listeners for zero FPS drop.
  - Enqueued strictly on homepage and product pages.

---

## 🛠️ Visual Customizer Guide (No Page Builder Required)

To customize all text and images without touching code:
1. Go to your WordPress Admin dashboard: **Appearance → Customize**.
2. Click on **Kittovia Store Settings**.
3. You will find dedicated panels for:
   - **1. Announcement Bar**: Toggle on/off and edit ticker text.
   - **2. Hero Section**: Upload hero cat photo, change headline, subhead, sticker text, CTA button link, and handwritten note.
   - **3. Tangerine Marquee Band**: Change marquee text.
   - **4. Spotlight Sections (01 & 02)**: Upload spotlight images, edit headings, descriptions, and CTA links.
   - **5. Parallax Banner**: Upload banner background image and edit headline.
   - **6. Founder Note & Promises**: Edit founder letter, signature, and the 3 brand promises.
4. Changes appear in the **Live Preview** in real-time. Click **Publish** to save.

---

## 📦 Setting Up Products & Categories

To populate the homepage with your dropshipping products:

### 1. Categories
Create the following product categories under **Products → Categories**:
- `Play` (Slug: `play`)
- `Nap` (Slug: `nap`)
- `Snack` (Slug: `snack`)
- `Groom` (Slug: `groom`)

### 2. Products
Add 8 products with high-quality square photos (WebP recommended):
- Assign them to their respective mood category.
- If importing from AliExpress or CJ Dropshipping via an import plugin (e.g. DSers, AliDropship, or CJdropshipping), products will automatically integrate with WooCommerce pricing, variations, and stock.
- The theme's built-in shop engine provides fallback demo products so the storefront looks stunning immediately even before products are imported.

---

## ⚡ Performance & PageSpeed Optimizations

- **Self-Hosted Fonts**: Bricolage Grotesque, DM Sans, and Caveat are stored in `assets/fonts/` as WOFF2 with `<link rel="preload">` in `<head>`.
- **Zero Render-Blocking JS**: All custom scripts use the `defer` attribute.
- **Conditional Enqueueing**:
  - `front-page.css` loads only on the homepage.
  - `product.css` loads only on single product and archive pages.
  - `cart-checkout.css` loads only on cart and checkout pages.
- **Image Optimization**: WebP images with explicit `width` and `height` to prevent Cumulative Layout Shift (CLS < 0.1). High fetchpriority on the above-the-fold hero image (`fetchpriority="high"`).
- **Core Clean-up**: Built-in emojis and block library styles removed on non-block pages.
