<?php
/*
Template Name: Daily Pass
*/
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$dp_site = '';
if (!empty($_GET['site'])) {
    $dp_site = sanitize_text_field(wp_unslash($_GET['site']));
} elseif (!empty($_GET['=site'])) {
    $dp_site = sanitize_text_field(wp_unslash($_GET['=site']));
}

$dp_back_url = home_url('/day-pass-flow/');
if ($dp_site !== '') {
    $dp_back_url = add_query_arg('site', $dp_site, $dp_back_url);
}

// Prepare image sources for drink popup (base64 inline ensures images render instantly with no 404s)
$dp_ultra_path = __DIR__ . '/ultra.png';
if (!file_exists($dp_ultra_path)) $dp_ultra_path = __DIR__ . '/assets/images/ultra.png';
$dp_ultra_src = file_exists($dp_ultra_path) ? 'data:image/png;base64,' . base64_encode(file_get_contents($dp_ultra_path)) : (function_exists('get_template_directory_uri') ? esc_url(get_template_directory_uri() . '/assets/images/ultra.png') : '');

$dp_guva_path = __DIR__ . '/guva.png';
if (!file_exists($dp_guva_path)) $dp_guva_path = __DIR__ . '/assets/images/guva.png';
$dp_guva_src = file_exists($dp_guva_path) ? 'data:image/png;base64,' . base64_encode(file_get_contents($dp_guva_path)) : (function_exists('get_template_directory_uri') ? esc_url(get_template_directory_uri() . '/assets/images/guva.png') : '');

$dp_water_path = __DIR__ . '/water.webp';
if (!file_exists($dp_water_path)) $dp_water_path = __DIR__ . '/assets/images/water.webp';
if (!file_exists($dp_water_path)) $dp_water_path = __DIR__ . '/water.png';
if (!file_exists($dp_water_path)) $dp_water_path = __DIR__ . '/assets/images/water.png';

