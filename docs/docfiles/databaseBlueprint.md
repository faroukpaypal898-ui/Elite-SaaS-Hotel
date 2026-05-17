# Elite Hotel SaaS — Database Blueprint
## Complete Database Design Specification with Financial Integrity Rules

---

## 1. Design Principles

### 1.1 Core Rules
- **All monetary values** stored as `BIGINT` (in minor currency units, e.g., cents) to avoid floating-point errors. A value of $150.00 is stored as `15000`.
- **All models** include `hotel_id` (and `branch_id` where applicable) for multi-tenant isolation.
- **Soft deletes** on all financial, booking, and user records — never hard delete.
- **Timestamps**: All tables have `created_at`, `updated_at`. Critical tables also have `created_by` and `updated_by` for audit trails.
- **Enumerated states** use database ENUMs or small integer codes with a reference table — never raw strings for statuses.
- **Foreign key constraints** enforced at the database level (InnoDB), not just application level.
- **Archival strategy**: Records older than 2 years are moved to `*_archive` tables during maintenance windows.

### 1.2 Naming Conventions
- Tables: `snake_case`, plural
- Foreign keys: `{table_singular}_id`
- Pivot tables: `{table1_singular}_{table2_singular}` (alphabetical order)
- Amount columns: `{description}_amount` (always BIGINT)
- Status columns: `{description}_status` (ENUM or TINYINT)
- Timestamps: `{action}_at` (e.g., `checked_in_at`, `cancelled_at`)

---

## 2. Identity & Tenancy Layer

### 2.1 `hotels` (Core tenant record)
```sql
CREATE TABLE hotels (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name                VARCHAR(255) NOT NULL,
    slug                VARCHAR(100) UNIQUE NOT NULL,        -- unique identifier for internal use
    subdomain           VARCHAR(100) UNIQUE,                 -- hotel1.platform.com
    custom_domain       VARCHAR(255) UNIQUE,                 -- book.grandroyale.com
    database_name       VARCHAR(100),                        -- For enterprise dedicated DB
    subscription_plan   ENUM('starter','professional','enterprise') DEFAULT 'starter',
    subscription_status ENUM('trial','active','past_due','suspended','cancelled') DEFAULT 'trial',
    trial_ends_at       TIMESTAMP NULL,
    subscription_ends_at TIMESTAMP NULL,
    stripe_customer_id  VARCHAR(100),
    stripe_subscription_id VARCHAR(100),
    default_currency    CHAR(3) DEFAULT 'USD',
    default_timezone    VARCHAR(50) DEFAULT 'UTC',
    default_language    VARCHAR(10) DEFAULT 'en',
    active_theme        VARCHAR(50) DEFAULT 'modern',
    logo_path           VARCHAR(500),
    primary_color       VARCHAR(7),
    secondary_color     VARCHAR(7),
    is_active           BOOLEAN DEFAULT TRUE,
    settings            JSON,                               -- Flexible hotel-level config blob
    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at          TIMESTAMP NULL
);
```

### 2.2 `branches`
```sql
CREATE TABLE branches (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED NOT NULL,
    name            VARCHAR(255) NOT NULL,
    code            VARCHAR(20),                            -- Short code e.g. 'DXB-01'
    address         TEXT,
    city            VARCHAR(100),
    country         CHAR(2),                               -- ISO 3166-1 alpha-2
    latitude        DECIMAL(10,7),
    longitude       DECIMAL(10,7),
    phone           VARCHAR(30),
    email           VARCHAR(255),
    timezone        VARCHAR(50) NOT NULL,
    currency        CHAR(3) NOT NULL,
    tax_rate        DECIMAL(5,2) DEFAULT 0.00,             -- Local tax percentage
    check_in_time   TIME DEFAULT '14:00:00',
    check_out_time  TIME DEFAULT '11:00:00',
    star_rating     TINYINT UNSIGNED,
    effective_theme VARCHAR(50),                           -- Override hotel theme
    is_active       BOOLEAN DEFAULT TRUE,
    settings        JSON,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at      TIMESTAMP NULL,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id)
);
```

### 2.3 `users`
```sql
CREATE TABLE users (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id            BIGINT UNSIGNED,                   -- NULL for SuperAdmin
    branch_id           BIGINT UNSIGNED,                   -- NULL for Hotel-level staff
    first_name          VARCHAR(100) NOT NULL,
    last_name           VARCHAR(100) NOT NULL,
    email               VARCHAR(255) NOT NULL,
    email_verified_at   TIMESTAMP NULL,
    password            VARCHAR(255),
    phone               VARCHAR(30),
    user_type           ENUM('superadmin','hotel_admin','staff','guest') NOT NULL,
    loyalty_tier        ENUM('basic','silver','gold','platinum') DEFAULT 'basic',
    loyalty_points      INT UNSIGNED DEFAULT 0,
    nationality         CHAR(2),
    id_type             VARCHAR(50),                       -- passport, national_id
    id_number_encrypted VARCHAR(500),                      -- AES-256 encrypted
    id_expiry           DATE,
    profile_photo_path  VARCHAR(500),
    preferred_language  VARCHAR(10) DEFAULT 'en',
    preferred_currency  CHAR(3),
    marketing_opt_in    BOOLEAN DEFAULT FALSE,
    last_login_at       TIMESTAMP NULL,
    last_login_ip       VARCHAR(45),
    is_active           BOOLEAN DEFAULT TRUE,
    two_factor_enabled  BOOLEAN DEFAULT FALSE,
    two_factor_secret   VARCHAR(255),
    remember_token      VARCHAR(100),
    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at          TIMESTAMP NULL,
    UNIQUE KEY users_hotel_email_unique (hotel_id, email),
    FOREIGN KEY (hotel_id) REFERENCES hotels(id),
    FOREIGN KEY (branch_id) REFERENCES branches(id)
);
```

