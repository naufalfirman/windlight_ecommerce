Technical Design Document (TDD)

Simple E-Commerce System for UMKM

Version: 1.0
Status: Draft
Author: Naufal Firmansyah
Last Updated: August 2026

---

1. Technical Overview

Technology Stack

Backend

- Laravel 12
- PHP 8.3+
- MySQL 8
- Eloquent ORM
- Service Layer Pattern
- Form Request Validation

Frontend

Customer Website

- Blade
- Tailwind CSS
- Alpine.js
- Vite

Admin Dashboard

- Livewire
- Flux UI
- Tailwind CSS
- PWA

---

2. System Architecture

Customer
      │
      ▼
Laravel Routes
      │
      ▼
Controller
      │
      ▼
Service Layer
      │
      ▼
Repository (Optional)
      │
      ▼
Model (Eloquent)
      │
      ▼
MySQL

External Services

Laravel

├── Midtrans API
│       │
│       └── Payment

└── RajaOngkir API
        │
        └── Shipping Cost

---

3. Folder Structure

app/

 ├── Http/
 │     ├── Controllers/
 │     ├── Requests/
 │     └── Middleware/

 ├── Models/

 ├── Services/
 │      ├── ProductService
 │      ├── CartService
 │      ├── CheckoutService
 │      ├── OrderService
 │      ├── MidtransService
 │      └── RajaOngkirService

 ├── Livewire/

resources/

 ├── views/

 │      ├── customer/
 │      ├── admin/
 │      └── components/

database/

 ├── migrations/
 ├── seeders/
 └── factories/

routes/

 ├── web.php
 └── auth.php

---

4. Database Design

users

id
name
email
phone
password
role
created_at
updated_at

role

- admin
- customer

---

categories

id
name
slug
created_at
updated_at

---

products

id
category_id
name
slug
description
price
stock
weight
status
created_at
updated_at

---

product_images

id
product_id
image

---

carts

id
user_id
created_at
updated_at

---

cart_items

id
cart_id
product_id
quantity
price
subtotal

---

orders

id
user_id
invoice_number
subtotal
shipping_cost
grand_total
payment_status
order_status
courier
service
tracking_number
created_at
updated_at

---

order_items

id
order_id
product_id
price
quantity
subtotal

---

addresses

id
user_id
recipient_name
phone
province
city
district
postal_code
address

---

5. Relationships

Category

1 ----- n Product

Product

1 ----- n Product Image

User

1 ----- n Address

User

1 ----- 1 Cart

Cart

1 ----- n Cart Item

User

1 ----- n Order

Order

1 ----- n Order Item

---

6. Business Logic

Product

Responsible for

- CRUD Product
- Upload Images
- Manage Stock

Handled by

ProductService

---

Cart

Responsible for

- Add Item
- Remove Item
- Update Quantity
- Calculate Total

Handled by

CartService

---

Checkout

Responsible for

- Validate Stock
- Calculate Shipping
- Generate Invoice
- Create Order

Handled by

CheckoutService

---

Payment

Responsible for

- Create Snap Token
- Handle Callback
- Update Payment Status

Handled by

MidtransService

---

Shipping

Responsible for

- Request RajaOngkir
- Calculate Shipping Cost

Handled by

RajaOngkirService

---

7. Route Design

Customer

/

GET Products

/products

GET Detail Product

/products/{slug}

Cart

/cart

Checkout

/checkout

Order

/orders

Profile

/profile

Admin

/admin

/admin/dashboard

/admin/products

/admin/categories

/admin/orders

/admin/customers

/admin/profile

---

8. Middleware

Guest

guest

Authenticated

auth

Admin

role:admin

Customer

role:customer

---

9. Payment Flow

Checkout

↓

Create Order

↓

Generate Snap Token

↓

Customer Pay

↓

Midtrans Callback

↓

Update Payment Status

↓

Reduce Product Stock

↓

Send Success Response

---

10. Shipping Flow

Customer Input Address

↓

Choose Courier

↓

Laravel Request RajaOngkir

↓

Receive Shipping Cost

↓

Customer Select Service

↓

Save Shipping Information

---

11. Order Status

Pending

↓

Paid

↓

Processing

↓

Shipped

↓

Completed

Optional

Cancelled

Expired

---

12. Validation Rules

Product

- Name Required
- Price Numeric
- Stock Integer

Checkout

- Address Required
- Courier Required
- Shipping Service Required

Profile

- Email Unique
- Phone Valid

---

13. Security

- Authentication Laravel
- Password Hashing (bcrypt)
- CSRF Protection
- XSS Protection
- SQL Injection Protection
- Validation on every request
- Authorization Policy

---

14. Performance

- Eager Loading
- Pagination
- Image Lazy Loading
- Database Index
- Queue untuk Email (Future)

---

15. Logging

Log Activity

- Login
- Checkout
- Payment
- Order Update
- Product Update

---

16. Deployment

Server

- Ubuntu 24.04 LTS
- Nginx
- PHP 8.3
- MySQL 8

Deployment

- GitHub
- Laravel Optimize
- Storage Link
- Queue Worker (Optional)

---

17. Future Improvements

- REST API
- Mobile App
- Multi Admin
- Export Excel
- Export PDF
- WhatsApp Notification
- Email Notification
- Coupon
- Wishlist
- Product Review
- SEO Optimization
- Dashboard Analytics

---

18. Coding Standards

- PSR-12
- SOLID Principles
- Clean Code
- Thin Controller
- Fat Service
- Reusable Components
- Meaningful Naming
- Consistent Folder Structure

---

19. Deliverables

- Laravel 12 Project
- Responsive Customer Website
- Admin Dashboard (PWA)
- Midtrans Integration
- RajaOngkir Integration
- MySQL Database
- Seeder & Factory
- Documentation (PRD & TDD)
- Ready for Deployment