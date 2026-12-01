<?php /* Template Name: Free Trial */ get_header(); ?>
<main class="free-trial">
  <video class="free-trial__video" autoplay muted loop playsinline webkit-playsinline preload="none" poster="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/hero-compressed.jpg">
    <source src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/hero.mp4" type="video/mp4">
  </video>
  <div class="free-trial__overlay"></div>
  <div class="free-trial__content">
    <div class="free-trial__text">
      <h1 class="free-trial__title">united through fitness</h1>
      <p class="free-trial__heading">Fradley <em>free trial</em></p>
    </div>
    <p class="free-trial__subtitle">Claim Your 1 Day Free Trial At Our Fradley Club</p>

    <div class="free-trial__form-wrapper">
<form class="free-trial__form" id="freeTrialForm" method="post" action="">
  <div class="free-trial__field">
    <label>Full Name</label>
    <input
      type="text"
      name="name"
      minlength="5"
      placeholder="Enter your full name"
      required
    >
  </div>

  <div class="free-trial__field">
    <label>Email</label>
    <input
      type="email"
      name="email"
      placeholder="Enter your email"
      required
    >
  </div>

  <div class="free-trial__field">
    <label>Phone Number</label>
   <input
  type="tel"
  name="phone"
  placeholder="e.g. 07123456789 or +447123456789"
  pattern="^(\+44|0)7\d{9}$"
  minlength="10"
  maxlength="14"
  title="Please enter a valid UK mobile number starting with 07 or +44"
  required
>
  </div>

  <label class="free-trial__checkbox">
    <input type="checkbox" name="marketing" required>
    <span>Opt in to marketing communications</span>
  </label>

  <button type="submit">Claim Now</button>
</form>
      <div class="free-trial__thank-you" id="freeTrialThankYou">
        <p>Thank you! We'll be in touch soon.</p>
        <a href="/" class="free-trial__learn-more">Learn More</a>
      </div>
    </div>
  </div>
</main>

<?php get_footer(); ?>