$dp_water_src = '';
if (file_exists($dp_water_path)) {
    $dp_water_mime = (pathinfo($dp_water_path, PATHINFO_EXTENSION) === 'webp') ? 'image/webp' : 'image/png';
    $dp_water_src = 'data:' . $dp_water_mime . ';base64,' . base64_encode(file_get_contents($dp_water_path));
} elseif (function_exists('get_template_directory_uri')) {
    $dp_water_src = esc_url(get_template_directory_uri() . '/assets/images/water.webp');
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Daily Pass</title>
    <?php if(function_exists('wp_head')) wp_head(); ?>
    <style>.daily-pass-page::after { background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/Noise-Overlay.png'); }</style>
</head>
<body style="margin:0;overflow:hidden;height:100vh;">

<main class="daily-pass-page">
  <a href="<?php echo esc_url($dp_back_url); ?>" class="daily-pass-page__back-button" aria-label="Go back"></a>
  <video class="daily-pass-page__video" autoplay muted loop playsinline webkit-playsinline preload="none" poster="<?php echo function_exists('get_template_directory_uri') ? esc_url(get_template_directory_uri()) . '/assets/images/hero-compressed.jpg' : ''; ?>">
    <source src="<?php echo function_exists('get_template_directory_uri') ? esc_url(get_template_directory_uri()) . '/assets/images/hero.mp4' : ''; ?>" type="video/mp4">
  </video>
  <div class="daily-pass-page__overlay"></div>
  <div class="daily-pass-page__content">
    <p class="daily-pass-page__subtitle">United Through Fitness</p>
    <h1 class="daily-pass-page__heading">Get A Day Pass</h1>

    <div class="daily-pass-page__form-wrapper">
      <div class="daily-pass-page__form" id="freeTrialForm">
                <div class="daily-pass-page__field">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" placeholder="Enter your full name" autocomplete="name">
                </div>

                <div class="daily-pass-page__row">
                    <div class="daily-pass-page__field">
                        <label for="email">Email</label>
                        <input type="email" id="email" placeholder="Enter your email" autocomplete="email">
                    </div>

                    <div class="daily-pass-page__field">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" placeholder="07654345432" autocomplete="tel" inputmode="tel" maxlength="11">
                    </div>
                </div>

                <div class="daily-pass-page__row">
                    <div class="daily-pass-page__field">
                        <label for="visitDate">Date of Visit</label>
                        <input type="date" id="visitDate">
                    </div>

                    <div class="daily-pass-page__field">
                        <label for="dob">Date of Birth</label>
                        <input type="date" id="dob">
                    </div>
                </div>

                <label class="daily-pass-page__checkbox" id="minorGuardianWrap" style="display:none;font-size:10px;">
                    <input type="checkbox" id="minorGuardian">
                    <span>I confirm that I have consent from a parent or responsible adult to use the gym.</span>
                </label>

                <div class="daily-pass-page__field">
                    <label>How did you hear about us?</label>
                    <div class="custom-select" id="hearSelect" data-target="hearAbout">
                        <div class="custom-select__trigger">Select an option</div>
                        <div class="custom-select__dropdown">
                            <div class="custom-select__option" data-value="Google">Google</div>
                            <div class="custom-select__option" data-value="Instagram">Instagram</div>
                            <div class="custom-select__option" data-value="Facebook">Facebook</div>
                            <div class="custom-select__option" data-value="Friend or Family">Friend or Family</div>
                            <div class="custom-select__option" data-value="Walked Past">Walked Past</div>
                            <div class="custom-select__option" data-value="Other">Other</div>
                        </div>
                    </div>
                    <input type="hidden" id="hearAbout" value="">
                </div>

        <div style="display:none;">
          <div class="custom-select" id="siteSelect" data-target="site">
            <div class="custom-select__trigger">Select a site</div>
            <div class="custom-select__dropdown">
              <div class="custom-select__option" data-value="Fradley">Fradley</div>
              <div class="custom-select__option" data-value="Lichfield">Lichfield</div>
              <div class="custom-select__option" data-value="Tamworth">Tamworth</div>
              <div class="custom-select__option" data-value="Burton">Burton</div>
            </div>
          </div>
          <input type="hidden" id="site" value="<?php echo esc_attr($dp_site); ?>">
        </div>

        <label class="daily-pass-page__checkbox">
                    <input type="checkbox" id="marketing" checked>
          <span>Opt in to marketing communications</span>
        </label>
                        <button type="button" id="dailyPassSubmit">Continue</button>
      </div>

      <div class="daily-pass-page__disclaimer" id="disclaimerStep" style="display:none;">
        <p class="daily-pass-page__disclaimer-hello">ASSUMPTION OF RISK</p>

        <div class="daily-pass-page__progress" aria-label="Step 1 of 2">
          <span class="daily-pass-page__progress-step is-active"></span>
          <span class="daily-pass-page__progress-step"></span>
        </div>

        <div class="daily-pass-page__parq-scroll-wrap">
          <div class="daily-pass-page__parq-scroll" id="disclaimerScroll">
            <h2 class="daily-pass-page__disclaimer-heading" style="margin-top:0;">Assumption of Risk</h2>
            <p class="daily-pass-page__disclaimer-text">I understand that participation in gym activities, including strength training and cardio involves inherent risks including injury, illness, serious injury, or death.</p>
            <p class="daily-pass-page__disclaimer-text">I voluntarily participate at my own risk and accept full responsibility for my safety while using the facilities.</p>

            <h2 class="daily-pass-page__disclaimer-heading">Health Confirmation</h2>
            <p class="daily-pass-page__disclaimer-text">I am physically fit to exercise.</p>
            <p class="daily-pass-page__disclaimer-text">I have no medical condition that would make exercise unsafe.</p>

            <h2 class="daily-pass-page__disclaimer-heading">Personal Responsibility</h2>
            <p class="daily-pass-page__disclaimer-text">Use all equipment correctly and for its intended purpose only.</p>
            <p class="daily-pass-page__disclaimer-text">Stop exercising immediately if I feel pain, dizziness, nausea, or unusual symptoms.</p>
            <p class="daily-pass-page__disclaimer-text">Follow all gym rules, signage, and staff instructions.</p>
            <p class="daily-pass-page__disclaimer-text">Report any accident or injury to staff as soon as possible.</p>

            <h2 class="daily-pass-page__disclaimer-heading">Indemnity</h2>
            <p class="daily-pass-page__disclaimer-text">To the fullest extent permitted by law, I agree to indemnify and hold harmless TDM Gym, its owners, staff, and representatives from any claims, losses, damages, or costs (including legal fees) arising from:</p>
            <p class="daily-pass-page__disclaimer-text">• My use of the facilities,</p>
            <p class="daily-pass-page__disclaimer-text">• My breach of gym rules,</p>
            <p class="daily-pass-page__disclaimer-text">• My negligent or improper use of equipment,</p>
            <p class="daily-pass-page__disclaimer-text">• Any injury or damage caused by me to another person.</p>

            <div class="daily-pass-page__agreement-wrap">
              <label class="daily-pass-page__checkbox daily-pass-page__disclaimer-checkbox">
                <input type="checkbox" id="disclaimerAgreeCheckbox">
                <span>I, <strong id="disclaimerAgreeName"></strong>, agree to these terms and confirm that I have read, understood and accept the assumption of risk, personal responsibility and indemnity.</span>
              </label>
            </div>
          </div>
          <div class="daily-pass-page__scrollbar" id="disclaimerScrollbar">
            <div class="daily-pass-page__scrollbar-thumb" id="disclaimerScrollThumb"></div>
          </div>
        </div>

        <div class="daily-pass-page__button-row">
          <button type="button" id="disclaimerBackBtn" class="daily-pass-page__btn-secondary">Back</button>
          <button type="button" id="agreeBtn" disabled>I Agree</button>
        </div>
      </div>

      <div class="daily-pass-page__disclaimer" id="parqStep" style="display:none;">
        <p class="daily-pass-page__disclaimer-hello">Physical Activity Readiness Questionnaire</p>

        <div class="daily-pass-page__progress" aria-label="Step 2 of 2">
          <span class="daily-pass-page__progress-step is-active"></span>
          <span class="daily-pass-page__progress-step is-active"></span>
        </div>

        <div class="daily-pass-page__parq-scroll-wrap">
          <div class="daily-pass-page__parq-scroll" id="parqScroll">
        <p class="daily-pass-page__disclaimer-text">Has a doctor said you have a heart condition or should limit activity?</p>

        <div class="daily-pass-page__answers">
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq1" data-value="Yes">
            <span class="daily-pass-page__disclaimer-text">Yes</span>
          </label>
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq1" data-value="No" checked>
            <span class="daily-pass-page__disclaimer-text">No</span>
          </label>
        </div>

        <p class="daily-pass-page__disclaimer-text">Do I feel pain in my chest when performing physical activity?</p>

        <div class="daily-pass-page__answers">
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq2" data-value="Yes">
            <span class="daily-pass-page__disclaimer-text">Yes</span>
          </label>
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq2" data-value="No" checked>
            <span class="daily-pass-page__disclaimer-text">No</span>
          </label>
        </div>

        <p class="daily-pass-page__disclaimer-text">In the past month, have I had chest pain while not physically active?</p>

        <div class="daily-pass-page__answers">
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq3" data-value="Yes">
            <span class="daily-pass-page__disclaimer-text">Yes</span>
          </label>
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq3" data-value="No" checked>
            <span class="daily-pass-page__disclaimer-text">No</span>
          </label>
        </div>

        <p class="daily-pass-page__disclaimer-text">Do I lose balance because of dizziness or ever lose consciousness?</p>

        <div class="daily-pass-page__answers">
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq4" data-value="Yes">
            <span class="daily-pass-page__disclaimer-text">Yes</span>
          </label>
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq4" data-value="No" checked>
            <span class="daily-pass-page__disclaimer-text">No</span>
          </label>
        </div>

        <p class="daily-pass-page__disclaimer-text">Do I have a bone or joint problem that could be made worse by exercise?</p>

        <div class="daily-pass-page__answers">
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq5" data-value="Yes">
            <span class="daily-pass-page__disclaimer-text">Yes</span>
          </label>
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq5" data-value="No" checked>
            <span class="daily-pass-page__disclaimer-text">No</span>
          </label>
        </div>

        <p class="daily-pass-page__disclaimer-text">Is my doctor currently prescribing medication for blood pressure or a heart condition?</p>

        <div class="daily-pass-page__answers">
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq6" data-value="Yes">
            <span class="daily-pass-page__disclaimer-text">Yes</span>
          </label>
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq6" data-value="No" checked>
            <span class="daily-pass-page__disclaimer-text">No</span>
          </label>
        </div>

        <p class="daily-pass-page__disclaimer-text">Do I know of any other reason why I should not participate in physical activity?</p>

        <div class="daily-pass-page__answers">
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq7" data-value="Yes">
            <span class="daily-pass-page__disclaimer-text">Yes</span>
          </label>
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq7" data-value="No" checked>
            <span class="daily-pass-page__disclaimer-text">No</span>
          </label>
        </div>

        <p class="daily-pass-page__disclaimer-text">If I answered “yes” to any PAR-Q question, I have sought medical advice before participating.</p>

        <div class="daily-pass-page__answers">
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq8" data-value="Yes">
            <span class="daily-pass-page__disclaimer-text">Yes</span>
          </label>
          <label class="daily-pass-page__answer">
            <input type="checkbox" class="daily-pass-page__answer-check" name="parq8" data-value="No" checked>
            <span class="daily-pass-page__disclaimer-text">No</span>
          </label>
        </div>

        <p class="daily-pass-page__disclaimer-text">I understand that Gym Unity staff are not medical professionals.</p>
          </div>
          <div class="daily-pass-page__scrollbar" id="parqScrollbar">
            <div class="daily-pass-page__scrollbar-thumb" id="parqScrollThumb"></div>
          </div>
        </div>

        <div class="daily-pass-page__button-row">
          <button type="button" id="parqBackBtn" class="daily-pass-page__btn-secondary">Back</button>
          <button type="button" id="parqContinueBtn">Complete</button>
        </div>
      </div>

      <div class="daily-pass-page__thank-you" id="freeTrialThankYou" style="display:none;">
        <div class="daily-pass-page__thank-you-badge">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"></polyline>
          </svg>
        </div>
        <h2 class="daily-pass-page__thank-you-title">You're All Set!</h2>
        <p class="daily-pass-page__thank-you-subtitle">Day Pass Confirmed • Welcome to Gym Unity</p>

        <div class="daily-pass-page__redemption-card" id="drinkNotification" style="display:none;">
          <div class="daily-pass-page__redemption-img-wrap">
            <img id="drinkNotificationImg" src="" alt="Selected Monster Drink" class="daily-pass-page__redemption-img">
          </div>
          <div class="daily-pass-page__redemption-details">
            <span class="daily-pass-page__redemption-pill">Collect At Reception</span>
            <h3 class="daily-pass-page__redemption-name" id="drinkNotificationName">Monster Ultra</h3>
            <p class="daily-pass-page__redemption-desc" id="drinkNotificationDesc">Zero Sugar • 500ml</p>
            <div class="daily-pass-page__redemption-hint">
              <span>Show this screen to reception staff to collect your drink.</span>
            </div>
          </div>
        </div>

        <p class="daily-pass-page__no-drink-note" id="noDrinkNote" style="display:none;">Head into the gym and enjoy your session. Please ask reception if you need any assistance.</p>

        <button type="button" class="daily-pass-page__learn-more" id="backToFormBtn">Done</button>
      </div>
    </div>
  </div>
</main>

<div class="drink-popup" id="drinkPopup" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="drinkPopupHeading">
  <div class="drink-popup__backdrop" id="drinkPopupBackdrop"></div>
  <div class="drink-popup__modal">
    <button type="button" class="drink-popup__close" id="drinkPopupClose" aria-label="Close popup">&times;</button>
    <p class="drink-popup__tag">Pre-Workout Fuel</p>
    <h2 class="drink-popup__heading" id="drinkPopupHeading">Fuel Your Workout</h2>
    <p class="drink-popup__sub">Grab an ice-cold Monster Energy at reception to power your session today.</p>

    <div class="drink-popup__grid">
      <div class="drink-popup__card" data-drink="Monster Ultra" role="button" tabindex="0">
        <span class="drink-popup__badge">Zero Sugar</span>
        <div class="drink-popup__image-wrap">
          <img src="<?php echo $dp_ultra_src; ?>" alt="Monster Ultra" class="drink-popup__can-img">
        </div>
        <h3 class="drink-popup__drink-title">Monster Ultra</h3>
        <p class="drink-popup__drink-desc">Crisp Citrus • 500ml</p>
        <button type="button" class="drink-popup__select-btn">+ Add To Workout</button>
      </div>

      <div class="drink-popup__card" data-drink="Monster Ultra Fiesta" role="button" tabindex="0">
        <span class="drink-popup__badge">Zero Sugar</span>
        <div class="drink-popup__image-wrap">
          <img src="<?php echo $dp_guva_src; ?>" alt="Monster Ultra Fiesta" class="drink-popup__can-img">
        </div>
        <h3 class="drink-popup__drink-title">Monster Ultra Fiesta</h3>
        <p class="drink-popup__drink-desc">Mango &amp; Guava • 500ml</p>
        <button type="button" class="drink-popup__select-btn">+ Add To Workout</button>
      </div>

      <div class="drink-popup__card" data-drink="Still Spring Water" role="button" tabindex="0">
        <span class="drink-popup__badge">Chilled Hydration</span>
        <div class="drink-popup__image-wrap">
          <?php if (!empty($dp_water_src)): ?>
            <img src="<?php echo $dp_water_src; ?>" alt="Still Spring Water" class="drink-popup__can-img">
          <?php else: ?>
            <svg class="drink-popup__can-svg" viewBox="0 0 74 146" width="62" height="142" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Still Spring Water">
              <defs>
                <linearGradient id="waterBottleGrad" x1="0" y1="0" x2="74" y2="0" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#b8ddf8" stop-opacity="0.6"/>
                  <stop offset="25%" stop-color="#eaf5ff" stop-opacity="0.85"/>
                  <stop offset="60%" stop-color="#cde8fc" stop-opacity="0.7"/>
                  <stop offset="85%" stop-color="#eaf5ff" stop-opacity="0.8"/>
                  <stop offset="100%" stop-color="#9fccee" stop-opacity="0.65"/>
                </linearGradient>
                <linearGradient id="waterCapGrad" x1="0" y1="0" x2="0" y2="20" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#0066d6"/>
                  <stop offset="100%" stop-color="#003d8a"/>
                </linearGradient>
              </defs>
              <rect x="29" y="4" width="16" height="10" rx="2" fill="url(#waterCapGrad)"/>
              <rect x="27" y="14" width="20" height="3" rx="1" fill="#004BA6"/>
              <path d="M28 17H46L52 30V136C52 140 46 142 37 142C28 142 22 140 22 136V30L28 17Z" fill="url(#waterBottleGrad)" stroke="rgba(255,255,255,0.4)" stroke-width="1"/>
              <path d="M22 65C30 63 44 63 52 65M22 75C30 73 44 73 52 75M22 85C30 83 44 83 52 85" stroke="rgba(255,255,255,0.5)" stroke-width="1.5"/>
              <rect x="22" y="92" width="30" height="28" fill="#004BA6" opacity="0.9"/>
              <text x="37" y="104" font-family="sans-serif" font-weight="900" font-size="5" fill="#ffffff" text-anchor="middle" letter-spacing="0.5">SPRING</text>
              <text x="37" y="113" font-family="sans-serif" font-weight="700" font-size="4" fill="#aadcff" text-anchor="middle" letter-spacing="0.8">WATER</text>
              <path d="M25 32H28V134H25V32Z" fill="#ffffff" opacity="0.5"/>
            </svg>
          <?php endif; ?>
        </div>
        <h3 class="drink-popup__drink-title">Still Spring Water</h3>
        <p class="drink-popup__drink-desc">Chilled • 500ml</p>
        <button type="button" class="drink-popup__select-btn">+ Add To Workout</button>
      </div>
    </div>
  </div>
</div>

<div class="custom-kb" id="customKeyboard">
  <div class="custom-kb__rows" id="kbRows"></div>
</div>

    <script>

        // Custom keyboard (optimized for responsiveness)
        (function() {
            var kb = document.getElementById('customKeyboard');
            var kbRows = document.getElementById('kbRows');
            var activeInput = null;
            var shifted = false;
            var mode = 'alpha'; // alpha, email, num
            var _raf = null;
            var _posRaf = null;

            // Single reusable measure element to avoid creating/removing DOM nodes on every keypress
            var _measureEl = document.createElement('span');
            _measureEl.style.cssText = 'position:absolute;visibility:hidden;white-space:pre;font-family:body,sans-serif;font-size:14px;left:-9999px;top:-9999px;';
            document.body.appendChild(_measureEl);

            var layouts = {
                alpha: [
                    ['1','2','3','4','5','6','7','8','9','0'],
                    ['q','w','e','r','t','y','u','i','o','p'],
                    ['a','s','d','f','g','h','j','k','l'],
                    ['SHIFT','z','x','c','v','b','n','m','BKSP'],
                    ['@','.','SPACE','.com','DONE']
                ],
                email: [
                    ['1','2','3','4','5','6','7','8','9','0'],
                    ['q','w','e','r','t','y','u','i','o','p'],
                    ['a','s','d','f','g','h','j','k','l'],
                    ['SHIFT','z','x','c','v','b','n','m','BKSP'],
                    ['-','_','@','.','SPACE','.com','DONE']
                ],
                num: [
                    ['1','2','3'],
                    ['4','5','6'],
                    ['7','8','9'],
                    ['0','BKSP'],
                    ['DONE']
                ]
            };

            function render() {
                // Keeping innerHTML render for simplicity but keep it lightweight
                var rows = layouts[mode];
                var html = '';
                for (var r = 0; r < rows.length; r++) {
                    html += '<div class="custom-kb__row">';
                    for (var k = 0; k < rows[r].length; k++) {
                        var key = rows[r][k];
                        var display = key;
                        var cls = 'custom-kb__key';
                        if (key === 'SPACE') { display = '␣'; cls += ' custom-kb__key--space'; }
                        else if (key === 'BKSP') { display = '⌫'; cls += ' custom-kb__key--fn'; }
                        else if (key === 'SHIFT') { display = '⇧'; cls += ' custom-kb__key--fn' + (shifted ? ' custom-kb__key--active' : ''); }
                        else if (key === 'DONE') { display = '✓'; cls += ' custom-kb__key--done'; if (mode === 'num') cls += ' custom-kb__key--done-full'; }
                        else if (key === '123' || key === 'ABC') { cls += ' custom-kb__key--fn'; }
                        else if (key === '.com') { cls += ' custom-kb__key--wide'; }

                        if (shifted && (mode === 'alpha' || mode === 'email') && key.length === 1) display = key.toUpperCase();

                        html += '<button type="button" class="' + cls + '" data-key="' + key + '">' + display + '</button>';
                    }
                    html += '</div>';
                }
                kbRows.innerHTML = html;
            }

            function position() {
                if (!activeInput) return;
                if (_posRaf) cancelAnimationFrame(_posRaf);
                _posRaf = requestAnimationFrame(function() {
                    var rect = activeInput.getBoundingClientRect();
                    var kbWidth = (mode === 'num') ? 220 : (mode === 'email' ? 660 : 580);
                    kb.style.width = kbWidth + 'px';
                    kb.style.top = (rect.bottom + 8) + 'px';
                    // ensure keyboard doesn't go off-screen on narrow viewports
                    kb.style.left = Math.max(8, rect.left) + 'px';
                });
            }

            function show(input) {
                activeInput = input;
                if (input.id === 'phone') {
                    mode = 'num';
                } else if (input.id === 'email') {
                    mode = 'email';
                } else {
                    mode = 'alpha';
                }
                shifted = (!input.value || input.value === '');
                render();
                position();
                kb.classList.add('custom-kb--visible');
                // trigger reflow for fade
                kb.offsetHeight;
                kb.classList.add('custom-kb--fade-in');
                input.classList.add('daily-pass-page__field-input--active');

                // Start blinking cursor (use single interval to avoid multiple timers)
                if (window._cursorInterval) clearInterval(window._cursorInterval);
                window._cursorInterval = setInterval(function() {
                    if (!activeInput) return;
                    var el = document.getElementById('fakeCaretEl');
                    if (el) el.style.opacity = (el.style.opacity === '0' ? '1' : '0');
                }, 530);
                updateCursor(input);
            }

            function updateCursor(input) {
                if (!input) return;
                if (_raf) cancelAnimationFrame(_raf);
                _raf = requestAnimationFrame(function() {
                    // reuse measure element to calculate text width without layout thrash
                    _measureEl.textContent = input.value || '';
                    var textW = _measureEl.offsetWidth;

                    var caret = document.getElementById('fakeCaretEl');
                    if (!caret) {
                        caret = document.createElement('span');
                        caret.id = 'fakeCaretEl';
                        caret.style.cssText = 'position:absolute;top:68%;transform:translateY(-50%);width:1.5px;height:18px;background:#fff;pointer-events:none;z-index:5;transition:opacity 0.08s;';
                        var field = input.parentElement;
                        field.style.position = 'relative';
                        field.appendChild(caret);
                    }
                    caret.style.left = (16 + textW) + 'px';
                    caret.style.opacity = '1';
                });
            }

            function hide() {
                kb.classList.remove('custom-kb--fade-in');
                setTimeout(function() {
                    kb.classList.remove('custom-kb--visible');
                }, 200);
                if (window._cursorInterval) { clearInterval(window._cursorInterval); window._cursorInterval = null; }
                var caret = document.getElementById('fakeCaretEl');
                if (caret) caret.remove();
                if (activeInput) {
                    activeInput.classList.remove('daily-pass-page__field-input--active');
                }
                activeInput = null;
            }

            function isKeyboardInput(el) {
                if (!el || !el.matches) return false;
                return el.matches('#freeTrialForm input[type="text"], #freeTrialForm input[type="email"], #freeTrialForm input[type="tel"]');
            }

            // Tap input to show keyboard — use pointerdown for lower latency on touch devices
            var inputs = document.querySelectorAll('#freeTrialForm input[type="text"], #freeTrialForm input[type="email"], #freeTrialForm input[type="tel"]');
            for (var i = 0; i < inputs.length; i++) {
                inputs[i].addEventListener('focus', function(e) {
                    e.target.blur();
                    show(e.target);
                });
                inputs[i].addEventListener('pointerdown', function(e) {
                    e.preventDefault();
                    show(e.target);
                });
                // keep click as fallback
                inputs[i].addEventListener('click', function(e) {
                    show(e.target);
                });
            }

            // Close if tapping outside
            document.addEventListener('pointerdown', function(e) {
                if (!activeInput) return;
                if (kb.contains(e.target)) return;
                var isInput = false;
                for (var i = 0; i < inputs.length; i++) { if (inputs[i] === e.target) { isInput = true; break; } }
                if (!isInput) hide();
            });

            // Key press — use pointerdown to reduce perceived lag on mobile
            kbRows.addEventListener('pointerdown', function(e) {
                e.stopPropagation();
                e.preventDefault();
                var btn = e.target.closest('.custom-kb__key');
                if (!btn || !activeInput) return;
                var key = btn.getAttribute('data-key');

                // Flash feedback
                btn.classList.add('custom-kb__key--pressed');
                setTimeout(function() { btn.classList.remove('custom-kb__key--pressed'); }, 120);

                if (key === 'DONE') { hide(); return; }
                if (key === 'BKSP') { activeInput.value = activeInput.value.slice(0, -1); updateCursor(activeInput); return; }
                if (key === 'SHIFT') { shifted = !shifted; render(); return; }
                if (key === '123') { mode = 'num'; render(); return; }
                if (key === 'ABC') { mode = 'alpha'; shifted = false; render(); return; }
                if (key === 'SPACE') { activeInput.value += ' '; updateCursor(activeInput); return; }

                var char = key;
                if (shifted && (mode === 'alpha' || mode === 'email') && char.length === 1) char = char.toUpperCase();

                // Phone field: restrict to digits only, max 11 chars
                if (activeInput.id === 'phone') {
                    if (char.length === 1) {
                        var isDigit = char >= '0' && char <= '9';
                        if (!isDigit) return;
                        if (activeInput.value.length >= 11) return;
                    }
                }

                activeInput.value += char;
                updateCursor(activeInput);
                if (shifted && (mode === 'alpha' || mode === 'email')) { shifted = false; render(); }
            });
        })();

        // Custom dropdowns
        (function() {
            var selects = document.querySelectorAll('.custom-select');
            for (var i = 0; i < selects.length; i++) {
                (function(sel) {
                    var trigger = sel.querySelector('.custom-select__trigger');
                    var dropdown = sel.querySelector('.custom-select__dropdown');
                    var options = sel.querySelectorAll('.custom-select__option');
                    var targetId = sel.getAttribute('data-target');
                    var hidden = document.getElementById(targetId);

                    trigger.addEventListener('click', function(e) {
                        e.stopPropagation();
                        // Close other dropdowns
                        var all = document.querySelectorAll('.custom-select');
                        for (var j = 0; j < all.length; j++) { if (all[j] !== sel) all[j].classList.remove('custom-select--open'); }
                        sel.classList.toggle('custom-select--open');
                    });

                    for (var o = 0; o < options.length; o++) {
                        options[o].addEventListener('click', function(e) {
                            var val = this.getAttribute('data-value');
                            trigger.textContent = this.textContent;
                            trigger.classList.add('custom-select__trigger--selected');
                            hidden.value = val;
                            sel.classList.remove('custom-select--open');
                            // Flash the selected option
                            this.classList.add('custom-select__option--selected');
                            var that = this;
                            setTimeout(function() { that.classList.remove('custom-select__option--selected'); }, 200);
                        });
                    }
                })(selects[i]);
            }
            // Close on outside click
            document.addEventListener('click', function() {
                var all = document.querySelectorAll('.custom-select');
                for (var i = 0; i < all.length; i++) all[i].classList.remove('custom-select--open');
            });
        })();

        // Default date to today + prevent past dates
        (function() {
            function getToday() {
                var d = new Date();
                return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
            }
            var today = getToday();
            var input = document.getElementById('visitDate');
            input.value = today;
            input.setAttribute('min', today);

            // Make the entire date field tap/click area open the native date picker.
            // NOTE: On iOS Safari the native picker opens when the input is tapped/focused.
            // Calling e.preventDefault() on pointerdown (or trying showPicker() during a
            // touch gesture) blocks that focus and prevents the picker from ever opening.
            // So we only use showPicker() as a progressive enhancement on click for
            // browsers that support it, and let iOS handle the tap natively.
            function bindDatePickerOpen(el) {
                if (!el) return;
                el.addEventListener('click', function() {
                    if (typeof el.showPicker === 'function') {
                        try { el.showPicker(); } catch (err) {}
                    }
                });
            }

            bindDatePickerOpen(input);

            // Date of birth — no default value, cannot be in the future, must be 16+
            var dob = document.getElementById('dob');
            if (dob) {
                function getMaxDob() {
                    var d = new Date();
                    d.setFullYear(d.getFullYear() - 16);
                    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
                }
                dob.setAttribute('max', getMaxDob());
                bindDatePickerOpen(dob);
                dob.addEventListener('change', function() {
                    if (dob.value > getMaxDob()) {
                        dob.value = getMaxDob();
                    }
                    updateMinorGuardian();
                });
            }

            // iPad Safari ignores min — catch it on change
            input.addEventListener('change', function() {
                if (input.value < getToday()) {
                    input.value = getToday();
                }
            });
        })();

        // Show guardian consent checkbox when the user is 16 or 17 years old
        function updateMinorGuardian() {
            var dobEl = document.getElementById('dob');
            var wrap = document.getElementById('minorGuardianWrap');
            var check = document.getElementById('minorGuardian');
            if (!dobEl || !wrap || !check) return;
            var isMinor = false;
            if (dobEl.value) {
                var birth = new Date(dobEl.value + 'T00:00:00');
                if (!isNaN(birth.getTime())) {
                    var now = new Date();
                    var age = now.getFullYear() - birth.getFullYear();
                    var m = now.getMonth() - birth.getMonth();
                    if (m < 0 || (m === 0 && now.getDate() < birth.getDate())) age--;
                    isMinor = (age === 16 || age === 17);
                }
            }
            wrap.style.display = isMinor ? 'flex' : 'none';
            if (!isMinor) check.checked = false;
        }

        // Auto-detect site from URL parameter
        (function() {
            var params = new URLSearchParams(window.location.search);
            var site = params.get('site');
            var validSites = ['Fradley', 'Lichfield', 'Tamworth', 'Burton'];
            if (site) {
                // Case-insensitive match
                for (var i = 0; i < validSites.length; i++) {
                    if (validSites[i].toLowerCase() === site.toLowerCase()) {
                        document.getElementById('site').value = validSites[i];
                        break;
                    }
                }
            }
        })();

        // Phone input: restrict to digits only, max 11 chars
        (function() {
            var phoneInput = document.getElementById('phone');
            if (!phoneInput) return;

            phoneInput.addEventListener('input', function() {
                var val = phoneInput.value;
                var cleaned = '';
                for (var i = 0; i < val.length; i++) {
                    var ch = val[i];
                    if (ch >= '0' && ch <= '9') {
                        cleaned += ch;
                    }
                }
                if (cleaned.length > 11) {
                    cleaned = cleaned.slice(0, 11);
                }
                if (phoneInput.value !== cleaned) {
                    phoneInput.value = cleaned;
                }
            });
        })();

        // Submit flow

        async function doSubmit() {
            var nameVal = document.getElementById("name").value.trim();
            var emailVal = document.getElementById("email").value.trim();
            var phoneVal = document.getElementById("phone").value.trim();
            var marketingChecked = document.getElementById("marketing").checked;

            var siteEl = document.getElementById("site");
            var siteVal = siteEl ? siteEl.value.trim() : "";
            if (!siteVal) {
                var urlParams = new URLSearchParams(window.location.search);
                siteVal = urlParams.get('site') || urlParams.get('=site') || '';
            }
            var visitDateVal = document.getElementById("visitDate").value;
            var dobVal = document.getElementById("dob").value;
            var hearAboutVal = document.getElementById("hearAbout").value;

            // Collect PARQ answers into a readable summary
            var parqVal = (function() {
                var lines = [];
                for (var i = 1; i <= 8; i++) {
                    var group = document.getElementsByName('parq' + i);
                    if (!group.length) continue;
                    var answer = '';
                    for (var g = 0; g < group.length; g++) {
                        if (group[g].checked) { answer = group[g].getAttribute('data-value'); break; }
                    }
                    var qText = '';
                    var answersDiv = group[0].closest ? group[0].closest('.daily-pass-page__answers') : null;
                    if (answersDiv && answersDiv.previousElementSibling) {
                        qText = answersDiv.previousElementSibling.textContent.trim();
                    }
                    lines.push('Q' + i + (qText ? ' (' + qText + ')' : '') + ': ' + (answer || 'Not answered'));
                }
                return lines.join('\n');
            })();

            if (!nameVal) { alert("Please enter your full name."); return; }
            if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) { alert("Please enter a valid email."); return; }

            // Validate UK mobile: must be 11 digits starting with 07
            var phoneClean = phoneVal.replace(/\s+/g, '');
            var phoneRegex = /^07\d{9}$/;
            if (!phoneRegex.test(phoneClean)) {
                alert("Please enter a valid UK mobile number starting with 07 (e.g. 07123 456789).");
                return;
            }
            phoneVal = phoneClean;

            if (!visitDateVal) { alert("Please select your date of visit."); return; }
            var todayStr = new Date().getFullYear() + '-' + String(new Date().getMonth()+1).padStart(2,'0') + '-' + String(new Date().getDate()).padStart(2,'0');
            if (visitDateVal < todayStr) { alert("Please select today or a future date."); return; }
            if (!dobVal) { alert("Please select your date of birth."); return; }
            if (dobVal > todayStr) { alert("Date of birth cannot be in the future."); return; }

            // Validate age 16+
            var dobDate = new Date(dobVal + 'T00:00:00');
            var cutoff = new Date();
            cutoff.setFullYear(cutoff.getFullYear() - 16);
            if (dobDate > cutoff) {
                alert("You must be 16 or older to purchase a day pass.");
                return;
            }

            // 16-17 year olds must confirm they have consent from an adult
            var guardianWrap = document.getElementById("minorGuardianWrap");
            var guardianCheck = document.getElementById("minorGuardian");
            if (guardianWrap && guardianWrap.style.display !== "none" && guardianCheck && !guardianCheck.checked) {
                alert("As you are under 18, please confirm you have consent from a parent or responsible adult.");
                return;
            }

            if (!hearAboutVal) { alert("Please tell us how you heard about us."); return; }

            var submitBtn = document.getElementById("parqContinueBtn") || document.getElementById("dailyPassSubmit");
            submitBtn.disabled = true;
            submitBtn.textContent = "Submitting...";

            var response;
            try {
                var controller = new AbortController();
                var timeout = setTimeout(function() { controller.abort(); }, 30000);
                response = await fetch(
                    "<?php echo function_exists('get_stylesheet_directory_uri') ? get_stylesheet_directory_uri() : ''; ?>/create-contact.php?v=6",
                    {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            firstName: nameVal,
                            email: emailVal,
                            phone: phoneVal,
                            visitDate: visitDateVal,
                            dob: dobVal,
                            hearAbout: hearAboutVal,
                            site: siteVal,
                            marketing: marketingChecked ? "Yes" : "No",
                            guardianConsent: (guardianWrap && guardianWrap.style.display !== "none" && guardianCheck && guardianCheck.checked) ? "Yes" : "",
                            parq: parqVal,
                            signature: "",
                            drink: selectedDrink || ""
                        }),
                        signal: controller.signal
                    }
                );
                clearTimeout(timeout);
            } catch (e) {
                submitBtn.disabled = false;
                submitBtn.textContent = "Complete";
                alert("Something went wrong. Please check your connection and try again.");
                return;
            }

            if (!response.ok) {
                var errData;
                try { errData = await response.json(); } catch (e) { errData = {}; }
                var msg = "Something went wrong. Please try again.";
                if (errData.error === "Invalid email format" || errData.error === "Email domain does not exist") {
                    msg = "Please enter a valid email address.";
                }
                submitBtn.disabled = false;
                submitBtn.textContent = "Complete";
                alert(msg);
                return;
            }

            // Response is OK. We don't need the body — reading it is best-effort only,
            // so a noisy/corrupted 200 (e.g. a stray PHP warning from the signature
            // save) can never abort the confirmation and silently hang the kiosk.
            try { await response.json(); } catch (e) {}

            var form = document.getElementById("freeTrialForm");
            var thankYou = document.getElementById("freeTrialThankYou");
            var subtitle = document.querySelector(".daily-pass-page__subtitle");
            var heading = document.querySelector(".daily-pass-page__heading");
            var parq = document.getElementById("parqStep");

            // Fade out form + title + subtitle + parq step
            form.style.transition = "opacity 0.4s ease";
            subtitle.style.transition = "opacity 0.4s ease";
            heading.style.transition = "opacity 0.4s ease";
            form.style.opacity = "0";
            subtitle.style.opacity = "0";
            heading.style.opacity = "0";
            if (parq) {
                parq.style.transition = "opacity 0.4s ease";
                parq.style.opacity = "0";
            }

            setTimeout(function() {
                form.style.display = "none";
                subtitle.style.display = "none";
                heading.style.display = "none";
                if (parq) parq.style.display = "none";

                // Show selected drink collection notification if a drink was chosen
                var drinkNotice = document.getElementById("drinkNotification");
                var drinkNameEl = document.getElementById("drinkNotificationName");
                var drinkImgEl = document.getElementById("drinkNotificationImg");
                var drinkDescEl = document.getElementById("drinkNotificationDesc");
                var noDrinkNote = document.getElementById("noDrinkNote");

                var DRINK_IMAGES = {
                    "Monster Ultra": "<?php echo $dp_ultra_src; ?>",
                    "Monster Ultra Fiesta": "<?php echo $dp_guva_src; ?>",
                    "Still Spring Water": "<?php echo $dp_water_src; ?>"
                };

                if (selectedDrink && drinkNotice && drinkNameEl) {
                    drinkNameEl.textContent = selectedDrink;
                    if (drinkImgEl && DRINK_IMAGES[selectedDrink]) {
                        drinkImgEl.src = DRINK_IMAGES[selectedDrink];
                        drinkImgEl.alt = selectedDrink;
                        drinkImgEl.style.display = "block";
                    } else if (drinkImgEl) {
                        drinkImgEl.style.display = "none";
                    }
                    if (drinkDescEl) {
                        if (selectedDrink.indexOf("Fiesta") !== -1 || selectedDrink.indexOf("Guava") !== -1 || selectedDrink.indexOf("guva") !== -1) {
                            drinkDescEl.textContent = "Zero Sugar • Mango & Guava • 500ml";
                        } else if (selectedDrink.indexOf("Rosa") !== -1) {
                            drinkDescEl.textContent = "Zero Sugar • Berry Blend • 500ml";
                        } else if (selectedDrink.indexOf("Water") !== -1) {
                            drinkDescEl.textContent = "Still Spring Water • Chilled • 500ml";
                        } else {
                            drinkDescEl.textContent = "Zero Sugar • Crisp Citrus • 500ml";
                        }
                    }
                    drinkNotice.style.display = "flex";
                    if (noDrinkNote) noDrinkNote.style.display = "none";
                } else {
                    if (drinkNotice) drinkNotice.style.display = "none";
                    if (noDrinkNote) noDrinkNote.style.display = "block";
                }

                thankYou.style.display = "block";
                thankYou.style.opacity = "0";
                thankYou.offsetHeight;
                thankYou.style.transition = "opacity 0.4s ease";
                thankYou.style.opacity = "1";
            }, 400);

            function resetForm() {
                // Fade out thank you
                thankYou.style.transition = "opacity 0.4s ease";
                thankYou.style.opacity = "0";

                setTimeout(function() {
                    thankYou.style.display = "none";
                    subtitle.style.display = "";
                    heading.style.display = "";
                    form.style.display = "flex";

                    subtitle.style.opacity = "0";
                    heading.style.opacity = "0";
                    form.style.opacity = "0";
                    form.offsetHeight;

                    subtitle.style.transition = "opacity 0.5s ease";
                    heading.style.transition = "opacity 0.5s ease 0.1s";
                    form.style.transition = "opacity 0.5s ease 0.2s";
                    subtitle.style.opacity = "1";
                    heading.style.opacity = "1";
                    form.style.opacity = "1";

                    // Reset fields
                    document.getElementById("name").value = "";
                    document.getElementById("email").value = "";
                    document.getElementById("phone").value = "";
                    document.getElementById("hearAbout").value = "";
                    document.getElementById("marketing").checked = true;
                    var trigger = document.querySelector("#hearSelect .custom-select__trigger");
                    trigger.textContent = "Select an option";
                    trigger.classList.remove("custom-select__trigger--selected");
                    var d = new Date();
                    document.getElementById("visitDate").value = d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0');
                    document.getElementById("dob").value = "";
                    if (typeof updateMinorGuardian === "function") updateMinorGuardian();

                    // Reset disclaimer agreement & scroll
                    hasScrolledDisclaimer = false;
                    var agreeCheck = document.getElementById("disclaimerAgreeCheckbox");
                    if (agreeCheck) agreeCheck.checked = false;
                    var agreeBtn = document.getElementById("agreeBtn");
                    if (agreeBtn) agreeBtn.disabled = true;
                    var discScroll = document.getElementById("disclaimerScroll");
                    if (discScroll) discScroll.scrollTop = 0;

                    // Reset drink popup state
                    selectedDrink = "";
                    var drinkNotice = document.getElementById("drinkNotification");
                    if (drinkNotice) drinkNotice.style.display = "none";
                    if (typeof closeDrinkPopup === "function") closeDrinkPopup();

                    // Reset PARQ answers to No
                    for (var p = 1; p <= 8; p++) {
                        var grp = document.getElementsByName('parq' + p);
                        for (var g = 0; g < grp.length; g++) {
                            grp[g].checked = (grp[g].getAttribute('data-value') === 'No');
                        }
                    }
                    var parqScroll = document.getElementById("parqScroll");
                    if (parqScroll) parqScroll.scrollTop = 0;

                    var parqBtn = document.getElementById("parqContinueBtn");
                    if (parqBtn) {
                        parqBtn.disabled = false;
                        parqBtn.textContent = "Complete";
                    }

                    var btn = document.getElementById("dailyPassSubmit");
                    btn.disabled = false;
                    btn.textContent = "Continue";
                }, 400);
            }

            var _backBtn = document.getElementById("backToFormBtn");
            if (_backBtn) {
                _backBtn.addEventListener("click", function() {
                    window.location.href = "<?php echo esc_url($dp_back_url); ?>";
                });
            }
        }

        // Attach submit button directly to submit handler
        var _submitBtn = document.getElementById("dailyPassSubmit");

        if (_submitBtn) {
            _submitBtn.addEventListener("click", function() {
                var nameVal = document.getElementById("name").value.trim();
                var emailVal = document.getElementById("email").value.trim();
                var phoneVal = document.getElementById("phone").value.trim();

                if (!nameVal) { alert("Please enter your full name."); return; }
                if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) { alert("Please enter a valid email."); return; }

                var phoneClean = phoneVal.replace(/\s+/g, '');
                if (!/^07\d{9}$/.test(phoneClean)) {
                    alert("Please enter a valid UK mobile number starting with 07 (e.g. 07123 456789).");
                    return;
                }

                // 16-17 year olds must confirm they have consent from an adult
                var guardianWrap = document.getElementById("minorGuardianWrap");
                var guardianCheck = document.getElementById("minorGuardian");
                if (guardianWrap && guardianWrap.style.display !== "none" && guardianCheck && !guardianCheck.checked) {
                    alert("As you are under 18, please confirm you have consent from a parent or responsible adult.");
                    return;
                }

                // Populate user's name into agreement checkbox text
                var namePlaceholder = document.getElementById("disclaimerAgreeName");
                if (namePlaceholder) {
                    namePlaceholder.textContent = nameVal;
                }

                // Reset disclaimer state
                hasScrolledDisclaimer = false;
                var agreeCheck = document.getElementById("disclaimerAgreeCheckbox");
                if (agreeCheck) agreeCheck.checked = false;
                var agreeBtn = document.getElementById("agreeBtn");
                if (agreeBtn) agreeBtn.disabled = true;
                var discScroll = document.getElementById("disclaimerScroll");
                if (discScroll) discScroll.scrollTop = 0;

                var form = document.getElementById("freeTrialForm");
                var disclaimer = document.getElementById("disclaimerStep");
                form.style.transition = "opacity 0.4s ease";
                form.style.opacity = "0";
                setTimeout(function() {
                    form.style.display = "none";
                    disclaimer.style.display = "block";
                    disclaimer.style.opacity = "0";
                    disclaimer.offsetHeight;
                    disclaimer.style.transition = "opacity 0.4s ease";
                    disclaimer.style.opacity = "1";
                    if (typeof updateDisclaimerThumb === "function") updateDisclaimerThumb();
                    checkDisclaimerScroll();
                }, 400);
            });
        }

        // Back button on disclaimer returns to the input fields
        var _disclaimerBack = document.getElementById("disclaimerBackBtn");
        if (_disclaimerBack) {
            _disclaimerBack.addEventListener("click", function() {
                var form = document.getElementById("freeTrialForm");
                var disclaimer = document.getElementById("disclaimerStep");
                disclaimer.style.transition = "opacity 0.4s ease";
                disclaimer.style.opacity = "0";
                setTimeout(function() {
                    disclaimer.style.display = "none";
                    form.style.display = "flex";
                    form.style.opacity = "0";
                    form.offsetHeight;
                    form.style.transition = "opacity 0.4s ease";
                    form.style.opacity = "1";
                }, 400);
            });
        }

        // Reusable custom scrollbar helper
        function setupCustomScrollbar(scrollId, trackId, thumbId, stepId, onScroll) {
            var scrollEl = document.getElementById(scrollId);
            var track = document.getElementById(trackId);
            var thumb = document.getElementById(thumbId);
            if (!scrollEl || !track || !thumb) return function() {};

            function updateThumb() {
                var ch = scrollEl.clientHeight;
                var sh = scrollEl.scrollHeight;
                if (sh <= ch) { track.style.display = "none"; return; }
                track.style.display = "block";
                var trackH = track.clientHeight;
                var thumbH = Math.max(28, (ch / sh) * trackH);
                var maxThumbTop = trackH - thumbH;
                var scrollRatio = (sh - ch) > 0 ? scrollEl.scrollTop / (sh - ch) : 0;
                thumb.style.height = thumbH + "px";
                thumb.style.top = (scrollRatio * maxThumbTop) + "px";
            }

            scrollEl.addEventListener("scroll", function() {
                updateThumb();
                if (onScroll) onScroll();
            });
            window.addEventListener("resize", updateThumb);

            var stepEl = document.getElementById(stepId);
            if (window.MutationObserver && stepEl) {
                new MutationObserver(function() {
                    if (stepEl.style.display !== "none") setTimeout(updateThumb, 50);
                }).observe(stepEl, { attributes: true, attributeFilter: ["style"] });
            }

            var dragging = false, startY = 0, startTop = 0;
            thumb.addEventListener("pointerdown", function(e) {
                dragging = true;
                startY = e.clientY;
                startTop = parseFloat(thumb.style.top) || 0;
                thumb.setPointerCapture(e.pointerId);
                e.preventDefault();
            });
            thumb.addEventListener("pointermove", function(e) {
                if (!dragging) return;
                var trackH = track.clientHeight;
                var thumbH = thumb.offsetHeight;
                var maxThumbTop = trackH - thumbH;
                var newTop = Math.min(maxThumbTop, Math.max(0, startTop + (e.clientY - startY)));
                var ratio = maxThumbTop > 0 ? newTop / maxThumbTop : 0;
                scrollEl.scrollTop = ratio * (scrollEl.scrollHeight - scrollEl.clientHeight);
            });
            thumb.addEventListener("pointerup", function() { dragging = false; });

            setTimeout(updateThumb, 100);
            return updateThumb;
        }

        // Disclaimer scroll tracking and button enable/disable
        var hasScrolledDisclaimer = false;

        function checkDisclaimerScroll() {
            var scrollEl = document.getElementById("disclaimerScroll");
            if (!scrollEl) return;
            var atBottom = (scrollEl.scrollHeight - scrollEl.clientHeight <= 10) ||
                           (scrollEl.scrollTop + scrollEl.clientHeight >= scrollEl.scrollHeight - 30);
            if (atBottom) {
                hasScrolledDisclaimer = true;
            }
            updateAgreeBtn();
        }

        function updateAgreeBtn() {
            var agreeBtn = document.getElementById("agreeBtn");
            var agreeCheck = document.getElementById("disclaimerAgreeCheckbox");
            if (!agreeBtn) return;
            var isChecked = agreeCheck && agreeCheck.checked;
            agreeBtn.disabled = !(hasScrolledDisclaimer && isChecked);
        }

        var _agreeCheck = document.getElementById("disclaimerAgreeCheckbox");
        if (_agreeCheck) {
            _agreeCheck.addEventListener("change", updateAgreeBtn);
        }

        var updateDisclaimerThumb = setupCustomScrollbar(
            "disclaimerScroll",
            "disclaimerScrollbar",
            "disclaimerScrollThumb",
            "disclaimerStep",
            checkDisclaimerScroll
        );

        var updateParqThumb = setupCustomScrollbar(
            "parqScroll",
            "parqScrollbar",
            "parqScrollThumb",
            "parqStep"
        );

        var selectedDrink = "";

        function openDrinkPopup() {
            var popup = document.getElementById("drinkPopup");
            if (!popup) {
                goToParq();
                return;
            }
            popup.style.display = "flex";
            popup.offsetHeight;
            requestAnimationFrame(function() {
                popup.classList.add("is-open");
            });
        }

        function closeDrinkPopup(callback) {
            var popup = document.getElementById("drinkPopup");
            if (!popup) {
                if (callback) callback();
                return;
            }
            popup.classList.remove("is-open");
            setTimeout(function() {
                popup.style.display = "none";
                if (callback) callback();
            }, 350);
        }

        function goToParq() {
            var disclaimer = document.getElementById("disclaimerStep");
            var parq = document.getElementById("parqStep");
            disclaimer.style.transition = "opacity 0.4s ease";
            disclaimer.style.opacity = "0";
            setTimeout(function() {
                disclaimer.style.display = "none";
                parq.style.display = "block";
                parq.style.opacity = "0";
                parq.offsetHeight;
                parq.style.transition = "opacity 0.4s ease";
                parq.style.opacity = "1";
                if (typeof updateParqThumb === "function") updateParqThumb();
            }, 400);
        }

        // I Agree fades out the disclaimer and triggers the drink advert popup
        var _agreeBtn = document.getElementById("agreeBtn");
        if (_agreeBtn) {
            _agreeBtn.addEventListener("click", function() {
                var agreeCheck = document.getElementById("disclaimerAgreeCheckbox");
                if (!hasScrolledDisclaimer || !agreeCheck || !agreeCheck.checked) {
                    alert("Please scroll through the terms and tick the agreement checkbox to continue.");
                    return;
                }
                openDrinkPopup();
            });
        }

        // Drink popup dismiss and selection handlers
        var _drinkClose = document.getElementById("drinkPopupClose");
        var _drinkSkip = document.getElementById("drinkPopupSkip");
        var _drinkBackdrop = document.getElementById("drinkPopupBackdrop");

        function handleDrinkDismiss() {
            closeDrinkPopup(function() {
                goToParq();
            });
        }

        if (_drinkClose) _drinkClose.addEventListener("click", handleDrinkDismiss);
        if (_drinkSkip) _drinkSkip.addEventListener("click", handleDrinkDismiss);
        if (_drinkBackdrop) _drinkBackdrop.addEventListener("click", handleDrinkDismiss);

        var _drinkCards = document.querySelectorAll(".drink-popup__card");
        for (var _dc = 0; _dc < _drinkCards.length; _dc++) {
            _drinkCards[_dc].addEventListener("click", function() {
                selectedDrink = this.getAttribute("data-drink") || "";
                closeDrinkPopup(function() {
                    goToParq();
                });
            });
            _drinkCards[_dc].addEventListener("keydown", function(e) {
                if (e.key === "Enter" || e.key === " ") {
                    e.preventDefault();
                    this.click();
                }
            });
        }

        // PARQ answer boxes — only one can be checked at a time
        var _parqChecks = document.querySelectorAll(".daily-pass-page__answer-check");
        for (var _p = 0; _p < _parqChecks.length; _p++) {
            _parqChecks[_p].addEventListener("change", function() {
                if (this.checked) {
                    var group = document.getElementsByName(this.name);
                    for (var g = 0; g < group.length; g++) {
                        if (group[g] !== this) group[g].checked = false;
                    }
                }
            });
        }

        // Back button on PARQ returns to the disclaimer step
        var _parqBack = document.getElementById("parqBackBtn");
        if (_parqBack) {
            _parqBack.addEventListener("click", function() {
                var disclaimer = document.getElementById("disclaimerStep");
                var parq = document.getElementById("parqStep");
                parq.style.transition = "opacity 0.4s ease";
                parq.style.opacity = "0";
                setTimeout(function() {
                    parq.style.display = "none";
                    disclaimer.style.display = "block";
                    disclaimer.style.opacity = "0";
                    disclaimer.offsetHeight;
                    disclaimer.style.transition = "opacity 0.4s ease";
                    disclaimer.style.opacity = "1";
                    if (typeof updateDisclaimerThumb === "function") updateDisclaimerThumb();
                }, 400);
            });
        }

        // Complete button on PARQ submits the form
        var _parqContinue = document.getElementById("parqContinueBtn");
        if (_parqContinue) {
            _parqContinue.addEventListener("click", function() {
                _parqContinue.disabled = true;
                _parqContinue.textContent = "Submitting...";
                Promise.resolve(doSubmit()).finally(function() {
                    var parq = document.getElementById("parqStep");
                    if (parq && parq.style.display !== "none") {
                        _parqContinue.disabled = false;
                        _parqContinue.textContent = "Complete";
                    }
                });
            });
        }

        window.isSignatureEmpty = function() { return false; };
        window.getSignatureData = function() { return ""; };
        window.clearSignature = function() {};

    </script>

