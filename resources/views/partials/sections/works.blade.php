<section class="works-section" id="works">
  <div class="wrap">
    <div class="sec-head">
      <span class="sec-label">{{ setting('works_label') }}</span>
      <h2>{{ setting('works_title') }}</h2>
      <p>{{ setting('works_lead') }}</p>
    </div>
    <div class="filters" role="group" aria-label="فیلتر نمونه‌کارها">
      <button class="on" data-filter="all" aria-pressed="true">همه</button>
      @foreach (\App\Models\Work::CATEGORIES as $key => $label)
        <button data-filter="{{ $key }}" aria-pressed="false">{{ $label }}</button>
      @endforeach
    </div>
    <div class="works" id="worksGrid">
      @foreach ($works as $work)
        <article class="work" data-cat="{{ $work->category }}">
          <div class="cover {{ $work->cover }}"><span class="big">{{ $work->brief }}</span><span class="cat">{{ $work->category_label }}</span></div>
          <div class="body">
            <h3>{{ $work->title }}</h3>
            <p>{{ $work->description }}</p>
            <div class="meta">
              <span>سال تحویل: <b>{{ $work->year }}</b></span>
              <span>مدت اجرا: <b>{{ $work->duration }}</b></span>
              <span>{{ $work->tag }}</span>
            </div>
          </div>
        </article>
      @endforeach
    </div>
    <p class="works-note">{{ setting('works_note') }}</p>
  </div>
</section>