### 2.4 RBAC Tables
```sql
-- roles table (Spatie Permission)
-- hotel_id scoped to prevent cross-tenant role confusion
CREATE TABLE roles (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id    BIGINT UNSIGNED,                           -- NULL = platform-level role
    name        VARCHAR(100) NOT NULL,
    guard_name  VARCHAR(100) NOT NULL DEFAULT 'web',
    created_at  TIMESTAMP,
    updated_at  TIMESTAMP,
    UNIQUE KEY roles_hotel_name_guard_unique (hotel_id, name, guard_name)
);

CREATE TABLE permissions (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id    BIGINT UNSIGNED,
    name        VARCHAR(255) NOT NULL,                     -- e.g., 'finance.pnl.view'
    guard_name  VARCHAR(100) NOT NULL DEFAULT 'web',
    module      VARCHAR(50),                               -- e.g., 'finance'
    created_at  TIMESTAMP,
    updated_at  TIMESTAMP
);

-- model_has_roles, model_has_permissions, role_has_permissions
-- Standard Spatie pivot tables with hotel_id scope added
```

---

## 3. Room & Inventory Layer

### 3.1 `room_types`
```sql
CREATE TABLE room_types (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id    BIGINT UNSIGNED NOT NULL,
    name        VARCHAR(100) NOT NULL,                     -- 'Deluxe', 'Suite', 'Standard'
    code        VARCHAR(20),
    description TEXT,
    created_at  TIMESTAMP,
    updated_at  TIMESTAMP,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id)
);
```

### 3.2 `room_variants` (The bookable unit)
```sql
CREATE TABLE room_variants (
    id                      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id                BIGINT UNSIGNED NOT NULL,
    branch_id               BIGINT UNSIGNED NOT NULL,
    room_type_id            BIGINT UNSIGNED NOT NULL,
    name                    VARCHAR(255) NOT NULL,         -- 'Deluxe King Sea View'
    code                    VARCHAR(20),
    description             TEXT,
    max_occupancy           TINYINT UNSIGNED NOT NULL DEFAULT 2,
    max_adults              TINYINT UNSIGNED NOT NULL DEFAULT 2,
    max_children            TINYINT UNSIGNED NOT NULL DEFAULT 2,
    base_price_amount       BIGINT NOT NULL,               -- In cents
    weekend_price_amount    BIGINT,
    extra_adult_fee_amount  BIGINT DEFAULT 0,
    extra_child_fee_amount  BIGINT DEFAULT 0,
    size_sqm                DECIMAL(6,2),
    floor                   TINYINT,
    bed_type                VARCHAR(50),                   -- king, twin, queen
    view_type               VARCHAR(50),                   -- sea, garden, city
    is_active               BOOLEAN DEFAULT TRUE,
    is_bookable_online      BOOLEAN DEFAULT TRUE,
    created_at              TIMESTAMP,
    updated_at              TIMESTAMP,
    deleted_at              TIMESTAMP NULL,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id),
    FOREIGN KEY (branch_id) REFERENCES branches(id),
    FOREIGN KEY (room_type_id) REFERENCES room_types(id)
);
```

### 3.3 `rooms` (Physical room inventory)
```sql
CREATE TABLE rooms (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED NOT NULL,
    branch_id       BIGINT UNSIGNED NOT NULL,
    room_variant_id BIGINT UNSIGNED NOT NULL,
    room_number     VARCHAR(20) NOT NULL,
    floor           TINYINT,
    pms_status      ENUM(
        'VACANT_CLEAN',
        'VACANT_DIRTY',
        'OCCUPIED_CLEAN',
        'OCCUPIED_DIRTY',
        'CLEANING',
        'INSPECTED',
        'OUT_OF_ORDER',
        'OUT_OF_SERVICE'
    ) DEFAULT 'VACANT_CLEAN',
    notes           TEXT,
    is_active       BOOLEAN DEFAULT TRUE,
    created_at      TIMESTAMP,
    updated_at      TIMESTAMP,
    UNIQUE KEY rooms_branch_number_unique (branch_id, room_number),
    FOREIGN KEY (hotel_id) REFERENCES hotels(id),
    FOREIGN KEY (branch_id) REFERENCES branches(id),
    FOREIGN KEY (room_variant_id) REFERENCES room_variants(id)
);
```

### 3.4 `room_status_logs` (State machine audit)
```sql
CREATE TABLE room_status_logs (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED NOT NULL,
    room_id         BIGINT UNSIGNED NOT NULL,
    from_status     VARCHAR(30),
    to_status       VARCHAR(30) NOT NULL,
    changed_by      BIGINT UNSIGNED,                       -- user_id
    reason          VARCHAR(255),
    booking_id      BIGINT UNSIGNED,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES rooms(id),
    FOREIGN KEY (changed_by) REFERENCES users(id)
);
```

