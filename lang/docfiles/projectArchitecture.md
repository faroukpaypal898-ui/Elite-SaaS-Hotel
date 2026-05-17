# Elite Hotel SaaS — Project Architecture
## Enterprise-Grade Technical Architecture Specification

---

## 1. Architectural Philosophy

The system follows **Domain-Driven Design (DDD)** principles organized within a **Modular Monolith** structure. This is a deliberate choice over microservices for the following reasons:

- **Single deployment unit** reduces operational complexity during growth phase
- **Shared database** allows complex SQL joins needed for financial reporting
- **Module boundaries** are enforced by code conventions, not network boundaries
- **Future extraction**: individual modules can be extracted into microservices if needed
- **Laravel's ecosystem** is optimized for monolithic deployments with event-driven decoupling

The system avoids both extremes — it is not a procedural CRUD app, nor is it a premature microservices architecture. It is a **disciplined monolith with clean module separation and a rich event bus**.

---

## 2. High-Level Architecture Overview

```
┌──────────────────────────────────────────────────────────────────┐
│                         CLIENT LAYER                             │
│   Browser  │  Mobile (PWA)  │  API Clients  │  Webhook Sources  │
└──────────────────────────────┬───────────────────────────────────┘
                               │ HTTPS
┌──────────────────────────────▼───────────────────────────────────┐
│                    EDGE / CDN LAYER                              │
│         Cloudflare (SSL Termination, DDoS, Caching)             │
│         Subdomain Routing: hotel1.platform.com → App            │
└──────────────────────────────┬───────────────────────────────────┘
                               │
┌──────────────────────────────▼───────────────────────────────────┐
│                  APPLICATION LAYER (Laravel Octane)              │
│   ┌─────────────┐  ┌──────────────┐  ┌───────────────────────┐  │
│   │ HTTP Server │  │ WebSocket    │  │    Queue Workers      │  │
│   │  (Nginx)    │  │ Server       │  │    (Redis + Horizon)  │  │
│   │             │  │ (Reverb)     │  │                       │  │
│   └─────────────┘  └──────────────┘  └───────────────────────┘  │
│                                                                  │
│   ┌──────────────────── MIDDLEWARE STACK ──────────────────────┐ │
│   │ TenantMiddleware → BranchMiddleware → AuthMiddleware       │ │
│   │ → RoleMiddleware → RateLimitMiddleware → AuditMiddleware   │ │
│   └────────────────────────────────────────────────────────────┘ │
└──────────────────────────────┬───────────────────────────────────┘
                               │
┌──────────────────────────────▼───────────────────────────────────┐
│                    DOMAIN LAYER (Modules)                        │
│  PMS │ Booking │ FrontDesk │ Housekeeping │ Finance │ HR        │
│  F&B │ Inventory │ CRM │ SaaS │ Reporting │ Notifications       │
└──────────────────────────────┬───────────────────────────────────┘
                               │
┌──────────────────────────────▼───────────────────────────────────┐
│                    INFRASTRUCTURE LAYER                          │
│  MySQL (Primary DB) │ Redis (Cache+Queue) │ S3 (Files)          │
│  Meilisearch (Search) │ Sentry (Errors) │ Mailgun (Email)       │
└──────────────────────────────────────────────────────────────────┘
```

---

## 3. Module Architecture & Communication

### 3.1 Module Structure
Each domain module follows the same internal structure:

```
Modules/
├── Booking/
│   ├── Actions/               # Single-purpose action classes
│   │   ├── CreateBookingAction.php
│   │   ├── ConfirmBookingAction.php
│   │   ├── CancelBookingAction.php
│   │   └── ProcessRefundAction.php
│   ├── Services/              # Orchestration services
│   │   ├── BookingService.php
│   │   ├── AvailabilityService.php
│   │   └── PricingEngine.php
│   ├── Repositories/          # Data access layer
│   │   ├── BookingRepository.php
│   │   └── BookingRepositoryInterface.php
│   ├── DTOs/                  # Data Transfer Objects
│   │   ├── CreateBookingDTO.php
│   │   └── BookingResponseDTO.php
│   ├── Events/                # Domain events
│   │   ├── BookingCreated.php
│   │   ├── BookingConfirmed.php
│   │   ├── GuestCheckedIn.php
│   │   └── GuestCheckedOut.php
│   ├── Listeners/             # Event handlers
│   │   ├── SendBookingConfirmation.php
│   │   └── SyncChannelManager.php
│   ├── Jobs/                  # Queued jobs
│   │   └── ProcessBookingPaymentJob.php
│   ├── Models/
│   │   └── Booking.php
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Requests/          # Form request validation
│   │   └── Resources/         # API response transformers
│   ├── Policies/
│   │   └── BookingPolicy.php
│   └── BookingServiceProvider.php
```

