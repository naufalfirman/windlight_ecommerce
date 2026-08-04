# UI_GUIDELINES_CUSTOMER.md

> **Customer-Facing Storefront Design Guidelines**  
> **Style Reference:** Luxury Streetwear / Modern Minimalist Monochrome (RUCAS / High-End Fashion Inspired)  
> **Version:** 2.1 (Customer Side Only - Fully Responsive)  
> **Target Platform:** Web & Mobile Web Storefront  

---

## 1. Design Philosophy

Tampilan customer-side mengusung gaya **Modern High-Fashion & Minimalist Luxury**. Fokus utama dari antarmuka ini adalah penekanan pada ketajaman visual produk, tata letak yang presisi, kontras yang tinggi, serta pengalaman belanja yang intuitif tanpa elemen visual dekoratif yang berlebihan.

* **High-Contrast Monochrome:** Penggunaan warna dominan hitam, putih, dan abu-abu netral untuk menjaga fokus utama pengguna pada gambar produk.
* **Clean, Spacious & Structured:** Pemanfaatan ruang (*padding/margin*) yang proporsional dengan batas (*border*) tipis dan tegas.
* **Serif Elegance + Sans-Serif Utility:** Perpaduan tipografi Serif yang elegan untuk nama brand dan nama produk dengan font Sans-Serif yang bersih untuk informasi teknis serta navigasi.
* **Zero Distraction Catalog:** Kartu produk dibuat bersih (*clean*) tanpa tombol aksional berlebihan di atas gambar, mengutamakan estetika galeri eksklusif.

---

## 2. Color System

| Design Token | Hex Code | Tailwind / Usage | Penerapan |
| :--- | :--- | :--- | :--- |
| **Primary Base** | `#000000` | `bg-black` / `text-black` | Tombol utama, header teks, nama brand, elemen aktif. |
| **Secondary Base** | `#FFFFFF` | `bg-white` / `text-white` | Latar belakang utama, kartu, teks di atas latar gelap. |
| **Neutral Border** | `#E5E7EB` | `border-gray-200` | Border kartu produk, sidebar filter, divider bar. |
| **Surface Muted** | `#F9FAFB` | `bg-gray-50` | Latar belakang input, hover state item filter. |
| **Text Primary** | `#111827` | `text-gray-900` | Nama produk, judul section, harga utama. |
| **Text Secondary** | `#6B7280` | `text-gray-500` | Placeholder, label filter, breadcrumb, subtitle. |
| **Badge / Status** | `#F3F4F6` | `bg-gray-100` | Label kategori, status ketersediaan, tag ukuran. |

---

## 3. Typography Rules

### Font Family
* **Heading / Brand / Product Name:** `Playfair Display`, `Cinzel`, atau `Times New Roman` (Serif).
* **Body / Navigation / Filters / UI Utility:** `Inter`, `Helvetica Neue`, atau `sans-serif`.

### Font Sizing & Scale (Responsive)
* **Brand Header Logo:**
  * Mobile: `20px - 22px` (`text-xl font-bold tracking-[0.2em]`)
  * Desktop: `26px - 28px` (`text-2xl font-bold tracking-[0.25em]`)
* **Hero Banner Title:**
  * Mobile: `24px - 28px` (`text-2xl font-bold`)
  * Desktop: `36px - 40px` (`text-4xl font-bold`)
* **Product Card Title:**
  * Mobile: `12px - 13px` (`text-xs font-semibold`)
  * Desktop: `13px - 14px` (`text-sm font-semibold`)
* **Product Price:** `13px - 14px` | Medium, Sans-Serif / Serif.
* **Sidebar Filter Title:** `14px` | Bold / Semi-Bold, Sans-Serif (`text-gray-900`).

---

## 4. Responsive Breakpoints & Layout Architecture

### Standard Breakpoints (Mobile-First Approach)
* **Mobile (SM):** `< 640px`
* **Tablet (MD):** `640px - 1023px`
* **Desktop (LG):** `1024px - 1279px`
* **Wide Desktop (XL):** `≥ 1280px`

### Container Width & Spacing
* **Max Width Container:** `1440px` (`max-w-[1440px] mx-auto`)
* **Horizontal Padding:**
  * Mobile: `px-4` (16px)
  * Tablet: `px-6` (24px)
  * Desktop: `px-8` (32px)