### 3.5 `amenities` + `room_variant_amenity`
```sql
CREATE TABLE amenities (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id    BIGINT UNSIGNED NOT NULL,
    name        VARCHAR(100) NOT NULL,
    icon        VARCHAR(50),
    category    VARCHAR(50)
);

CREATE TABLE room_variant_amenity (
    room_variant_id BIGINT UNSIGNED NOT NULL,
    amenity_id      BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (room_variant_id, amenity_id)
);
```

---

## 4. Booking & Revenue Layer

### 4.1 `bookings`
```sql
CREATE TABLE bookings (
    id                      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id                BIGINT UNSIGNED NOT NULL,
    branch_id               BIGINT UNSIGNED NOT NULL,
    booking_number          VARCHAR(20) UNIQUE NOT NULL,    -- e.g., 'BK-2026-00001'
    guest_id                BIGINT UNSIGNED NOT NULL,       -- users.id
    room_id                 BIGINT UNSIGNED,                -- Assigned room (null until check-in)
    room_variant_id         BIGINT UNSIGNED NOT NULL,
    source                  ENUM('direct','booking_com','expedia','walk_in','phone','agent') DEFAULT 'direct',
    channel_booking_ref     VARCHAR(100),                   -- OTA reference number
    status                  ENUM(
        'pending',
        'confirmed',
        'checked_in',
        'checked_out',
        'cancelled',
        'no_show',
        'expired'
    ) DEFAULT 'pending',
    check_in                DATE NOT NULL,
    check_out               DATE NOT NULL,
    nights                  TINYINT UNSIGNED NOT NULL,
    adults                  TINYINT UNSIGNED DEFAULT 1,
    children                TINYINT UNSIGNED DEFAULT 0,
    base_amount             BIGINT NOT NULL,                -- Room cost
    upsell_amount           BIGINT DEFAULT 0,
    discount_amount         BIGINT DEFAULT 0,
    tax_amount              BIGINT DEFAULT 0,
    total_amount            BIGINT NOT NULL,                -- Grand total
    paid_amount             BIGINT DEFAULT 0,
    balance_amount          BIGINT GENERATED ALWAYS AS (total_amount - paid_amount) VIRTUAL,
    currency                CHAR(3) NOT NULL DEFAULT 'USD',
    payment_status          ENUM('unpaid','partial','paid','refunded','void') DEFAULT 'unpaid',
    coupon_id               BIGINT UNSIGNED,
    loyalty_points_used     INT UNSIGNED DEFAULT 0,
    loyalty_points_earned   INT UNSIGNED DEFAULT 0,
    special_requests        TEXT,
    internal_notes          TEXT,
    arrival_time            TIME,
    checked_in_at           TIMESTAMP NULL,
    checked_out_at          TIMESTAMP NULL,
    cancelled_at            TIMESTAMP NULL,
    cancellation_reason     VARCHAR(500),
    cancellation_fee_amount BIGINT DEFAULT 0,
    folio_id                BIGINT UNSIGNED,
    created_by              BIGINT UNSIGNED,
    created_at              TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at              TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at              TIMESTAMP NULL,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id),
    FOREIGN KEY (branch_id) REFERENCES branches(id),
    FOREIGN KEY (guest_id) REFERENCES users(id),
    FOREIGN KEY (room_id) REFERENCES rooms(id),
    FOREIGN KEY (room_variant_id) REFERENCES room_variants(id),
    INDEX idx_bookings_check_in (hotel_id, branch_id, check_in),
    INDEX idx_bookings_status (hotel_id, branch_id, status),
    INDEX idx_bookings_guest (guest_id)
);
```

### 4.2 `booking_rooms` (Multi-room bookings — up to 3 rooms per booking)
```sql
CREATE TABLE booking_rooms (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id      BIGINT UNSIGNED NOT NULL,
    room_id         BIGINT UNSIGNED,
    room_variant_id BIGINT UNSIGNED NOT NULL,
    adults          TINYINT UNSIGNED DEFAULT 1,
    children        TINYINT UNSIGNED DEFAULT 0,
    amount          BIGINT NOT NULL,
    folio_id        BIGINT UNSIGNED,
    FOREIGN KEY (booking_id) REFERENCES bookings(id),
    FOREIGN KEY (room_id) REFERENCES rooms(id)
);
```

### 4.3 `upsell_items`
```sql
CREATE TABLE upsell_items (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED NOT NULL,
    branch_id       BIGINT UNSIGNED,
    name            VARCHAR(255) NOT NULL,
    description     TEXT,
    category        VARCHAR(50),                           -- breakfast, transfer, spa
    price_amount    BIGINT NOT NULL,
    price_type      ENUM('per_stay','per_night','per_person','per_unit') DEFAULT 'per_stay',
    is_active       BOOLEAN DEFAULT TRUE,
    image_path      VARCHAR(500),
    created_at      TIMESTAMP,
    updated_at      TIMESTAMP
);
```

### 4.4 `booking_upsells`
```sql
CREATE TABLE booking_upsells (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id      BIGINT UNSIGNED NOT NULL,
    upsell_item_id  BIGINT UNSIGNED NOT NULL,
    quantity        TINYINT UNSIGNED DEFAULT 1,
    unit_price_amount BIGINT NOT NULL,                     -- Locked at time of booking
    total_amount    BIGINT NOT NULL,
    folio_id        BIGINT UNSIGNED,
    FOREIGN KEY (booking_id) REFERENCES bookings(id),
    FOREIGN KEY (upsell_item_id) REFERENCES upsell_items(id)
);
```