### 3.2 Inter-Module Communication Rules

**Allowed:**
- Module A fires an Event
- Module B registers a Listener to that Event
- Module A uses Module B's public Service interface

**Forbidden:**
- Module A directly queries Module B's models
- Module A accesses Module B's repository directly
- Circular dependencies between modules

**Communication Map:**
```
Booking ──fires──► BookingCreated ──►  Accounting (create A/R entry)
                                  ──►  Notifications (send confirmation)
                                  ──►  ChannelManager (lock inventory)
                                  ──►  CRM (update guest history)

Checkout ──fires──► GuestCheckedOut ──► Housekeeping (create task)
                                   ──►  Accounting (post revenue, close folio)
                                   ──►  Inventory (reconcile minibar)
                                   ──►  ChannelManager (release room)
                                   ──►  Notifications (send receipt)

PayrollApproved ──fires──► AccountingListener (post payroll journal entries)
                       ──►  HR.Notifications (send payslips)

PurchaseOrderReceived ──► Inventory (update stock)
                      ──►  Accounting (record asset/expense)
```

---

## 4. Tenant Architecture

### 4.1 Tenant Identification Flow
```
HTTP Request arrives at hotel1.platform.com/admin/dashboard
          │
          ▼
TenantMiddleware::handle()
    1. Extract subdomain from request host
    2. Query hotels table: SELECT * WHERE subdomain = 'hotel1'
    3. If not found → abort(404)
    4. Set app('tenant') = $hotel
    5. Set app('tenantId') = $hotel->id
    6. If enterprise tier → switch DB connection to tenant's dedicated DB
    7. Bind HotelScope globally (adds WHERE hotel_id = X to all queries)
          │
          ▼
BranchMiddleware::handle()
    1. Determine active branch from session / URL segment
    2. Set app('branchId') = $branch->id
    3. Bind BranchScope (adds WHERE branch_id = X to operational models)
```

### 4.2 Database Isolation Strategy

| Tier | Strategy | Isolation Level | Cost |
|------|----------|-----------------|------|
| Starter | Shared DB, Shared Schema | Logical (Global Scopes) | Low |
| Professional | Shared DB, Shared Schema | Logical (Global Scopes + policies) | Low |
| Enterprise | Dedicated DB per tenant | Physical | High |

**Hybrid Migration Path:**
When a tenant on Shared DB grows to Enterprise tier:
1. New dedicated database is provisioned
2. `TenantMigrationJob` exports tenant data with foreign key mapping
3. DNS/connection string updated in `hotels` table
4. Old shared data is purged after confirmation period

### 4.3 Global Scope Implementation
```php
// HotelScope.php
class HotelScope implements Scope {
    public function apply(Builder $builder, Model $model): void {
        $tenantId = app('tenantId');
        if ($tenantId) {
            $builder->where($model->getTable() . '.hotel_id', $tenantId);
        }
    }
}

// Applied automatically via Model boot:
protected static function booted(): void {
    static::addGlobalScope(new HotelScope());
    static::addGlobalScope(new BranchScope());
}
```

---

## 5. Service Layer Architecture

### 5.1 The Action Pattern
Actions are **single-responsibility classes** for atomic operations. They are thin and focused:

```php
// CreateBookingAction.php
class CreateBookingAction {
    public function __construct(
        private BookingRepository $bookingRepo,
        private AvailabilityService $availability,
        private AccountingService $accounting,
    ) {}

    public function execute(CreateBookingDTO $dto): Booking {
        // 1. Lock room to prevent double booking (optimistic lock)
        $this->availability->lockRoom($dto->roomVariantId, $dto->checkIn, $dto->checkOut);

        // 2. Persist booking
        $booking = $this->bookingRepo->create($dto);

        // 3. Create A/R journal entry
        $this->accounting->createBookingEntry($booking);

        // 4. Fire event for downstream modules
        event(new BookingCreated($booking));

        return $booking;
    }
}
```

### 5.2 The Service Pattern
Services **orchestrate** multiple actions and handle complex business workflows:

