<section class="team" id="team">
  <div class="wrap">
    <div class="sec-head">
      <span class="sec-label">{{ setting('team_label') }}</span>
      <h2>{{ setting('team_title') }}</h2>
      <p>{{ setting('team_lead') }}</p>
    </div>
    <div class="members">
      @foreach ($members as $member)
        <article class="member">
          <div class="avatar">{{ $member->initial }}</div>
          <h3>{{ $member->name }}</h3>
          <div class="role">{{ $member->role }}</div>
          <p>{{ $member->bio }}</p>
        </article>
      @endforeach
    </div>
  </div>
</section>
