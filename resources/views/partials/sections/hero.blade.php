<section class="hero" id="home">
  <div class="wrap">
    <div class="hero-grid">
      <div>
        <span class="hero-eyebrow">{{ setting('hero_eyebrow') }}</span>
        <h1>{!! hl(setting('hero_title')) !!}</h1>
        <p class="hero-lead">{!! setting('hero_lead') !!}</p>
        <div class="hero-cta">
          <a class="btn btn-primary" href="#contact">{{ setting('hero_cta1') }}</a>
          <a class="btn btn-outline" href="#pricing">{{ setting('hero_cta2') }}</a>
        </div>
        <p class="hero-note">{{ setting('hero_note') }}</p>
      </div>
      <div class="hero-visual">
        <figure>
          <div class="frame">
            <img fetchpriority="high" decoding="async" src="{{ asset('images/hero.webp') }}" alt="نمونه‌ی طرح صفحه‌ی سایت شرکتی">
          </div>
          <figcaption>{{ setting('hero_caption') }}</figcaption>
        </figure>
      </div>
    </div>
    <div class="facts">
      <div><b>{{ setting('fact1_value') }}</b><span>{{ setting('fact1_label') }}</span></div>
      <div><b>{{ setting('fact2_value') }}</b><span>{{ setting('fact2_label') }}</span></div>
      <div><b>{{ setting('fact3_value') }}</b><span>{{ setting('fact3_label') }}</span></div>
      <div><b>{{ setting('fact4_value') }}</b><span>{{ setting('fact4_label') }}</span></div>
    </div>
  </div>
</section>
