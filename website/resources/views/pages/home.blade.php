@extends('layouts.app')

@section('hero')
    <div class="hero-heading" id="top">
      <h1>Better Future For Your Kids<sup>◦</sup></h1>
      <p class="tagline">Let the child be the director, and the actor in his own play</p>
      <a class="pill" href="#signup" data-spec-id="get-started-action-02">Get Started <span>›</span></a>
    </div>
    <div class="hero-portraits" data-spec-id="hero-child-portrait-pair-04">
      <img class="hero-girl" src="{{ asset('assets/hero-girl.png') }}" alt="Smiling student holding books above her head" width="189" height="214">
      <img class="hero-boy" src="{{ asset('assets/hero-boy.png') }}" alt="Student holding a stack of books and an apple" width="155" height="216">
    </div>
    <p class="hero-copy">We just don't give our students only lecture but real<br>life experiment, workshops and field experience<br>throughout the journey!</p>
    <div class="statistics" data-spec-id="hero-student-program-statistics-03">
      <div class="stat students"><span class="stat-icon">♟</span><div><strong>7.5k+</strong><p>Total active students taking<br>gifted courses</p></div></div>
      <div class="stat programs"><span class="stat-icon">ϟ</span><div><strong>50+</strong><p>Available field programs<br>and increasing</p></div></div>
    </div>
    <img class="planet" src="{{ asset('assets/planet.png') }}" alt="" width="41" height="43">
@endsection

@section('content')
  <section class="program-section" id="programs" data-spec-id="section-02">
    <div class="program-panel" data-spec-id="programs-overview-panel-05">
      <div class="program-intro"><h2>Programs</h2><p>Our programs are designed to<br>develop your children.</p></div>
      <a class="program-tile" href="#resources"><span class="program-icon sun">☀</span><strong>Creative Thinking</strong><small>Learn more ＋</small></a>
      <a class="program-tile emphasized" href="#resources" data-spec-id="career-planning-emphasized-tile-06"><span class="program-icon">▥</span><strong>Career Planning</strong><small>Learn more ＋</small></a>
      <a class="program-tile" href="#resources"><span class="program-icon speaking">◀</span><strong>Public Speaking</strong><small>Learn more ＋</small></a>
    </div>
  </section>

  <section class="resources-heading" id="resources" data-spec-id="section-03">
    <h2>Our Resources</h2><p>We develop their confidence to make them sharper</p>
    <div class="gallery-controls" data-spec-id="resource-directional-controls-07"><button type="button" data-direction="-1" aria-label="Previous resource">‹</button><button type="button" data-direction="1" aria-label="Next resource">›</button></div>
  </section>
  <section class="resources-gallery" data-spec-id="section-04" aria-label="Resource books">
    <div class="book-gallery" data-spec-id="four-resource-book-covers-08">
      <figure><img src="{{ asset('assets/book-cat.png') }}" alt="Cat Kid Comic Club: On Purpose by Dav Pilkey" width="113" height="160"></figure>
      <figure><img src="{{ asset('assets/book-wings.png') }}" alt="Wings of Fire: The Lost Heir" width="112" height="160"></figure>
      <figure class="featured"><img src="{{ asset('assets/book-dog.png') }}" alt="Dog Man: Mothering Heights by Dav Pilkey" width="112" height="160"></figure>
      <figure><img src="{{ asset('assets/book-wild.png') }}" alt="Dog Man: Brawl of the Wild by Dav Pilkey" width="112" height="160"></figure>
    </div>
  </section>

  <section class="classroom" data-spec-id="section-05">
    <div class="classroom-copy"><h2>Traditional In-person<br>classroom encouraged<br>students to</h2>
      <ul data-spec-id="classroom-benefits-list-09"><li>Focus for long periods of time</li><li>Engage with their peers</li><li>Understanding of complicated concepts</li></ul>
    </div>
    <img class="skateboard" data-spec-id="skateboard-child-illustration-composition-10" src="{{ asset('assets/skateboard.png') }}" alt="Child holding a green skateboard over a blue circular backdrop" width="209" height="253">
  </section>

  <section class="quiz" data-spec-id="section-06">
    <div class="quiz-panel" data-spec-id="online-quiz-promotion-banner-11">
      <img src="{{ asset('assets/quiz-family.png') }}" alt="Mother and child learning together" width="288" height="193">
      <div class="quiz-copy"><h2>Children will be<br>tested with online<br>quiz games</h2><p>Children will be tested with their knowledge<br>skills via trivia games for kids activities like<br>never before.</p></div>
      <span class="badge chat" aria-hidden="true">▰</span><span class="badge heart" aria-hidden="true">♥</span><span class="badge trophy" aria-hidden="true">♜</span>
    </div>
  </section>

  <section class="spotlight" id="students" data-spec-id="section-07">
    <div class="spotlight-heading"><h2>Our October’s<br>Superstar</h2><span class="rule"></span><a class="pill" href="#profiles" data-spec-id="see-all-action-12">See All <span>›</span></a></div>
    <div class="profiles" id="profiles" data-spec-id="student-profile-trio-13">
      <article class="profile"><img src="{{ asset('assets/student-jaydn.png') }}" alt="Jaydn Niles" width="91" height="117"><div><h3>Jaydn Niles</h3><p>Age <b>5 years</b></p><p>From <b>Ethiopia</b></p></div></article>
      <article class="profile"><img src="{{ asset('assets/student-lisa.png') }}" alt="Lisa Ava" width="94" height="117"><div><h3>Lisa Ava</h3><p>Age <b>6 years</b></p><p>From <b>Columbia</b></p></div></article>
      <article class="profile"><img src="{{ asset('assets/student-sophia.png') }}" alt="Sophia Mia" width="93" height="117"><div><h3>Sophia Mia</h3><p>Age <b>8 years</b></p><p>From <b>Ireland</b></p></div></article>
    </div>
  </section>

  <section class="promotions" id="story" data-spec-id="section-08">
    <div class="card-pair" data-spec-id="integration-and-company-story-card-pair-14">
      <article class="promo-card"><h2>We integrate with your favorite<br>software platform</h2><a href="#programs">Explore Supports ›</a><img src="{{ asset('assets/platform-badges.png') }}" alt="Supported software platform logos" width="269" height="90"></article>
      <article class="promo-card"><h2>How we become world largest<br>ed-tech company so far</h2><a href="#footer">Read story ›</a><img src="{{ asset('assets/company-badges.png') }}" alt="Company and education platform logos" width="265" height="90"></article>
    </div>
  </section>

  <section class="signup" id="signup" data-spec-id="section-09">
    <div class="signup-copy"><h2>Better Future for<br>Your Kids</h2><p>Get our free E-book</p>
      <form data-spec-id="free-e-book-email-signup-control-15"><label class="sr-only" for="email">Your E-mail</label><input id="email" type="email" name="email" placeholder="Your E-mail" required><button type="submit" aria-label="Request free e-book">›</button></form>
      <p id="signup-status" role="status"></p>
    </div>
    <img class="signup-photo" src="{{ asset('assets/classroom.png') }}" alt="Children reading and learning at a classroom desk" width="340" height="210">
  </section>

@endsection
