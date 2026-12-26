<section id="contact">
  <div class="wrap contact-grid">
    <div class="contact-side">
      <span class="sec-label">{{ setting('contact_label') }}</span>
      <h2>{{ setting('contact_title') }}</h2>
      <p>{{ setting('contact_lead') }}</p>
      <div class="c-info">
        <div class="c-item">
          <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.13.96.36 1.9.7 2.8a2 2 0 0 1-.45 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.25a2 2 0 0 1 2.1-.45c.9.34 1.84.57 2.8.7A2 2 0 0 1 22 16.9z"/></svg></span>
          <span><small>تلفن دفتر</small><b dir="ltr">{{ setting('phone_display') }}</b></span>
          <button class="copy" data-copy="{{ setting('phone_copy') }}">کپی</button>
        </div>
        <div class="c-item">
          <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span>
          <span><small>ایمیل</small><b dir="ltr">{{ setting('email') }}</b></span>
          <button class="copy" data-copy="{{ setting('email') }}">کپی</button>
        </div>
        <div class="c-item">
          <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
          <span><small>نشانی دفتر</small><b>{{ setting('address') }}</b></span>
        </div>
        <div class="c-item">
          <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
          <span><small>ساعات کاری</small><b>{{ setting('work_hours') }}</b></span>
        </div>
      </div>
    </div>
    <form id="contactForm" class="card" method="POST" action="{{ route('contact.store') }}" novalidate>
      @csrf
      <h3>درخواست مشاوره و برآورد قیمت</h3>
      <p class="sub">{{ setting('contact_note') }}</p>
      <div class="f-row">
        <div class="field" id="f-name">
          <label for="name">نام و نام خانوادگی *</label>
          <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="مثلاً: علی رضایی" autocomplete="name" required aria-describedby="err-name">
          <span class="err" id="err-name" role="alert">لطفاً نامتان را وارد کنید.</span>
        </div>
        <div class="field" id="f-phone">
          <label for="phone">شماره تماس *</label>
          <input id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" placeholder="۰۹۱۲ ـــ ـــ ـــ" autocomplete="tel" required aria-describedby="err-phone">
          <span class="err" id="err-phone" role="alert">یک شماره‌ی معتبر وارد کنید (حداقل ۱۰ رقم).</span>
        </div>
      </div>
      <div class="f-row">
        <div class="field">
          <label for="service">چه چیزی نیاز دارید؟</label>
          <select id="service" name="service">
            @foreach ($services as $service)
              <option>{{ $service->title }}</option>
            @endforeach
            @foreach ($plans as $plan)
              <option id="planOption" value="{{ $plan->title }}">{{ $plan->title }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="budget">بودجه‌ی تقریبی</label>
          <select id="budget" name="budget">
            <option>کمتر از ۲۵ میلیون تومان</option>
            <option selected>۲۵ تا ۵۰ میلیون تومان</option>
            <option>۵۰ تا ۱۰۰ میلیون تومان</option>
            <option>بیش از ۱۰۰ میلیون تومان</option>
            <option>هنوز مشخص نیست</option>
          </select>
        </div>
      </div>
      <div class="field" id="f-msg">
        <label for="msg">درباره‌ی کارتان و سایتی که می‌خواهید بنویسید *</label>
        <textarea id="msg" name="message" required aria-describedby="err-msg" placeholder="مثلاً: یک شرکت بازرگانی هستیم و سایت دوزبانه با فرم استعلام قیمت می‌خواهیم...">{{ old('message') }}</textarea>
        <span class="err" id="err-msg" role="alert">کمی درباره‌ی پروژه بنویسید (حداقل ۱۰ حرف).</span>
      </div>
      <button class="btn btn-primary" type="submit">ارسال درخواست
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4z"/><path d="M22 2 11 13"/></svg>
      </button>
      <div class="form-note" id="formNote" role="status"></div>
    </form>
  </div>
</section>
