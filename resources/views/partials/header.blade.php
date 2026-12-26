<header id="header">
  <div class="wrap nav">
    <a class="logo" href="#home" aria-label="{{ setting('site_name') }}">
      <span class="logo-mark">{{ setting('site_logo_letter') }}</span>
      <span>{{ setting('site_name') }}<small>{{ setting('site_tagline') }}</small></span>
    </a>
    <nav class="nav-links" aria-label="منوی اصلی">
      <a href="#home" class="active">خانه</a>
      <a href="#services">خدمات</a>
      <a href="#works">نمونه‌کارها</a>
      <a href="#about">درباره ما</a>
      <a href="#pricing">تعرفه‌ها</a>
      <a href="#faq">پرسش‌ها</a>
    </nav>
    <a class="nav-phone" href="tel:{{ setting('phone_link') }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.13.96.36 1.9.7 2.8a2 2 0 0 1-.45 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.25a2 2 0 0 1 2.1-.45c.9.34 1.84.57 2.8.7A2 2 0 0 1 22 16.9z"/></svg>
      <span dir="ltr">{{ setting('phone_display') }}</span>
    </a>
    <a class="btn btn-primary nav-cta" href="#contact">درخواست مشاوره</a>
    <button class="burger" id="burger" aria-label="باز و بسته کردن منو" aria-expanded="false" aria-controls="mobileMenu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<div class="mobile-menu" id="mobileMenu">
  <div class="wrap">
    <nav aria-label="منوی موبایل">
      <a href="#home">خانه<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg></a>
      <a href="#services">خدمات<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg></a>
      <a href="#works">نمونه‌کارها<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg></a>
      <a href="#about">درباره ما<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg></a>
      <a href="#pricing">تعرفه‌ها<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg></a>
      <a href="#faq">پرسش‌های متداول<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg></a>
    </nav>
    <div class="menu-foot">
      <a class="btn btn-primary" href="#contact">درخواست مشاوره</a>
      <div class="menu-contact">
        <span>تلفن: <a href="tel:{{ setting('phone_link') }}" dir="ltr">{{ setting('phone_display') }}</a></span>
        <span>ایمیل: <a href="mailto:{{ setting('email') }}" dir="ltr">{{ setting('email') }}</a></span>
        <span>{{ setting('work_hours') }}</span>
      </div>
    </div>
  </div>
</div>