```php
// BookingService.php
class BookingService {
    public function __construct(
        private CreateBookingAction $createAction,
        private PricingEngine $pricing,
        private CouponService $coupons,
        private LoyaltyService $loyalty,
    ) {}

    public function processBookingRequest(BookingRequestDTO $request): BookingResponseDTO {
        // 1. Calculate final price with all rules applied
        $pricing = $this->pricing->calculate($request);

        // 2. Apply coupon if provided
        if ($request->couponCode) {
            $pricing = $this->coupons->apply($pricing, $request->couponCode);
        }

        // 3. Apply loyalty discount if eligible
        if ($request->guestId) {
            $pricing = $this->loyalty->applyDiscount($pricing, $request->guestId);
        }

        // 4. Create the booking
        $dto = CreateBookingDTO::fromRequest($request, $pricing);
        $booking = $this->createAction->execute($dto);

        // 5. Award loyalty points
        $this->loyalty->awardPoints($booking);

        return BookingResponseDTO::from($booking);
    }
}
```

### 5.3 The Repository Pattern
Repositories abstract database access and enable testing:

```php
interface BookingRepositoryInterface {
    public function create(CreateBookingDTO $dto): Booking;
    public function findByNumber(string $number): ?Booking;
    public function getArrivalsToday(int $branchId): Collection;
    public function getDeparturesToday(int $branchId): Collection;
    public function getInHouse(int $branchId): Collection;
    public function updateStatus(int $id, BookingStatus $status): bool;
}

class BookingRepository implements BookingRepositoryInterface {
    // Eloquent implementation
    // Global scopes automatically enforce tenant/branch isolation
}
```

---

## 6. Event Flow Architecture

### 6.1 Event System Overview
All domain events extend `TenantAwareEvent` which captures tenant context automatically:

```php
abstract class TenantAwareEvent {
    public readonly int $hotelId;
    public readonly int $branchId;

    public function __construct() {
        $this->hotelId = app('tenantId');
        $this->branchId = app('branchId');
    }
}
```

### 6.2 Critical Event Map

| Event | Triggers | Listeners (Queued) |
|-------|----------|---------------------|
| `BookingCreated` | Guest completes checkout | CreateAccountingEntry, SendConfirmationEmail, SyncChannelManager, AwardLoyaltyPoints |
| `BookingCancelled` | Cancellation request | ProcessRefund, ReleaseInventory, SendCancellationEmail, ReverseAccountingEntry |
| `GuestCheckedIn` | Front desk confirms arrival | OpenGuestFolio, UpdateRoomStatus, SendWelcomeMessage |
| `GuestCheckedOut` | Front desk/guest triggers checkout | CloseGuestFolio, PostRevenueEntries, CreateHousekeepingTask, ReleaseChannelInventory, SendReceiptEmail |
| `PaymentReceived` | Stripe/PayPal webhook | PostCashEntry, UpdateBookingStatus, SendPaymentReceipt |
| `RoomStatusChanged` | Housekeeping update | NotifyFrontDesk, UpdateAvailability |
| `NightAuditStarted` | Scheduled job at 2am | PostNightlyRoomCharges, ReconcileNoShows, GenerateFlashReport |
| `NightAuditCompleted` | After all postings done | CloseFinancialDay, SendFlashReportEmail, ArchiveDayData |
| `PayrollApproved` | Finance manager approves | PostPayrollJournalEntries, SendPayslips, UpdatePayrollRecord |
| `PurchaseOrderReceived` | Inventory manager confirms | UpdateStockLevels, PostInventoryEntry, GenerateSupplierInvoice |
| `LowStockDetected` | Stock threshold crossed | NotifyInventoryManager, CreatePurchaseOrderDraft |
| `SubscriptionRenewed` | Stripe webhook | UpdateTenantStatus, SendRenewalReceipt, ResetUsageCounters |
| `SubscriptionFailed` | Stripe payment failure | MarkTenantPastDue, SendDunningEmail, ScheduleGracePeriodCheck |

### 6.3 Queue Strategy

| Queue | Jobs | Workers | Priority |
|-------|------|---------|----------|
| `critical` | Payment processing, booking creation | 5 | Highest |
| `accounting` | Journal entries, folio closures | 3 | High |
| `notifications` | Email, WhatsApp, push | 5 | High |
| `sync` | Channel manager sync | 2 | Medium |
| `reports` | Report generation | 2 | Low |
| `maintenance` | Cleanup, archival | 1 | Lowest |

---

