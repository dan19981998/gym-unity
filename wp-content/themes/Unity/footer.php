<footer class="footer">
  <div class="footer__container">

    <div class="footer__top">

      <div class="footer__col footer__contact" data-fade-in="0">
        <h3 class="footer__heading">GET IN TOUCH</h3>

        <p class="footer__text" style="font-weight: bold;">Open 24/7/365.</p>
        <div class="manned-hours">
          <p class="footer__text">Manned Hours:</p>
          <p class="footer__text">From 06:00 until 22:00 on weekdays & bank holidays.</p>
          <p class="footer__text">From 08:00 until 16:00 on weekends.</p>
        </div>

        <div class="footer__contact-info">
          <p class="footer__text">Tamworth: <a href="tel:01827281700">01827 281700</a></p>
          <p class="footer__text">Lichfield: <a href="tel:01543268833">01543 268833</a></p>
          <p class="footer__text">Burton: <a href="tel:01283740344">01283 740344</a></p>
          <p class="footer__text">Fradley: <a href="tel:01543444444">01543 444444</a></p>
        </div>

        <div class="footer__locations">
          <a href="/lichfield/">LICHFIELD</a>
          <a href="/tamworth/">TAMWORTH</a>
          <a href="/burton/">BURTON</a>
          <a href="/fradley/">FRADLEY</a>
        </div>
      </div>

      <div class="footer-col-container">
        <div class="scrollingtext-wrapper">
          <div class="scrollingtext">
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
            <span>No Joining Fee</span>
          </div>
        </div>

        <div class="footer-col-group">
          <div class="footer__col" data-fade-in="200">
            <h3 class="footer__heading">UNITY</h3>
            <ul>
              <li><a href="/">Home</a></li>
              <li><a href="/memberships/">Memberships</a></li>
              <li><a href="/help/#contact">Contact us</a></li>
              <li><a href="/locations/">Locations</a></li>
              <li><a href="/privacy/">Privacy Policy</a></li>
              <li><a href="/terms-and-conditions/">Terms & Conditions</a></li>
            </ul>
          </div>

          <div class="footer__col" data-fade-in="400">
            <h3 class="footer__heading">SIGN UP</h3>
            <ul>
              <li><a href="#" class="js-pass-popup">Day Pass</a></li>
              <li><a href="#" class="js-pass-popup">Week Pass</a></li>
              <li><a href="#" class="js-pass-popup">Monthly Pass</a></li>
              <li><a href="#" class="request-tour-btn">Request a Tour</a></li>
            </ul>
          </div>
        </div>
      </div>

    </div>

    <div class="footer__logo" data-fade-in="0">
      <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/footer-logo.png" alt="Unity">
    </div>

  </div>
</footer>


<div class="pass-popup" id="passPopup">
  <div class="pass-popup__overlay"></div>
  <div class="pass-popup__box">
    <button class="pass-popup__close" aria-label="Close">&times;</button>
    <div class="pass-popup__image">
      <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/popup.jpg" alt="Gym Unity">
    </div>
    <div class="pass-popup__content">
      <h3 class="pass-popup__title">Visit The Club</h3>
      <p class="pass-popup__text">For more information regarding memberships passes, visit us at our club. Find the nearest location near you.</p>
      <a href="/locations/" class="pass-popup__btn">Locations Page</a>
    </div>
  </div>
</div>

<script src="https://unpkg.com/lenis@1.3.4/dist/lenis.min.js"></script>
<script>
  const lenis = new Lenis({
    duration: 1.4,
    smoothWheel: true,
    smoothTouch: false
  });

  function raf(time) {
    lenis.raf(time);
    requestAnimationFrame(raf);
  }

  requestAnimationFrame(raf);
</script>

