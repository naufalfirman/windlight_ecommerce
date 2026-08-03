TASKS.md

Simple E-Commerce System for UMKM

«Project Goal: Build a simple, modern, and maintainable e-commerce system for UMKM using Laravel 12 with Midtrans payment integration, RajaOngkir shipping cost calculation, and a PWA-based admin dashboard.»

---

Project Rules

Before implementing any feature, always follow these rules:

- Read "PRD.md" before starting development.
- Follow the architecture defined in "TDD.md".
- Use Laravel 12 best practices.
- Keep controllers thin.
- Place business logic inside the Service Layer.
- Validate every request using Form Requests.
- Use Eloquent ORM.
- Use Tailwind CSS for styling.
- Use Livewire + Flux UI for the admin dashboard.
- Build reusable Blade and Livewire components.
- Write clean, readable, and maintainable code.
- Follow PSR-12 coding standards.
- Do not implement features outside the MVP scope unless explicitly requested.

---

Phase 1 — Project Initialization

Task 1.1

- [x] Create a new Laravel 12 project
- [x] Configure environment variables
- [x] Connect MySQL database
- [x] Install Laravel Breeze (Authentication)
- [x] Install Tailwind CSS
- [x] Install Livewire
- [x] Install Flux UI
- [x] Configure Vite

---

Task 1.2

- [x] Create Git repository
- [x] Configure ".gitignore"
- [x] Create README
- [x] Create base folder structure
- [x] Create Services directory

---

Phase 2 — Database Design

Task 2.1

Create migrations for:

- [x] users
- [x] categories
- [x] products
- [x] product_images
- [x] carts
- [x] cart_items
- [x] addresses
- [x] orders
- [x] order_items

---

Task 2.2

Create Models

- [x] User
- [x] Category
- [x] Product
- [x] ProductImage
- [x] Cart
- [x] CartItem
- [x] Address
- [x] Order
- [x] OrderItem

---

Task 2.3

Create Relationships

- [x] belongsTo
- [x] hasMany
- [x] hasOne
- [x] eager loading optimization

---

Phase 3 — Authentication

- [x] Register
- [x] Login
- [x] Logout
- [x] Forgot Password
- [ ] Email Verification (Optional)
- [x] Role Middleware
- [x] Admin Authorization
- [x] Customer Authorization

---

Phase 4 — Customer Website

Landing Page

- [x] Hero Banner
- [x] Featured Products
- [x] Categories
- [x] New Products

---

Product

- [x] Product List
- [x] Product Detail
- [x] Product Search
- [x] Category Filter
- [x] Pagination

---

Shopping Cart

- [x] Add to Cart
- [x] Update Quantity
- [x] Remove Item
- [x] Cart Summary

---

Checkout

- [x] Shipping Address
- [x] RajaOngkir Integration
- [x] Courier Selection
- [x] Shipping Cost Calculation
- [x] Order Summary

---

Payment

- [x] Midtrans Snap
- [x] Payment Callback
- [x] Payment Status
- [x] Success Page
- [ ] Failed Page

---

Orders

- [x] Order History
- [x] Order Detail
- [x] Order Tracking

---

Customer Profile

- [x] Edit Profile
- [x] Change Password
- [ ] Manage Address

---

Phase 5 — Admin Dashboard (PWA)

Dashboard

- [x] Sales Summary
- [x] Latest Orders
- [x] Total Products
- [x] Total Customers
- [x] Low Stock Alert

---

Product Management

- [x] Create Product
- [x] Edit Product
- [x] Delete Product
- [x] Upload Images
- [x] Manage Stock
- [x] Product Status

---

Category Management

- [x] CRUD Category

---

Order Management

- [x] View Orders
- [x] Order Detail
- [x] Update Status
- [x] Input Tracking Number

---

Customer Management

- [x] Customer List
- [x] Customer Detail

---

## Phase 6: PWA (Progressive Web App) - COMPLETE

- [x] Install PWA package (Native Implementation)
- [x] Configure Manifest
- [x] Configure Icons
- [x] Configure Splash Screen (Handled by OS via manifest)
- [x] Offline Cache (basic)
- [x] Install Prompt (Browser native)
- [x] Test Installability

---

Phase 7 — Service Layer

Create:

- [x] ProductService
- [x] CartService
- [x] CheckoutService
- [x] OrderService
- [x] MidtransService
- [x] RajaOngkirService

---

Phase 8 — Validation

Create Form Requests

- [x] ProductRequest
- [x] CategoryRequest
- [x] CheckoutRequest
- [x] ProfileRequest

---

Phase 9 — UI Components

Build reusable components

- [x] Navbar
- [x] Footer
- [x] Sidebar
- [x] Product Card
- [x] Button
- [x] Badge
- [x] Modal
- [x] Table
- [x] Pagination
- [x] Toast Notification
- [x] Loading Skeleton
- [x] Empty State

---

Phase 10 — Testing

- [ ] Authentication Testing
- [ ] Product Testing
- [ ] Cart Testing
- [ ] Checkout Testing
- [ ] Payment Testing
- [ ] Shipping Testing
- [ ] Admin Dashboard Testing
- [ ] Responsive Testing
- [ ] PWA Testing

---

Phase 11 — Performance Optimization

- [ ] Optimize Queries
- [ ] Add Database Indexes
- [ ] Optimize Images
- [ ] Enable Caching
- [ ] Optimize Laravel

---

Phase 12 — Deployment

- [ ] Configure Production Environment
- [ ] Run Migrations
- [ ] Seed Initial Data
- [ ] Storage Link
- [ ] Optimize Application
- [ ] Final Testing

---

Definition of Done

A task is considered complete when:

- All acceptance criteria are satisfied.
- Code follows PSR-12 and Laravel best practices.
- Business logic is placed in the Service Layer.
- Validation is implemented using Form Requests.
- UI is responsive on desktop, tablet, and mobile.
- No critical bugs remain.
- Code is documented where necessary.
- Feature has been manually tested.

---

MVP Completion Checklist

- [x] Authentication
- [ ] Customer Website
- [x] Product Management
- [x] Shopping Cart
- [x] Checkout
- [x] RajaOngkir Integration
- [x] Midtrans Integration
- [x] Order Management
- [x] Admin Dashboard (PWA)
- [ ] Responsive UI
- [ ] Production Ready MVP

---

Target Timeline: 3–4 Weeks

Target Budget: Rp1.000.000 (MVP)

Project Status: Ready for Development 🚀