<style>
.daily-pass-page {
    position: relative;
    width: 100%;
    height: 100vh;
    overflow: hidden;
    margin: 0;
    padding: 0;
}
.daily-pass-page::after {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-repeat: repeat;
    pointer-events: none;
    z-index: 99999;
    opacity: 0.9;
}
.daily-pass-page__video {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.daily-pass-page__overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
}
.daily-pass-page__content {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    max-width: 1600px;
    width: 100%;
    height: 100%;
    margin: 0 auto;
    padding: 0 40px;
    box-sizing: border-box;
}
.daily-pass-page__subtitle {
font-family: heading, sans-serif;
    font-size: 16px;
    text-transform: uppercase;
    letter-spacing: 3px;
    color: rgba(255, 255, 255, 0.7);
    margin: 0 0 4px;
    font-weight: bold;
    padding-left: 10px;
    margin-bottom: 10px;
    margin-top: -40px;
}
.daily-pass-page__heading {
    font-family: heading, sans-serif;
    font-size: 6.3vw;
    font-weight: bold;
    text-transform: uppercase;
    color: #ffffffdb;
    margin: 0 0 10px;
}
.daily-pass-page__form-wrapper {
    position: relative;
    background: rgba(255, 255, 255, 0.13);
    border: 1px solid rgba(255, 255, 255, 0.13);
    padding: 24px 30px;
    margin-top: 20px;
    max-width: 700px;
    width: 100%;
    align-self: center;
    box-sizing: border-box;
}
.daily-pass-page__form {
    display: flex;
    flex-direction: column;
    gap: 18px;
    transition: opacity 0.4s ease, visibility 0.4s ease;
}
.daily-pass-page__row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}
.daily-pass-page__form.is-hidden {
    opacity: 0;
    visibility: hidden;
    position: absolute;
}
.daily-pass-page__form input[type="text"],
.daily-pass-page__form input[type="email"],
.daily-pass-page__form input[type="tel"],
.daily-pass-page__form input[type="date"],
.daily-pass-page__sign-field input[type="text"] {
    background: rgba(255, 255, 255, 0.18);
    border: 1px solid rgba(255, 255, 255, 0.13);
    padding: 10px 16px;
    font-family: body, sans-serif;
    font-size: 14px;
    color: #fff;
    outline: none;
    width: 100%;
    box-sizing: border-box;
    caret-color: #fff;
    border-radius: 0;
    -webkit-appearance: none;
    appearance: none;
}
.daily-pass-page__sign-field {
    margin-top: 16px;
}
.daily-pass-page__sign-pad {
    position: relative;
    width: 100%;
}
.daily-pass-page__sign-canvas {
    display: block;
    width: 100%;
    height: 80px;
    background: rgba(255, 255, 255, 0.18);
    border: 1px solid rgba(255, 255, 255, 0.13);
    box-sizing: border-box;
    touch-action: none;
    cursor: crosshair;
    user-select: none;
    -webkit-user-select: none;
    -webkit-touch-callout: none;
}
.daily-pass-page__sign-clear {
    position: absolute;
    top: 8px;
    right: 8px;
    background: rgba(0, 0, 0, 0.35);
    border: 1px solid rgba(255, 255, 255, 0.25);
    color: #fff;
    font-family: heading, sans-serif;
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
    padding: 6px 12px;
    cursor: pointer;
}
.daily-pass-page__form input[type="date"]::-webkit-calendar-picker-indicator {
    opacity: 0;
    position: absolute;
    right: 8px;
    top: 0;
    width: 32px;
    height: 100%;
    cursor: pointer;
}
.daily-pass-page__form input[type="date"]::-webkit-date-and-time-value {
    text-align: left;
}
.daily-pass-page__form input[type="date"] {
    position: relative;
    height: 38px;
    text-align: left;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='3' y='4' width='18' height='18' rx='2' ry='2'/%3E%3Cline x1='16' y1='2' x2='16' y2='6'/%3E%3Cline x1='8' y1='2' x2='8' y2='6'/%3E%3Cline x1='3' y1='10' x2='21' y2='10'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px 16px;
    padding-right: 44px;
}
.daily-pass-page__date-wrap {
    position: relative;
}
.daily-pass-page__date-wrap input[type="date"] {
    position: relative;
    z-index: 1;
}
.daily-pass-page__date-placeholder {
    position: absolute;
    top: 0;
    left: 0;
    padding: 10px 16px;
    font-family: body, sans-serif;
    font-size: 14px;
    color: rgba(255, 255, 255, 0.45);
    pointer-events: none;
    z-index: 2;
}
.daily-pass-page__date-placeholder.is-hidden {
    display: none;
}

