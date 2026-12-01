<?php /* Template Name: Feedback */
add_filter('body_class', function ($classes) {
	$classes[] = 'feedback-page-view';
	return $classes;
});
get_header(); ?>

<main class="feedback-page">
	<section class="feedback-card-wrap">
		<div class="feedback-card">
			<div class="feedback-card__intro">
				<h1>GYM FEEDBACK</h1>
				<p>Choose the site and send a short note to the team.</p>
			</div>

			<form class="feedback-form" id="feedbackForm" novalidate>
				<div class="feedback-form__field">
					<label for="feedbackSite">Which site is this for?</label>
					<div class="feedback-dropdown" id="feedbackDropdown">
						<button type="button" class="feedback-dropdown__trigger" id="feedbackSiteTrigger" aria-haspopup="listbox" aria-expanded="false">
							<span class="feedback-dropdown__trigger-text">Choose site</span>
							<span class="feedback-dropdown__chevron" aria-hidden="true"></span>
						</button>
						<div class="feedback-dropdown__menu" id="feedbackSiteMenu" role="listbox" hidden>
							<button type="button" class="feedback-dropdown__option" data-site="Lichfield" role="option">Lichfield</button>
							<button type="button" class="feedback-dropdown__option" data-site="Tamworth" role="option">Tamworth</button>
							<button type="button" class="feedback-dropdown__option" data-site="Burton" role="option">Burton</button>
							<button type="button" class="feedback-dropdown__option" data-site="Fradley" role="option">Fradley</button>
						</div>
						<input type="hidden" id="feedbackSite" name="site" value="">
					</div>
				</div>

				<div class="feedback-form__field">
					<label for="feedbackMessage">Your feedback</label>
					<textarea id="feedbackMessage" name="message" rows="6" required></textarea>
				</div>

				<div class="feedback-form__status" id="feedbackStatus" aria-live="polite"></div>
				<button type="submit" class="feedback-form__submit" id="feedbackSubmit">Send feedback</button>
			</form>
		</div>
	</section>
</main>

<style>
.feedback-page {
	background: #f4f1ea;
	font-family: 'body', sans-serif;
}

.feedback-page-view .site-header {
	background: #004ba6;
}

.feedback-page-view .primary-nav {
	background: #004ba6;
}

.feedback-page-view .site-header .site-logo img {
	filter: brightness(0) invert(1);
}

.feedback-page-view .primary-nav ul li a,
.feedback-page-view .primary-nav ul li a:hover,
.feedback-page-view .primary-nav ul .current-menu-item > a,
.feedback-page-view .primary-nav ul .current_page_item > a,
.feedback-page-view .primary-nav ul .current-menu-ancestor > a {
	color: #fff;
}

.feedback-page,
.feedback-page * ,
.feedback-page *::before,
.feedback-page *::after {
	box-sizing: border-box;
}

.feedback-card-wrap {
	padding: 18px 16px 24px;
}

.feedback-card {
	max-width: 560px;
	margin: 0 auto;
	background: #fff;
	border-radius: 0;
	border: 1px solid rgba(14, 27, 45, 0.08);
	box-shadow: 0 10px 30px rgba(4, 17, 34, 0.08);
	padding: 22px 16px 18px;
}

.feedback-card__intro {
	margin-bottom: 12px;
}

.feedback-card__intro h1 {
	margin: 0 0 10px;
	font-family: 'heading', sans-serif;
	font-size: 28px;
	line-height: 1;
	text-transform: uppercase;
	color: #111;
}

.feedback-card__intro p {
	margin: 0;
	color: #51555e;
	font-size: 15px;
	line-height: 1.55;
}

.feedback-form {
	position: relative;
	display: grid;
	gap: 10px;
}

.feedback-form__field {
	display: grid;
	gap: 8px;
}

.feedback-form__field label {
	font-size: 13px;
	font-weight: 700;
	color: #172033;
}

.feedback-form__field input,
.feedback-form__field textarea {
	width: 100%;
	border: 1px solid rgba(14, 27, 45, 0.14);
	border-radius: 0;
	background: #fff;
	padding: 15px 16px;
	font-size: 12px;
	color: #111;
	outline: none;
	box-shadow: 0 1px 0 rgba(255, 255, 255, 0.7) inset;
}

.feedback-form__field textarea {
	resize: vertical;
	min-height: 150px;
}

.feedback-form__field input:focus,
.feedback-form__field textarea:focus {
	border-color: #004ba6;
	box-shadow: 0 0 0 4px rgba(0, 75, 166, 0.12);
}

.feedback-form__field select {
	display: none;
}

.feedback-dropdown {
	position: relative;
}

.feedback-dropdown__trigger {
	width: 100%;
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 12px;
	border: 1px solid rgba(14, 27, 45, 0.14);
	background: #fff;
	color: #172033;
	border-radius: 0;
	padding: 10px 16px;
	font-size: 14px;
	font-weight: 700;
	cursor: pointer;
	text-align: left;
	appearance: none;
	outline: none;
}

.feedback-dropdown__chevron {
	width: 10px;
	height: 10px;
	border-right: 2px solid #5c6777;
	border-bottom: 2px solid #5c6777;
	transform: rotate(45deg) translateY(-2px);
	transition: transform 0.18s ease;
}

