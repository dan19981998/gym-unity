<?php $single_gym = get_query_var('single_gym', ''); ?>
<div class="map-container" <?php if ($single_gym) echo 'data-single-gym="' . esc_attr($single_gym) . '"'; ?>>
    <div class="map-ui">
        <?php if ($single_gym) : ?>
            <h2 class="membership-title">About the <?php echo esc_html($single_gym); ?> Club</h2>
            <div class="gym-result gym-result--static">
                <form class="map-search-form" novalidate>
                    <div class="input-wrap">
                        <span class="input-icon input-icon--location" aria-hidden="true">
                            <svg viewBox="0 0 24 24" focusable="false">
                                <path d="M11 2a1 1 0 0 1 2 0v2.06a8.002 8.002 0 0 1 6.94 6.94H22a1 1 0 1 1 0 2h-2.06a8.002 8.002 0 0 1-6.94 6.94V22a1 1 0 1 1-2 0v-2.06a8.002 8.002 0 0 1-6.94-6.94H2a1 1 0 1 1 0-2h2.06A8.002 8.002 0 0 1 11 4.06V2Zm1 4a6 6 0 1 0 0 12 6 6 0 0 0 0-12Zm0 3a1 1 0 0 1 1 1v1h1a1 1 0 1 1 0 2h-1v1a1 1 0 1 1-2 0v-1h-1a1 1 0 1 1 0-2h1v-1a1 1 0 0 1 1-1Z" />
                            </svg>
                        </span>
                        <input type="text" id="location-input" name="location-search" placeholder="Enter your postcode for directions" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" data-lpignore="true" data-1p-ignore="true" data-protonpass-ignore="true" data-bwignore="true">
                        <button type="submit" id="find-gym" class="map-search-button" aria-label="Get directions">
                            <svg viewBox="0 0 24 24" focusable="false">
                                <path d="M10.5 3a7.5 7.5 0 0 1 5.93 12.09l4.24 4.23a1 1 0 0 1-1.42 1.42L15 16.5A7.5 7.5 0 1 1 10.5 3Zm0 2a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11Z" />
                            </svg>
                        </button>
                    </div>
                </form>
                <div class="gym-meta" hidden>
                    <span class="gym-meta__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path d="M21 4.5a1 1 0 0 0-1.32-.95l-15 5.5a1 1 0 0 0 .08 1.91l5.84 1.75 1.76 5.84A1 1 0 0 0 13.3 19a.99.99 0 0 0 .88-.52l6.5-13A1 1 0 0 0 21 4.5Zm-7.22 10.57-1.23-4.08a1 1 0 0 0-.67-.67L7.8 9.09l9.62-3.53-3.64 9.51Z" />
                        </svg>
                    </span>
                    <span id="result"></span>
                </div>
                <div class="btn-row" hidden>
                    <a id="directions-btn" href="#" target="_blank" rel="noopener noreferrer" class="btn-primary">Get Directions</a>
                </div>

                <div class="gym-opening-hours">
                    <h5>Opening Times</h5>
                    <ul>
                        <li><span>Monday</span><span>24 Hours</span></li>
                        <li><span>Tuesday</span><span>24 Hours</span></li>
                        <li><span>Wednesday</span><span>24 Hours</span></li>
                        <li><span>Thursday</span><span>24 Hours</span></li>
                        <li><span>Friday</span><span>24 Hours</span></li>
                        <li><span>Saturday</span><span>24 Hours</span></li>
                        <li><span>Sunday</span><span>24 Hours</span></li>
                    </ul>
                </div>

                <div class="gym-contact">
                    <h5>Contact</h5>
                     <p class="gym-address"></p>
                     <div class="contact-info">
                    <p class="gym-contact__email"></p>
                    <p class="gym-contact__phone"></p>
                    <p class="gym-contact__tour"><a href="#" class="request-tour-btn">Request a tour &rarr;</a></p>
                     </div>
                </div>
            </div>
        <?php else : ?>
        <h3 data-fade-in="0">Find your nearest club</h3>
        <form class="map-search-form" novalidate>
            <div class="input-wrap">
                <span class="input-icon input-icon--location" aria-hidden="true">
                    <svg viewBox="0 0 24 24" focusable="false">
                        <path d="M11 2a1 1 0 0 1 2 0v2.06a8.002 8.002 0 0 1 6.94 6.94H22a1 1 0 1 1 0 2h-2.06a8.002 8.002 0 0 1-6.94 6.94V22a1 1 0 1 1-2 0v-2.06a8.002 8.002 0 0 1-6.94-6.94H2a1 1 0 1 1 0-2h2.06A8.002 8.002 0 0 1 11 4.06V2Zm1 4a6 6 0 1 0 0 12 6 6 0 0 0 0-12Zm0 3a1 1 0 0 1 1 1v1h1a1 1 0 1 1 0 2h-1v1a1 1 0 1 1-2 0v-1h-1a1 1 0 1 1 0-2h1v-1a1 1 0 0 1 1-1Z" />
                    </svg>
                </span>
                <input type="text" id="location-input" name="location-search" placeholder="Enter your postcode or location" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" data-lpignore="true" data-1p-ignore="true" data-protonpass-ignore="true" data-bwignore="true">
                <button type="submit" id="find-gym" class="map-search-button" aria-label="Search for nearest club">
                    <svg viewBox="0 0 24 24" focusable="false">
                        <path d="M10.5 3a7.5 7.5 0 0 1 5.93 12.09l4.24 4.23a1 1 0 0 1-1.42 1.42L15 16.5A7.5 7.5 0 1 1 10.5 3Zm0 2a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11Z" />
                    </svg>
                </button>
            </div>
        </form>
        <div class="gym-result" hidden>
            <p class="gym-result__subtitle">Your home gym</p>
            <div class="gym-image-frame">
                <img id="gym-image" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/Tamworth.jpg" alt="Tamworth club exterior" />
            </div>
            <h4 class="gym-title">Tamworth</h4>
            <p class="gym-address">Unit J, Riverside Industrial Estate, Fazeley, Tamworth B78 3RW</p>
            <div class="gym-meta">
                <span class="gym-meta__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" focusable="false">
                        <path d="M21 4.5a1 1 0 0 0-1.32-.95l-15 5.5a1 1 0 0 0 .08 1.91l5.84 1.75 1.76 5.84A1 1 0 0 0 13.3 19a.99.99 0 0 0 .88-.52l6.5-13A1 1 0 0 0 21 4.5Zm-7.22 10.57-1.23-4.08a1 1 0 0 0-.67-.67L7.8 9.09l9.62-3.53-3.64 9.51Z" />
                    </svg>
                </span>
                <span id="result">15 min drive</span>
            </div>
            <div class="btn-row">
                <a href="#" id="explore-btn" class="btn-outline is-disabled" aria-disabled="true">Explore Club</a>
                <a id="directions-btn" href="https://www.google.com/maps/dir/?api=1&destination=Gym%20Unity%20Tamworth%2C%20Unit%20J%2C%20Riverside%20Industrial%20Estate%2C%20Fazeley%2C%20Tamworth%20B78%203RW&travelmode=driving" target="_blank" rel="noopener noreferrer" class="btn-primary">Get Directions</a>
            </div>
        </div>
        <?php if (is_page_template('locations.php')) : ?>
        <section class="allclubs allclubs--map-result" hidden>
            <h3 class="allclubs__heading" style="margin-bottom:20px;">Explore our other clubs</h3>
            <div class="allclubs__row"></div>
        </section>
        <?php endif; ?>
        <?php endif; ?>
    </div>
    <div id="map" data-fade-in="200" aria-label="Map of Gym Unity clubs"></div>
</div>