### 4.5 `pricing_rules`
```sql
CREATE TABLE pricing_rules (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED NOT NULL,
    branch_id       BIGINT UNSIGNED,
    room_variant_id BIGINT UNSIGNED,                       -- NULL = applies to all
    name            VARCHAR(255) NOT NULL,
    rule_type       ENUM('seasonal','occupancy','los','early_bird','last_minute','promotional') NOT NULL,
    adjustment_type ENUM('percentage','fixed_amount','fixed_price') NOT NULL,
    adjustment_value BIGINT NOT NULL,                      -- Cents or basis points
    date_from       DATE,
    date_to         DATE,
    days_of_week    SET('mon','tue','wed','thu','fri','sat','sun'),
    min_los         TINYINT UNSIGNED,                      -- Min length of stay
    max_los         TINYINT UNSIGNED,
    min_occupancy_pct TINYINT UNSIGNED,                    -- For occupancy-based pricing
    max_occupancy_pct TINYINT UNSIGNED,
    priority        TINYINT UNSIGNED DEFAULT 10,
    is_active       BOOLEAN DEFAULT TRUE,
    created_at      TIMESTAMP,
    updated_at      TIMESTAMP
);
```

### 4.6 `coupons`
```sql
CREATE TABLE coupons (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id            BIGINT UNSIGNED NOT NULL,
    code                VARCHAR(50) NOT NULL,
    description         VARCHAR(255),
    discount_type       ENUM('percentage','fixed_amount') NOT NULL,
    discount_value      BIGINT NOT NULL,
    min_booking_amount  BIGINT DEFAULT 0,
    max_discount_amount BIGINT,                            -- Cap for percentage discounts
    usage_limit         INT UNSIGNED,                      -- Total uses allowed
    usage_count         INT UNSIGNED DEFAULT 0,
    per_user_limit      TINYINT UNSIGNED DEFAULT 1,
    applicable_to       ENUM('all','specific_variants','specific_dates') DEFAULT 'all',
    room_variant_ids    JSON,
    valid_from          TIMESTAMP,
    valid_until         TIMESTAMP,
    is_active           BOOLEAN DEFAULT TRUE,
    created_at          TIMESTAMP,
    updated_at          TIMESTAMP,
    UNIQUE KEY coupons_hotel_code_unique (hotel_id, code)
);
```

### 4.7 `loyalty_transactions`
```sql
CREATE TABLE loyalty_transactions (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED NOT NULL,
    user_id         BIGINT UNSIGNED NOT NULL,
    booking_id      BIGINT UNSIGNED,
    type            ENUM('earn','redeem','expire','adjust','bonus') NOT NULL,
    points          INT NOT NULL,                          -- Negative for deductions
    balance_after   INT NOT NULL,
    description     VARCHAR(255),
    expires_at      TIMESTAMP NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (booking_id) REFERENCES bookings(id)
);
```

---

## 5. Financial & Accounting Layer

### 5.1 `accounts` (Chart of Accounts)
```sql
CREATE TABLE accounts (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED NOT NULL,
    branch_id       BIGINT UNSIGNED,
    parent_id       BIGINT UNSIGNED,                       -- For hierarchical CoA
    code            VARCHAR(20) NOT NULL,                  -- e.g., '4010'
    name            VARCHAR(255) NOT NULL,
    type            ENUM('asset','liability','equity','income','expense') NOT NULL,
    subtype         VARCHAR(50),                           -- e.g., 'current_asset'
    currency        CHAR(3) NOT NULL DEFAULT 'USD',
    is_system       BOOLEAN DEFAULT FALSE,                 -- System accounts cannot be deleted
    is_active       BOOLEAN DEFAULT TRUE,
    description     TEXT,
    created_at      TIMESTAMP,
    updated_at      TIMESTAMP,
    UNIQUE KEY accounts_hotel_code_unique (hotel_id, code),
    FOREIGN KEY (hotel_id) REFERENCES hotels(id),
    FOREIGN KEY (parent_id) REFERENCES accounts(id)
);
```

### 5.2 `journal_entries`
```sql
CREATE TABLE journal_entries (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED NOT NULL,
    branch_id       BIGINT UNSIGNED NOT NULL,
    entry_number    VARCHAR(30) NOT NULL,                  -- 'JE-2026-00001'
    date            DATE NOT NULL,
    type            ENUM('standard','adjusting','closing','reversing','payroll','booking','night_audit') NOT NULL,
    reference_type  VARCHAR(50),                           -- 'booking', 'payroll_record', 'purchase_order'
    reference_id    BIGINT UNSIGNED,
    description     TEXT NOT NULL,
    status          ENUM('draft','posted','locked','reversed') DEFAULT 'draft',
    posted_by       BIGINT UNSIGNED,
    posted_at       TIMESTAMP NULL,
    locked_at       TIMESTAMP NULL,                        -- After night audit close
    reversed_by_entry_id BIGINT UNSIGNED,
    created_by      BIGINT UNSIGNED,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY je_hotel_number_unique (hotel_id, entry_number),
    INDEX idx_je_date (hotel_id, branch_id, date),
    INDEX idx_je_reference (reference_type, reference_id)
);
```