/* Custom Select */
.custom-select {
    position: relative;
}
.custom-select__trigger {
    background: rgba(255, 255, 255, 0.18);
    border: 1px solid rgba(255, 255, 255, 0.13);
    padding: 10px 36px 10px 16px;
    font-family: body, sans-serif;
    font-size: 14px;
    color: rgba(255, 255, 255, 0.45);
    cursor: pointer;
    position: relative;
    box-sizing: border-box;
    transition: border-color 0.2s;
}
.custom-select__trigger--selected {
    color: #fff;
}
.custom-select__trigger::after {
    content: '';
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    width: 0;
    height: 0;
    border-left: 5px solid transparent;
    border-right: 5px solid transparent;
    border-top: 5px solid #fff;
    transition: transform 0.2s;
}
.custom-select--open .custom-select__trigger::after {
    transform: translateY(-50%) rotate(180deg);
}
.custom-select--open .custom-select__trigger {
    border-color: rgba(255, 255, 255, 0.3);
}
.custom-select__dropdown {
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    width: 100%;
    background: linear-gradient(135deg, rgba(20, 20, 20, 0.95) 0%, rgba(10, 10, 10, 0.97) 100%);
    backdrop-filter: blur(20px) saturate(180%);
    -webkit-backdrop-filter: blur(20px) saturate(180%);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 10px;
    overflow: hidden;
    z-index: 100;
    opacity: 0;
    transform: translateY(-4px);
    pointer-events: none;
    transition: opacity 0.2s ease, transform 0.2s ease;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
}
.custom-select--open .custom-select__dropdown {
    opacity: 1;
    transform: translateY(0);
    pointer-events: auto;
}
.custom-select__option {
    padding: 10px 16px;
    font-family: body, sans-serif;
    font-size: 14px;
    color: #fff;
    cursor: pointer;
    transition: background 0.15s;
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}
.custom-select__option:last-child {
    border-bottom: none;
}
.custom-select__option:hover {
    background: rgba(255, 255, 255, 0.12);
}
.custom-select__option:active,
.custom-select__option--selected {
    background: rgba(0, 75, 166, 0.6);
}
.daily-pass-page__form input[type="text"]::placeholder,
.daily-pass-page__form input[type="email"]::placeholder,
.daily-pass-page__form input[type="tel"]::placeholder,
.daily-pass-page__form input[type="date"]::placeholder {
    color: rgba(255, 255, 255, 0.5);
}
.daily-pass-page__form button {
    background: #004BA6;
    color: #fff;
    border: none;
    padding: 14px;
    width: 150px;
    font-family: heading, sans-serif;
    font-size: 14px;
    font-weight: bold;
    text-transform: uppercase;
    cursor: pointer;
    margin-top: 10px;
}
.daily-pass-page__field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    position: relative;
}
.daily-pass-page__field label {
    font-family: heading, sans-serif;
    font-size: 13px;
    font-weight: bold;
    color: #fff;
    text-transform: uppercase;
}
.daily-pass-page__checkbox {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #fff;
    font-family: 'Space Mono', monospace;
    font-size: 10px;
    text-transform: uppercase;
    margin-top: -4px;
    margin-bottom: -4px;
}
.daily-pass-page__checkbox input[type="checkbox"] {
    width: 28px;
    height: 28px;
    appearance: none;
    -webkit-appearance: none;
    background: rgba(255, 255, 255, 0.18);
    border: 1px solid rgba(255, 255, 255, 0.13);
    border-radius: 0;
    cursor: pointer;
    position: relative;
}
.daily-pass-page__checkbox input[type="checkbox"]:checked {
    background: #004BA6;
}
.daily-pass-page__checkbox input[type="checkbox"]:checked::after {
    content: '\2713';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #fff;
    font-size: 16px;
    font-weight: bold;
}
.daily-pass-page__thank-you {
    display: none;
    text-align: center;
    padding: 10px 0;
}
.daily-pass-page__thank-you.is-visible {
    display: block;
}
.daily-pass-page__thank-you-badge {
    width: 52px;
    height: 52px;
    margin: 0 auto 14px;
    border: 1px solid rgba(255, 255, 255, 0.35);
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
}
.daily-pass-page__thank-you-title {
    font-family: heading, sans-serif;
    font-size: 24px;
    font-weight: bold;
    text-transform: uppercase;
    color: #fff;
    margin: 0 0 6px;
    letter-spacing: 0.5px;
}
.daily-pass-page__thank-you-subtitle {
    font-family: body, sans-serif;
    font-size: 13px;
    color: rgba(255, 255, 255, 0.7);
    margin: 0 0 20px;
}
.daily-pass-page__learn-more {
    display: inline-block;
    background: #004BA6;
    color: #fff;
    padding: 14px 34px;
    font-family: heading, sans-serif;
    font-size: 14px;
    font-weight: bold;
    text-transform: uppercase;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: background 0.2s ease;
}
.daily-pass-page__learn-more:hover {
    background: #003a80;
}
.daily-pass-page + footer {
    margin-top: 0;
    padding-top: 0;
}

