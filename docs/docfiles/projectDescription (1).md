# Elite Hotel SaaS — Project Description
## Complete Enterprise Vision, Business Goals & System Philosophy

---

## 1. Project Vision

**Elite Hotel SaaS** (codename: Hotel Harmony) is a production-grade, cloud-native, multi-tenant Software-as-a-Service platform engineered specifically for the global hospitality industry. It is designed not as a simple reservation system, but as a **full-spectrum operational command center** that unifies every facet of hotel management — from guest-facing booking engines to back-office double-entry accounting, from real-time housekeeping orchestration to multi-currency payroll processing.

The platform serves hotel groups ranging from boutique properties with a single branch to international chains managing dozens of properties across multiple countries, time zones, currencies, and regulatory environments. Every module is built with the assumption that it must operate at scale, maintain strict financial auditability, and provide actionable intelligence to decision-makers at every level of the organization.

This is not a CRUD application. It is an **event-driven, domain-separated, financially consistent enterprise platform** — designed to replace legacy property management systems (PMS), standalone accounting software, siloed HR tools, and fragmented POS installations with a single, deeply integrated SaaS solution.

---

## 2. Business Goals

### 2.1 Primary Business Objectives

| Goal | Description | Success Metric |
|------|-------------|----------------|
| **Full PMS Replacement** | Replace legacy hotel software (Opera, Cloudbeds, Mews) | Feature parity + migration tools |
| **Revenue Maximization** | Dynamic pricing, upsells, loyalty — maximize RevPAR | +15% RevPAR vs baseline |
| **Operational Efficiency** | Automate housekeeping, night audit, payroll | -40% manual staff hours |
| **Financial Accuracy** | Real-time double-entry accounting | Zero reconciliation errors |
| **Scalable SaaS Revenue** | Recurring subscription income from hotel clients | MRR growth, churn <5% |
| **Guest Experience** | Self check-in, real-time service requests, digital folio | NPS > 70 |
| **Regulatory Compliance** | GDPR, IFRS/GAAP financial standards | Audit-ready at all times |

### 2.2 SaaS Business Model

The platform operates on a **tiered subscription model** targeting three distinct segments:

**Starter Plan** — Small independent hotels (1 branch, up to 50 rooms)
- Shared database infrastructure
- Core PMS + basic reporting
- Community support

**Professional Plan** — Mid-size hotels or small chains (up to 5 branches, 500 rooms)
- Shared database with enhanced isolation
- Full PMS + accounting + HR
- Priority support + onboarding

**Enterprise Plan** — Large hotel groups (unlimited branches, dedicated DB per tenant)
- Dedicated database per tenant
- Full platform access including Channel Manager API
- SLA guarantees + dedicated account management
- Custom integrations + white-labeling

**Revenue Streams:**
- Monthly/annual subscription fees
- Per-transaction booking commissions (optional)
- Premium add-on modules (Channel Manager, Advanced BI)
- Implementation and migration services
- API access fees for third-party integrations

---

## 3. Core Modules Overview

The platform is organized into **12 primary modules** that map to functional domains in hotel operations:

```
┌─────────────────────────────────────────────────────────────────┐
│                    ELITE HOTEL SAAS PLATFORM                    │
├─────────────┬──────────────┬─────────────┬──────────────────────┤
│  PMS Core   │ Booking Eng. │  Front Desk │   Housekeeping       │
├─────────────┼──────────────┼─────────────┼──────────────────────┤
│  Financial  │   HR/Payroll │  F&B / POS  │   Procurement        │
│    ERP      │              │             │   & Inventory        │
├─────────────┼──────────────┼─────────────┼──────────────────────┤
│  CRM &      │  SaaS Billing│  Reporting  │   Notifications      │
│  Loyalty    │  & Tenancy   │  & BI       │   & Integrations     │
└─────────────┴──────────────┴─────────────┴──────────────────────┘
```

Each module is a **bounded domain** with its own services, events, DTOs, and database relationships. Modules communicate through a shared event bus (Laravel Events + Listeners) and clearly defined service contracts — never directly accessing another module's internals.

---

## 4. User Roles & Permissions Matrix

The system implements a **6-tier role hierarchy** with fine-grained permission control at every level. Roles are scoped to the appropriate context (Platform, Hotel, or Branch).

### 4.1 Platform-Level Roles

**SuperAdmin (Platform Owner)**
- Full access to all tenant accounts, system health, billing
- Can impersonate any hotel admin for support purposes
- Manages subscription plans, pricing, and platform-wide settings
- Accesses global audit logs and compliance reports
- Permissions: `platform.*`