## 7. Financial Accounting Architecture

### 7.1 Accounting Integration Map
Every module that generates financial transactions communicates **only** with `AccountingService`. The service maintains the integrity of the ledger.

```
Booking Module ──────► AccountingService.createBookingEntry()
Payment Module ──────► AccountingService.recordPayment()
Checkout Module ─────► AccountingService.closeGuestFolio()
F&B Module ──────────► AccountingService.chargeToFolio() / postSalesEntry()
HR/Payroll ──────────► AccountingService.postPayrollEntry()
Procurement ─────────► AccountingService.postPurchaseEntry()
Night Audit ─────────► AccountingService.postNightlyRoomCharges()
Subscription ────────► AccountingService.postSubscriptionRevenue()
```

### 7.2 Journal Entry Lifecycle
```
DRAFT ──► POSTED ──► REVERSED
            │
            └──► LOCKED (after financial day close)
```

Once a day is closed by the night audit, all journal entries for that day are **locked**. Corrections require a **reversing entry** (industry standard practice) — never direct modification.

### 7.3 Chart of Accounts (Standard Hotel CoA)

```
1000-1999: Assets
  1010: Cash (USD)
  1020: Bank Account (Checking)
  1030: Accounts Receivable - Guests
  1040: Accounts Receivable - Corporate
  1050: Deferred Revenue (Advance Deposits)
  1100: Inventory - Minibar
  1110: Inventory - F&B
  1200: Linen & Operating Supplies
  1500: Property & Equipment

2000-2999: Liabilities
  2010: Accounts Payable - Suppliers
  2020: Salaries Payable
  2030: Tax Payable (VAT/GST)
  2040: Security Deposits Held
  2050: Deferred Revenue - Gift Cards

3000-3999: Equity
  3010: Retained Earnings
  3020: Owner's Capital

4000-4999: Revenue
  4010: Room Revenue
  4020: F&B Revenue
  4030: Spa Revenue
  4040: Laundry Revenue
  4050: Cancellation Fees
  4060: No-Show Fees
  4070: Early Departure Fees

5000-5999: Expenses
  5010: Salaries & Wages
  5020: F&B Cost of Sales
  5030: Linen & Laundry
  5040: Maintenance & Repairs
  5050: Utilities
  5060: Marketing & Distribution
  5070: SaaS Platform Fee
```

---

## 8. Caching Strategy

### 8.1 Cache Layers

| Data Type | Cache Duration | Invalidation Trigger |
|-----------|---------------|----------------------|
| Room availability grid | 5 minutes | Any booking/checkout event |
| Hotel/branch settings | 1 hour | Settings update |
| Pricing rules | 30 minutes | Pricing rule change |
| KPI dashboard data | 10 minutes | Time-based expiry |
| User permissions | 15 minutes | Role/permission change |
| Channel manager rates | 1 hour | Rate update |
| Menu items (F&B) | 30 minutes | Menu update |

### 8.2 Cache Key Conventions
```php
// Pattern: {prefix}:{tenantId}:{branchId}:{resource}:{id}
"availability:5:12:room_grid:2026-06-01"
"kpi:5:12:dashboard:2026-05-13"
"permissions:user:342"
"settings:hotel:5:branding"
```

### 8.3 Tag-Based Cache Invalidation
```php
// Tag all branch availability with branch-specific tag
Cache::tags(["hotel:5", "branch:12", "availability"])->put($key, $data, 300);

// On checkout, invalidate all availability caches for this branch
Cache::tags(["branch:12", "availability"])->flush();
```

---

## 9. API Architecture

### 9.1 API Layers

**Public Guest API** — `/api/v1/guest/*`
- Book rooms, manage reservations, self check-in
- Authentication: Token-based (email magic link or password)
- Rate limiting: 60 req/min per IP

**Staff API** — `/api/v1/staff/*`
- All operational interfaces for internal staff
- Authentication: Sanctum with role-scoped tokens
- Rate limiting: 300 req/min per user

**Integration API** — `/api/v1/integration/*`
- Channel manager, OTA, and third-party systems
- Authentication: API key per integration
- Rate limiting: 600 req/min per key

**SuperAdmin API** — `/api/v1/superadmin/*`
- Platform management operations
- Authentication: Sanctum + 2FA mandatory
- Rate limiting: 100 req/min

