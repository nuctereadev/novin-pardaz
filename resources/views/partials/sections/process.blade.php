<section class="process" id="process">
  <div class="wrap">
    <div class="sec-head">
      <span class="sec-label">{{ setting('process_label') }}</span>
      <h2>{{ setting('process_title') }}</h2>
      <p>{{ setting('process_lead') }}</p>
    </div>
    <div class="steps">
      @foreach ($steps as $step)
        <article class="step">
          <span class="step-num">{{ fa_number($loop->iteration) }}</span>
          <h3>{{ $step->title }}</h3>
          <div class="when">{{ $step->when_label }}</div>
          <p>{{ $step->description }}</p>
        </article>
      @endforeach
    </div>
  </div>
</section>