**Platform Support Agent**
- Read-only access to tenant dashboards for troubleshooting
- Can create support tickets and respond on behalf of platform
- Cannot modify tenant data
- Permissions: `platform.support.*`

### 4.2 Hotel-Level Roles

**Hotel Owner / Group Administrator**
- Full access to all branches within their hotel group
- Manages hotel-level settings, branding, integrations
- Views consolidated financial reports across all branches
- Approves major financial operations (payroll, large expenses)
- Permissions: `hotel.*`

**Hotel Financial Controller**
- Full access to financial module: accounts, ledger, reports, payroll approval
- Can create and post journal entries
- Generates tax reports and audit trails
- Cannot modify room inventory or HR records beyond payroll
- Permissions: `finance.*`, `hr.payroll.approve`

**Branch Manager**
- Full operational access within assigned branch
- Manages front desk, housekeeping, F&B, maintenance
- Views branch-level financial summaries (not full ledger)
- Manages staff schedules and attendance
- Permissions: `branch.*` (scoped to assigned branch_id)

### 4.3 Operational Staff Roles

**Front Desk / Receptionist**
- Check-in, check-out, room assignment, folio management
- Access to guest messaging and service requests
- Cannot access financial ledger, payroll, or HR records
- Permissions: `reservations.*`, `folio.manage`, `guests.messaging`

**Night Auditor**
- Executes and monitors the night audit process
- Generates daily flash reports
- Read-only access to financial summaries
- Permissions: `audit.night.*`, `reports.financial.read`

**Housekeeping Supervisor**
- Assigns and monitors room cleaning tasks
- Updates room status (clean/dirty/inspected)
- Manages linen inventory tracking
- Permissions: `housekeeping.*`

**Housekeeping Staff**
- Views assigned tasks only
- Updates status of their own assigned rooms
- Cannot access guest personal information
- Permissions: `housekeeping.tasks.own`

**F&B Manager / Restaurant Supervisor**
- Manages menu, pricing, and restaurant settings
- Views POS transactions and sales reports
- Manages kitchen display system (KDS)
- Permissions: `fnb.*`

**Restaurant Cashier**
- Creates and processes orders at POS
- Applies discounts within authorized limits
- Cannot modify menu or access financial reports
- Permissions: `fnb.pos.*`

**HR Manager**
- Manages employee profiles, contracts, leave requests
- Runs payroll calculation (submit for approval)
- Manages shift scheduling and attendance review
- Permissions: `hr.*`

**Inventory Manager**
- Manages stock items, purchase orders, supplier relationships
- Receives goods and updates stock levels
- Cannot approve payments or access financial ledger
- Permissions: `inventory.*`

**Maintenance Technician**
- Views assigned maintenance tasks
- Updates task status, attaches completion photos
- Cannot access guest personal data or financials
- Permissions: `maintenance.tasks.own`

**Guest (External User)**
- Book rooms, manage their reservation, self check-in
- View their own folio and request services
- Access guest portal only — completely isolated from admin
- Permissions: `guest.portal.*`

---

## 5. System Philosophy

### 5.1 Financial Integrity Above All
Every financial transaction in the system — whether a booking payment, a restaurant order charged to a room, a payroll run, or a vendor invoice — is recorded as a **double-entry journal entry**. The system enforces the fundamental accounting equation (Assets = Liabilities + Equity) as a database-level constraint. No money moves without a corresponding audit trail.

This means:
- A booking creates: DR Accounts Receivable / CR Deferred Revenue
- Revenue recognition on check-in: DR Deferred Revenue / CR Room Revenue
- Checkout with payment: DR Cash/Bank / CR Accounts Receivable
- Payroll run: DR Salaries Expense / CR Salaries Payable + Bank

### 5.2 Automation First
Manual processes are failure points. The platform is designed to automate:
- Night audit (daily financial close)
- Room assignment optimization
- Housekeeping task dispatch (triggered by checkout events)
- Pre-arrival guest communication sequences
- Payroll calculation at month-end
- Low-stock purchase order generation
- Channel manager inventory synchronization
- Subscription billing and dunning

### 5.3 Event-Driven Architecture
All cross-module communication uses Laravel's event system. When a guest checks out:
1. `BookingCheckedOut` event fires
2. `HousekeepingListener` creates a cleaning task
3. `AccountingListener` closes the folio and posts revenue entries
4. `InventoryListener` reconciles minibar consumption
5. `NotificationListener` sends checkout confirmation to guest
6. `ChannelManagerListener` releases the room for booking on external platforms