/* Disclaimer step */
.daily-pass-page__disclaimer-hello {
    font-family: heading, sans-serif;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
    color: white;
    text-align: left;
    margin: 0 0 14px;
    font-style: italic;
}
.daily-pass-page__progress {
    display: flex;
    gap: 0;
    margin: 0 0 22px;
}
.daily-pass-page__progress-step {
    flex: 1;
    height: 4px;
    background: rgba(255, 255, 255, 0.18);
    border-radius: 0;
    transition: background 0.3s ease;
}
.daily-pass-page__progress-step.is-active {
    background: #fff;
}
.daily-pass-page__disclaimer-text {
    font-family: body, sans-serif;
    font-size: 13px;
    color: white;
    margin: 0 0 14px;
    line-height: 20px;
    word-spacing: 4px;
}
.daily-pass-page__disclaimer-heading {
    font-family: heading, sans-serif;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
    color: #fff;
    margin: 33px 0 12px;
    font-style: italic;
}
.daily-pass-page__button-row {
    display: flex;
    gap: 12px;
    margin-top: 10px;
}
.daily-pass-page__button-row button {
    background: #004BA6;
    color: #fff;
    border: none;
    padding: 15px;
    width: 100px;
    font-family: heading, sans-serif;
    font-size: 14px;
    font-weight: bold;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.2s ease, opacity 0.2s ease, color 0.2s ease;
}
.daily-pass-page__button-row button:disabled {
    background: rgba(255, 255, 255, 0.18);
    color: rgba(255, 255, 255, 0.35);
    cursor: not-allowed;
    border: 1px solid rgba(255, 255, 255, 0.08);
    pointer-events: none;
}
.daily-pass-page__button-row .daily-pass-page__btn-secondary {
    background: transparent;
    border: 1px solid rgba(255, 255, 255, 0.4);
}