<!-- Tour Popup -->
<div class="tour-popup" id="tourPopup">
  <div class="tour-popup__overlay"></div>
  <div class="tour-popup__box">
    <button class="tour-popup__close" aria-label="Close">&times;</button>
    <div class="tour-popup__image">
      <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/tour-image.jpg" alt="Tour the club">
    </div>
    <div class="tour-popup__content">
      <h3 class="tour-popup__title">Tour The Club</h3>
      <p class="tour-popup__text">Book a tour for a club of your choice. Guided by a member of our staff on site, have the opportunity to explore our facilities and equipment &ndash; with help on hand to assist with membership enquiries and setup.</p>

      <div class="tour-popup__progress">
        <div class="tour-popup__progress-bar"></div>
      </div>

      <!-- Step 1 -->
      <div class="tour-popup__step active" data-step="1">
        <div class="tour-popup__field">
          <label for="tour-name">Full Name</label>
          <input type="text" id="tour-name" placeholder="Enter your full name">
        </div>
        <div class="tour-popup__field">
          <label for="tour-email">Email</label>
          <input type="email" id="tour-email" placeholder="Enter your email">
        </div>
        <div class="tour-popup__field">
          <label for="tour-phone">Phone Number</label>
          <input type="tel" id="tour-phone" placeholder="Enter your phone number" inputmode="numeric" pattern="[0-9]*">
        </div>
        <div class="tour-popup__buttons">
          <button class="tour-popup__btn tour-popup__btn--close" data-tour-close>Close</button>
          <button class="tour-popup__btn tour-popup__btn--next" data-tour-next>Next Step</button>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="tour-popup__step" data-step="2">
        <div class="tour-popup__field">
          <label for="tour-location">Select Location</label>
          <div class="tour-dropdown" id="tourLocationDropdown">
            <input type="hidden" id="tour-location" name="tour-location" value="">
            <div class="tour-dropdown__selected" data-placeholder="Choose a club">Choose a club</div>
            <ul class="tour-dropdown__options">
              <li data-value="tamworth">Tamworth</li>
              <li data-value="fradley">Fradley</li>
              <li data-value="burton">Burton</li>
              <li data-value="lichfield">Lichfield</li>
            </ul>
          </div>
        </div>
        <div class="tour-popup__field">
          <label for="tour-date">Select Date</label>
          <input type="date" id="tour-date">
        </div>
        <div class="tour-popup__field">
          <label for="tour-time">Select Time</label>
          <div class="tour-dropdown" id="tourTimeDropdown">
            <input type="hidden" id="tour-time" name="tour-time" value="">
            <div class="tour-dropdown__selected is-placeholder" data-placeholder="Select a time">Select a time</div>
            <ul class="tour-dropdown__options">
              <li data-value="06:00">06:00</li>
              <li data-value="06:15">06:15</li>
              <li data-value="06:30">06:30</li>
              <li data-value="06:45">06:45</li>
              <li data-value="07:00">07:00</li>
              <li data-value="07:15">07:15</li>
              <li data-value="07:30">07:30</li>
              <li data-value="07:45">07:45</li>
              <li data-value="08:00">08:00</li>
              <li data-value="08:15">08:15</li>
              <li data-value="08:30">08:30</li>
              <li data-value="08:45">08:45</li>
              <li data-value="09:00">09:00</li>
              <li data-value="09:15">09:15</li>
              <li data-value="09:30">09:30</li>
              <li data-value="09:45">09:45</li>
              <li data-value="10:00">10:00</li>
              <li data-value="10:15">10:15</li>
              <li data-value="10:30">10:30</li>
              <li data-value="10:45">10:45</li>
              <li data-value="11:00">11:00</li>
              <li data-value="11:15">11:15</li>
              <li data-value="11:30">11:30</li>
              <li data-value="11:45">11:45</li>
              <li data-value="12:00">12:00</li>
              <li data-value="12:15">12:15</li>
              <li data-value="12:30">12:30</li>
              <li data-value="12:45">12:45</li>
              <li data-value="13:00">13:00</li>
              <li data-value="13:15">13:15</li>
              <li data-value="13:30">13:30</li>
              <li data-value="13:45">13:45</li>
              <li data-value="14:00">14:00</li>
              <li data-value="14:15">14:15</li>
              <li data-value="14:30">14:30</li>
              <li data-value="14:45">14:45</li>
              <li data-value="15:00">15:00</li>
              <li data-value="15:15">15:15</li>
              <li data-value="15:30">15:30</li>
              <li data-value="15:45">15:45</li>
              <li data-value="16:00">16:00</li>
              <li data-value="16:15">16:15</li>
              <li data-value="16:30">16:30</li>
              <li data-value="16:45">16:45</li>
              <li data-value="17:00">17:00</li>
              <li data-value="17:15">17:15</li>
              <li data-value="17:30">17:30</li>
              <li data-value="17:45">17:45</li>
              <li data-value="18:00">18:00</li>
              <li data-value="18:15">18:15</li>
              <li data-value="18:30">18:30</li>
              <li data-value="18:45">18:45</li>
              <li data-value="19:00">19:00</li>
              <li data-value="19:15">19:15</li>
              <li data-value="19:30">19:30</li>
              <li data-value="19:45">19:45</li>
              <li data-value="20:00">20:00</li>
              <li data-value="20:15">20:15</li>
              <li data-value="20:30">20:30</li>
              <li data-value="20:45">20:45</li>
              <li data-value="21:00">21:00</li>
              <li data-value="21:15">21:15</li>
              <li data-value="21:30">21:30</li>
              <li data-value="21:45">21:45</li>
            </ul>
          </div>
        </div>
        <div class="tour-popup__field tour-popup__consent">
          <input type="checkbox" id="tour-consent" name="tour-consent" />
          <label for="tour-consent">I consent to Unity storing my details to contact me about this tour. See our <a href="/privacy/" target="_blank" rel="noopener">privacy policy</a>.</label>
        </div>
        <div class="tour-popup__buttons">
          <button class="tour-popup__btn tour-popup__btn--back" data-tour-back>Back</button>
          <button class="tour-popup__btn tour-popup__btn--submit" data-tour-submit>Request Tour</button>
        </div>
      </div>

    </div>

    <!-- Success -->
    <div class="tour-popup__success">
      <h3 class="tour-popup__title">Thank You!</h3>
      <p class="tour-popup__text">We'll be in touch to confirm your tour. Keep an eye on your inbox.</p>
    </div>

  </div>
</div>

<?php wp_footer(); ?>

</body>
</html>