---

## 5. Responsive Component Behavior

### A. Navigation Bar (Header)
* **Desktop (≥ 1024px):**
  * Layout 3 Kolom (`grid grid-cols-3` atau Flexbox Spread).
  * Kiri: Menu Navigasi Link (Home, New Arrivals, Categories, Sale).
  * Tengah: Brand Logo (**R U C A S**) centered.
  * Kanan: Icon Search, Cart Icon, Account Icon.
* **Mobile & Tablet (< 1024px):**
  * Fixed Header Height `60px`, Sticky Top.
  * Kiri: Icon Hamburger Menu (membuka Slide-over Mobile Menu).
  * Tengah: Brand Logo (**R U C A S**) centered.
  * Kanan: Search & Shopping Bag Icon (2 ikon utama agar tidak sempit).

### B. Responsive Catalog & Filter Layout
* **Desktop Layout (≥ 1024px):**
  * Sidebar Filter statis di sebelah kiri (`w-[260px]` / `w-[280px]`).
  * Product Grid di sebelah kanan (`grid-cols-3` atau `grid-cols-4`, `gap-6`).
* **Mobile / Tablet Layout (< 1024px):**
  * **Sidebar Filter disembunyikan secara default.**
  * Digantikan oleh **Top Sticky Filter Bar**:
    * Tombol *"Filter & Kategori"* (membuka Bottom Sheet atau Slide-over Drawer dari kiri/bawah).
    * Dropdown *"Urutkan"* (`urutan : Terbaru`) di sebelah kanan.
  * Product Grid:
    * Tablet: `grid-cols-2 lg:grid-cols-3`, `gap-4`.
    * Mobile: `grid-cols-1` atau `grid-cols-2`, `gap-3`.

### C. Category Banner / Hero Section
* **Desktop:** Aspect Ratio `21:9` atau `16:5` dengan teks di kiri bawah (`bottom-8 left-8`).
* **Mobile:** Aspect Ratio `4:3` atau `16:9` agar gambar tetap proporsional tanpa terpotong tajam, teks di kiri bawah (`bottom-4 left-4`).

### D. Product Card Specification (Responsive Design)
* **Card Container:**
  * `bg-white border border-gray-200 rounded-xl p-3 lg:p-4 hover:shadow-md transition-shadow`
* **Product Image Box:**
  * Aspect Ratio: `1:1` atau `3:4` (Portrait).
  * Touch-friendly hover effect (active/tap state untuk perangkat sentuh).
* **Product Info:**
  * Teks rata tengah (*center-aligned*).
  * Judul produk disesuaikan max 2 baris (`line-clamp-2`) agar tinggi antar kartu sejajar di tampilan 2 kolom mobile.

---

## 6. Product Detail Page (PDP) Responsive Rules

* **Desktop Layout (≥ 1024px):**
  * 2-Column Split View (`grid-cols-2 gap-12`).
  * Kiri: Gallery foto vertikal / grid 2x2.
  * Kanan: Sticky Product Info & Action Section.
* **Mobile Layout (< 1024px):**
  * 1-Column Stacked View.
  * Atas: Horizontal Swipe Image Carousel dengan indikator titik (*dots pagination*).
  * Bawah: Title, Harga, Selector Ukuran, dan Deskripsi.
  * **Sticky Bottom Bar (Mobile Only):**
    * Fixed bar di bagian paling bawah layar (`fixed bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-200 z-40`).
    * Berisi tombol utama **ADD TO CART** full-width agar mudah dijangkau dengan jempol (Min touch target height: `48px`).

---

## 7. Touch & Mobile Optimization Rules

1. **Minimum Touch Target:**
   * Semua elemen interaktif (tombol, ikon, filter checkbox, selector ukuran) di mobile memiliki ukuran area sentuh minimal `44px x 44px` atau `48px` tinggi tombol.
2. **Horizontal Scrolling:**
   * Pada mobile, daftar kategori cepat (*pills category*) atau rekomendasi produk menggunakan `overflow-x-auto` dengan `scrollbar-none` & `snap-x` untuk gestur *swipe* yang mulus.
3. **Prevent Horizontal Layout Overflow:**
   * Penggunaan wajib `box-sizing: border-box` dan `max-w-full` pada container utama untuk mencegah halaman bergeser ke samping (*horizontal bounce/overscroll*).