### 5.3 `ledger_entries` (The double-entry lines)
```sql
CREATE TABLE ledger_entries (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id            BIGINT UNSIGNED NOT NULL,
    branch_id           BIGINT UNSIGNED NOT NULL,
    journal_entry_id    BIGINT UNSIGNED NOT NULL,
    account_id          BIGINT UNSIGNED NOT NULL,
    debit_amount        BIGINT DEFAULT 0,                  -- In cents
    credit_amount       BIGINT DEFAULT 0,                  -- In cents
    currency            CHAR(3) NOT NULL DEFAULT 'USD',
    exchange_rate       DECIMAL(10,6) DEFAULT 1.000000,
    base_debit_amount   BIGINT DEFAULT 0,                  -- Converted to hotel base currency
    base_credit_amount  BIGINT DEFAULT 0,
    description         VARCHAR(500),
    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    -- Constraint: each line is either debit OR credit, not both
    CONSTRAINT chk_debit_credit CHECK (
        (debit_amount > 0 AND credit_amount = 0) OR
        (credit_amount > 0 AND debit_amount = 0)
    ),
    FOREIGN KEY (journal_entry_id) REFERENCES journal_entries(id),
    FOREIGN KEY (account_id) REFERENCES accounts(id),
    INDEX idx_le_account_date (account_id, created_at),
    INDEX idx_le_journal (journal_entry_id)
);
-- Partitioned by month for performance at scale
```

### 5.4 `folios` (Guest running tab during stay)
```sql
CREATE TABLE folios (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED NOT NULL,
    branch_id       BIGINT UNSIGNED NOT NULL,
    booking_id      BIGINT UNSIGNED NOT NULL,
    guest_id        BIGINT UNSIGNED NOT NULL,
    folio_number    VARCHAR(20) NOT NULL,
    status          ENUM('open','closed','transferred','voided') DEFAULT 'open',
    total_charges   BIGINT DEFAULT 0,
    total_payments  BIGINT DEFAULT 0,
    balance         BIGINT GENERATED ALWAYS AS (total_charges - total_payments) VIRTUAL,
    currency        CHAR(3) NOT NULL DEFAULT 'USD',
    opened_at       TIMESTAMP NOT NULL,
    closed_at       TIMESTAMP NULL,
    invoice_id      BIGINT UNSIGNED,
    created_at      TIMESTAMP,
    updated_at      TIMESTAMP,
    UNIQUE KEY folio_hotel_number_unique (hotel_id, folio_number)
);
```

### 5.5 `folio_charges`
```sql
CREATE TABLE folio_charges (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    folio_id        BIGINT UNSIGNED NOT NULL,
    charge_type     ENUM('room','fnb','spa','laundry','minibar','phone','manual','tax','early_departure','late_checkout') NOT NULL,
    description     VARCHAR(255) NOT NULL,
    quantity        DECIMAL(8,2) DEFAULT 1,
    unit_amount     BIGINT NOT NULL,
    total_amount    BIGINT NOT NULL,
    date            DATE NOT NULL,
    reference_id    BIGINT UNSIGNED,                       -- restaurant_order_id, etc.
    reference_type  VARCHAR(50),
    posted_by       BIGINT UNSIGNED,
    is_void         BOOLEAN DEFAULT FALSE,
    voided_at       TIMESTAMP NULL,
    created_at      TIMESTAMP,
    FOREIGN KEY (folio_id) REFERENCES folios(id)
);
```

### 5.6 `folio_payments`
```sql
CREATE TABLE folio_payments (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    folio_id        BIGINT UNSIGNED NOT NULL,
    method          ENUM('cash','card','bank_transfer','loyalty_points','coupon','room_charge','complimentary') NOT NULL,
    amount          BIGINT NOT NULL,
    currency        CHAR(3) NOT NULL DEFAULT 'USD',
    reference       VARCHAR(255),                          -- Stripe payment intent ID
    processed_by    BIGINT UNSIGNED,
    processed_at    TIMESTAMP NOT NULL,
    is_refund       BOOLEAN DEFAULT FALSE,
    created_at      TIMESTAMP,
    FOREIGN KEY (folio_id) REFERENCES folios(id)
);
```

### 5.7 `night_audit_logs`
```sql
CREATE TABLE night_audit_logs (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED NOT NULL,
    branch_id       BIGINT UNSIGNED NOT NULL,
    audit_date      DATE NOT NULL,
    status          ENUM('pending','running','completed','failed') DEFAULT 'pending',
    started_at      TIMESTAMP NULL,
    completed_at    TIMESTAMP NULL,
    rooms_charged   INT DEFAULT 0,
    no_shows_processed INT DEFAULT 0,
    total_revenue   BIGINT DEFAULT 0,
    error_log       JSON,
    run_by          BIGINT UNSIGNED,
    journal_entry_id BIGINT UNSIGNED,
    flash_report_path VARCHAR(500),
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY night_audit_hotel_branch_date (hotel_id, branch_id, audit_date)
);
```

---

## 6. HR & Payroll Layer

