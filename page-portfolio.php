<?php get_header(); ?>
<section class="page-header">
  <div class="container">
    <div class="label" style="margin:0 auto 20px"><i class="fa-solid fa-trophy"></i> Results</div>
    <h1 class="title">Real Results.<br><span class="gradient">Real People.</span></h1>
    <p style="color:var(--text2);max-width:500px;margin:0 auto">Real transformations from real clients. No filters. No gimmicks. Just hard work and proven methods.</p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">

    <div class="result-highlight reveal">
      <div class="result-beforeafter">
        <div class="result-img result-before">
          <div class="result-label">Before</div>
          <div class="result-placeholder"><i class="fa-solid fa-image"></i><span>Client Photo</span></div>
        </div>
        <div class="result-arrow"><i class="fa-solid fa-arrow-right"></i></div>
        <div class="result-img result-after">
          <div class="result-label">After</div>
          <div class="result-placeholder"><i class="fa-solid fa-image"></i><span>Client Photo</span></div>
        </div>
      </div>
      <div class="result-details">
        <h2 class="title" style="font-size:clamp(28px,4vw,42px)">Mike R. — <span class="gradient">32 lbs Lost</span></h2>
        <p style="color:var(--text2);max-width:500px;margin:16px 0">12-week transformation with custom programming and nutrition coaching. Mike came in at 215 lbs and left at 183 lbs with measurable strength gains across all lifts.</p>
        <div style="display:flex;gap:16px;flex-wrap:wrap;margin-top:24px">
          <div class="result-stat"><div class="result-stat-num">32</div><div class="result-stat-lbl">Lbs Lost</div></div>
          <div class="result-stat"><div class="result-stat-num">12</div><div class="result-stat-lbl">Weeks</div></div>
          <div class="result-stat"><div class="result-stat-num">15%</div><div class="result-stat-lbl">Body Fat Drop</div></div>
        </div>
      </div>
    </div>

  </div>
</section>

<section class="section section-dark">
  <div class="container" style="text-align:center">
    <div class="label" style="margin:0 auto 20px"><i class="fa-solid fa-dumbbell"></i> Programs</div>
    <h2 class="title">What I<br><span class="gradient">Offer</span></h2>
    <p style="color:var(--text2);max-width:500px;margin:0 auto 48px">Every program is custom-built around your body, your goals, and your schedule.</p>
    <div class="programs-grid">
      <div class="program-card reveal">
        <div class="program-icon"><i class="fa-solid fa-laptop"></i></div>
        <h3>Online Coaching</h3>
        <p>Custom workout programming, macro coaching, and weekly check-ins via app. Perfect for busy professionals who want flexibility.</p>
        <ul>
          <li><i class="fa-solid fa-check"></i> Custom workout plan</li>
          <li><i class="fa-solid fa-check"></i> Personalized macros</li>
          <li><i class="fa-solid fa-check"></i> Weekly check-ins</li>
          <li><i class="fa-solid fa-check"></i> Direct messaging</li>
        </ul>
      </div>
      <div class="program-card reveal">
        <div class="program-icon"><i class="fa-solid fa-utensils"></i></div>
        <h3>Nutrition Coaching</h3>
        <p>Complete nutrition overhaul with custom meal plans, macro tracking, and habit coaching. No fad diets — just sustainable change.</p>
        <ul>
          <li><i class="fa-solid fa-check"></i> Custom meal plans</li>
          <li><i class="fa-solid fa-check"></i> Macro tracking setup</li>
          <li><i class="fa-solid fa-check"></i> Grocery lists</li>
          <li><i class="fa-solid fa-check"></i> Weekly adjustments</li>
        </ul>
      </div>
      <div class="program-card reveal">
        <div class="program-icon"><i class="fa-solid fa-bolt"></i></div>
        <h3>12-Week Intensive</h3>
        <p>Complete lifestyle transformation. Daily coaching, weekly video calls, form reviews, and full accountability. Results guaranteed.</p>
        <ul>
          <li><i class="fa-solid fa-check"></i> Everything above</li>
          <li><i class="fa-solid fa-check"></i> Weekly video calls</li>
          <li><i class="fa-solid fa-check"></i> Form reviews</li>
          <li><i class="fa-solid fa-check"></i> 24/7 priority access</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container" style="text-align:center">
    <div class="label" style="margin:0 auto 20px"><i class="fa-solid fa-chart-line"></i> More Results</div>
    <h2 class="title">Client<br><span class="gradient">Transformations</span></h2>
    <div class="results-grid" style="margin-top:48px">
      <div class="result-card reveal">
        <div class="result-card-placeholder"><i class="fa-solid fa-image"></i></div>
        <div class="result-card-body">
          <h3>Sarah K.</h3>
          <div class="result-metric">+15 lbs Muscle</div>
          <p>Recomp transformation over 16 weeks. Sarah gained lean mass while dropping 4% body fat.</p>
        </div>
      </div>
      <div class="result-card reveal">
        <div class="result-card-placeholder"><i class="fa-solid fa-image"></i></div>
        <div class="result-card-body">
          <h3>James T.</h3>
          <div class="result-metric">28 lbs Lost</div>
          <p>James lost 28 lbs in 10 weeks while setting PRs on squat, bench, and deadlift.</p>
        </div>
      </div>
      <div class="result-card reveal">
        <div class="result-card-placeholder"><i class="fa-solid fa-image"></i></div>
        <div class="result-card-body">
          <h3>Maria L.</h3>
          <div class="result-metric">22 lbs Lost</div>
          <p>Post-pregnancy transformation. Maria regained her strength and confidence in 14 weeks.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="cta-section section-dark">
  <div class="container">
    <div class="label" style="margin:0 auto 20px"><i class="fa-solid fa-rocket"></i> Ready?</div>
    <h2 class="title">Get Your Own<br><span class="gradient">Transformation</span></h2>
    <p style="color:var(--text2);margin-bottom:32px">Book a free call and let's build your plan together.</p>
    <a href="<?= home_url('/contact/') ?>" class="btn btn-primary">Book Your Free Call <i class="fa-solid fa-arrow-right"></i></a>
  </div>
</section>

<?php get_footer(); ?>
