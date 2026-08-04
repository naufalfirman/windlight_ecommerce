# Windlight E-Commerce

<div align="center">
  <img src="public/images/windlight_black.png" alt="Windlight Logo" width="300"/>
  <br>
  <h3>Premium Jacket & Fashion Indonesia</h3>
  <p>A full-stack, responsive e-commerce web application built with Laravel, Livewire, and Tailwind CSS.</p>
</div>

---

## 📖 Overview
**Windlight** is a modern, premium e-commerce platform designed for a streetwear and jacket fashion brand. It features a custom-built storefront with a highly optimized, mobile-first user experience. The application includes a comprehensive product catalog, dynamic filtering, a custom image gallery, a shopping cart system, and an integrated WhatsApp checkout flow. 

Built with performance, SEO, and aesthetics in mind, Windlight serves as a showcase of modern full-stack web development using the TALL stack (Tailwind, Alpine, Laravel, Livewire).

## ✨ Key Features

### 🛍️ Storefront & User Experience
- **Premium UI/UX:** Minimalist, high-end design using Tailwind CSS with custom typography (Jersey M54 for branding, Barlow Condensed for headings, and Inter for body text).
- **Mobile-First Design:** Features like sticky bottom navigation for cart/checkout and off-canvas mobile filters provide a native-app-like experience.
- **Product Catalog & Filtering:** Dynamic, category-based filtering allowing users to seamlessly browse products.
- **Interactive Product Details:** Custom thumbnail-to-main-image gallery switching.
- **WhatsApp Checkout Integration:** Streamlined order processing that formats cart data into a structured WhatsApp message for easy seller-buyer communication.
- **Localization:** Fully localized in Indonesian (ID) for the target market.

### ⚙️ Admin & Backend
- **Admin Dashboard:** Secure backend for managing the product catalog, categories, and orders.
- **Product Lifecycle Management (CRUD):** Advanced product service handling image uploads, dynamic updates, and automatic cleanup of orphaned image files.
- **Livewire Integration:** Reactive UI components for real-time state management without page reloads.

### 🚀 SEO & Performance
- **Dynamic XML Sitemap:** Automated generation of `sitemap.xml` for all products and categories to ensure optimal Google Search Console indexing.
- **Per-Page SEO:** Dynamic Meta Descriptions, Canonical URLs, and Open Graph (OG) tags tailored for each product.
- **Robots.txt Configuration:** Proper crawler directives integrated natively.

## 🛠️ Tech Stack
- **Backend:** Laravel 11 (PHP)
- **Frontend:** Livewire 3, Blade Templates, Alpine.js
- **Styling:** Tailwind CSS
- **Database:** MySQL / SQLite
- **Assets:** Vite

## 🚀 Getting Started

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js & NPM

### Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/yourusername/windlight_ecommerce.git
   cd windlight_ecommerce
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies:**
   ```bash
   npm install
   npm run build
   ```

4. **Environment Setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Configure your database settings in the `.env` file and set `APP_URL=https://windlight.store` (or localhost for development).*

5. **Run Migrations & Seeders:**
   ```bash
   php artisan migrate --seed
   ```

6. **Serve the application:**
   ```bash
   php artisan serve
   ```

## 📸 Screenshots
*(We recommend taking a few screenshots of your Homepage, Product Catalog, Product Detail, and Mobile View, then placing them in a `/docs` folder and linking them here to make your GitHub repo stand out!)*

## 👨‍💻 Author
- **[Your Name/Username]** - *Full-Stack Developer* - [Link to your LinkedIn/Portfolio]

---
*This project was developed as a showcase of full-stack Laravel development capabilities, focusing on e-commerce architecture, premium UI design, and technical SEO best practices.*
