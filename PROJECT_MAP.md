# PROJECT_MAP.md — Elite Hotel SaaS
> **Authoritative architecture reference.** Updated: May 2026.
> Source of truth for all technical decisions, module status, and risks.

---

# TECH_STACK

| Layer | Technology | Version | Status |
|---|---|---|---|
| Runtime | PHP | 8.2.12 | ✅ Stable (8.3 upgrade recommended) |
| Framework | Laravel | 12.x | ✅ Current |
| Frontend Build | Vite | 6.x | ✅ Current |
| CSS | Tailwind CSS | 3.4.x | ✅ Pinned to v3 (v4 migration deferred) |
| JS | Alpine.js | 3.14.x | ✅ Current |
| RBAC | spatie/laravel-permission | 6.x | ✅ 18 roles defined |
| Realtime | laravel/reverb | 1.x | ✅ Notifications only |
| Payments | Stripe + PayPal | stripe-php v20 | ✅ Webhooks + signature verification |
| PDF / Excel | dompdf + maatwebsite | 3.x | ✅ Invoices, Reports |
| Cache / Queue | Redis (predis) | 3.x | ✅ Jobs, Reverb pub/sub |
| Search | Meilisearch | — | ❌ Not implemented (Missing in composer.json) |
| Error Tracking | Sentry | 4.x | ✅ Production errors |
| Testing | PHPUnit | 11.x | ✅ 21 test files, Feature + Unit |

---

# ARCHITECTURE

**Pattern:** Monolith + Shared-DB Multi-Tenancy (Global Scopes)

```
Browser Request
    │
    ├─ {hotel}.localhost → TenantMiddleware (injects app('tenant') = Hotel)
    │       ├─ /                   → Hotel-level guest site
    │       ├─ /b/{branch:slug}    → ResolveBranch MW → injects app('branch') = Branch
    │       └─ /admin/*            → SetAdminBranchContext MW → session('admin_active_branch_id')
    │
    └─ superadmin.localhost → SuperAdmin routes (platform operator)

Data Isolation Stack:
  1. HotelScope    → WHERE hotel_id = ?    [all operational models]  ✅ WORKING
  2. BranchScope   → WHERE branch_id = ?   [container → session → no-op]  ✅ FIXED
```

**BranchScope Priority (unified after fix):**
1. `app('branch')` bound → guest route context (ResolveBranch middleware)
2. `session('admin_active_branch_id')` → admin route context
3. Neither → no filter (hotel-wide view, correct for Hotel Admin)

---

# SYSTEM_FLOW

### Guest Booking via Branch Site
```
/b/{slug} → ResolveBranch → FrontendController::index()
          → rooms (BranchScope filtered) → room-details → checkout
          → BookingProcessController::store() [saves branch_id]
          → Payment redirect (Stripe/PayPal)
          → Webhook → booking.status = confirmed → JournalEntry created
          → Guest notification sent
```

### Admin Housekeeping Flow
```
/admin/housekeeping → SetAdminBranchContext → HousekeepingController
                    → Room::where(cleaning_status, dirty)  [BranchScope applied]
                    → Staff updates status → Reverb broadcast
                    → Front Office dashboard auto-updates
```

### Stripe Webhook (Verified Path)
```
POST /webhooks/stripe/{hotel}
  → Verify Stripe-Signature → match booking by booking_number in metadata
  → checkout.session.completed → status=confirmed, payment_status=paid
  → payment_intent.payment_failed → status=cancelled, payment_status=payment_failed
  → AccountingService creates JournalEntry (asset debit / revenue credit)
```

---

# DOMAINS

