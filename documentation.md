# AURA | Luxury Boutique Documentation

![AURA Hero](file:///C:/Users/Helal/.gemini/antigravity/brain/24cb0e97-8911-478d-9a79-df7cd3f4b23c/luxury_hero_abstract_1774911185642.png)

## 1. Project Overview
**AURA** is a high-end, editorial-style e-commerce platform designed for the curation and sale of architectural objects and luxury boutique pieces. The platform prioritizes a cinematic user experience, blending minimalist aesthetics with high-performance functionality.

- **Purpose**: To provide a seamless, premium shopping experience that feels like a digital gallery.
- **Target Audience**: Collectors, interior designers, and luxury enthusiasts.
- **Key Features**:
    - **Cinematic Shop Catalog**: Multi-criteria filtering (Category, Price, Rating, Stock).
    - **Silent Cart Interaction**: Atmospheric toast notifications for "Add to Bag" actions.
    - **Checkout Guard**: Intelligent validation to prevent empty-cart navigation.
    - **Admin Command Center**: Complete oversight of products, categories, and luxury orders.

---

## 2. Tech Stack
The platform is built on a modern, high-performance stack:
- **Backend**: Laravel 10.x (PHP 8.1+)
- **Frontend Logic**: Alpine.js (Reactive UI states)
- **Styling**: Tailwind CSS (Utility-first custom design system)
- **Animations**: GSAP & ScrollTrigger (Cinematic reveals and smooth scrolling)
- **Storage**: MySQL / MariaDB (Product & Order persistence)

---

## 3. Folder Structure
The project follows standard Laravel conventions with specialized view layering:

```text
AURA/
├── app/
│   ├── Http/Controllers/      # Logic for Shop, Cart, and Admin
│   ├── Models/                # Product, Category, and Order schemas
│   └── Requests/              # Boutique data validation (StoreProductRequest)
├── resources/
│   ├── views/
│   │   ├── admin/             # High-end management dashboard
│   │   ├── layouts/           # Global application shells (app, admin)
│   │   ├── partials/          # Reusable fragments (filters, cart-items)
│   │   ├── shop/              # Boutique catalog and grid logic
│   │   └── welcome.blade.php  # Cinematic landing experience
│   └── css/app.css            # Custom glassmorphism & typography tokens
├── public/                    # Optimized assets and boutique images
└── routes/web.php            # Semantic URL mapping
```

---

## 4. Pages Overview

### | Welcome / Landing
A cinematic introduction featuring ultra-large fluid typography and persistent glassmorphism navigation.
- **Hero**: GSAP-animated arrival sequence.
- **Featured**: Curated highlight of top-tier boutique pieces.

### | The Boutique (Shop)
A high-density editorial grid for discovery.
- **Mobile Filters**: Slide-out modal refinement system.
- **Desktop Filters**: Sticky sidebar with immediate feedback.

### | Order Wizard (Checkout)
A focused, distraction-free environment for finalizing investments.
- **Interactive Steps**: Shipping → Payment → Review.
- **Validation**: Strict guard against empty sessions.

### | Admin Dashboard
A minimal, powerful interface for boutique management.
- **Product CRUD**: Management of boutique metadata (Rating, Stock, Featured status).
- **Order Insight**: Detailed review of customer purchases and shipping status.

---

## 5. Key Functionalities

### High-Performance Cart
The cart operates silently via AJAX, ensuring the cinematic flow is never interrupted by full-page reloads.
```javascript
// Global Cart Logic in app.blade.php
async function updateCart(productId, action) {
    const response = await fetch(`/cart/update/${productId}`, {
        method: 'POST',
        body: JSON.stringify({ qty_action: action })
    });
    // Silent UI updates for badge and totals
}
```

### Boutique Refinement (Filters)
Filters synchronize across viewports, using a dual-state logic for desktop (immediate) and mobile (manual apply).

---

## 6. Design System & Aesthetics
AURA employs a **Dark Luxury** design language:
- **Typography**: `Playfair Display` (Serif) for elegance, `Inter` (Sans) for architectural clarity.
- **Color Palette**:
    - `aura-dark`: #0F0F0F (Neutral depth)
    - `aura-gold`: #C5A059 (Premium accents)
    - `aura-soft`: #FBFBFB (Tactile text)
- **Glassmorphism**: High-blur backdrops (`backdrop-blur-3xl`) for all interactive modals and headers.

---

## 7. Deployment
The project is optimized for high-performance hosting environments.

- **GitHub Repository**: [ahmedhelllalll/aura](https://github.com/ahmedhelllalll/aura)
- **Live Atmosphere**: [aura.rf.gd](https://aura.rf.gd)

### Production Optimization
```bash
php artisan optimize:clear
npm run build
```

---
*Documentation Version: 1.0.0 | March 2026*
