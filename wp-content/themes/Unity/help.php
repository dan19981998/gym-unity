<?php /* Template Name: Help */

$contact_success = false;
$contact_error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_nonce'])) {
    if (wp_verify_nonce($_POST['contact_nonce'], 'unity_contact_form')) {
        $allowed_sites = ['Burton', 'Fradley', 'Lichfield', 'Tamworth', 'General Enquiry'];
        $allowed_reasons = ['General enquiry', 'Membership question', 'Cancel my membership', 'Pause or freeze my membership', 'Billing issue', 'Other'];
        $allowed_cancellation_reasons = [
            'Cost / can no longer afford it',
            'Found a cheaper gym',
            'Found a better gym elsewhere',
            'Not using it enough',
            'Lost motivation',
            'Moving away',
            'Injury or health reasons',
            'Equipment issues',
            'Cleanliness or maintenance',
            'Too busy / overcrowded',
            'Personal reasons',
            'Prefer not to say',
        ];
        $name = sanitize_text_field($_POST['contact_name'] ?? '');
        $email = sanitize_email($_POST['contact_email'] ?? '');
        $subject = sanitize_text_field($_POST['contact_subject'] ?? '');
        $reason = sanitize_text_field($_POST['contact_reason'] ?? '');
        $cancellation_reason = sanitize_text_field($_POST['contact_cancellation_reason'] ?? '');
        $message = sanitize_textarea_field($_POST['contact_message'] ?? '');

        $is_cancel_request = ($reason === 'Cancel my membership');
        if ($is_cancel_request && !in_array($cancellation_reason, $allowed_cancellation_reasons, true)) {
            $contact_error = true;
        }

        if ($name && is_email($email) && $message && in_array($subject, $allowed_sites, true) && in_array($reason, $allowed_reasons, true) && !$contact_error) {
            $to = ['contact@gymunity.co.uk', 'dan.white@tdmhq.com'];
            $email_subject = 'Help Enquiry: ' . $subject . ' | ' . $reason;
            $body = "Name: {$name}\nEmail: {$email}\nSite: {$subject}\nReason: {$reason}\n";
            if ($is_cancel_request) {
                $body .= "Cancellation reason: {$cancellation_reason}\n";
            }
            $body .= "\nMessage:\n{$message}";
            $headers = [
                'Content-Type: text/plain; charset=UTF-8',
                'Reply-To: ' . $name . ' <' . $email . '>',
            ];

            if (wp_mail($to, $email_subject, $body, $headers)) {
                $contact_success = true;
            } else {
                $contact_error = true;
            }

            // ── WhatsApp group notification via WHAPI (gate.whapi.cloud) ──
            // Reuses the same bot token already configured for the tour form.
            $whapiToken   = defined('GU_WHAPI_TOKEN') ? GU_WHAPI_TOKEN : '';
            $whapiGroupId = defined('GU_CONTACT_WHAPI_GROUP_ID')
                ? GU_CONTACT_WHAPI_GROUP_ID
                : '120363412929627844@g.us';

            if ($whapiToken && $whapiGroupId) {
                $waMessage = "*Contact form*\n" .
                    "Name: {$name}\n" .
                    "Email: {$email}\n" .
                    "Site: {$subject}\n" .
                    "Reason: {$reason}\n";
                if ($is_cancel_request) {
                    $waMessage .= "Cancellation reason: {$cancellation_reason}\n";
                }
                $waMessage .= "Message: {$message}";

                $wch = curl_init('https://gate.whapi.cloud/messages/text');
                curl_setopt_array($wch, [
                    CURLOPT_POST => true,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 15,
                    CURLOPT_HTTPHEADER => [
                        'Authorization: Bearer ' . $whapiToken,
                        'Content-Type: application/json',
                    ],
                    CURLOPT_POSTFIELDS => json_encode([
                        'to'   => $whapiGroupId,
                        'body' => $waMessage,
                    ]),
                ]);
                curl_exec($wch);
                curl_close($wch);
            }
        } else {
            $contact_error = true;
        }
    } else {
        $contact_error = true;
    }
}

get_header();
?>

