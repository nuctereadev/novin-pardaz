# نوین‌پرداز (Novin Pardaz) — وب‌سایت شرکتی و استودیو طراحی وب

[![Live Demo](https://img.shields.io/badge/Live%20Demo-novinpardaz.dequa.ir-0e5a52?style=for-the-badge)](https://novinpardaz.dequa.ir/)

**پیش‌نمایش زنده (Live Demo):** [https://novinpardaz.dequa.ir/](https://novinpardaz.dequa.ir/)

وب‌سایت شرکتی و معرفی خدمات طراحی سایت و توسعه وب **نوین‌پرداز** (راست‌به‌چپ فارسی)، پیاده‌سازی‌شده با **Laravel 13** و **SQLite** همراه با پنل مدیریت کامل برای ویرایش تمام بخش‌ها و مدیریت پیام‌های تماس.

## امکانات

### وب‌سایت (Frontend)
- **صفحه اصلی داینامیک**: بخش هیرو با آمار کلیدی، خدمات، نمونه‌کارها با فیلتر دسته‌بندی، درباره ما و روند انجام پروژه، تعرفه‌ها و پلن‌ها، اعضای تیم، نظر مشتریان، پرسش‌های متداول (FAQ) و فرم تماس
- **فرم تماس با ثبت در دیتابیس**: دریافت درخواست مشاوره یا سفارش پروژه (`POST /contact`) با محدودیت نرخ درخواست و ذخیره در دیتابیس

### پنل مدیریت (`/admin`)
- داشبورد آمار پیام‌ها و محتوا
- صندوق پیام‌های تماس (`/admin/messages`): مشاهده جزئیات هر پیام، تغییر وضعیت خوانده/نخوانده و حذف
- مدیریت داینامیک تمام بخش‌ها: **خدمات**، **نمونه‌کارها**، **مراحل انجام پروژه**، **تعرفه‌ها**، **اعضای تیم**، **نظر مشتریان** و **پرسش‌های متداول**
- تنظیمات جامع سایت: اطلاعات کلی، تماس، هیرو و عناوین تمام بخش‌ها (`/admin/settings`)

---

## راه‌اندازی سریع (Local Setup)

```bash
git clone https://github.com/nuctereadev/novin-pardaz.git
cd novin-pardaz

composer install
cp .env.example .env
php artisan key:generate

# ساخت فایل دیتابیس SQLite (در ویندوز می‌توانید فایل خالی database/database.sqlite بسازید)
touch database/database.sqlite

php artisan migrate --seed
php artisan serve
```

اجرای تست‌ها:

```bash
php artisan test
```

### حساب ادمین (پس از تنظیم محیط)
برای ایجاد حساب مدیریت هنگام Seed، حتماً در فایل `.env` متغیرهای `ADMIN_EMAIL` و یک رمز عبور قوی حداقل ۱۲ کاراکتری در `ADMIN_PASSWORD` تنظیم کنید؛ سیدر به‌صورت عمدی هیچ رمز پیش‌فرض ناامنی نمی‌سازد.

- **آدرس ورود:** `/admin/login`
- **ایمیل نمونه:** `admin@novinpardaz.ir` (`ADMIN_EMAIL`)
- **رمز عبور:** مقدار `ADMIN_PASSWORD` (حداقل ۱۲ کاراکتر)

---

## اجرا روی Vercel (بدون دیتابیس)

پروژه برای دیپلوی روی Vercel آماده است و به هیچ دیتابیس یا متغیر محیطی نیاز ندارد:

- `vercel.json` با `"framework": null`، `buildCommand` و `installCommand` خالی و تابع `api/index.php` روی ران‌تایم `vercel-php@0.9.0`؛ همه‌ی مسیرها به `/api/index.php` می‌روند.
- `api/index.php` و `App\Support\VercelRuntime`: سرو فایل‌های استاتیک `public/` با MIME درست، مسدود کردن فایل‌های PHP و مخفی، انتقال کش/ویوهای کامپایل‌شده/لاگ به `/tmp`، نشست `cookie` و کش `array`.
- `App\Support\DemoSandbox` و میدل‌ور `EnsureDemoDatabaseReady`: در هر درخواست، داده‌های اولیه از `database/demo-seed.sql` در یک SQLite درون‌حافظه‌ای بارگذاری می‌شود؛ هیچ فایل یا سرور دیتابیسی ساخته نمی‌شود.
- **ورود نمایشی:** در صفحه‌ی `/admin/login` کادر «ورود نمایشی» با ایمیل `demo@novinpardaz.ir` و رمز `Demo@1405` و دکمه‌ی «ورود سریع با حساب دمو» نمایش داده می‌شود.
- **تغییرات هر بازدیدکننده:** هر تغییری که در پنل بدهید (محتوا، تنظیمات، سفارش، پیام و…) فقط در کوکی مرورگر خودتان (`demo_state`، فشرده و چندتکه) ذخیره می‌شود و برای دیگران دیده نمی‌شود. با پاک‌کردن کوکی‌های سایت، همه‌چیز به حالت اولیه برمی‌گردد.
- آپلود تصویر در پنل روی Vercel فقط به‌صورت موقت در `/tmp/uploads` ذخیره می‌شود و دائمی نیست.
- اجرای محلی حالت دمو: `DEMO_SANDBOX=true php artisan serve` (در حالت عادی، پروژه از `database/database.sqlite` استفاده می‌کند).
- بعد از تغییر Migrationها یا `SiteContentSeeder`، فایل داده‌ی دمو را با `php artisan demo:build-seed` دوباره بسازید.

در داشبورد Vercel: Framework Preset = Other، Build Command و Install Command خالی، Node.js 22.x. به Environment Variable نیازی نیست.

---

## پیش‌نمایش تصاویر (Screenshots)

### نسخه دسکتاپ (Desktop)

<table>
  <tr>
    <td align="center">
      <img src="screenshots/01-novin-pardaz-desktop-light-hero-section.webp" alt="Hero Section" width="420"><br>
      <sub>بخش هیرو</sub>
    </td>
    <td align="center">
      <img src="screenshots/02-novin-pardaz-desktop-light-services-section.webp" alt="Services Section" width="420"><br>
      <sub>خدمات</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/03-novin-pardaz-desktop-light-works-portfolio.webp" alt="Works Portfolio" width="420"><br>
      <sub>نمونه‌کارها</sub>
    </td>
    <td align="center">
      <img src="screenshots/04-novin-pardaz-desktop-light-about-process.webp" alt="About and Process" width="420"><br>
      <sub>درباره ما و روند کار</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/05-novin-pardaz-desktop-light-pricing-plans.webp" alt="Pricing Plans" width="420"><br>
      <sub>تعرفه‌ها و پلن‌ها</sub>
    </td>
    <td align="center">
      <img src="screenshots/06-novin-pardaz-desktop-light-team-testimonials.webp" alt="Team and Testimonials" width="420"><br>
      <sub>تیم و نظر مشتریان</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/07-novin-pardaz-desktop-light-faq-contact-form.webp" alt="FAQ and Contact Form" width="420"><br>
      <sub>پرسش‌های متداول و فرم تماس</sub>
    </td>
    <td align="center">
      <img src="screenshots/08-novin-pardaz-desktop-light-admin-login.webp" alt="Admin Login" width="420"><br>
      <sub>ورود به پنل مدیریت</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/09-novin-pardaz-desktop-light-admin-dashboard.webp" alt="Admin Dashboard" width="420"><br>
      <sub>داشبورد مدیریت</sub>
    </td>
    <td align="center">
      <img src="screenshots/10-novin-pardaz-desktop-light-admin-messages-inbox.webp" alt="Admin Messages Inbox" width="420"><br>
      <sub>صندوق پیام‌ها</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/11-novin-pardaz-desktop-light-admin-message-detail.webp" alt="Admin Message Detail" width="420"><br>
      <sub>جزئیات پیام</sub>
    </td>
    <td align="center">
      <img src="screenshots/12-novin-pardaz-desktop-light-admin-services-management.webp" alt="Admin Services Management" width="420"><br>
      <sub>مدیریت خدمات</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/13-novin-pardaz-desktop-light-admin-works-management.webp" alt="Admin Works Management" width="420"><br>
      <sub>مدیریت نمونه‌کارها</sub>
    </td>
    <td align="center">
      <img src="screenshots/14-novin-pardaz-desktop-light-admin-settings.webp" alt="Admin Settings" width="420"><br>
      <sub>تنظیمات سایت</sub>
    </td>
  </tr>
</table>

### نسخه موبایل (Mobile)

<table>
  <tr>
    <td align="center">
      <img src="screenshots/15-novin-pardaz-mobile-light-hero-section.webp" alt="Mobile Hero Section" width="240"><br>
      <sub>بخش هیرو</sub>
    </td>
    <td align="center">
      <img src="screenshots/16-novin-pardaz-mobile-light-navigation-drawer.webp" alt="Mobile Navigation Drawer" width="240"><br>
      <sub>منوی موبایل</sub>
    </td>
    <td align="center">
      <img src="screenshots/17-novin-pardaz-mobile-light-services-slider.webp" alt="Mobile Services Slider" width="240"><br>
      <sub>خدمات</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/18-novin-pardaz-mobile-light-works-portfolio.webp" alt="Mobile Works Portfolio" width="240"><br>
      <sub>نمونه‌کارها</sub>
    </td>
    <td align="center">
      <img src="screenshots/19-novin-pardaz-mobile-light-pricing-plans.webp" alt="Mobile Pricing Plans" width="240"><br>
      <sub>تعرفه‌ها</sub>
    </td>
    <td align="center">
      <img src="screenshots/20-novin-pardaz-mobile-light-faq-accordion.webp" alt="Mobile FAQ Accordion" width="240"><br>
      <sub>پرسش‌های متداول</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/21-novin-pardaz-mobile-light-contact-form.webp" alt="Mobile Contact Form" width="240"><br>
      <sub>فرم تماس</sub>
    </td>
    <td align="center">
      <img src="screenshots/22-novin-pardaz-mobile-light-admin-dashboard.webp" alt="Mobile Admin Dashboard" width="240"><br>
      <sub>داشبورد ادمین</sub>
    </td>
    <td align="center">
      <img src="screenshots/23-novin-pardaz-mobile-light-admin-messages-inbox.webp" alt="Mobile Admin Messages Inbox" width="240"><br>
      <sub>صندوق پیام‌ها</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/24-novin-pardaz-mobile-light-admin-message-detail.webp" alt="Mobile Admin Message Detail" width="240"><br>
      <sub>جزئیات پیام</sub>
    </td>
    <td align="center">
      <img src="screenshots/25-novin-pardaz-mobile-light-admin-services-management.webp" alt="Mobile Admin Services" width="240"><br>
      <sub>مدیریت خدمات</sub>
    </td>
    <td align="center">
      <img src="screenshots/26-novin-pardaz-mobile-light-admin-works-management.webp" alt="Mobile Admin Works" width="240"><br>
      <sub>مدیریت نمونه‌کارها</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/27-novin-pardaz-mobile-light-admin-plans-management.webp" alt="Mobile Admin Plans" width="240"><br>
      <sub>مدیریت تعرفه‌ها</sub>
    </td>
    <td align="center">
      <img src="screenshots/28-novin-pardaz-mobile-light-admin-settings.webp" alt="Mobile Admin Settings" width="240"><br>
      <sub>تنظیمات سایت</sub>
    </td>
    <td></td>
  </tr>
</table>
