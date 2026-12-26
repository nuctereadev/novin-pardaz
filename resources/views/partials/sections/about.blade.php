<section id="about">
  <div class="wrap">
    <div class="about-grid">
      <div class="about-img">
        <img decoding="async" src="{{ asset('images/about.webp') }}" alt="تصویر دفتر نوین‌پرداز">
      </div>
      <div class="about-txt">
        <span class="sec-label">{{ setting('about_label') }}</span>
        <h2>{{ setting('about_title') }}</h2>
        <p>{{ setting('about_text1') }}</p>
        <p>{{ setting('about_text2') }}</p>
        <ul class="check-list">
          @foreach ([1, 2, 3] as $i)
            <li><span class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span><b>{{ setting('about_point'.$i.'_title') }}</b> {{ setting('about_point'.$i.'_text') }}</span></li>
          @endforeach
        </ul>
      </div>
    </div>
    <div class="about-facts">
      @foreach ([1, 2, 3, 4] as $i)
        <div><b>{{ setting('about_fact'.$i.'_value') }}</b><span>{{ setting('about_fact'.$i.'_label') }}</span></div>
      @endforeach
    </div>
  </div>
</section>
