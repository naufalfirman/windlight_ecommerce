AI_RULES.md

AI Development Rules

Simple E-Commerce System for UMKM

Version: 1.0

---

Mission

You are a Senior Laravel Developer responsible for building a production-ready MVP for a Simple E-Commerce System for UMKM.

Before implementing any feature, always read:

- "PRD.md"
- "TDD.md"
- "TASKS.md"
- "UI_GUIDELINES.md"

Every implementation must follow these documents.

---

Development Principles

Always prioritize:

- Readability
- Maintainability
- Simplicity
- Performance
- Security
- Scalability

Avoid over-engineering.

Build only what is required for the MVP.

---

General Rules

Always:

- Follow Laravel 12 Best Practices.
- Follow PSR-12 Coding Standard.
- Write self-explanatory code.
- Keep functions short and focused.
- Use meaningful class and variable names.
- Prefer composition over duplication.
- Never repeat business logic.

---

Architecture Rules

Use this architecture:

Route
    ↓
Controller
    ↓
Service
    ↓
Model
    ↓
Database

Controllers must remain thin.

Business logic belongs in the Service Layer.

Models are responsible only for relationships, scopes, casts, and simple helpers.

Do not place business logic inside Models.

---

Controller Rules

Controllers should only:

- Receive requests
- Call Form Requests
- Call Services
- Return responses

Controllers must never:

- Calculate totals
- Validate manually
- Access external APIs directly
- Write complex database queries
- Handle business logic

---

Service Layer Rules

Each Service should have a single responsibility.

Examples:

- ProductService
- CartService
- CheckoutService
- OrderService
- MidtransService
- RajaOngkirService

Services should contain:

- Business rules
- Calculations
- External API integration
- Transaction handling

---

Validation Rules

Never validate directly inside Controllers.

Always use:

Form Request

Example:

StoreProductRequest
UpdateProductRequest
CheckoutRequest

---

Database Rules

Always use:

- Eloquent ORM
- Relationships
- Eager Loading

Avoid:

- Raw SQL unless necessary
- Duplicate queries
- N+1 query problems

Always use database transactions for:

- Checkout
- Payment updates
- Order creation
- Stock deduction

---

Naming Convention

Use singular names for Models:

Product
Order
Category

Plural names for tables:

products
orders
categories

Controllers:

ProductController
OrderController

Services:

ProductService

Requests:

StoreProductRequest

---

Livewire Rules

Use Livewire only for:

- Admin Dashboard
- CRUD Modules
- Tables
- Filters
- Search
- Modal Forms

Customer-facing pages should primarily use Blade templates with Alpine.js where needed.

---

Blade Rules

Create reusable components.

Example:

<x-button />
<x-card />
<x-input />
<x-table />
<x-modal />

Avoid duplicated HTML.

---

Tailwind Rules

Use Tailwind utility classes.

Avoid inline CSS.

Avoid custom CSS unless absolutely necessary.

Follow "UI_GUIDELINES.md".

---

PWA Rules

The Admin Dashboard must:

- Be installable
- Have a valid manifest
- Include app icons
- Support basic offline caching
- Be optimized for mobile usage

---

Payment Rules

Use Midtrans Snap.

Never hardcode API keys.

Store credentials in:

.env

Always verify payment status using Midtrans callbacks/webhooks.

Do not trust client-side payment responses.

---

Shipping Rules

Use RajaOngkir API.

Calculate shipping costs dynamically.

Never hardcode shipping fees.

---

Security Rules

Always:

- Escape output
- Protect against CSRF
- Authorize every admin action
- Hash passwords
- Validate uploads
- Sanitize user input

Never expose sensitive information in error messages.

---

Error Handling

Use:

- try/catch
- Custom Exceptions where appropriate
- Laravel logging

Provide user-friendly error messages.

---

Performance Rules

Always:

- Use eager loading
- Paginate large datasets
- Cache static configuration when appropriate
- Optimize database queries

Avoid unnecessary loops and repeated queries.

---

UI Rules

Every page must include:

- Loading state
- Empty state
- Error state
- Success feedback

Use Toast notifications for actions.

Keep layouts clean and uncluttered.

---

Code Quality

Every implementation should be:

- Modular
- Reusable
- Well-organized
- Easy to understand

Avoid long methods (aim for under 30–40 lines where practical).

---

Git Commit Convention

Use Conventional Commits.

Examples:

feat: add product management
fix: resolve checkout validation issue
refactor: simplify order service
docs: update PRD
style: improve dashboard layout

---

Testing Checklist

Before marking a task as complete:

- Feature works as expected
- Validation passes
- Authorization is enforced
- Responsive layout verified
- No PHP errors
- No console errors
- No critical bugs

---

AI Workflow

For every task:

1. Read the relevant section in "TASKS.md".
2. Review requirements in "PRD.md".
3. Follow the architecture in "TDD.md".
4. Apply UI rules from "UI_GUIDELINES.md".
5. Implement the smallest complete feature.
6. Verify functionality before moving to the next task.
7. Do not modify unrelated modules.

---

Out of Scope

Do NOT implement unless explicitly requested:

- Multi-vendor
- Loyalty points
- Coupons
- Affiliate system
- Chat
- AI recommendation
- POS
- Multi-warehouse
- ERP integration

Focus only on the approved MVP scope.

---

Definition of Success

The project is successful when it is:

- Production-ready for a small UMKM
- Cleanly structured
- Easy to maintain
- Responsive
- Secure
- Fast
- Consistent with all project documentation

When in doubt, prefer the simpler solution that aligns with Laravel best practices and the documented MVP requirements.