# Product Requirements Document (PRD)

# Simple E-Commerce System for UMKM

**Version:** 1.0
**Status:** Draft
**Author:** Naufal Firmansyah
**Last Updated:** August 2026

---

# 1. Project Overview

## 1.1 Background

Banyak pelaku UMKM masih mengandalkan media sosial dan marketplace sebagai media penjualan. Hal ini membuat branding menjadi kurang kuat serta data pelanggan tidak dimiliki secara langsung.

Proyek ini bertujuan membangun website e-commerce sederhana namun profesional yang dapat digunakan oleh UMKM untuk menjual produknya sendiri melalui website.

Sistem ini juga menjadi portofolio yang menunjukkan kemampuan pengembangan aplikasi menggunakan Laravel dengan implementasi pembayaran online, integrasi jasa pengiriman, serta dashboard admin berbasis Progressive Web App (PWA).

---

# 2. Product Vision

Membangun sistem e-commerce yang:

* Mudah digunakan oleh pemilik UMKM
* Memiliki tampilan modern dan elegan
* Cepat dan responsif
* Mudah dikembangkan di masa depan
* Siap digunakan sebagai produk nyata

---

# 3. Project Scope (MVP)

## Included Features

### Customer

* Landing Page
* Product Catalog
* Product Detail
* Search Product
* Filter Category
* Shopping Cart
* Checkout
* Shipping Cost (RajaOngkir)
* Payment Gateway (Midtrans)
* Order History
* Order Tracking
* Customer Profile

### Admin Dashboard (PWA)

* Dashboard Overview
* Product Management
* Category Management
* Inventory Management
* Order Management
* Customer Management
* Sales Report
* Profile Management

---

## Not Included (Future Version)

* Multi Vendor
* Loyalty Point
* Coupon
* Affiliate Program
* Live Chat
* AI Recommendation
* Multi Warehouse
* POS System
* Accounting

---

# 4. User Roles

## Guest

Can:

* Browse products
* Search products
* View product detail

Cannot:

* Checkout
* View order history

---

## Customer

Can:

* Register
* Login
* Manage profile
* Add to cart
* Checkout
* Pay order
* Track order
* View purchase history

---

## Admin

Can:

* Manage products
* Manage categories
* Manage inventory
* Manage orders
* View dashboard
* View reports

---

# 5. Technology Stack

## Backend

* Laravel 12
* PHP 8.3+
* MySQL 8
* Eloquent ORM
* Service Layer Pattern
* Form Request Validation

---

## Frontend (Customer)

* Blade
* Tailwind CSS
* Alpine.js
* Vite

---

## Admin Dashboard

* Laravel Livewire
* Flux UI
* Tailwind CSS
* Progressive Web App (PWA)

PWA Features:

* Installable
* Responsive
* App Icon
* Splash Screen
* Offline Cache untuk halaman dashboard dasar
* Mobile Friendly

---

## Third Party Integration

### Payment

* Midtrans Snap
* Midtrans Webhook

### Shipping

* RajaOngkir API

Features:

* Shipping Cost
* Courier Selection
* Estimated Delivery

---

# 6. UI / UX Requirements

## Design Style

Modern

Minimalist

Elegant

Professional

Clean Layout

White Space yang cukup

Rounded Corner

Soft Shadow

Responsive

Mobile First

---

## Color Palette

Primary:
Blue

Secondary:
White

Accent:
Emerald

Danger:
Red

Warning:
Orange

Success:
Green

---

## Typography

* Modern Sans Serif
* Clear hierarchy
* Comfortable spacing

---

## UI Components

* Card
* Table
* Badge
* Modal
* Drawer
* Toast Notification
* Pagination
* Search Bar
* Skeleton Loading
* Empty State

---

# 7. Customer Flow

## Step 1

Landing Page

↓

Banner

↓

Featured Products

↓

Categories

↓

New Products

---

## Step 2

Browse Product

↓

Search

↓

Filter Category

↓

Product List

---

## Step 3

Product Detail

Customer dapat melihat:

* Product Images
* Description
* Price
* Stock
* Variant
* Quantity

↓

Add to Cart

---

## Step 4

Shopping Cart

Customer dapat:

* Update Quantity
* Remove Item
* Continue Shopping

↓

Checkout

---

## Step 5

Checkout

Input:

* Shipping Address

↓

Choose Courier

↓

System request RajaOngkir

↓

Display Shipping Cost

↓

Customer memilih layanan pengiriman

---

## Step 6

Payment

Total:

Product

*

Shipping

=

Grand Total

↓

Payment menggunakan Midtrans Snap

↓

Status:

* Pending
* Paid
* Failed
* Expired

---

## Step 7

