# 🏨 Hotel Management System — Roles, Permissions & Task Breakdown

**الإصدار:** 1.0  **التاريخ:** مايو 2026  **الحالة:** Draft
**المصدر:** دراسة +20 مشروع PMS + أنظمة احترافية

---

## 1️⃣ Executive Summary

بعد تحليل أنظمة PMS الحديثة:

- أغلب المشاريع البسيطة فيها 4–6 Roles فقط ❌
- الأنظمة الاحترافية تستخدم **RBAC** ✅
- النظام الكامل لازم يشمل: Front Desk, Reservations, Housekeeping, Finance, HR, Maintenance, Security, Reports

**اتجاه السوق:** Cloud PMS · Mobile-first · AI Pricing · Multi-property

---

## 2️⃣ Roles & Responsibilities

### 👑 Top Management
- **Super Admin** — تحكم كامل، إدارة الصلاحيات، Audit Logs، البنية التحتية
- **Hotel Admin** — إدارة الفندق، KPIs، الأداء، الأقسام

### 💰 Finance
- **Finance Manager** — Forecasting, Cash Flow, P&L, Compliance
- **Accountant** — القيود، الرواتب، الفواتير، Night Audit
- **Revenue Manager** — Dynamic Pricing, RevPAR/ADR, OTA

### 👥 HR
- **HR Manager** — التوظيف، التدريب، الإجازات
- **Department Manager** — إدارة الفريق، الجدولة، التقييم
- **Employee** — تنفيذ المهام، خدمة العملاء

### 🏨 Front Office
- **Front Desk** — Check-in/out، الحجوزات، الاستقبال
- **Concierge** — حجوزات خارجية، VIP، رحلات
- **Guest Relations** — رضا العملاء، الشكاوى
- **Customer** — حجز، تقييم، طلب خدمات

### 🧹 Operations
- **Housekeeper** — تنظيف الغرف، تحديث الحالة
- **Maintenance** — إصلاح الأعطال، الصيانة الدورية
- **Security** — مراقبة، تقارير الحوادث

### 🍽️ F&B & Events
- **Chef** — إدارة المطبخ، جودة الطعام
- **Spa Manager** — إدارة السبا
- **Event Coordinator** — تنظيم الفعاليات

---

## 3️⃣ Permission Matrix

| Role            | Reservations | Rooms | Finance | HR | Front Desk | Housekeeping | Maintenance | Security | F&B | Events | Reports |
|-----------------|:------------:|:-----:|:-------:|:--:|:----------:|:------------:|:-----------:|:--------:|:---:|:------:|:-------:|
| Super Admin     | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| Hotel Admin     | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| Finance Manager | 👁 | 👁 | ✅ | ❌ | 👁 | ❌ | ❌ | ❌ | 👁 | 👁 | ✅ |
| Accountant      | 👁 | ❌ | ✅ | ❌ | 👁 | ❌ | ❌ | ❌ | 👁 | ❌ | 👁 |
| Front Desk      | ✅ | 👁 | 👁 | ❌ | ✅ | 👁 | ❌ | ❌ | 👁 | 👁 | ❌ |
| Housekeeper     | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ | 👁 | ❌ | ❌ | ❌ | ❌ |

> ✅ Full · 👁 Read-only · ❌ No access

---

## 4️⃣ System Modules

- **📅 Reservations** — Search, Create, Cancel, Group, OTA
- **🏨 Front Desk** — Check-in/out, Room assignment, Walk-ins
- **🧹 Housekeeping** — Room status, Tasks, Tracking
- **💰 Finance** — Billing, Payments, Night Audit, Reports
- **👥 HR** — Employees, Attendance, Payroll
- **📊 Reports** — Occupancy, Revenue, KPIs
- **🔐 Security** — RBAC, Audit Logs, Encryption

---

## 5️⃣ Master Task Checklist

### 🔴 Phase 1 — Core
| # | Task | Priority | Module |
|---|------|----------|--------|
| 1 | Setup Architecture   | 🔴 | Core     |
| 2 | Database Design      | 🔴 | DB       |
| 3 | Authentication (JWT) | 🔴 | Security |
| 4 | RBAC System          | 🔴 | Security |
| 5 | Roles Seed           | 🔴 | DB       |
| 6 | Dashboard UI         | 🔴 | Frontend |