/* Agreement checkbox inside scrollable terms */
.daily-pass-page__agreement-wrap {
    margin-top: 24px;
    padding-top: 18px;
    border-top: 1px solid rgba(255, 255, 255, 0.18);
    padding-bottom: 8px;
}
.daily-pass-page__disclaimer-checkbox {
    font-family: body, sans-serif;
    font-size: 12px;
    line-height: 18px;
    text-transform: none;
    align-items: flex-start;
    margin-top: 0;
    margin-bottom: 0;
    gap: 12px;
    cursor: pointer;
}
.daily-pass-page__disclaimer-checkbox input[type="checkbox"] {
    flex-shrink: 0;
}
.daily-pass-page__disclaimer-checkbox strong {
    color: #fff;
    text-decoration: underline;
}

/* PARQ answer boxes */
.daily-pass-page__answers {
    display: flex;
    gap: 0px;
    margin: 0 0 0px;
}
.daily-pass-page__answer {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    padding: 0px 18px 12px 0;
}
.daily-pass-page__answer .daily-pass-page__disclaimer-text {
    margin: 0;
}
.daily-pass-page__answer-check {
    width: 32px;
    height: 32px;
    appearance: none;
    -webkit-appearance: none;
    background: rgba(255, 255, 255, 0.18);
    border: 1px solid rgba(255, 255, 255, 0.13);
    border-radius: 0;
    cursor: pointer;
    position: relative;
    flex-shrink: 0;
}
.daily-pass-page__answer-check:checked {
    background: #004BA6;
}
.daily-pass-page__answer-check:checked::after {
    content: '\2713';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #fff;
    font-size: 16px;
    font-weight: bold;
}