### 9.2 API Response Format
```json
{
  "status": "success",
  "data": { ... },
  "meta": {
    "tenant_id": 5,
    "branch_id": 12,
    "timestamp": "2026-05-13T14:30:00Z",
    "request_id": "req_abc123"
  },
  "pagination": {
    "current_page": 1,
    "total": 245,
    "per_page": 25
  }
}
```

**Error Format:**
```json
{
  "status": "error",
  "code": "ROOM_NOT_AVAILABLE",
  "message": "The selected room is not available for the chosen dates.",
  "details": {
    "room_variant_id": 14,
    "check_in": "2026-06-01",
    "check_out": "2026-06-05",
    "conflict_booking_id": 8847
  }
}
```

### 9.3 Versioning Strategy
- URL versioning: `/api/v1/`, `/api/v2/`
- Old versions maintained for minimum 12 months after deprecation notice
- Version sunset communicated via `Sunset` and `Deprecation` response headers

---

## 10. Security Architecture

### 10.1 Authentication
- **Staff/Admin**: Laravel Sanctum with rotating tokens
- **Guests**: Magic link (email) + optional password
- **API Integrations**: HMAC-signed API keys
- **SuperAdmin**: Sanctum + mandatory TOTP 2FA

### 10.2 Authorization (RBAC)
- Built on `spatie/laravel-permission` with custom tenant scope
- Permissions are granular: `finance.pnl.view`, `housekeeping.tasks.assign`
- Roles are role-templates; actual permissions are the enforcement unit
- All permission checks run **after** tenant scope is established

### 10.3 Input Security
- All inputs validated via `FormRequest` classes with strict rules
- SQL injection: prevented by Eloquent ORM parameterized queries
- XSS: Blade auto-escaping + CSP headers
- CSRF: Laravel built-in CSRF token on all state-changing requests
- File uploads: MIME type validation, virus scanning via ClamAV before storage

### 10.4 Data Security
- PII encrypted at rest: guest passport numbers, card tokens
- Passwords: bcrypt with cost factor 12
- Payment card data: never stored; Stripe tokenization only
- Guest documents: AES-256 encrypted before S3 upload

### 10.5 Network Security
- All traffic: HTTPS/TLS 1.3
- API rate limiting per user/IP via Redis sliding window
- Cloudflare WAF for edge-level protection
- Fail2ban on server level for repeated auth failures

---

## 11. Scalability Strategy

### 11.1 Horizontal Scaling Plan

**Phase 1 (0–100 tenants):**
- Single Laravel Octane server + Redis + MySQL
- Horizon for queue management
- Cloudflare for CDN

**Phase 2 (100–1,000 tenants):**
- Multiple app server replicas behind load balancer
- Read replica for MySQL (reporting queries go to replica)
- Redis Cluster for high availability
- Dedicated queue workers per queue type

**Phase 3 (1,000+ tenants):**
- Cell-based architecture: group of tenants per cell
- Each cell: app cluster + DB cluster + Redis cluster
- Global load balancer routes by subdomain to correct cell
- Enterprise tenants: isolated cells or dedicated infrastructure

### 11.2 Database Optimization
- Indexed columns: `hotel_id`, `branch_id`, `booking_number`, `check_in`, `check_out`, `status`
- Partitioned tables: `ledger_entries` partitioned by month
- Archive tables: bookings older than 2 years moved to `bookings_archive`
- Soft deletes on all critical records (never hard delete financial data)

---

## 12. Deployment Architecture

```
┌─────────────┐    ┌──────────────────────────────┐
│  GitHub     │───►│  GitHub Actions CI/CD         │
│  Repository │    │  - Run PHPUnit tests          │
└─────────────┘    │  - Static analysis (PHPStan)  │
                   │  - Deploy to staging           │
                   │  - After approval → production │
                   └──────────────┬───────────────┘
                                  │
                   ┌──────────────▼───────────────┐
                   │  Docker Compose (Production)  │
                   │  ┌───────────┐ ┌───────────┐ │
                   │  │  Octane   │ │  Horizon  │ │
                   │  │  (App)    │ │  (Queues) │ │
                   │  └───────────┘ └───────────┘ │
                   │  ┌───────────┐ ┌───────────┐ │
                   │  │  Reverb   │ │  Scheduler│ │
                   │  │ (WS)      │ │  (Cron)   │ │
                   │  └───────────┘ └───────────┘ │
                   └──────────────────────────────┘
```

---

*Document Version: 1.0.0 | Architecture Phase: Foundation Design*
*Last Updated: 2026-05-13*
