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

- [ ] Create a new Laravel 12 project
- [ ] Configure environment variables
- [ ] Connect MySQL database
- [ ] Install Laravel Breeze (Authentication)
- [ ] Install Tailwind CSS
- [ ] Install Livewire
- [ ] Install Flux UI
- [ ] Configure Vite

---

Task 1.2

- [ ] Create Git repository
- [ ] Configure ".gitignore"
- [ ] Create README
- [ ] Create base folder structure
- [ ] Create Services directory

---

Phase 2 — Database Design

Task 2.1

Create migrations for:

- [ ] users
- [ ] categories
- [ ] products
- [ ] product_images
- [ ] carts
- [ ] cart_items
- [ ] addresses
- [ ] orders
- [ ] order_items

---

Task 2.2

Create Models

- [ ] User
- [ ] Category
- [ ] Product
- [ ] ProductImage
- [ ] Cart
- [ ] CartItem
- [ ] Address
- [ ] Order
- [ ] OrderItem

---

Task 2.3

Create Relationships

- [ ] belongsTo
- [ ] hasMany
- [ ] hasOne
- [ ] eager loading optimization

---

Phase 3 — Authentication

- [ ] Register
- [ ] Login
- [ ] Logout
- [ ] Forgot Password
- [ ] Email Verification (Optional)
- [ ] Role Middleware
- [ ] Admin Authorization
- [ ] Customer Authorization

---

Phase 4 — Customer Website

Landing Page

- [ ] Hero Banner
- [ ] Featured Products
- [ ] Categories
- [ ] New Products

---

Product

- [ ] Product List
- [ ] Product Detail
- [ ] Product Search
- [ ] Category Filter
- [ ] Pagination

---

Shopping Cart

- [ ] Add to Cart
- [ ] Update Quantity
- [ ] Remove Item
- [ ] Cart Summary

---

Checkout

- [ ] Shipping Address
- [ ] RajaOngkir Integration
- [ ] Courier Selection
- [ ] Shipping Cost Calculation
- [ ] Order Summary

---

Payment

- [ ] Midtrans Snap
- [ ] Payment Callback
- [ ] Payment Status
- [ ] Success Page
- [ ] Failed Page

---

Orders

- [ ] Order History
- [ ] Order Detail
- [ ] Order Tracking

---

Customer Profile

- [ ] Edit Profile
- [ ] Change Password
- [ ] Manage Address

---

Phase 5 — Admin Dashboard (PWA)

Dashboard

- [ ] Sales Summary
- [ ] Latest Orders
- [ ] Total Products
- [ ] Total Customers
- [ ] Low Stock Alert

---

Product Management

- [ ] Create Product
- [ ] Edit Product
- [ ] Delete Product
- [ ] Upload Images
- [ ] Manage Stock
- [ ] Product Status

---

Category Management

- [ ] CRUD Category

---

Order Management

- [ ] View Orders
- [ ] Order Detail
- [ ] Update Status
- [ ] Input Tracking Number

---

Customer Management

- [ ] Customer List
- [ ] Customer Detail

---

Phase 6 — PWA

- [ ] Install PWA package
- [ ] Configure Manifest
- [ ] Configure Icons
- [ ] Configure Splash Screen
- [ ] Offline Cache (basic)
- [ ] Install Prompt
- [ ] Test Installability

---

Phase 7 — Service Layer

Create:

- [ ] ProductService
- [ ] CartService
- [ ] CheckoutService
- [ ] OrderService
- [ ] MidtransService
- [ ] RajaOngkirService

---

Phase 8 — Validation

Create Form Requests

- [ ] ProductRequest
- [ ] CategoryRequest
- [ ] CheckoutRequest
- [ ] ProfileRequest

---

Phase 9 — UI Components

Build reusable components

- [ ] Navbar
- [ ] Footer
- [ ] Sidebar
- [ ] Product Card
- [ ] Button
- [ ] Badge
- [ ] Modal
- [ ] Table
- [ ] Pagination
- [ ] Toast Notification
- [ ] Loading Skeleton
- [ ] Empty State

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

- [ ] Authentication
- [ ] Customer Website
- [ ] Product Management
- [ ] Shopping Cart
- [ ] Checkout
- [ ] RajaOngkir Integration
- [ ] Midtrans Integration
- [ ] Order Management
- [ ] Admin Dashboard (PWA)
- [ ] Responsive UI
- [ ] Production Ready MVP

---

Target Timeline: 3–4 Weeks

Target Budget: Rp1.000.000 (MVP)

Project Status: Ready for Development 🚀