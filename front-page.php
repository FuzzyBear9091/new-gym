<?php get_header(); ?>
<div class="gradient-bg"></div>

<section class="hero" id="home">
  <div class="hero-bg"><img src="<?= get_template_directory_uri() ?>/assets/images/4722377.jpg" alt=""></div>
  <div class="hero-content">
    <span class="tag" style="margin-bottom:16px">Online Coaching</span>
    <h1><span>Train</span> <span class="outline">Smarter.</span><br><span class="highlight"><span id="typewriterText"></span></span><span class="cursor">|</span></h1>
    <p style="font-size:clamp(1rem,1.3vw,1.1rem);color:var(--text2);max-width:550px;margin-bottom:32px">1-on-1 coaching based on exercise science, personalized nutrition, and real accountability.</p>
    <div class="btns">
      <a href="#booking" class="btn btn-primary" style="min-width:180px">Free Call</a>
      <a href="#pricing" class="btn btn-outline" style="min-width:180px">View Programs</a>
    </div>
  </div>
</section>

<section class="strip">
  <div class="strip-inner">
    <div class="strip-item reveal"><div class="number" data-count-to="500">0</div><div class="lbl">Clients Coached</div></div>
    <div class="strip-item reveal"><div class="number" data-count-to="12">0</div><div class="lbl">Years Experience</div></div>
    <div class="strip-item reveal"><div class="number" data-count-to="98">0</div><div class="lbl">Success Rate</div></div>
    <div class="strip-item reveal"><div class="number" data-count-to="50">0</div><div class="lbl">Avg Lbs Lost</div></div>
  </div>
</section>

<div class="marquee">
  <div class="marquee-track">
    <?php for ($i = 0; $i < 4; $i++): ?>
    <div class="marquee-item">
      <span class="dot"></span> Transform Your Body
      <span class="dot"></span> Build Real Strength
      <span class="dot"></span> Change Your Life
      <span class="dot"></span> No Excuses
      <span class="dot"></span> Results Driven
    </div>
    <?php endfor; ?>
  </div>
</div>

<section class="section" id="about">
  <div class="container">
    <div class="about-grid">
      <div class="about-visual reveal-left">
        <div class="about-frame">
          <div class="about-img"><img src="<?= get_template_directory_uri() ?>/assets/images/friend-4k.jpg" alt="Reali Gomez" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0"></div>
        </div>
        <div class="about-floating"><strong>8+</strong> <span>Years<br>Coaching</span></div>
      </div>
      <div class="reveal-right">
        <div class="label"><i class="fa-solid fa-dumbbell"></i> About Me</div>
        <h2 class="title">Your<br>Transformation<br><span class="gradient">Starts Here</span></h2>
        <p style="color:var(--text2);font-size:15px;line-height:1.8;max-width:480px">I'm Reali Gomez — a certified strength and nutrition coach. I've helped 500+ clients transform their bodies and their lives. Every program is custom-built around your goals, your schedule, and your life.</p>
        <div style="margin-top:32px;display:flex;gap:10px;flex-wrap:wrap">
          <span class="badge badge-accent">✓ Custom Programs</span>
          <span class="badge badge-subtle">Nutrition Coaching</span>
          <span class="badge badge-subtle">Daily Support</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-dark" id="pricing">
  <div class="container" style="text-align:center">
    <div class="label" style="margin:0 auto 20px"><i class="fa-solid fa-tag"></i> Pricing</div>
    <h2 class="title">Choose Your<br><span class="gradient">Weapon</span></h2>
    <p style="color:var(--text2);font-size:15px;max-width:500px;margin:0 auto 16px">Pick the plan that fits your goals. All include custom coaching and direct access to me.</p>
    <div class="pricing-grid stagger">
      <div class="pricing-card reveal">
        <div class="pricing-icon"><i class="fa-solid fa-laptop"></i></div>
        <h3>Online</h3>
        <p class="desc">Full custom program via app. Macros, workouts, weekly check-ins.</p>
        <div class="price"><span class="amt">$97</span> <span class="per">/month</span></div>
        <ul>
          <li>Custom workout plan</li><li>Personalized macros</li><li>Weekly check-ins</li><li>App access</li><li>Email support</li>
        </ul>
        <a href="<?= home_url('/pago/') ?>?plan=Online&price=97" class="btn btn-primary btn-block">Get Started</a>
      </div>
      <div class="pricing-card featured reveal">
        <div class="pricing-icon"><i class="fa-solid fa-crown"></i></div>
        <h3>Premium</h3>
        <p class="desc">Everything in Online plus daily chat, form checks, and meal plans.</p>
        <div class="price"><span class="amt">$197</span> <span class="per">/month</span></div>
        <ul>
          <li>Everything in Online</li><li>Daily chat access</li><li>Form review</li><li>Custom meal plans</li><li>Priority support</li>
        </ul>
        <a href="<?= home_url('/pago/') ?>?plan=Premium&price=197" class="btn btn-primary btn-block">Get Started</a>
      </div>
      <div class="pricing-card reveal">
        <div class="pricing-icon"><i class="fa-solid fa-bolt"></i></div>
        <h3>Elite</h3>
        <p class="desc">12-week intensive. Daily coaching, video calls, full lifestyle overhaul.</p>
        <div class="price"><span class="amt">$497</span> <span class="per">/one-time</span></div>
        <ul>
          <li>Everything in Premium</li><li>Weekly video calls</li><li>Full lifestyle audit</li><li>Supplement guide</li><li>24/7 direct line</li>
        </ul>
        <a href="<?= home_url('/pago/') ?>?plan=Elite&price=497" class="btn btn-primary btn-block">Get Started</a>
      </div>
    </div>
  </div>
