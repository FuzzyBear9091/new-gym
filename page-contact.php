<?php get_header(); ?>
<section class="page-header">
  <div class="container">
    <div class="label" style="margin:0 auto 20px"><i class="fa-solid fa-envelope"></i> Contact</div>
    <h1 class="title">Let's<br><span class="gradient">Talk</span></h1>
    <p style="color:var(--text2);max-width:450px;margin:0 auto">Ready to transform? Reach out and I'll get back to you within 24 hours.</p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="contact-grid">
      <div class="reveal-left">
        <div class="contact-info">
          <div class="contact-item">
            <div class="contact-icon"><i class="fa-solid fa-envelope"></i></div>
            <div><h4>Email</h4><p>coach@realigomezfitness.com</p></div>
          </div>
          <div class="contact-item">
            <div class="contact-icon"><i class="fa-solid fa-location-dot"></i></div>
            <div><h4>Location</h4><p>Chicago, Illinois</p></div>
          </div>
          <div class="contact-item">
            <div class="contact-icon"><i class="fa-solid fa-phone"></i></div>
            <div><h4>Phone</h4><p>+1 (312) 555-0123</p></div>
          </div>
          <div class="contact-item">
            <div class="contact-icon"><i class="fa-solid fa-clock"></i></div>
            <div><h4>Response Time</h4><p>Within 24 hours — usually same day</p></div>
          </div>
          <div class="contact-item">
            <div class="contact-icon"><i class="fa-solid fa-calendar-check"></i></div>
            <div><h4>Free Call</h4><p>Book a free 15-min discovery call</p></div>
          </div>
          <div style="margin-top:24px">
            <h4 style="font-family:var(--font-head);font-size:13px;text-transform:uppercase;letter-spacing:2px;margin-bottom:16px">Follow Me</h4>
            <div class="footer-social">
              <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
              <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
              <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
              <a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
            </div>
          </div>
        </div>
      </div>
      <div class="reveal-right">
        <form id="contactForm" class="glass" style="padding:40px">
          <div style="margin-bottom:24px">
            <h3 style="font-family:var(--font-head);font-size:20px">Send a Message</h3>
            <p style="color:var(--text2);font-size:14px">Tell me about yourself and your goals.</p>
          </div>
          <div class="form-group"><label>Name</label><input type="text" class="input" name="name" placeholder="Your name" required></div>
          <div class="form-group"><label>Email</label><input type="email" class="input" name="email" placeholder="your@email.com" required></div>
          <div class="form-row">
            <div class="form-group"><label>Goal</label><select class="input" name="goal"><option>Weight Loss</option><option>Muscle Building</option><option>Strength</option><option>General Fitness</option><option>Recomposition</option></select></div>
            <div class="form-group"><label>Experience</label><select class="input" name="experience"><option>Beginner</option><option>Intermediate</option><option>Advanced</option></select></div>
          </div>
          <div class="form-group"><label>Message</label><textarea class="input" name="message" placeholder="Tell me about your goals, experience, and what you're looking for..." required></textarea></div>
          <button type="submit" class="btn btn-primary btn-block">Send Message</button>
          <div class="form-message" id="contactMsg"></div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
