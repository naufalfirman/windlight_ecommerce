UI_GUIDELINES.md

UI/UX Design Guidelines

Simple E-Commerce System for UMKM

Version: 1.0

Last Updated: August 2026

---

Design Philosophy

Sistem harus memiliki tampilan:

- Modern
- Clean
- Professional
- Elegant
- Minimalist
- Fast
- Mobile First

Tujuan utama desain adalah memberikan pengalaman belanja yang nyaman sekaligus memudahkan pemilik UMKM dalam mengelola toko.

---

Design References

Gunakan inspirasi desain dari:

- Shopify
- Tokopedia Seller
- Stripe
- Linear
- Vercel
- Tailwind UI

Hindari desain yang terlalu ramai, banyak warna, atau terlalu banyak animasi.

---

Color System

Primary Color

Primary-50:  #eff6ff
Primary-100: #dbeafe
Primary-200: #bfdbfe
Primary-300: #93c5fd
Primary-400: #60a5fa
Primary-500: #3b82f6
Primary-600: #2563eb
Primary-700: #1d4ed8
Primary-800: #1e40af
Primary-900: #1e3a8a

---

Success

#22c55e

---

Warning

#f59e0b

---

Danger

#ef4444

---

Neutral

Background: #ffffff

Card: #ffffff

Border: #e5e7eb

Text Primary: #111827

Text Secondary: #6b7280

---

Typography

Font Family

Preferred:

Inter

Fallback:

sans-serif

---

Heading

H1 = 36px
H2 = 30px
H3 = 24px
H4 = 20px

---

Body

16px

---

Small Text

14px

---

Layout Rules

Max Width

1280px

Container:

mx-auto
px-4
lg:px-8

---

Grid

Desktop

4 columns

Tablet

2 columns

Mobile

1 column

---

Border Radius

Use:

rounded-xl

For cards

Use:

rounded-2xl

For important containers

---

Shadows

Default Card

shadow-sm

Hover

shadow-md

Never use heavy shadows.

---

Button Design

Primary Button

Style

bg-blue-600
text-white
rounded-xl

Hover

bg-blue-700

---

Secondary Button

Style

bg-white
border
text-gray-700

---

Danger Button

Style

bg-red-500
text-white

---

Card Design

Every card should have:

bg-white
rounded-2xl
border
shadow-sm

Spacing

p-6

---

Navbar

Desktop

- Logo left
- Menu center
- Cart right
- User menu right

---

Mobile

- Hamburger menu
- Cart icon
- Profile icon

---

Product Card

Must contain:

- Product Image
- Product Name
- Category
- Price
- Stock Status
- Add To Cart Button

Hover Effect:

scale-105
transition

Subtle only.

---

Product Detail Page

Layout:

Desktop

Image Gallery | Product Info

Mobile

Image
↓
Info
↓
Add To Cart

---

Checkout Page

Steps:

Address
↓
Shipping
↓
Payment
↓
Confirmation

Display:

- Product Summary
- Shipping Cost
- Grand Total

Always visible.

---

Dashboard Design

Style:

- Similar to modern SaaS
- Clean layout
- Minimal distractions

---

Sidebar

Contains:

- Dashboard
- Products
- Categories
- Orders
- Customers
- Reports
- Settings

---

Dashboard Cards

Show:

- Revenue
- Orders
- Products
- Customers

Layout:

grid-cols-4

Desktop

grid-cols-2

Tablet

grid-cols-1

Mobile

---

Table Design

Requirements:

- Search
- Pagination
- Sortable Columns
- Empty State
- Loading State

Use:

overflow-x-auto

For mobile support.

---

Form Design

Input:

rounded-xl
border-gray-300

Focus:

ring-blue-500

Spacing:

space-y-4

---

Modal Design

Use for:

- Delete Confirmation
- Quick Preview
- Edit Actions

Max Width:

max-w-lg

---

Status Badges

Pending

Yellow

Paid

Green

Processing

Blue

Shipped

Purple

Cancelled

Red

---

Loading States

Always provide:

- Skeleton Loading
- Spinner
- Button Loading

Never leave blank screens.

---

Empty States

Provide:

- Illustration/Icon
- Message
- Call To Action

Example:

No products found.
Create your first product.

---

Notifications

Use Toast Notifications.

Types:

- Success
- Error
- Warning
- Info

Position:

top-right

---

Responsive Rules

Must support:

- Mobile (320px+)
- Tablet (768px+)
- Desktop (1024px+)

Mobile First Approach.

---

Animation Rules

Allowed:

- Fade In
- Slide Up
- Scale Hover

Duration:

200ms–300ms

Avoid excessive animations.

---

Accessibility

Requirements:

- Proper labels
- Keyboard navigation
- Visible focus state
- Good color contrast
- Semantic HTML

---

PWA Design Rules

Dashboard must feel like a mobile app.

Requirements:

- Full-screen experience
- Fast loading
- Touch-friendly buttons
- Minimum touch target 44px
- Consistent navigation

---

Final Design Goal

When users open the website, they should feel:

- Professional
- Trustworthy
- Modern
- Fast
- Easy to use

When admins use the dashboard, they should feel:

- Productive
- Comfortable
- Efficient

The UI should look like a modern SaaS product rather than a traditional admin panel.