<section id="services">
  <div class="wrap">
    <div class="sec-head">
      <span class="sec-label">{{ setting('services_label') }}</span>
      <h2>{{ setting('services_title') }}</h2>
      <p>{{ setting('services_lead') }}</p>
    </div>
    <div class="svc-grid">
      @foreach ($services as $service)
        <article class="svc">
          <span class="num">{{ $service->number }}</span>
          <h3>{{ $service->title }}</h3>
          <p>{{ $service->description }}</p>
          <ul class="includes">
            @foreach ($service->includes ?? [] as $include)
              <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>{{ $include }}</li>
            @endforeach
          </ul>
          <div class="svc-foot">
            <span class="from">{!! nl2br(e($service->price)) !!}@if ($service->duration) · {{ $service->duration }}@endif</span>
            <a class="order" href="#contact" aria-label="سفارش {{ $service->title }}">سفارش<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5m6-7-7 7 7 7"/></svg></a>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