/* PARQ scroll area */
.daily-pass-page__parq-scroll-wrap {
    position: relative;
    padding-right: 10px;
}
.daily-pass-page__parq-scroll {
    max-height:  320px;
    overflow-y: scroll;
    padding-right: 6px;
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.daily-pass-page__parq-scroll::-webkit-scrollbar {
    width: 0;
    height: 0;
    display: none;
}
/* Custom always-visible scrollbar (iOS Safari ignores native scrollbar styling) */
.daily-pass-page__scrollbar {
    position: absolute;
    top: 50%;
    right: -2px;
    transform: translateY(-50%);
    width: 3px;
    height: 80%;
    background: rgba(255, 255, 255, 0.18);
    border-radius: 4px;
}
.daily-pass-page__scrollbar-thumb {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    min-height: 28px;
    background: #fff;
    border-radius: 4px;
}

/* Drink advert popup modal */
.drink-popup {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 100000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    box-sizing: border-box;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.4s ease, visibility 0.4s ease;
    pointer-events: none;
}
.drink-popup.is-open {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
}
.drink-popup__backdrop {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.4);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    opacity: 0;
    transition: opacity 0.4s ease;
}
.drink-popup.is-open .drink-popup__backdrop {
    opacity: 1;
}
.drink-popup__modal {
    position: relative;
    z-index: 2;
    background: rgba(18, 20, 24, 0.65);
    backdrop-filter: blur(28px) saturate(180%);
    -webkit-backdrop-filter: blur(28px) saturate(180%);
    border: 1px solid rgba(255, 255, 255, 0.22);
    box-shadow:
        0 24px 60px rgba(0, 0, 0, 0.55),
        inset 0 1px 0 rgba(255, 255, 255, 0.22),
        inset 0 -1px 0 rgba(0, 0, 0, 0.3);
    max-width: 780px;
    width: 95%;
    padding: 32px 28px 24px;
    box-sizing: border-box;
    text-align: center;
    border-radius: 0;
    opacity: 0;
    transform: scale(0.97);
    transition: opacity 0.4s ease, transform 0.4s ease;
}
.drink-popup.is-open .drink-popup__modal {
    opacity: 1;
    transform: scale(1);
}
.drink-popup__close {
    position: absolute;
    top: 10px;
    right: 12px;
    background: transparent;
    border: none;
    color: rgba(255, 255, 255, 0.5);
    font-size: 28px;
    line-height: 1;
    cursor: pointer;
    padding: 4px;
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: color 0.2s ease;
}
.drink-popup__close:hover {
    color: #fff;
}
.drink-popup__tag {
    font-family: heading, sans-serif;
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.7);
    margin: 0 0 6px;
}
.drink-popup__heading {
    font-family: heading, sans-serif;
    font-size: 22px;
    font-weight: bold;
    text-transform: uppercase;
    color: #fff;
    margin: 0 0 6px;
    line-height: 28px;
    letter-spacing: 0.5px;
}
.drink-popup__sub {
    font-family: body, sans-serif;
    font-size: 13px;
    color: rgba(255, 255, 255, 0.7);
    margin: 0 0 22px;
    line-height: 18px;
}
.drink-popup__grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 4px;
}
.drink-popup__card {
    background: rgba(255, 255, 255, 0.06);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.16);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12);
    padding: 18px 12px 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    cursor: pointer;
    border-radius: 0;
    transition: background 0.25s ease, border-color 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease;
}
.drink-popup__card:hover,
.drink-popup__card:focus {
    background: rgba(255, 255, 255, 0.12);
    border-color: rgba(255, 255, 255, 0.45);
    transform: translateY(-4px);
    box-shadow:
        0 14px 32px rgba(0, 0, 0, 0.5),
        inset 0 1px 0 rgba(255, 255, 255, 0.25);
    outline: none;
}
.drink-popup__badge {
    display: inline-block;
    font-family: heading, sans-serif;
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.9);
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 3px 8px;
    margin-bottom: 8px;
}
.drink-popup__image-wrap {
    height: 155px;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
    background: radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.06) 0%, transparent 70%);
}
.drink-popup__can-img {
    height: 148px;
    max-height: 148px;
    max-width: 100%;
    width: auto;
    object-fit: contain;
    filter: drop-shadow(0 8px 16px rgba(0, 0, 0, 0.5));
    transition: transform 0.25s ease;
}
.drink-popup__card:hover .drink-popup__can-img {
    transform: scale(1.05);
}
.drink-popup__drink-title {
    font-family: heading, sans-serif;
    font-size: 13px;
    font-weight: bold;
    text-transform: uppercase;
    color: #fff;
    margin: 0 0 3px;
    letter-spacing: 0.5px;
    min-height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}
