<section id="testimonials">
  <div class="wrap">
    <div class="sec-head">
      <span class="sec-label">{{ setting('testimonials_label') }}</span>
      <h2>{{ setting('testimonials_title') }}</h2>
    </div>
    <div class="tst-card" id="tstCard">
      <div id="tstSlides">
        @foreach ($testimonials as $testimonial)
          <div class="tst-slide{{ $loop->first ? ' on' : '' }}">
            <blockquote>{{ $testimonial->quote }}</blockquote>
            <div class="who"><b>{{ $testimonial->name }}</b><span>{{ $testimonial->meta }}</span></div>
          </div>
        @endforeach
      </div>
      <div class="tst-nav">
        <button class="arr" id="tstPrev" aria-label="نظر قبلی"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg></button>
        <div class="dots" id="tstDots"></div>
        <button class="arr" id="tstPause" aria-label="توقف چرخش خودکار نظرات" aria-pressed="false"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg></button>
        <span class="sr-only" id="tstStatus" aria-live="polite"></span>
        <button class="arr" id="tstNext" aria-label="نظر بعدی"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg></button>
      </div>
    </div>
  </div>
</section>
