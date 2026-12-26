<section class="faq" id="faq">
  <div class="wrap faq-wrap">
    <div class="faq-side">
      <span class="sec-label">{{ setting('faq_label') }}</span>
      <h2>{{ setting('faq_title') }}</h2>
      <p>{{ setting('faq_lead') }}</p>
      <a class="btn btn-outline" href="#contact">پرسیدن سؤال</a>
    </div>
    <div id="faqList">
      @foreach ($faqs as $faq)
        <div class="faq-item{{ $loop->first ? ' open' : '' }}">
          <button class="faq-q" aria-expanded="{{ $loop->first ? 'true' : 'false' }}">{{ $faq->question }}<span class="plus"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span></button>
          <div class="faq-a"><p>{{ $faq->answer }}</p></div>
        </div>
      @endforeach
    </div>
  </div>
</section>
