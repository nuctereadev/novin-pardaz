<section id="pricing">
  <div class="wrap">
    <div class="sec-head">
      <span class="sec-label">{{ setting('pricing_label') }}</span>
      <h2>{{ setting('pricing_title') }}</h2>
      <p>{{ setting('pricing_lead') }}</p>
    </div>
    <div class="plans">
      @foreach ($plans as $plan)
        <article class="plan{{ $plan->is_hot ? ' hot' : '' }}">
          @if ($plan->flag)
            <span class="flag">{{ $plan->flag }}</span>
          @endif
          <h3>{{ $plan->title }}</h3>
          <p class="desc">{{ $plan->description }}</p>
          <div class="price"><span class="from-word">از</span><b>{{ $plan->price }}</b><span>{{ $plan->price_unit }}</span></div>
          <ul>
            @foreach ($plan->features ?? [] as $feature)
              @if (str_starts_with($feature, '-'))
                <li class="off"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>{{ trim(substr($feature, 1)) }}</li>
              @else
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>{{ $feature }}</li>
              @endif
            @endforeach
          </ul>
          <a class="btn {{ $plan->is_hot ? 'btn-primary' : 'btn-outline' }}" href="#contact" data-plan="{{ $plan->title }}">درخواست برآورد این پلن</a>
        </article>
      @endforeach
    </div>
    <p class="pricing-note">{{ setting('pricing_note') }}</p>
  </div>
</section>