</section>

<section class="section" style="text-align:center">
  <div class="container">
    <div class="label" style="margin:0 auto 20px"><i class="fa-solid fa-star"></i> Testimonials</div>
    <h2 class="title">What My<br><span class="gradient">Clients Say</span></h2>
    <div class="testimonials-grid stagger">
      <div class="testimonial-card reveal">
        <div class="testimonial-stars">★★★★★</div>
        <p class="testimonial-text">"Reali completely changed my relationship with fitness. I've never felt stronger or more confident in my life."</p>
        <div class="testimonial-author">
          <div class="testimonial-avatar"><i class="fa-solid fa-user"></i></div>
          <div><div class="testimonial-name">Mike R.</div><div class="testimonial-role">Lost 32 lbs</div></div>
        </div>
      </div>
      <div class="testimonial-card reveal">
        <div class="testimonial-stars">★★★★★</div>
        <p class="testimonial-text">"The 1-on-1 coaching is worth every penny. My strength numbers went through the roof in just 8 weeks."</p>
        <div class="testimonial-author">
          <div class="testimonial-avatar"><i class="fa-solid fa-user"></i></div>
          <div><div class="testimonial-name">Sarah K.</div><div class="testimonial-role">+15 lbs muscle</div></div>
        </div>
      </div>
      <div class="testimonial-card reveal">
        <div class="testimonial-stars">★★★★★</div>
        <p class="testimonial-text">"Finally a coach who actually listens. My program fits my schedule and the results speak for themselves."</p>
        <div class="testimonial-author">
          <div class="testimonial-avatar"><i class="fa-solid fa-user"></i></div>
          <div><div class="testimonial-name">James T.</div><div class="testimonial-role">Lost 28 lbs</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-dark" id="booking">
  <div class="container" style="text-align:center">
    <div class="label" style="margin:0 auto 20px"><i class="fa-solid fa-calendar"></i> Book a Call</div>
    <h2 class="title">Schedule Your<br><span class="gradient">Free Call</span></h2>
    <p style="color:var(--text2);margin-bottom:40px">No commitment. Just a conversation about your goals.</p>
    <div class="booking-steps">
      <div class="booking-step"><div class="num">1</div> Choose Date</div>
      <div class="booking-step"><div class="num">2</div> Choose Time</div>
      <div class="booking-step"><div class="num">3</div> Confirm</div>
    </div>
    <form id="bookingForm" style="max-width:520px;margin:0 auto;text-align:left">
      <div class="form-row">
        <div class="form-group">
          <label>Choose Date</label>
          <input type="date" class="input" required>
        </div>
        <div class="form-group">
          <label>Choose Time</label>
          <select class="input" required>
            <option value="07:00">07:00</option><option value="08:00">08:00</option>
            <option value="09:00">09:00</option><option value="10:00">10:00</option>
            <option value="11:00">11:00</option><option value="12:00">12:00</option>
            <option value="13:00">13:00</option><option value="14:00">14:00</option>
            <option value="15:00">15:00</option><option value="16:00">16:00</option>
            <option value="17:00">17:00</option><option value="18:00">18:00</option>
            <option value="19:00">19:00</option><option value="20:00">20:00</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group"><label>Name</label><input type="text" class="input" placeholder="Your name" required></div>
        <div class="form-group"><label>Email</label><input type="email" class="input" placeholder="your@email.com" required></div>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Confirm Appointment</button>
      <div class="form-message" id="bookingMsg"></div>
    </form>
  </div>
</section>

<section class="section" id="faq">
  <div class="container" style="text-align:center">
    <div class="label" style="margin:0 auto 20px"><i class="fa-solid fa-question-circle"></i> FAQ</div>
    <h2 class="title">Frequently Asked<br><span class="gradient">Questions</span></h2>
    <div class="faq-list">
      <div class="faq-item reveal"><button class="faq-question">How long until I see results? <span class="faq-icon">+</span></button><div class="faq-answer">Most clients see visible changes within 4 weeks. Real transformation happens consistently over 12 weeks. You'll feel changes in your energy and strength within the first week.</div></div>
      <div class="faq-item reveal"><button class="faq-question">Do I need a gym membership? <span class="faq-icon">+</span></button><div class="faq-answer">Programs work for both gym and home settings. I design around whatever equipment you have available.</div></div>
      <div class="faq-item reveal"><button class="faq-question">Can I cancel anytime? <span class="faq-icon">+</span></button><div class="faq-answer">Absolutely. All plans are month-to-month with no contracts or cancellation fees.</div></div>
      <div class="faq-item reveal"><button class="faq-question">Is nutrition included? <span class="faq-icon">+</span></button><div class="faq-answer">Yes. Every program includes custom macros and meal guidance tailored to your preferences and goals.</div></div>
    </div>
  </div>
</section>

<section class="cta-section section-dark">
  <div class="container">
    <div class="label" style="margin:0 auto 20px"><i class="fa-solid fa-rocket"></i> Ready?</div>
    <h2 class="title">Your Transformation<br><span class="gradient">Starts Today</span></h2>
    <p style="color:var(--text2);margin-bottom:32px">Book your free call. No pressure. Just a conversation about your goals.</p>
    <a href="<?= home_url('/contact/') ?>" class="btn btn-primary">Book Your Free Call <i class="fa-solid fa-arrow-right"></i></a>
  </div>
</section>

<?php get_footer(); ?>
