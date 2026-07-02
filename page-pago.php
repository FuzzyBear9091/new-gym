<?php get_header();
$plan = $_GET['plan'] ?? 'Online Coaching';
$price = $_GET['price'] ?? '97';
?>
<section class="page-header">
  <div class="container">
    <div class="label" style="margin:0 auto 20px"><i class="fa-solid fa-credit-card"></i> Checkout</div>
    <h1 class="title">Complete Your<br><span class="gradient">Purchase</span></h1>
  </div>
</section>
<section class="section" style="padding-top:0">
  <div class="container payment-card">
    <div class="glass" style="padding:40px">
      <h3 style="font-family:var(--font-head);font-size:18px;text-transform:uppercase;letter-spacing:1px;margin-bottom:24px">Order Summary</h3>
      <div class="payment-row"><span style="color:var(--text2)">Plan</span><span style="font-weight:600"><?= esc_html($plan) ?></span></div>
      <div class="payment-row"><span style="color:var(--text2)">Price</span><span class="payment-total">$<?= esc_html($price) ?></span></div>
      <div style="margin-top:32px;text-align:center;padding:32px;background:var(--bg2);border-radius:var(--radius);border:1px solid rgba(255,255,255,0.04)">
        <p style="color:var(--text2);margin-bottom:16px">Payment integration coming soon. Contact me directly to enroll.</p>
        <a href="mailto:coach@realigomezfitness.com" class="btn btn-primary">Email coach@realigomezfitness.com</a>
      </div>
    </div>
  </div>
</section>
<?php get_footer(); ?>