### 6.1 `employee_profiles`
```sql
CREATE TABLE employee_profiles (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id            BIGINT UNSIGNED NOT NULL,
    branch_id           BIGINT UNSIGNED NOT NULL,
    user_id             BIGINT UNSIGNED NOT NULL UNIQUE,
    employee_code       VARCHAR(30),
    department          VARCHAR(100),
    position            VARCHAR(100),
    employment_type     ENUM('full_time','part_time','contract','temporary') NOT NULL,
    hire_date           DATE NOT NULL,
    termination_date    DATE,
    basic_salary_amount BIGINT NOT NULL,                   -- Monthly base
    salary_currency     CHAR(3) DEFAULT 'USD',
    bank_account_name   VARCHAR(255),
    bank_account_number VARCHAR(255),                      -- Encrypted
    bank_name           VARCHAR(100),
    national_id_encrypted VARCHAR(500),
    emergency_contact   JSON,
    is_active           BOOLEAN DEFAULT TRUE,
    created_at          TIMESTAMP,
    updated_at          TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

### 6.2 `shifts`
```sql
CREATE TABLE shifts (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id    BIGINT UNSIGNED NOT NULL,
    branch_id   BIGINT UNSIGNED NOT NULL,
    name        VARCHAR(100) NOT NULL,                     -- 'Morning Shift'
    start_time  TIME NOT NULL,
    end_time    TIME NOT NULL,
    is_overnight BOOLEAN DEFAULT FALSE,
    created_at  TIMESTAMP,
    updated_at  TIMESTAMP
);
```

### 6.3 `shift_assignments`
```sql
CREATE TABLE shift_assignments (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id            BIGINT UNSIGNED NOT NULL,
    branch_id           BIGINT UNSIGNED NOT NULL,
    employee_profile_id BIGINT UNSIGNED NOT NULL,
    shift_id            BIGINT UNSIGNED NOT NULL,
    date                DATE NOT NULL,
    status              ENUM('scheduled','confirmed','completed','missed') DEFAULT 'scheduled',
    notes               TEXT,
    UNIQUE KEY sa_employee_date_unique (employee_profile_id, date),
    FOREIGN KEY (employee_profile_id) REFERENCES employee_profiles(id),
    FOREIGN KEY (shift_id) REFERENCES shifts(id)
);
```

### 6.4 `attendance_logs`
```sql
CREATE TABLE attendance_logs (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id            BIGINT UNSIGNED NOT NULL,
    branch_id           BIGINT UNSIGNED NOT NULL,
    employee_profile_id BIGINT UNSIGNED NOT NULL,
    date                DATE NOT NULL,
    clock_in_at         TIMESTAMP NOT NULL,
    clock_out_at        TIMESTAMP NULL,
    break_minutes       SMALLINT UNSIGNED DEFAULT 0,
    worked_minutes      SMALLINT GENERATED ALWAYS AS (
        CASE WHEN clock_out_at IS NOT NULL
        THEN TIMESTAMPDIFF(MINUTE, clock_in_at, clock_out_at) - break_minutes
        ELSE NULL END
    ) VIRTUAL,
    overtime_minutes    SMALLINT UNSIGNED DEFAULT 0,
    ip_address          VARCHAR(45),
    device_fingerprint  VARCHAR(100),
    is_manual_entry     BOOLEAN DEFAULT FALSE,
    approved_by         BIGINT UNSIGNED,
    created_at          TIMESTAMP,
    FOREIGN KEY (employee_profile_id) REFERENCES employee_profiles(id)
);
```

### 6.5 `payroll_records`
```sql
CREATE TABLE payroll_records (
    id                      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id                BIGINT UNSIGNED NOT NULL,
    branch_id               BIGINT UNSIGNED NOT NULL,
    employee_profile_id     BIGINT UNSIGNED NOT NULL,
    payroll_period_id       BIGINT UNSIGNED NOT NULL,
    basic_salary_amount     BIGINT NOT NULL,
    overtime_amount         BIGINT DEFAULT 0,
    bonus_amount            BIGINT DEFAULT 0,
    allowances_amount       BIGINT DEFAULT 0,
    deductions_amount       BIGINT DEFAULT 0,
    tax_amount              BIGINT DEFAULT 0,
    social_insurance_amount BIGINT DEFAULT 0,
    net_salary_amount       BIGINT NOT NULL,
    worked_hours            DECIMAL(6,2),
    absent_days             TINYINT DEFAULT 0,
    leave_days              TINYINT DEFAULT 0,
    overtime_hours          DECIMAL(5,2) DEFAULT 0,
    status                  ENUM('draft','submitted','approved','paid') DEFAULT 'draft',
    approved_by             BIGINT UNSIGNED,
    approved_at             TIMESTAMP NULL,
    paid_at                 TIMESTAMP NULL,
    journal_entry_id        BIGINT UNSIGNED,
    payslip_path            VARCHAR(500),
    created_at              TIMESTAMP,
    updated_at              TIMESTAMP,
    FOREIGN KEY (employee_profile_id) REFERENCES employee_profiles(id)
);
```

### 6.6 `payroll_periods`
```sql
CREATE TABLE payroll_periods (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id    BIGINT UNSIGNED NOT NULL,
    branch_id   BIGINT UNSIGNED NOT NULL,
    name        VARCHAR(100) NOT NULL,                     -- 'May 2026'
    period_from DATE NOT NULL,
    period_to   DATE NOT NULL,
    status      ENUM('open','processing','closed') DEFAULT 'open',
    closed_at   TIMESTAMP NULL,
    created_at  TIMESTAMP,
    updated_at  TIMESTAMP
);
```

### 6.7 `leave_requests`
```sql
CREATE TABLE leave_requests (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id            BIGINT UNSIGNED NOT NULL,
    employee_profile_id BIGINT UNSIGNED NOT NULL,
    leave_type          ENUM('annual','sick','emergency','unpaid','maternity','paternity') NOT NULL,
    from_date           DATE NOT NULL,
    to_date             DATE NOT NULL,
    days_count          TINYINT UNSIGNED NOT NULL,
    reason              TEXT,
    status              ENUM('pending','approved','rejected','cancelled') DEFAULT 'pending',
    reviewed_by         BIGINT UNSIGNED,
    review_note         TEXT,
    reviewed_at         TIMESTAMP NULL,
    created_at          TIMESTAMP,
    updated_at          TIMESTAMP,
    FOREIGN KEY (employee_profile_id) REFERENCES employee_profiles(id)
);
```

---

## 7. Housekeeping & Maintenance Layer

### 7.1 `housekeeping_tasks`
```sql
CREATE TABLE housekeeping_tasks (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED NOT NULL,
    branch_id       BIGINT UNSIGNED NOT NULL,
    room_id         BIGINT UNSIGNED NOT NULL,
    assigned_to     BIGINT UNSIGNED,                       -- employee user_id
    task_type       ENUM('checkout_clean','stayover_clean','deep_clean','inspection','turndown') NOT NULL,
    priority        ENUM('low','normal','high','urgent') DEFAULT 'normal',
    status          ENUM('pending','assigned','in_progress','completed','inspected','rejected') DEFAULT 'pending',
    scheduled_for   DATE NOT NULL,
    started_at      TIMESTAMP NULL,
    completed_at    TIMESTAMP NULL,
    inspected_by    BIGINT UNSIGNED,
    inspected_at    TIMESTAMP NULL,
    notes           TEXT,
    completion_photos JSON,
    booking_id      BIGINT UNSIGNED,
    created_at      TIMESTAMP,
    updated_at      TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES rooms(id),
    FOREIGN KEY (assigned_to) REFERENCES users(id)
);
```

### 7.2 `maintenance_requests`
```sql
CREATE TABLE maintenance_requests (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED NOT NULL,
    branch_id       BIGINT UNSIGNED NOT NULL,
    room_id         BIGINT UNSIGNED,
    reported_by     BIGINT UNSIGNED,
    assigned_to     BIGINT UNSIGNED,
    issue_type      VARCHAR(100),
    description     TEXT NOT NULL,
    priority        ENUM('low','normal','high','urgent') DEFAULT 'normal',
    status          ENUM('open','assigned','in_progress','resolved','closed','deferred') DEFAULT 'open',
    photos          JSON,
    resolution_notes TEXT,
    cost_amount     BIGINT DEFAULT 0,
    requires_room_block BOOLEAN DEFAULT FALSE,             -- Should set room to OUT_OF_ORDER
    resolved_at     TIMESTAMP NULL,
    created_at      TIMESTAMP,
    updated_at      TIMESTAMP
);
```

### 7.3 `linen_tracking`
```sql
CREATE TABLE linen_tracking (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id            BIGINT UNSIGNED NOT NULL,
    branch_id           BIGINT UNSIGNED NOT NULL,
    item_type           VARCHAR(50) NOT NULL,              -- 'sheet_king', 'towel_bath', etc.
    quantity_clean      INT UNSIGNED DEFAULT 0,
    quantity_dirty      INT UNSIGNED DEFAULT 0,
    quantity_in_laundry INT UNSIGNED DEFAULT 0,
    quantity_damaged    INT UNSIGNED DEFAULT 0,
    quantity_total      INT UNSIGNED GENERATED ALWAYS AS (
        quantity_clean + quantity_dirty + quantity_in_laundry + quantity_damaged
    ) VIRTUAL,
    last_audit_at       TIMESTAMP,
    updated_at          TIMESTAMP,
    UNIQUE KEY linen_branch_type_unique (branch_id, item_type)
);
```

---

## 8. F&B (Food & Beverage) Layer

### 8.1 `restaurants`
```sql
CREATE TABLE restaurants (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id    BIGINT UNSIGNED NOT NULL,
    branch_id   BIGINT UNSIGNED NOT NULL,
    name        VARCHAR(255) NOT NULL,
    type        ENUM('main_restaurant','bar','pool_bar','room_service','cafe','banquet') NOT NULL,
    is_active   BOOLEAN DEFAULT TRUE,
    opening_time TIME,
    closing_time TIME,
    table_count TINYINT UNSIGNED,
    capacity    SMALLINT UNSIGNED,
    created_at  TIMESTAMP,
    updated_at  TIMESTAMP
);
```

### 8.2 `menu_items` + `restaurant_orders`
```sql
CREATE TABLE menu_items (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED NOT NULL,
    restaurant_id   BIGINT UNSIGNED NOT NULL,
    category        VARCHAR(100),
    name            VARCHAR(255) NOT NULL,
    description     TEXT,
    price_amount    BIGINT NOT NULL,
    cost_amount     BIGINT,                                -- Food cost for margin tracking
    is_available    BOOLEAN DEFAULT TRUE,
    preparation_minutes TINYINT UNSIGNED,
    image_path      VARCHAR(500),
    allergens       JSON,
    created_at      TIMESTAMP,
    updated_at      TIMESTAMP
);