Webhook

Midtrans mengirim status pembayaran

↓

Laravel menerima callback

↓

Order Status diperbarui otomatis

---

## Step 8

Order Success

Customer melihat:

* Invoice
* Payment Status
* Shipping Status

---

## Step 9

Order History

Customer dapat melihat:

* Semua pesanan
* Detail pesanan
* Status pembayaran
* Status pengiriman

---

# 8. Admin Flow

Login

↓

Dashboard

↓

Lihat Ringkasan Penjualan

↓

Kelola Produk

↓

Kelola Kategori

↓

Update Stock

↓

Pesanan Masuk

↓

Verifikasi Pembayaran (otomatis melalui Midtrans)

↓

Proses Pesanan

↓

Input Nomor Resi

↓

Update Status

↓

Pesanan Selesai

---

# 9. Functional Requirements

## Product Management

Admin dapat:

* Tambah Produk
* Edit Produk
* Hapus Produk
* Upload Banyak Gambar
* Kelola Stok
* Kelola Varian
* Aktif/Nonaktif Produk

---

## Category

* CRUD Category

---

## Cart

Customer dapat:

* Tambah Produk
* Update Qty
* Hapus Produk

---

## Checkout

Customer dapat:

* Memilih alamat
* Memilih kurir
* Menghitung ongkir
* Melakukan pembayaran

---

## Payment

Integrasi Midtrans:

* Snap Payment
* Callback
* Status Sinkron Otomatis

---

## Shipping

Integrasi RajaOngkir:

* Kota Asal
* Kota Tujuan
* Courier
* Shipping Cost
* Estimated Delivery

---

## Order

Status:

* Pending
* Paid
* Processing
* Shipped
* Completed
* Cancelled

---

## Dashboard

Menampilkan:

* Total Sales
* Total Orders
* Total Products
* Low Stock Product
* Latest Orders

---

# 10. Non Functional Requirements

## Performance

* Loading < 3 detik
* Optimasi Query Database
* Lazy Loading Image

---

## Security

* CSRF Protection
* XSS Protection
* SQL Injection Protection
* Password Hashing
* Validation pada seluruh form

---

## Maintainability

* Clean Code
* Service Layer
* Reusable Component
* RESTful Structure

---

## Responsiveness

Support:

* Desktop
* Tablet
* Mobile

---

# 11. Success Criteria

Proyek dianggap berhasil apabila:

* Semua fitur utama berjalan dengan baik
* Pembayaran Midtrans berhasil
* RajaOngkir menampilkan ongkir dengan benar
* Dashboard PWA dapat di-install
* Website responsive
* Tidak ada bug kritis
* Siap digunakan UMKM

---

# 12. Future Improvements

* Wishlist
* Promo & Voucher
* Review Produk
* Email Notification
* WhatsApp Notification
* Export Laporan PDF & Excel
* Dashboard Analytics
* Multi Admin
* SEO Optimization
* Google Analytics
* Facebook Pixel

---

# 13. Estimated Timeline

| Phase                  | Estimasi |
| ---------------------- | -------- |
| UI Design              | 3 Hari   |
| Database Design        | 2 Hari   |
| Authentication         | 2 Hari   |
| Product Module         | 4 Hari   |
| Cart & Checkout        | 3 Hari   |
| Midtrans Integration   | 2 Hari   |
| RajaOngkir Integration | 2 Hari   |
| Admin Dashboard        | 5 Hari   |
| Testing & Bug Fix      | 3 Hari   |

**Total Estimasi:** ± 3–4 Minggu (MVP)

---

# 14. Estimated Project Budget

Karena proyek ini ditujukan untuk UMKM dan sekaligus menjadi portofolio, ruang lingkup dibuat sederhana namun tetap profesional.

**Estimasi Budget MVP:** **Rp1.000.000**

Budget tersebut mencakup:

* Analisis kebutuhan
* Desain UI sederhana
* Pengembangan website
* Dashboard Admin PWA
* Integrasi Midtrans
* Integrasi RajaOngkir
* Testing
* Deployment dasar

---

# 15. Conclusion

Simple E-Commerce System for UMKM merupakan aplikasi web yang dibangun menggunakan Laravel 12 dengan arsitektur yang bersih, ringan, dan mudah dikembangkan. Fokus utama proyek adalah menghadirkan solusi penjualan online yang profesional bagi UMKM dengan fitur inti seperti manajemen produk, checkout, pembayaran melalui Midtrans, integrasi ongkir RajaOngkir, serta dashboard admin berbasis PWA yang nyaman digunakan melalui perangkat mobile.

Dokumen ini menjadi acuan utama selama proses analisis, desain, pengembangan, hingga implementasi sistem.