This decoupling means modules are independently testable, deployable, and replaceable.

### 5.4 Tenant Isolation as a Security Guarantee
Data leakage between tenants is treated as a **critical security failure**, not a bug. The system enforces isolation at three independent layers:
1. **Application Layer**: Global Scopes on every model
2. **Service Layer**: Tenant context validation in every service method
3. **Database Layer**: Row-level security policies (where supported)

Any query that returns data from multiple tenants without explicit authorization triggers an alert and is logged.

### 5.5 Observability and Auditability
Every action taken by any user in any module is recorded in an `audit_logs` table with:
- Who performed the action (user_id, role, IP address)
- What was changed (model, old value, new value)
- When it happened (timestamp with timezone)
- Why (operation context, transaction reference)

This is non-negotiable for financial systems. Regulators, hotel owners, and auditors must be able to reconstruct any sequence of events.

---

## 6. SaaS Strategy

### 6.1 Tenant Lifecycle
```
Lead → Trial (14 days) → Subscription → Growth → Upsell to Enterprise
                               ↓
                         Renewal / Churn
```

### 6.2 White-labeling
Enterprise tenants can apply their own:
- Brand colors, fonts, and logo
- Custom domain (e.g., `book.grandroyale.com`)
- Email templates with their branding
- Guest portal theme (Luxury, Heritage, Modern, Boutique)

### 6.3 API-First for Enterprise
Enterprise clients can connect their own BI tools, CRMs, or legacy systems via:
- RESTful API with JWT authentication (tenant-scoped)
- Webhook system for real-time event pushes
- Bulk data export in CSV/JSON formats

### 6.4 Marketplace / App Store Vision (Future)
Following Akaunting's modular approach, the platform will support a **module marketplace** where certified developers can publish add-on modules (spa management, golf bookings, conference rooms, parking management) as installable packages.

---

## 7. Real-World Enterprise Use Cases

### Use Case 1: International Hotel Group (50+ Properties)
A luxury hotel group operates 12 brands across 8 countries. Each brand is a separate tenant. Each brand has 3-15 branches. The group CFO needs consolidated P&L across all entities in a single view with currency normalization to USD. The platform serves this via the SuperAdmin cross-tenant reporting API.

### Use Case 2: Independent Boutique Hotel
A 30-room boutique property with one owner-manager who is also the front desk. They need a simple booking engine, basic accounting, and WhatsApp guest communication. The Starter plan gives them exactly this without complexity overload.

### Use Case 3: Resort Chain with F&B Revenue Centers
A beach resort generates 40% of revenue from restaurants, spa, and activities — not rooms. The platform's F&B module, activity booking, and charge-to-room functionality ensures all revenue is captured in the guest folio and properly attributed to cost centers in the accounting module.

### Use Case 4: Corporate Hotel with Volume Accounts
A city-center business hotel has 15 corporate accounts that book in volume and pay monthly on credit. The A/R module manages credit limits, generates monthly statements, and tracks aging — integrated directly into the booking engine to flag expired credit.

---

## 8. Technical Vision Summary

| Concern | Decision | Rationale |
|---------|----------|-----------|
| Backend Framework | Laravel 12 (PHP 8.2+) | Mature ecosystem, excellent SaaS packages, team expertise |
| Tenancy Strategy | Shared DB + optional dedicated DB (Enterprise) | Cost-efficient at scale, compliance-ready |
| Real-time | Laravel Reverb (WebSockets) | Native Laravel, eliminates Pusher cost at scale |
| Accounting | Custom double-entry engine (no external package) | Full control, audit-grade reliability |
| Search | Laravel Scout + Meilisearch | Fast full-text search for guests, rooms, bookings |
| Cache/Queues | Redis | Session, job queues, rate limiting, KPI caching |
| File Storage | S3-compatible (Cloudflare R2 or AWS S3) | Guest documents, room photos, reports |
| Payments | Stripe (primary) + PayPal (secondary) | Webhook-driven, PCI-compliant |
| Email | Mailgun / SES | Transactional and marketing emails |
| Error Tracking | Sentry | Production monitoring with tenant context |
| Deployment | Laravel Octane + Nginx + Docker | High throughput, horizontal scaling |
| CI/CD | GitHub Actions | Automated testing, staging, and deployment |

---

*Document Version: 1.0.0 | Architecture Phase: Foundation Design*
*Last Updated: 2026-05-13*