.feedback-dropdown.is-open .feedback-dropdown__chevron {
	transform: rotate(-135deg) translateY(-1px);
}

.feedback-dropdown__menu {
	position: absolute;
	left: 0;
	right: 0;
	top: calc(100% + 8px);
	background: #fff;
	border: 1px solid rgba(14, 27, 45, 0.12);
	border-radius: 0;
	box-shadow: 0 20px 40px rgba(4, 17, 34, 0.12);
	overflow: hidden;
	z-index: 4;
	max-width: 100%;
}

.feedback-dropdown__option {
	width: 100%;
	border: 0;
	background: #fff;
	color: #172033;
	padding: 14px 16px;
	font-size: 15px;
	font-weight: 700;
	text-align: left;
	cursor: pointer;
	border-bottom: 1px solid rgba(14, 27, 45, 0.08);
}

.feedback-dropdown__option:last-child {
	border-bottom: 0;
}

.feedback-dropdown__option.is-selected {
	background: #eef5ff;
	color: #004ba6;
}

.feedback-form__status {
	min-height: 24px;
	font-size: 14px;
	color: #516070;
}

.feedback-form__status.is-error {
	color: #b42318;
}

.feedback-form__status.is-success {
	color: #137333;
}

.feedback-form__submit {
    width: 100%;
    border: 0;
    border-radius: 0;
    padding: 12px 18px;
    background: #004ba6;
    color: #fff;
    font-family: 'heading', sans-serif;
    text-transform: uppercase;
    font-size: 14px;
    letter-spacing: 0.04em;
    box-shadow: 0 16px 28px rgba(0, 75, 166, 0.24);
}

.feedback-form__submit:disabled {
	opacity: 0.7;
}

@media (min-width: 700px) {
	.feedback-card-wrap {
		padding: 32px 24px 40px;
	}

	.feedback-card {
		padding: 28px 26px 24px;
	}

	.feedback-card__intro h2 {
		font-size: 38px;
	}

	.feedback-card__intro h1 {
		font-size: 38px;
	}

	.feedback-form {
		gap: 8px;
	}
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
	const form = document.getElementById('feedbackForm');
	const status = document.getElementById('feedbackStatus');
	const submitButton = document.getElementById('feedbackSubmit');
	const siteInput = document.getElementById('feedbackSite');
	const dropdown = document.getElementById('feedbackDropdown');
	const trigger = document.getElementById('feedbackSiteTrigger');
	const menu = document.getElementById('feedbackSiteMenu');
	const triggerText = trigger ? trigger.querySelector('.feedback-dropdown__trigger-text') : null;
	const options = Array.from(document.querySelectorAll('.feedback-dropdown__option'));

	if (!form) {
		return;
	}

	const closeMenu = function () {
		if (!menu || !trigger) {
			return;
		}
		menu.hidden = true;
		trigger.setAttribute('aria-expanded', 'false');
		if (dropdown) {
			dropdown.classList.remove('is-open');
		}
	};

	const openMenu = function () {
		if (!menu || !trigger) {
			return;
		}
		menu.hidden = false;
		trigger.setAttribute('aria-expanded', 'true');
		if (dropdown) {
			dropdown.classList.add('is-open');
		}
	};

	if (trigger && menu && siteInput && triggerText) {
		trigger.addEventListener('click', function () {
			if (menu.hidden) {
				openMenu();
			} else {
				closeMenu();
			}
		});

		options.forEach(function (option) {
			option.addEventListener('click', function () {
				const site = option.getAttribute('data-site') || '';
				siteInput.value = site;
				triggerText.textContent = site;
				options.forEach(function (other) {
					other.classList.toggle('is-selected', other === option);
				});
				closeMenu();
			});
		});

		document.addEventListener('click', function (event) {
			if (dropdown && !dropdown.contains(event.target)) {
				closeMenu();
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				closeMenu();
			}
		});
	}

	form.addEventListener('submit', async function (event) {
		event.preventDefault();

		const payload = {
			site: siteInput.value.trim(),
			message: document.getElementById('feedbackMessage').value.trim()
		};

		if (!payload.site || !payload.message) {
			status.textContent = 'Choose a site and add your feedback.';
			status.className = 'feedback-form__status is-error';
			return;
		}

		submitButton.disabled = true;
		status.textContent = 'Sending...';
		status.className = 'feedback-form__status';

		try {
			const response = await fetch('<?php echo esc_url(get_template_directory_uri()); ?>/create-feedback-contact.php', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json'
				},
				body: JSON.stringify(payload)
			});

			const data = await response.json();

			if (!response.ok || !data.success) {
				throw new Error(data.error || 'Submission failed');
			}

			form.reset();
			status.textContent = 'Thanks. Your feedback has been sent.';
			status.className = 'feedback-form__status is-success';
		} catch (error) {
			status.textContent = error.message || 'Something went wrong.';
			status.className = 'feedback-form__status is-error';
		} finally {
			submitButton.disabled = false;
		}
	});
});
</script>

<?php get_footer(); ?>
