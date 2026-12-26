<footer id="footer">
  <div class="wrap">
    <div class="foot-grid">
      <div class="foot-brand">
        <a class="logo" href="#home">
          <span class="logo-mark">{{ setting('site_logo_letter') }}</span>
          <span>{{ setting('site_name') }}<small>{{ setting('site_tagline') }}</small></span>
        </a>
        <p>{{ setting('footer_text') }}</p>
        <div class="foot-contact">
          <a href="tel:{{ setting('phone_link') }}" dir="ltr">{{ setting('phone_display') }}</a>
          <a href="mailto:{{ setting('email') }}" dir="ltr">{{ setting('email') }}</a>
        </div>
      </div>
      <div class="foot-links">
        <div>
          <h4>دسترسی سریع</h4>
          <ul>
            <li><a href="#home">خانه</a></li>
            <li><a href="#works">نمونه‌کارها</a></li>
            <li><a href="#about">درباره‌ی ما</a></li>
            <li><a href="#pricing">تعرفه‌ها</a></li>
            <li><a href="#contact">تماس با ما</a></li>
          </ul>
        </div>
        <div>
          <h4>خدمات</h4>
          <ul>
            @foreach ($services->take(5) as $service)
              <li><a href="#services">{{ $service->title }}</a></li>
            @endforeach
          </ul>
        </div>
      </div>
      <div class="foot-hours">
        <h4>دفتر تهران</h4>
        <p>{{ setting('address') }}<br>{{ setting('work_hours') }}<br>برای جلسه‌ی حضوری، پیش از آمدن هماهنگ کنید.</p>
      </div>
    </div>
    <div class="copy-bar">
      <span>{{ setting('copyright') }}</span>
      <span>تهران، خیابان ولیعصر</span>
    </div>
  </div>
</footer>

<div class="sticky-cta" id="stickyCta">
  <a class="btn btn-outline" href="tel:{{ setting('phone_link') }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.13.96.36 1.9.7 2.8a2 2 0 0 1-.45 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.25a2 2 0 0 1 2.1-.45c.9.34 1.84.57 2.8.7A2 2 0 0 1 22 16.9z"/></svg>
    تماس
  </a>
  <a class="btn btn-primary" href="#contact">مشاوره و برآورد قیمت</a>
</div>