.drink-popup__drink-desc {
    font-family: body, sans-serif;
    font-size: 11px;
    color: rgba(255, 255, 255, 0.65);
    margin: 0 0 12px;
}
.drink-popup__select-btn {
    background: #ffffff;
    color: #000000;
    border: none;
    padding: 11px 8px;
    font-family: heading, sans-serif;
    font-size: 11.5px;
    font-weight: 900;
    text-transform: uppercase;
    cursor: pointer;
    width: 100%;
    letter-spacing: 0.5px;
    border-radius: 0;
    white-space: nowrap;
    box-sizing: border-box;
    transition: background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    pointer-events: none; /* card handles click */
}
    cursor: pointer;
    width: 100%;
    letter-spacing: 0.8px;
    border-radius: 0;
    transition: background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    pointer-events: none; /* card handles click */
}
.drink-popup__card:hover .drink-popup__select-btn {
    background: #f0f0f0;
    box-shadow: 0 4px 16px rgba(255, 255, 255, 0.25);
}
.drink-popup__skip {
    background: transparent;
    border: none;
    color: rgba(255, 255, 255, 0.45);
    font-family: body, sans-serif;
    font-size: 12px;
    cursor: pointer;
    text-decoration: underline;
    padding: 8px 14px;
    transition: color 0.2s ease;
}
.drink-popup__skip:hover {
    color: rgba(255, 255, 255, 0.8);
}

/* Thank you screen drink redemption card */
.daily-pass-page__redemption-card {
    display: flex;
    align-items: center;
    gap: 18px;
    background: rgba(255, 255, 255, 0.07);
    backdrop-filter: blur(24px) saturate(180%);
    -webkit-backdrop-filter: blur(24px) saturate(180%);
    border: 1px solid rgba(255, 255, 255, 0.22);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.18);
    padding: 16px 20px;
    margin: 0 auto 22px;
    max-width: 480px;
    box-sizing: border-box;
    text-align: left;
}
.daily-pass-page__redemption-img-wrap {
    width: 65px;
    height: 125px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.08) 0%, transparent 70%);
}
.daily-pass-page__redemption-img {
    height: 120px;
    max-height: 120px;
    width: auto;
    object-fit: contain;
    filter: drop-shadow(0 6px 14px rgba(0, 0, 0, 0.5));
}
.daily-pass-page__redemption-details {
    flex: 1;
    min-width: 0;
}
.daily-pass-page__redemption-pill {
    display: inline-block;
    font-family: heading, sans-serif;
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: #fff;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 3px 8px;
    margin-bottom: 6px;
}
.daily-pass-page__redemption-name {
    font-family: heading, sans-serif;
    font-size: 17px;
    font-weight: bold;
    text-transform: uppercase;
    color: #fff;
    margin: 0 0 2px;
    letter-spacing: 0.5px;
}
.daily-pass-page__redemption-desc {
    font-family: body, sans-serif;
    font-size: 11px;
    color: rgba(255, 255, 255, 0.65);
    margin: 0 0 10px;
}
.daily-pass-page__redemption-hint {
    background: rgba(255, 255, 255, 0.05);
    border-left: 2px solid #fff;
    padding: 6px 10px;
    font-family: body, sans-serif;
    font-size: 11px;
    line-height: 15px;
    color: rgba(255, 255, 255, 0.9);
}
.daily-pass-page__no-drink-note {
    font-family: body, sans-serif;
    font-size: 14px;
    color: rgba(255, 255, 255, 0.8);
    margin: 0 auto 24px;
    max-width: 420px;
    line-height: 22px;
}

/*  2000px */
@media (max-width: 2000px) {
    .daily-pass-page__content {
        max-width: 720px;
        align-items: baseline
        margin-top: -30px;
    }
    .daily-pass-page__text {
        margin-top: 0;
    }
    .daily-pass-page__title {
        font-size: 28px;
    }
    .daily-pass-page__heading {
        font-size: 6.5vw;
    }
    .daily-pass-page__form-wrapper {
        padding: 20px 24px;
        margin-top: 0px;
        max-width: 620px;
    }
    .daily-pass-page__form {
        gap: 14px;
    }
    .daily-pass-page__row {
        gap: 14px;
    }
}

/* 768px */
@media (max-width: 768px) {
    .daily-pass-page {
        height: auto;
        padding-top: 160px;
        padding-bottom: 80px;
    }
    .daily-pass-page__content {
               padding: 0 20px;
        width: auto;
        max-width: none;
                             align-items: start;
    }
    .daily-pass-page__content.is-submitted {
        margin-top: -70px;
    }
    .daily-pass-page__heading {
        font-size: 10vw;
    }
    .daily-pass-page__form-wrapper {
        padding: 20px 15px;
        margin-top: 15px;
        max-width: 100%;
    }
    .daily-pass-page__form {
        gap: 14px;
    }
    .daily-pass-page__row {
        grid-template-columns: 1fr;
        gap: 14px;
    }
    .daily-pass-page__checkbox {
               font-size: 11px;
        margin-top: -4px;
        margin-bottom: -4px;
    }
}

/* 500px */
@media (max-width: 500px) {
    .daily-pass-page__title {
        font-size: 18px;
        margin-bottom: 10px;
    }
    .daily-pass-page__heading {
        font-size: 8vw;
    }
    .drink-popup__modal {
        padding: 24px 16px 18px;
        max-height: 90vh;
        overflow-y: auto;
    }
    .drink-popup__heading {
        font-size: 18px;
        line-height: 22px;
    }
    .drink-popup__grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    .drink-popup__card {
        flex-direction: row;
        gap: 14px;
        padding: 12px 14px;
        text-align: left;
    }
    .drink-popup__image-wrap {
        width: 50px;
        height: 95px;
        margin-bottom: 0;
        flex-shrink: 0;
    }
    .drink-popup__can-img {
        height: 90px;
        max-height: 90px;
    }
    .drink-popup__drink-title {
        font-size: 13px;
    }
    .drink-popup__select-btn {
        padding: 8px 12px;
        font-size: 11px;
    }
    .daily-pass-page__redemption-card {
        padding: 14px 14px;
        gap: 12px;
    }
    .daily-pass-page__redemption-img-wrap {
        width: 50px;
        height: 100px;
    }
    .daily-pass-page__redemption-img {
        height: 95px;
        max-height: 95px;
    }
    .daily-pass-page__redemption-name {
        font-size: 15px;
    }
}
/* Custom Keyboard */
.custom-kb {
    position: absolute;
    display: none;
    background: linear-gradient(135deg, rgba(20, 20, 20, 0.92) 0%, rgba(10, 10, 10, 0.95) 100%);
    backdrop-filter: blur(20px) saturate(180%);
    -webkit-backdrop-filter: blur(20px) saturate(180%);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 14px;
    padding: 10px;
    box-sizing: border-box;
    z-index: 100001;
    box-shadow:
        0 8px 32px rgba(0, 0, 0, 0.6),
        inset 0 1px 0 rgba(255, 255, 255, 255, 0.06),
        inset 0 -1px 0 rgba(0, 0, 0, 0.3);
    touch-action: manipulation;
    opacity: 0;
    transform: translateY(6px);
    transition: opacity 0.2s ease, transform 0.2s ease;
}
.custom-kb--visible {
    display: block;
}
.custom-kb--fade-in {
    opacity: 1;
    transform: translateY(0);
}
.custom-kb__rows {
    display: flex;
    flex-direction: column;
    gap: 5px;
}
.custom-kb__row {
    display: flex;
    justify-content: center;
    gap: 4px;
}
.custom-kb__key {
    min-width: 44px;
    height: 50px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 8px;
    color: #fff;
    font-size: 20px;
    font-family: -apple-system, sans-serif;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 8px;
    -webkit-tap-highlight-color: transparent;
    transition: background 0.15s ease, transform 0.1s ease, box-shadow 0.15s ease;
    touch-action: manipulation;
    user-select: none;
    -webkit-user-select: none;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    flex: 1;
}
.custom-kb__key:hover {
    background: rgba(255, 255, 255, 0.18);
}
.custom-kb__key--pressed {
    background: rgba(255, 255, 255, 0.45) !important;
    transform: scale(0.93) !important;
    box-shadow: 0 0 12px rgba(255, 255, 255, 0.2), inset 0 0 6px rgba(255, 255, 255, 0.1) !important;
}
.custom-kb__key:active {
    background: rgba(255, 255, 255, 0.35);
    transform: scale(0.93);
}
.custom-kb__key--space {
    flex: 1;
    max-width: 180px;
    font-size: 14px;
}
.custom-kb__key--fn {
    min-width: 54px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.06);
    font-size: 16px;
}
.custom-kb__key--fn:hover {
    background: rgba(255, 255, 255, 0.15);
}
.custom-kb__key--wide {
    min-width: 52px;
    font-size: 14px;
}
.custom-kb__key--done {
    min-width: 44px;
    background: rgba(0, 75, 166, 0.8);
    border: 1px solid rgba(0, 100, 220, 0.4);
    font-size: 16px;
    box-shadow: 0 2px 8px rgba(0, 75, 166, 0.3);
}
.custom-kb__key--done:hover {
    background: rgba(0, 96, 212, 0.9);
}
.custom-kb__key--done.custom-kb__key--pressed {
    background: rgba(0, 130, 255, 0.9) !important;
    box-shadow: 0 0 16px rgba(0, 100, 220, 0.5), inset 0 0 6px rgba(255, 255, 255, 0.1) !important;
}
.custom-kb__key--done-full {
    flex: 1;
    width: 100%;
}
.custom-kb__key--active {
    background: #004BA6;
}


/* Chevron back button */
.daily-pass-page__back-button {
    position: absolute;
    top: 26px;
    left: 26px;
    z-index: 2;
    width: 46px;
    height: 46px;
    border-radius: 50%;
    border: 2px solid rgba(255, 255, 255, 0.9);
    background: rgba(255, 255, 255, 0.08);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    font-size: 26px;
    line-height: 1;
    font-weight: 700;
    backdrop-filter: blur(6px);
}

.daily-pass-page .daily-pass-page__back-button:before {
content: '\2039';
    display: block;
    color: #ffffff;
    font-size: 54px;
    line-height: 1;
    transform: translateX(-1px);
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 20px;
}



</style>

<?php if(function_exists('wp_footer')) wp_footer(); ?>
</body>
</html>