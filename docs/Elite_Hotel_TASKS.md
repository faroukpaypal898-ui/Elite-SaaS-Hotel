# ✅ ملف المهام التفصيلي — Elite Hotel SaaS
## Task File — From Zero to Production

> **مرتبط بـ:** `Elite_Hotel_IMPROVEMENTS.md`
> **التقدير الإجمالي:** ~8 أسابيع لـ MVP الكامل (مهندس واحد)
> **الترميز:** 🔴 حرج | 🟡 مهم | 🟢 تحسيني | ⏱ تقدير الوقت | 🔗 الاعتمادية

---

## 📋 جدول المحتويات
1. [المرحلة 0 — التأسيس وإعادة الهيكلة](#phase-0)
2. [المرحلة 1 — الفروع كمواقع مستقلة](#phase-1)
3. [المرحلة 2 — نظام التمبليتات (Guest Themes)](#phase-2)
4. [المرحلة 3 — إعادة تصميم تدفق الحجز](#phase-3)
5. [المرحلة 4 — التصلّب والاختبارات](#phase-4)
6. [المرحلة 5 — ميزات Premium مستقبلية](#phase-5)

---

<a id="phase-0"></a>
## ✅ المرحلة 0 — التأسيس وإعادة الهيكلة (مكتملة)

### مهمة 0.1 — تنظيف الـ Repository ⏱ 4 ساعات
**الهدف:** إزالة الملفات المؤقتة والإصلاحات اليدوية القديمة.

**الخطوات:**
1. حذف من الـ root: `fix_admin_routes.php`, `fix_routes.php`, `fix_super_routes.php`, `patch_gateways.php`, `patch_settings.php`, `setup_themes.php`, `backfill.php`.
2. نقل أي منطق ضروري منها إلى `app/Console/Commands/` كـ Artisan Commands.
3. إضافة `scratch/` و `cacert.pem` و `*.log` إلى `.gitignore`.
4. مراجعة `composer.json` لإزالة الحزم غير المستخدمة.

**معايير القبول:**
- جذر المشروع يحوي فقط ملفات Laravel القياسية + ملفات الوثائق.
- `php artisan list` يُظهر الأوامر الجديدة بدلاً من سكربتات الـ root.

---

### مهمة 0.2 — إنشاء `BranchScope` Global Scope ⏱ 3 ساعات 🔗 0.1
**الهدف:** عزل تلقائي للبيانات حسب الفرع الحالي.

**الخطوات:**
1. إنشاء `app/Models/Scopes/BranchScope.php` (بنية مماثلة لـ `HotelScope`).
2. الـ Scope يفحص `app('branch')` إن كان مُحقَناً ويضيف `where('branch_id', ...)`.
3. إضافة الـ Scope إلى Models: `Booking`, `Room`, `RoomVariant`, `Expense`, `JournalEntry`, `Department`, `EmployeeProfile`, `Shift`, `User`.
4. إضافة Trait `HasBranchScope` لتسهيل التطبيق.

**معايير القبول:**
- استدعاء `Booking::all()` داخل سياق فرع يُرجع حجوزات الفرع فقط.
- استدعاؤها خارج سياق فرع يحافظ على السلوك الحالي.

---

### مهمة 0.3 — Migration لتعزيز جدول `branches` ⏱ 2 ساعة 🔗 0.2
**الهدف:** تحويل الفرع لكيان كامل قادر على امتلاك موقع.

**الحقول المضافة:**
```php
$table->string('subdomain')->nullable()->unique();      // اختياري لـ Strategy A
$table->string('theme_name')->default('luxury');        // الثيم المختار
$table->string('cover_image')->nullable();              // صورة الغلاف
$table->text('description')->nullable();                // وصف الفرع
$table->decimal('latitude', 10, 7)->nullable();
$table->decimal('longitude', 10, 7)->nullable();
$table->string('timezone')->default('UTC');
$table->string('currency', 3)->nullable();              // إن كان يختلف عن الفندق
$table->string('primary_color', 7)->nullable();
$table->json('contact_info')->nullable();               // {whatsapp, instagram, ...}
$table->json('settings')->nullable();                   // إعدادات حرّة
```

**معايير القبول:**
- `php artisan migrate` ينجح بدون أخطاء.
- `Branch` model fillable محدَّث.

---

### مهمة 0.4 — `GuestThemeRegistry` Service ⏱ 3 ساعات 🔗 0.3
**الهدف:** سجل مركزي للثيمات المتاحة للزوار.

**الخطوات:**
1. إنشاء `app/Services/GuestThemeRegistry.php` يُرجع: `available()`, `get($name)`, `previewImage($name)`, `pages($name)`.
2. كل ثيم له `theme.json` يصف اسمه، إصداره، صور المعاينة، الصفحات المدعومة، الألوان الافتراضية.
3. إضافة Facade `GuestTheme` للوصول السهل.

**معايير القبول:**
- `GuestTheme::available()` يُرجع 3 ثيمات (يدوياً مُسجَّلة قبل بنائها).

---

<a id="phase-1"></a>
## ✅ المرحلة 1 — الفروع كمواقع مستقلة (مكتملة)

### مهمة 1.1 — `BranchResolverMiddleware` ⏱ 4 ساعات 🔗 0.3
**الهدف:** قراءة `{branch:slug}` من الـ URL وحقن الفرع في Container.

**الخطوات:**
1. إنشاء `app/Http/Middleware/ResolveBranch.php`.
2. في `handle()`: قراءة `$request->route('branch')`, التحقق من انتمائه للـ tenant الحالي، استدعاء `app()->instance('branch', $branch)`.
3. تسجيله في `bootstrap/app.php` كـ Named Middleware: `'branch'`.
4. إنشاء Helper `current_branch()` في `app/Helpers.php`.

**معايير القبول:**
- زيارة `/b/cairo` تُحقن فرع cairo؛ زيارة `/b/non-existent` تُرجع 404.
- استدعاء `current_branch()` يُرجع الفرع الصحيح في كل مكان.

---

### مهمة 1.2 — Routes للفروع ⏱ 6 ساعات 🔗 1.1
**الهدف:** نسخ كل route الزائر ليعمل تحت `/b/{branch:slug}`.

**الخطوات:**
1. في `routes/web.php` داخل block الـ tenant subdomain، إضافة:
```php
Route::prefix('b/{branch:slug}')->middleware('branch')->name('branch.')->group(function () {
    Route::get('/', [FrontendController::class, 'index'])->name('home');
    Route::get('/rooms', [FrontendController::class, 'rooms'])->name('rooms.index');
    Route::get('/rooms/{room}', [FrontendController::class, 'roomShow'])->name('rooms.show');
    Route::get('/about', [FrontendController::class, 'about'])->name('about');
    Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');

    Route::middleware('auth')->group(function () {
        Route::get('/booking/checkout', [BookingProcessController::class, 'checkout'])->name('booking.checkout');
        Route::post('/booking/store', [BookingProcessController::class, 'store'])->name('booking.store');
        // ... باقي حجز routes
    });
});
```
2. Route Model Binding على `Branch::slug` مع scope على `hotel_id`.

**معايير القبول:**
- `route('branch.home', ['branch' => 'cairo'])` يولّد `https://luxor.elite.app/b/cairo`.
- زيارة الرابط تعرض موقع فرع cairo.

---

### مهمة 1.3 — تعديل `FrontendController` لدعم الفرع ⏱ 8 ساعات 🔗 1.2
**الهدف:** كل method تتحقق من وجود `current_branch()` وتعمل بسياقه.

**الخطوات:**
1. تعديل `themeView()` لتفضّل ثيم الفرع على ثيم الفندق إن وُجد.
2. تعديل `index()`, `rooms()`, `roomShow()`, `about()`, `contact()` لاستخدام `current_branch()->rooms` بدل `Hotel::rooms`.
3. تمرير `$branch` و `$hotel` للـ view.
4. صفحة About لفرع تقرأ من `Branch::description`, للفندق من `Hotel::description`.

**معايير القبول:**
- Test: زيارة `/b/cairo/rooms` تعرض غرف cairo فقط.
- Test: نفس الزيارة لـ `/b/sharm/rooms` تعرض غرف sharm فقط.

---

### مهمة 1.4 — عزل Booking Flow بـ `branch_id` ⏱ 6 ساعات 🔗 1.3
**الهدف:** كل حجز يُنشأ من موقع فرع يُحفظ بـ `branch_id` صحيح.

**الخطوات:**
1. تعديل `BookingProcessController::checkout()` و `store()` لقراءة `current_branch()->id` وحفظه.
2. التحقق من أن `Room` المختار ينتمي للفرع.
3. تعديل `AvailabilityService::getAvailableVariantIds()` ليقبل `$branchId` ويفلتر بناءً عليه.
4. تعديل `PricingService` لاستخدام `branches.currency` بدل `hotels.currency` إن وُجدت.

**معايير القبول:**
- إنشاء حجز من `/b/cairo` يُحفظ بـ `branch_id = cairo.id`.
- محاولة حجز غرفة من فرع آخر تُرجع خطأ 403.

---

### مهمة 1.5 — لوحة إدارة معزولة للفرع ⏱ 8 ساعات 🔗 1.4
**الهدف:** كل مدير فرع يرى بياناته فقط.

**الخطوات:**
1. إضافة Role: `Branch Manager` (Spatie).
2. Routes جديدة: `/admin/branch/{branch}/dashboard`, `/admin/branch/{branch}/bookings`, `/admin/branch/{branch}/rooms`, `/admin/branch/{branch}/finance`.
3. `BranchAdminMiddleware` يتحقق من `user->managed_branches->contains($branch)`.
4. إضافة `users.branch_id` (nullable) كـ Migration.
5. عرض Switcher بين الفروع للمستخدمين الذين يديرون أكثر من فرع.

**معايير القبول:**
- Branch Manager لـ cairo يرى dashboard cairo فقط.
- Hotel Admin يرى كل فروع فندقه ويتنقّل بينها.

---

### مهمة 1.6 — صفحة "كل الفروع" في موقع الفندق الأم ⏱ 4 ساعات 🔗 1.2
**الهدف:** زائر `luxor.elite.app/` يرى الفروع ويختار الذي يريد.

**الخطوات:**
1. تعديل `FrontendController::index()` لجلب فروع الفندق وعرضها كـ Grid.
2. إنشاء component `<x-guest.branch-card>` يعرض صورة + اسم + موقع + زر "احجز الآن".
3. الزر يقود إلى `route('branch.home', ['branch' => $branch->slug])`.

---

<a id="phase-2"></a>
## ✅ المرحلة 2 — نظام التمبليتات للزوار (مكتملة)

### مهمة 2.1 — هيكلة مجلدات `guest-themes` ⏱ 2 ساعة 🔗 0.4
**الهدف:** كل ثيم في مجلد مستقل ومكتفٍ ذاتياً.

**الهيكل:**
```
resources/views/guest-themes/
  ├── luxury/
  │   ├── theme.json
  │   ├── preview.jpg
  │   ├── layout.blade.php
  │   ├── home.blade.php
  │   ├── rooms.blade.php
  │   ├── room-details.blade.php
  │   ├── checkout.blade.php
  │   ├── about.blade.php
  │   ├── contact.blade.php
  │   └── partials/
  ├── boutique/
  └── heritage/
public/guest-themes/
  ├── luxury/{css, js, img}/
  ├── boutique/...
  └── heritage/...
```

---

### مهمة 2.2 — Blade Components مشتركة ⏱ 8 ساعات 🔗 2.1
**الهدف:** قطع قابلة لإعادة الاستخدام بين كل الثيمات.

**المكوّنات:**
- `<x-guest.hero :title :subtitle :background>` — Hero section
- `<x-guest.search-bar :branches>` — شريط البحث (تواريخ + ضيوف + فرع)
- `<x-guest.room-card :room>` — بطاقة غرفة
- `<x-guest.amenity-grid :amenities>` — شبكة المرافق
- `<x-guest.gallery :images>` — معرض الصور
- `<x-guest.booking-summary :booking>` — ملخّص الحجز
- `<x-guest.contact-form :hotel>` — نموذج الاتصال
- `<x-guest.map :latitude :longitude>` — خريطة Leaflet
- `<x-guest.testimonials />` — آراء النزلاء
- `<x-guest.footer :hotel :branch>` — تذييل ديناميكي

كل مكوّن يقرأ ألوانه من CSS Variables المُولَّدة من `primary_color` للفندق/الفرع.

---

### مهمة 2.3 — ثيم 1: Luxury Resort ⏱ 16 ساعة 🔗 2.2
**الهدف:** ثيم فاخر بأسلوب منتجعات شاطئية.

**المواصفات:**
- ألوان: ذهبي (#C9A961) + أسود + أبيض كريمي.
- خط: Playfair Display للعناوين + Inter للنص.
- Animations: Parallax + Fade-in + Cursor مخصص.
- Hero بفيديو خلفية (يُرفع من إعدادات الفندق).
- Sections: Hero → Welcome → Rooms → Amenities → Restaurant → Gallery → Testimonials → Map → CTA → Footer.

**الصفحات الست كاملة**، كل النصوص من DB أو i18n.

---

### مهمة 2.4 — ثيم 2: Boutique Urban ⏱ 16 ساعة 🔗 2.3
**الهدف:** ثيم عصري للفنادق الحضرية والـ boutique.

**المواصفات:**
- ألوان: أبيض + أسود + لون مميز (يأتي من `primary_color`).
- خط: Space Grotesk + Inter.
- Layout: Asymmetric Grid + Bold Typography.
- Hero: صورة كبيرة + عنوان ضخم.

---

### مهمة 2.5 — ثيم 3: Heritage Classic ⏱ 16 ساعة 🔗 2.4
**الهدف:** ثيم تراثي للفنادق التقليدية والقصور.

**المواصفات:**
- ألوان: بُنّي + بيج + أخضر زيتي.
- خط: Cormorant Garamond + Lora.
- Patterns: زخارف عربية/إسلامية SVG.
- يدعم RTL بشكل أنيق.

---

### مهمة 2.6 — Theme Selector في لوحة الإدارة ⏱ 6 ساعات 🔗 2.5
**الهدف:** اختيار/معاينة الثيم بصرياً.

**الخطوات:**
1. صفحة `/admin/appearance` تعرض الثيمات الثلاثة كـ بطاقات معاينة.
2. زر "Live Preview" يفتح الموقع في tab بـ `?preview_theme=luxury`.
3. زر "Apply" يحفظ في `Hotel.theme_name` أو `Branch.theme_name`.
4. إعدادات الـ primary_color + الـ logo + الـ cover_image في نفس الصفحة.

---

### مهمة 2.7 — استبدال كل النصوص الثابتة بـ Eloquent + i18n ⏱ 6 ساعات 🔗 2.6
**الهدف:** صفر hardcoded strings في الواجهة العامة.

**الخطوات:**
1. مراجعة كل ملف Blade في `guest-themes/`.
2. كل نص ثابت → `__('frontend.key')` أو `$hotel->property`.
3. تحديث `lang/{ar,en}/frontend.php` بكل المفاتيح.

---

<a id="phase-3"></a>
## ✅ المرحلة 3 — إعادة تصميم تدفّق الحجز (مكتملة)

### مهمة 3.1 — صفحة Search متقدّمة ⏱ 8 ساعات 🔗 2.7
**الهدف:** صفحة بحث مخصّصة بفلاتر متقدّمة.

**الفلاتر:**
- التواريخ (Check-in / Check-out)
- عدد البالغين والأطفال
- نطاق السعر (Slider)
- المرافق (Wi-Fi, Pool, Spa, ...)
- نوع الغرفة
- الفرع (إن كان من موقع فندق متعدد الفروع)

**المخرجات:** Grid من بطاقات الغرف مع الأسعار النهائية بعد محرك التسعير.

---

### مهمة 3.2 — Room Details صفحة كاملة ⏱ 6 ساعات 🔗 3.1
**الهدف:** صفحة غنية بكل تفاصيل الغرفة.

**الأقسام:** Gallery + Description + Amenities + Variants Selector + Price Calculator + Available Upsells + Reviews + Similar Rooms + Booking CTA.

---

### مهمة 3.3 — Checkout متعدّد الخطوات ⏱ 10 ساعات 🔗 3.2
**الهدف:** تجربة شراء أنيقة بدلاً من نموذج طويل واحد.

**الخطوات (Steps):**
1. **Guest Info** — اسم، إيميل، جنسية، طلبات خاصة.
2. **Add-ons** — اختيار Upsells (إفطار، نقل مطار...).
3. **Payment** — اختيار البوابة (Stripe / PayPal / Cash on Arrival) + كوبون.
4. **Confirmation** — ملخص نهائي + شروط وأحكام.

**التقنية:** Alpine.js wizard مع حفظ في `sessionStorage` لاستئناف الجلسة.

---

### مهمة 3.4 — Hotel/Branch Info Page ⏱ 4 ساعات 🔗 2.7
**الهدف:** صفحة "عن الفندق/الفرع" غنية وديناميكية.

**الأقسام:** قصة الفندق + التاريخ + الأرقام (سنوات الخبرة، عدد الغرف، التقييم) + الفريق + الصور + الجوائز.

---

### مهمة 3.5 — Contact Page مع خريطة وواتساب ⏱ 3 ساعات 🔗 3.4
**الهدف:** صفحة اتصال احترافية.

**العناصر:** نموذج اتصال (يُحفظ في `guest_messages`) + Leaflet map + WhatsApp Float Button + Social Links + Office Hours.

---

### مهمة 3.6 — Guest Account Portal عبر الفروع ⏱ 6 ساعات 🔗 3.3
**الهدف:** حساب نزيل واحد يرى حجوزاته من كل فروع كل الفنادق التي حجز فيها.

**الميزات:** قائمة الحجوزات (سابقة/قادمة) + التحميل (Invoice PDF) + إلغاء + إعادة الحجز + Self Check-in.

---

<a id="phase-4"></a>
## 🟡 المرحلة 4 — Tests و CI/CD (قيد التنفيذ - 40%)

### مهمة 4.1 — Pest Setup + Factories ⏱ 4 ساعات
- تثبيت Pest 3.
- بناء Factories لكل: Hotel, Branch, Room, RoomVariant, Booking, User.
- إعداد `tests/TestCase.php` مع helpers لـ tenant context.

### مهمة 4.2 — Feature Tests للـ Tenant Isolation ⏱ 6 ساعات 🔗 4.1
- Test: مستخدم Hotel A لا يستطيع الوصول لبيانات Hotel B.
- Test: مستخدم Branch X لا يرى حجوزات Branch Y.
- Test: زائر `/b/cairo` لا يستطيع حجز غرفة من sharm.

### مهمة 4.3 — Tests لمحرك التسعير والتوفّر ⏱ 6 ساعات 🔗 4.1
- Pricing rules (موسم، عطلة، إشغال).
- Availability في تواريخ متداخلة.
- Coupons + Loyalty discounts.

### مهمة 4.4 — Tests لتدفّق الحجز الكامل ⏱ 6 ساعات 🔗 4.2
- E2E: search → details → checkout → payment → confirmation.
- Test أن `branch_id` يُحفظ صحيحاً.

### مهمة 4.5 — GitHub Actions CI ⏱ 4 ساعات 🔗 4.4
- Workflow: على كل PR — `composer install`, `npm ci`, `npm run build`, `php artisan migrate --env=testing`, `vendor/bin/pest`.
- Coverage report + رفض الـ PR إن نزلت تحت 70%.

### مهمة 4.6 — Stripe + PayPal Webhook Tests ⏱ 4 ساعات 🔗 4.4
- Mock Stripe events (`checkout.session.completed`, `payment_intent.failed`).
- التحقق من تحديث `Booking.status` و `JournalEntry`.

---

<a id="phase-5"></a>
## 🟢 المرحلة 5 — ميزات Premium مستقبلية (Roadmap)

| المهمة | الوصف | التقدير |
|---|---|---|
| 5.1 Custom Domain | ربط `myhotel.com` كاملاً عبر Cloudflare for SaaS | 16 ساعة |
| 5.2 Subdomain لكل فرع | `cairo.luxor.elite.app` كـ Premium upgrade | 12 ساعة |
| 5.3 PWA للنزيل | Self check-in + Push notifications | 24 ساعة |
| 5.4 Theme Marketplace | السماح للمصممين ببيع ثيمات | 40 ساعة |
| 5.5 BI Dashboard | توقّعات إيراد + مقارنة فروع | 24 ساعة |
| 5.6 React Native App | تطبيق نزيل أصلي (iOS + Android) | 60 ساعة |
| 5.7 AI Concierge | Chatbot يجيب على أسئلة النزيل + يحجز | 32 ساعة |

---

## 📊 ملخّص التقدير

| المرحلة | المهام | الوقت | الأولوية |
|---|---|---|---|
| 0 — التأسيس | 4 | ~12 ساعة | 🔴 |
| 1 — الفروع | 6 | ~36 ساعة | 🔴 |
| 2 — التمبليتات | 7 | ~70 ساعة | 🔴 |
| 3 — الحجز | 6 | ~37 ساعة | 🟡 |
| 4 — الاختبارات | 6 | ~30 ساعة | 🟡 |
| **المجموع MVP** | **29** | **~185 ساعة (~8 أسابيع)** | |
| 5 — Premium | 7 | ~208 ساعة | 🟢 |

---

## 🎯 ترتيب التنفيذ المقترح (Sprint Plan)

**Sprint 1 (أسبوع):** 0.1 → 0.2 → 0.3 → 0.4
**Sprint 2 (أسبوع):** 1.1 → 1.2 → 1.3
**Sprint 3 (أسبوع):** 1.4 → 1.5 → 1.6
**Sprint 4 (أسبوع):** 2.1 → 2.2 → 2.3
**Sprint 5 (أسبوع):** 2.4 → 2.5
**Sprint 6 (أسبوع):** 2.6 → 2.7 → 3.1
**Sprint 7 (أسبوع):** 3.2 → 3.3 → 3.4 → 3.5 → 3.6
**Sprint 8 (أسبوع):** 4.1 → 4.2 → 4.3 → 4.4 → 4.5 → 4.6

---

## ✅ Definition of Done لكل مهمة

كل مهمة تُعتبر مكتملة فقط عند:
1. ✔️ كل معايير القبول مُحقَّقة.
2. ✔️ Code Review من مهندس آخر.
3. ✔️ Tests مكتوبة (Unit + Feature ذات صلة).
4. ✔️ التوثيق محدَّث (README أو inline).
5. ✔️ يعمل على staging دون أخطاء في `laravel.log` لمدة 24 ساعة.
6. ✔️ CI Pipeline أخضر.

---

**انتهى ملف المهام. للأسئلة أو التعديلات، راجع `Elite_Hotel_IMPROVEMENTS.md`.**