### 🔴 Phase 2 — Reservations
| # | Task | Priority | Module |
|---|------|----------|--------|
| 7  | Rooms CRUD          | 🔴 | Rooms        |
| 8  | Search Engine       | 🔴 | Reservations |
| 9  | Booking System      | 🔴 | Reservations |
| 10 | Check-in/out        | 🔴 | Front Desk   |
| 11 | Payment Integration | 🔴 | Finance      |

### 🔴 Phase 3 — Operations
| # | Task | Priority | Module |
|---|------|----------|--------|
| 12 | Room Status System  | 🔴 | Housekeeping |
| 13 | Cleaning Tasks      | 🔴 | Housekeeping |
| 14 | Maintenance Tickets | 🔴 | Maintenance  |

### 🟠 Phase 4 — Advanced
| # | Task | Priority | Module |
|---|------|----------|--------|
| 15 | Notifications     | 🟠 | System    |
| 16 | Mobile App        | 🟠 | Mobile    |
| 17 | Reports Dashboard | 🟠 | Analytics |

### 🟢 Phase 5 — Future
| # | Task | Priority | Module |
|---|------|----------|--------|
| 18 | AI Pricing          | 🟢 | Revenue    |
| 19 | Self Check-in Kiosk | 🟢 | Front Desk |
| 20 | Multi-property      | 🟢 | Core       |

---

## 6️⃣ مطابقة الحالة الحالية لمشروع Elite Hotel SaaS

| Phase | Task | الحالة الحالية في المشروع |
|-------|------|---------------------------|
| 1.1 | Architecture        | ✅ Laravel 12 + Tailwind + Alpine |
| 1.2 | Database            | ✅ +80 migration |
| 1.3 | Auth (JWT/Sanctum)  | ✅ Sanctum + Guest sessions |
| 1.4 | RBAC                | ✅ Spatie Permission + 18 Role |
| 1.5 | Roles Seed          | ✅ ProductionDataSeeder |
| 1.6 | Dashboard UI        | ✅ Admin themes (light/dark/sidebar) |
| 2.7 | Rooms CRUD          | ✅ Room + RoomVariant |
| 2.8 | Search              | ✅ /b/{branch}/search + PricingAvailability |
| 2.9 | Booking             | ✅ Multi-step Checkout |
| 2.10 | Check-in/out       | ✅ Front Desk module |
| 2.11 | Payments           | ✅ Stripe + PayPal + Visa/MC/Amex |
| 3.12 | Room Status        | ✅ Housekeeping observer |
| 3.13 | Cleaning Tasks     | ✅ TaskAssigned notification |
| 3.14 | Maintenance        | ✅ ServiceRequest model |
| 4.15 | Notifications      | ✅ Reverb + Mail + DB notifications |
| 4.16 | Mobile App         | ⚠️ PWA فقط (sw.js + manifest.json) |
| 4.17 | Reports            | ✅ Analytics + Finance Exports |
| 5.18 | AI Pricing         | ⚠️ CustomPricingRule فقط — يحتاج ML |
| 5.19 | Self Check-in Kiosk| ❌ غير موجود |
| 5.20 | Multi-property     | ✅ Multi-tenant + Branch isolation |

### 🎯 الفجوات المتبقية (ما يحتاج تنفيذ)
1. **Mobile App أصلي** (React Native / Flutter) — حالياً PWA فقط
2. **AI Dynamic Pricing Engine** — ML model + training pipeline
3. **Self Check-in Kiosk** — صفحة Kiosk + QR + ID scan
4. **Custom Domain Mapping** (Phase 5.1 الأصلي) — Cloudflare for SaaS

---

## 7️⃣ ملاحظات تنفيذية

- ✅ Phase 1 + 2 + 3 + 4 **مكتملة** في المشروع الحالي
- 🟢 الأولوية القادمة: **Phase 5** (AI, Kiosk, Custom Domains)
- خلي كل Module مستقل (Modular Architecture) — مطبّق عبر `BranchScope` و `HotelScope`

---

**Status: Enterprise Level PMS — جاهز للـ SaaS Production 💪**