CREATE TABLE restaurant_orders (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED NOT NULL,
    branch_id       BIGINT UNSIGNED NOT NULL,
    restaurant_id   BIGINT UNSIGNED NOT NULL,
    order_number    VARCHAR(20) UNIQUE NOT NULL,
    table_number    VARCHAR(20),
    room_id         BIGINT UNSIGNED,                       -- For room service
    guest_id        BIGINT UNSIGNED,
    folio_id        BIGINT UNSIGNED,                       -- Charge to room folio
    order_type      ENUM('dine_in','room_service','takeaway','bar') NOT NULL,
    status          ENUM('pending','confirmed','preparing','ready','delivered','closed','void') DEFAULT 'pending',
    subtotal_amount BIGINT NOT NULL,
    tax_amount      BIGINT DEFAULT 0,
    total_amount    BIGINT NOT NULL,
    payment_method  ENUM('room_charge','cash','card','loyalty') DEFAULT 'room_charge',
    notes           TEXT,
    ordered_at      TIMESTAMP NOT NULL,
    delivered_at    TIMESTAMP NULL,
    created_at      TIMESTAMP,
    updated_at      TIMESTAMP
);
```

---

## 9. Inventory & Procurement Layer

### 9.1 `inventory_items`
```sql
CREATE TABLE inventory_items (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id            BIGINT UNSIGNED NOT NULL,
    branch_id           BIGINT UNSIGNED NOT NULL,
    name                VARCHAR(255) NOT NULL,
    sku                 VARCHAR(100),
    category            ENUM('fnb','linen','cleaning','amenity','maintenance','office') NOT NULL,
    unit_of_measure     VARCHAR(20),
    current_stock       DECIMAL(10,3) DEFAULT 0,
    minimum_stock       DECIMAL(10,3) DEFAULT 0,           -- Triggers low stock alert
    reorder_point       DECIMAL(10,3) DEFAULT 0,
    average_cost_amount BIGINT DEFAULT 0,                  -- Weighted average cost
    account_id          BIGINT UNSIGNED,                   -- Which account to debit on receipt
    is_active           BOOLEAN DEFAULT TRUE,
    created_at          TIMESTAMP,
    updated_at          TIMESTAMP
);
```

### 9.2 `purchase_orders`
```sql
CREATE TABLE purchase_orders (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED NOT NULL,
    branch_id       BIGINT UNSIGNED NOT NULL,
    po_number       VARCHAR(20) UNIQUE NOT NULL,
    supplier_id     BIGINT UNSIGNED NOT NULL,
    status          ENUM('draft','submitted','approved','ordered','partially_received','received','cancelled') DEFAULT 'draft',
    ordered_at      TIMESTAMP NULL,
    expected_at     DATE,
    received_at     TIMESTAMP NULL,
    total_amount    BIGINT NOT NULL,
    tax_amount      BIGINT DEFAULT 0,
    notes           TEXT,
    approved_by     BIGINT UNSIGNED,
    journal_entry_id BIGINT UNSIGNED,
    created_at      TIMESTAMP,
    updated_at      TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id)
);
```

---

## 10. Audit & System Layer

### 10.1 `audit_logs` (Universal activity tracker)
```sql
CREATE TABLE audit_logs (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hotel_id        BIGINT UNSIGNED,
    branch_id       BIGINT UNSIGNED,
    user_id         BIGINT UNSIGNED,
    user_role       VARCHAR(50),
    ip_address      VARCHAR(45),
    user_agent      VARCHAR(500),
    event           VARCHAR(100) NOT NULL,                 -- 'booking.created', 'payment.posted'
    auditable_type  VARCHAR(100),
    auditable_id    BIGINT UNSIGNED,
    old_values      JSON,
    new_values      JSON,
    url             VARCHAR(500),
    tags            JSON,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_audit_hotel_event (hotel_id, event, created_at),
    INDEX idx_audit_user (user_id, created_at),
    INDEX idx_audit_model (auditable_type, auditable_id)
) ENGINE=InnoDB;
-- This table should NOT have soft deletes — audit records are permanent
```

### 10.2 `notifications`
```sql
CREATE TABLE notifications (
    id          CHAR(36) PRIMARY KEY,                      -- UUID
    hotel_id    BIGINT UNSIGNED NOT NULL,
    type        VARCHAR(255) NOT NULL,
    notifiable_type VARCHAR(100) NOT NULL,
    notifiable_id   BIGINT UNSIGNED NOT NULL,
    data        JSON NOT NULL,
    read_at     TIMESTAMP NULL,
    created_at  TIMESTAMP,
    updated_at  TIMESTAMP,
    INDEX idx_notifiable (notifiable_type, notifiable_id, created_at)
);
```

---

## 11. Financial Integrity Rules (Enforced at Application Layer)

### Rule 1: Journal Balance
Before any `journal_entry` can be posted, the system validates:
```
SUM(ledger_entries.debit_amount) = SUM(ledger_entries.credit_amount)
```
If not balanced, the entry remains in `DRAFT` status and an error is returned.

### Rule 2: Locked Period Protection
No journal entry can be created for a date that has already been closed by the night audit. The system checks `night_audit_logs.status = 'completed'` for the entry date before allowing posting.

### Rule 3: Folio Balance on Checkout
A checkout cannot be completed if `folios.balance > 0`. The system enforces payment collection before folio closure.

### Rule 4: Non-destructive Corrections
Once a journal entry is posted, it cannot be modified or deleted. Corrections require a `REVERSING` entry (type = 'reversing') that negates the original entry, followed by a new correct entry.

### Rule 5: Payroll Double-Entry
Every approved payroll run must produce journal entries before the payroll status can be set to `paid`. The system verifies `payroll_records.journal_entry_id IS NOT NULL` before marking as paid.

---

*Document Version: 1.0.0 | Last Updated: 2026-05-13*