| Domain | Controllers | Key Services | Status |
|---|---|---|---|
| Core PMS | FrontOfficeController, BookingController | FolioService, FrontOfficeService, NightAuditService, RoomStatus (Enum) | ✅ Complete (Command Center Live) |
| Analytics | DashboardController | KpiService, FolioLedger | ✅ Complete |
| Reservations | BookingController, BookingProcessController | AvailabilityService, PricingEngine, CouponService | ✅ Complete |
| Housekeeping | HousekeepingController | — | ✅ Complete |
| Maintenance | MaintenanceController | — | ✅ Complete |
| Finance | Finance/* | AccountingService, RefundService, KpiService (Extended) | ✅ Complete (P&L, Balance Sheet, Advanced KPIs) |
| HR | HR/* | HR/* services | ✅ Complete |
| F&B | RestaurantController, RestaurantOrderController | InventoryService | ✅ Complete |
| Guest Portal | FrontendController | GuestThemeRegistry | ✅ Complete |
| Guest Themes | resources/views/guest-themes/{luxury,boutique,heritage} | GuestThemeRegistry | ✅ 3 themes live |
| Channel Mgr | ChannelManagerController, OTAChannelManagerController | OTA/* | ⚠️ Partial |
| SuperAdmin | SuperAdmin/* | SaaSService, BillingService | ✅ Complete |
| API Layers | Api/* | Auth, Booking, Room | ⚠️ Partial (Missing Integration/Staff/Guest separation) |
| Loyalty | — | LoyaltyService | ✅ Complete |

---

# DATABASE_SCHEMA

**117 migrations.** All tables carry `hotel_id`. Branch-owned tables additionally carry `branch_id`.

### Core Tables
- `hotels` — tenant root. Has: subdomain, theme_name, currency, primary_color
- `branches` — branch sites. Has: slug, subdomain, theme_name, cover_image, latitude, longitude, timezone, contact_info (JSON)
- `users` — all roles share this table (hotel_id, branch_id nullable)
- `subscriptions`, `subscription_plans`, `subscription_invoices`

### Reservations
- `rooms` — hotel_id, branch_id, cleaning_status, operational_status
- `room_variants` — hotel_id, branch_id, price, total_inventory
- `bookings` — hotel_id, branch_id, booking_number, payment_intent_id
- `booking_upsells`, `upsell_items`, `pricing_rules`, `projected_prices`

### Operations
- `service_requests` — unified table for maintenance/housekeeping/concierge (type enum)
- `department_tasks`, `departments`
- `preventive_maintenances`, `system_health_logs`

### Finance
- `accounts`, `journal_entries`, `ledgers`, `expenses`

### HR
- `employee_profiles`, `shifts`, `attendance_logs`, `payroll_records`, `leave_requests`, `performance_reviews`

### F&B
- `restaurants`, `menu_categories`, `menu_items`, `restaurant_orders`, `restaurant_order_items`
- `inventory_items`, `suppliers`, `purchase_orders`, `stock_movements`

### Guest-Facing
- `guest_sessions`, `guest_messages` (contact forms), `contact_messages`, `guest_documents`

### Platform
- `activity_logs`, `audit_logs`, `support_tickets`, `platform_broadcasts`, `knowledge_base_articles`

### Indexes
- `add_multitenant_performance_indexes` migration applied (hotel_id composites on core tables)
- `add_pms_status_to_rooms` migration applied (Unified 9-state machine)
- `create_pms_financial_tables` migration applied (Folios, Charges, Audit Logs)

---

# ACTIVE_MODULES

| Module | Status | Notes |
|---|---|---|
| Multi-Tenant Isolation (HotelScope) | ✅ Working | All operational models |
| Front Office Operations | ✅ Complete | Command Center, Guest Messaging Hub, Advanced KPIs |
| Financial Night Audit | ✅ Complete | Logs, Revenue posting, Automated roll-over |
| Branch Sites (/b/{slug} routing) | ✅ Working | ResolveBranch middleware |
| BranchScope (data isolation) | ✅ Fixed | Unified container + session |
| Guest Themes (luxury/boutique/heritage) | ✅ Working | 3 themes, dynamic theme resolution |
| Booking Engine | ✅ Working | Upsells, Coupons, Loyalty |
| PricingEngine | ✅ Working | Season, Weekend, Occupancy, Override rules |
| Payment (Stripe + PayPal) | ✅ Working | Webhooks verified |
| Accounting (Double-Entry) | ✅ Working | JournalEntry, Ledgers, P&L, Balance Sheet, Advanced KPIs |
| Housekeeping + Maintenance | ✅ Working | Unified ServiceRequest model |
| Laundry Services | ✅ Complete | Internal requests & Outsourced Commercial Batches |
| HR (Attendance, Shifts, Payroll) | ✅ Working | Branch-scoped |
| F&B (Restaurant + Inventory) | ✅ Working | Branch-scoped |
| SuperAdmin Platform | ✅ Working | Impersonation, Plans, Broadcasts |
| CI Pipeline | ✅ Fixed | PHP 8.3, correct DB_USERNAME, 70% gate |
| Channel Manager | ⚠️ Partial | OTA mappings built, live sync incomplete |
| Phase 5 Premium | ❌ Not started | Roadmap only |

---

# RISKS

| Risk | Severity | Status | Mitigation |
|---|---|---|---|
| BranchScope split isolation | CRITICAL | ✅ FIXED | Unified container + session in BranchScope::apply() |
| Tailwind v3/v4 conflict | HIGH | ✅ FIXED | Removed @tailwindcss/vite, pinned to v3.4.x |
| CI not enforcing coverage | HIGH | ✅ FIXED | Real coverage gate (70%) in ci.yml |
| composer.json secure-http: false | HIGH | ✅ FIXED | Removed, packagist → HTTPS |
| 10 models missing BranchScope | HIGH | ✅ FIXED | HasBranchScope trait added to all |
| PHP 8.2.12 (dated build) | LOW | OPEN | Upgrade to 8.3 at next maintenance window |
| Meilisearch Missing | MEDIUM | OPEN | Add laravel/scout and configure Meilisearch driver |
| API Layer Separation | MEDIUM | OPEN | Refactor API into Guest/Staff/Integration/SuperAdmin layers |
| HMS bulk migrations (2026_05_05) | LOW | OPEN | Index audit pending |
| Channel Manager sync incomplete | MEDIUM | OPEN | Phase 5 candidate |

---

# DECISIONS

| Decision | Rationale | Date |
|---|---|---|
| Shared DB multi-tenancy | Single developer, simpler ops, cost-effective | Apr 2026 |
| BranchScope: container-first, session-fallback | Guest and admin contexts require different injection mechanisms | May 2026 |
| Stay on Tailwind v3 | v4 migration cost > benefit; breaking config change, no functional gain | May 2026 |
| No Pest migration | Tests written in PHPUnit style; no ROI to rewrite | May 2026 |
| No micro-services | Complexity not earned at current scale | May 2026 |
| HasBranchScope trait pattern | DRY application of BranchScope across models; single point of change | May 2026 |

---

# ORPHANS_AND_PENDING

| Item | Priority | Status |
|---|---|---|
| PHP 8.3 runtime upgrade | 🟡 Medium | Open — no breaking changes expected |
| Channel Manager live OTA sync | 🟡 Medium | Phase 5 candidate |
| Test coverage gate verification (run CI) | 🔴 High | Pending first CI push on main |
| Phase 5: Custom Domains (Cloudflare for SaaS) | 🟢 Future | Roadmap |
| Phase 5: PWA / Self Check-in | 🟢 Future | Roadmap |
| Phase 5: AI Concierge | 🟢 Future | Roadmap |
| Phase 5: React Native Guest App | 🟢 Future | Roadmap |