<main class="membership-page help-page">
    <?php set_query_var('hero_title', 'Help Area'); ?>
    <?php set_query_var('hero_pretitle', 'Have a question?'); ?>
    <?php set_query_var('hero_image', '/assets/images/helphero.jpg'); ?>
    <?php set_query_var('hero_hide_buttons', true); ?>
    <?php get_template_part('templates/hero') ?>

    <?php
    $faq_categories = [
        ['id' => 'membership', 'label' => 'Membership & Pricing', 'questions' => [
            ['q' => 'How much does a Gym Unity membership cost?', 'a' => 'Our memberships start from just £25 per month with our 12-month saver plan. We also offer a 6-month option at £27 per month and a flexible rolling plan at £31 per month.'],
            ['q' => 'What\'s included in my membership?', 'a' => 'All memberships include:<br>• Access to all 4 Gym Unity locations<br>• 24/7 gym access<br>• Full use of equipment and training areas<br><br>You also have the option to add group fitness classes if you want to level up your training.'],
            ['q' => 'Do you offer day passes or short-term access?', 'a' => 'Yes, if you want to try the gym before committing:<br>• Day pass: £6<br>• Week pass: £17<br>• Month pass: £35<br><br>All passes give access to all locations and facilities.'],
            ['q' => 'Which membership option is the best value?', 'a' => 'The 12-month saver plan (£25/month) offers the best value if you\'re serious about training consistently. If you want flexibility, the rolling monthly plan is a great option.'],
        ]],
        ['id' => 'locations', 'label' => 'Locations & Access', 'questions' => [
            ['q' => 'Can I use multiple Gym Unity locations with one membership?', 'a' => 'Yes, your membership gives you full access to all 4 locations: Lichfield, Tamworth, Burton, and Fradley. Train wherever suits your schedule.'],
            ['q' => 'Are all gyms open 24/7?', 'a' => 'Yes, all Gym Unity locations offer 24/7 access, so you can train early morning, late at night, or whenever it fits your routine.'],
            ['q' => 'Do all gyms have changing rooms and showers?', 'a' => 'Most locations have full changing and shower facilities.<br><br>Please note: Burton currently does not have shower facilities.'],
            ['q' => 'Which Gym Unity location is best for me?', 'a' => 'Each gym has its own strengths:<br>• <strong>Lichfield:</strong> Full setup with premium equipment, classes, and personal training<br>• <strong>Fradley:</strong> Cardio-focused with boxing and group sessions<br>• <strong>Tamworth:</strong> Strong community feel with advanced strength areas<br>• <strong>Burton:</strong> Strength and functional training focused'],
        ]],
        ['id' => 'equipment', 'label' => 'Equipment, Classes & Facilities', 'questions' => [
            ['q' => 'What equipment does Gym Unity offer?', 'a' => 'We use top-tier equipment from brands like Hammer Strength, Life Fitness, and Nautilus. Across our gyms, you\'ll find:<br>• Free weights & lifting platforms<br>• Resistance machines<br>• Cardio zones<br>• Functional training spaces'],
            ['q' => 'Do you offer fitness classes?', 'a' => 'Yes, we run a wide range of group fitness classes, including HIIT, strength, cardio, and conditioning sessions. These are designed to keep you motivated and progressing.'],
            ['q' => 'Is Gym Unity suitable for beginners?', 'a' => 'Absolutely. Whether you\'re brand new or experienced, our gyms are designed to support all levels. We also have personal trainers available to guide you and build a structured plan.'],
            ['q' => 'What makes Gym Unity different from other gyms?', 'a' => 'We focus on three things:<br>• High-quality equipment across all locations<br>• Flexible access (24/7 + multi-gym use)<br>• A supportive, motivating environment that helps you stay consistent and see results'],
        ]],
    ];
    ?>

    <section class="faq-section">
        <div class="faq-section__inner">
            <aside class="faq-sidebar">
                <h2 class="faq-sidebar__title">FAQ's</h2>
                <nav class="faq-sidebar__nav">
                    <?php foreach ($faq_categories as $cat) : ?>
                        <a href="#faq-<?php echo esc_attr($cat['id']); ?>" class="faq-sidebar__link"><?php echo esc_html($cat['label']); ?></a>
                    <?php endforeach; ?>
                </nav>
            </aside>
            <div class="faq-list">
                <?php foreach ($faq_categories as $cat) : ?>
                    <div class="faq-list__group" id="faq-<?php echo esc_attr($cat['id']); ?>">
                        <h3 class="faq-list__category"><?php echo esc_html($cat['label']); ?></h3>
                        <?php foreach ($cat['questions'] as $item) : ?>
                            <details class="faq-item">
                                <summary class="faq-item__question"><?php echo esc_html($item['q']); ?></summary>
                                <p class="faq-item__answer"><?php echo wp_kses($item['a'], ['br' => [], 'strong' => []]); ?></p>
                            </details>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="contact-form-section" id="contact">
        <div class="contact-form-section__header">
            <h2 class="contact-form-section__title">Get in Touch</h2>
            <p class="contact-form-section__subtitle">Can't find what you're looking for? Send us a message and we'll get back to you.</p>
        </div>
        <div class="contact-form-section__inner">
            <form class="contact-form" action="" method="POST">
                <?php wp_nonce_field('unity_contact_form', 'contact_nonce'); ?>
                <?php if ($contact_success) : ?>
                    <div class="contact-form__message contact-form__message--success">Thanks! Your message has been sent. We'll get back to you soon.</div>
                <?php elseif ($contact_error) : ?>
                    <div class="contact-form__message contact-form__message--error">Something went wrong. Please check your details and try again.</div>
                <?php endif; ?>
                <div class="contact-form__row">
                    <div class="contact-form__field">
                        <label for="contact-name">Name</label>
                        <input type="text" id="contact-name" name="contact_name" placeholder="Your name" required>
                    </div>
                    <div class="contact-form__field">
                        <label for="contact-email">Email</label>
                        <input type="email" id="contact-email" name="contact_email" placeholder="Your email" required>
                    </div>
                </div>
                <div class="contact-form__row">
                    <div class="contact-form__field">
                        <label for="contact-subject">Site</label>
                        <select id="contact-subject" name="contact_subject" required>
                            <option value="" disabled selected>Select a site</option>
                            <option value="Burton">Burton</option>
                            <option value="Fradley">Fradley</option>
                            <option value="Lichfield">Lichfield</option>
                            <option value="Tamworth">Tamworth</option>
                            <option value="General Enquiry">General Enquiry</option>
                        </select>
                    </div>
                    <div class="contact-form__field">
                        <label for="contact-reason">What do you need help with?</label>
                        <select id="contact-reason" name="contact_reason" required>
                            <option value="" disabled selected>Select a reason</option>
                            <option value="General enquiry">General enquiry</option>
                            <option value="Membership question">Membership question</option>
                            <option value="Cancel my membership">Cancel my membership</option>
                            <option value="Pause or freeze my membership">Pause or freeze my membership</option>
                            <option value="Billing issue">Billing issue</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="contact-form__field contact-form__field--nested" id="contact-cancellation-row" style="display: none;">
                    <label for="contact-cancellation-reason">Why are you cancelling?</label>
                    <select id="contact-cancellation-reason" name="contact_cancellation_reason">
                        <option value="" selected>Select a reason</option>
                        <option value="Cost / can no longer afford it">Cost / can no longer afford it</option>
                        <option value="Found a cheaper gym">Found a cheaper gym</option>
                        <option value="Found a better gym elsewhere">Found a better gym elsewhere</option>
                        <option value="Not using it enough">Not using it enough</option>
                        <option value="Lost motivation">Lost motivation</option>
                        <option value="Moving away">Moving away</option>
                        <option value="Injury or health reasons">Injury or health reasons</option>
                        <option value="Equipment issues">Equipment issues</option>
                        <option value="Cleanliness or maintenance">Cleanliness or maintenance</option>
                        <option value="Too busy / overcrowded">Too busy / overcrowded</option>
                        <option value="Personal reasons">Personal reasons</option>
                        <option value="Prefer not to say">Prefer not to say</option>
                    </select>
                </div>
                <div class="contact-form__field">
                    <label for="contact-message">Message</label>
                    <textarea id="contact-message" name="contact_message" rows="10" placeholder="How can we help?" required></textarea>
                </div>
                <button type="submit" class="sweep-btn contact-form__submit"><span>Send Message</span></button>
            </form>
            <div class="contact-form-section__image">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/contactimage.jpg" alt="Contact Unity Gym">
            </div>
        </div>
    </section>

    <script>
    (function() {
        const groups = document.querySelectorAll('.faq-list__group');
        const links = document.querySelectorAll('.faq-sidebar__link');
        const contactForm = document.querySelector('.contact-form');
        const reasonSelect = document.getElementById('contact-reason');
        const cancellationRow = document.getElementById('contact-cancellation-row');
        const cancellationSelect = document.getElementById('contact-cancellation-reason');

        function toggleCancellationField() {
            if (!reasonSelect || !cancellationRow || !cancellationSelect) return;

            const showCancellation = reasonSelect.value === 'Cancel my membership';
            cancellationRow.style.display = showCancellation ? 'flex' : 'none';
            cancellationSelect.required = showCancellation;

            if (!showCancellation) {
                cancellationSelect.value = '';
            }
        }

        if (reasonSelect) {
            reasonSelect.addEventListener('change', toggleCancellationField);
            toggleCancellationField();
        }

        if (groups.length && links.length) {
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        links.forEach(function(l) { l.classList.remove('is-active'); });
                        const active = document.querySelector('.faq-sidebar__link[href="#' + entry.target.id + '"]');
                        if (active) active.classList.add('is-active');
                    }
                });
            }, { rootMargin: '-20% 0px -60% 0px' });

            groups.forEach(function(g) { observer.observe(g); });
            if (links[0]) links[0].classList.add('is-active');

            document.querySelectorAll('.faq-item').forEach(function(item) {
                item.addEventListener('toggle', function() {
                    if (item.open) {
                        document.querySelectorAll('.faq-item').forEach(function(other) {
                            if (other !== item) other.removeAttribute('open');
                        });
                    }
                });
            });
        }

        if (contactForm) {
            contactForm.addEventListener('submit', function(event) {
                const submitButton = contactForm.querySelector('.contact-form__submit');

                if (contactForm.dataset.submitting === 'true') {
                    event.preventDefault();
                    return;
                }

                contactForm.dataset.submitting = 'true';

                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.setAttribute('aria-disabled', 'true');

                    const label = submitButton.querySelector('span');
                    if (label) {
                        label.textContent = 'Sending...';
                    }
                }
            });
        }
    })();
    </script>
</main>

<?php get_footer(); ?>