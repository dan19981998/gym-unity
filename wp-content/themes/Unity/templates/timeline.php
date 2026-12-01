<?php
$theme_uri = esc_url(get_template_directory_uri());

$timeline_events = [
	[
		'side' => 'left',
		'title' => 'Ezee gym opens',
		'note_date' => 'November 2011',
		'description' => 'As the clocks went back, the Fradley clubs opened its doors for the first time, ending the opening weekend with 72 members.',
		'media' => [
			'type' => 'image',
			'src' => $theme_uri . '/assets/images/timeline-image-1.png',
			'alt' => 'Gym equipment on the opening day',
			'tilt' => 'left',
		],
	],
	[
		'side' => 'right',
		'title' => 'First public success',
		'note_date' => 'November 2015',
		'description' => 'After a few years of hard work improving the club, we came runner up at Gym Awards 2015, motivating us to come back stronger in 2016!',
		'media' => [
			'type' => 'image',
			'src' => $theme_uri . '/assets/images/timeline-image-2.jpg',
			'alt' => 'Gym Unity rebrand promotional image',
			'tilt' => 'right',
		],
	],
	[
		'side' => 'left',
		'title' => 'Gym of the year',
		'note_date' => 'November 2016',
		'description' => 'At the end of our first 5 years, we won gym of the year, proving to us that there was a future in being united through fitness.',
		'media' => [
			'type' => 'image',
			'src' => $theme_uri . '/assets/images/timeline-image-3.jpg',
			'alt' => 'Fradley club exterior',
			'tilt' => 'left',
		],
	],
	[
		'side' => 'right',
		'title' => 'Gym Unity Rebrand',
		'note_date' => 'January 2017',
		'description' => 'With our success as ezeegym, it didn’t take long for easyjet to notice! We took this as a chance to identify with what was important to us, being united through fitness.',
		'media' => [
			'type' => 'image',
			'src' => $theme_uri . '/assets/images/timeline-image-4.png',
			'alt' => 'Unity Rebrand campaign image',
			'tilt' => 'right',
		],
	],
	[
		'side' => 'left',
		'title' => 'Burton club opens',
		'note_date' => '3rd January 2017',
		'description' => 'With the new brand, we wanted to bring an entirely new message, so we took on the challenge of expansion and opened the Burton club!',
		'media' => [
			'type' => 'image',
			'src' => $theme_uri . '/assets/images/timeline-image-5.jpg',
			'alt' => 'Burton club interior',
			'tilt' => 'left',
		],
	],
	[
		'side' => 'right',
		'title' => 'Going 24/7',
		'note_date' => 'April 2018',
		'description' => 'Gym Unity permanently transitioned into a 24 hour access gym.',
		'media' => [
			'type' => 'image',
			'src' => $theme_uri . '/assets/images/timeline-image-6.jpg',
			'alt' => 'Lichfield club interior',
			'tilt' => 'right',
		],
	],
	[
		'side' => 'left',
		'title' => 'Lockdown hits',
		'note_date' => '23rd March 2020',
		'description' => 'After 2 hugely successful years as 24/7 independent gyms, lockdown completely reset us, losing over 50% of all members with mandated gym closures',
		'media' => [
			'type' => 'image',
			'src' => $theme_uri . '/assets/images/timeline-image-7.jpg',
			'alt' => 'Gym acquisition announcement image',
			'tilt' => 'left',
		],
	],
	[
		'side' => 'right',
		'title' => 'Tamworth club opens',
		'note_date' => '12th April 2021',
		'description' => 'Despite the struggles of lockdown, it was time to come back fighting, so we opened the Tamworth Club on the day lockdown rules lifted!',
		'media' => [
			'type' => 'image',
			'src' => $theme_uri . '/assets/images/timeline-image-8.jpg',
			'alt' => 'Tamworth club interior',
			'tilt' => 'right',
		],
	],
	[
		'side' => 'left',
		'title' => 'Lichfield club opens',
		'note_date' => '10th January 2022',
		'description' => 'There was no stopping us. After the successful opening of the Tamworth club, we came back to the home of Lichfield to open the Lichfield Club!',
		'media' => [
			'type' => 'image',
			'src' => $theme_uri . '/assets/images/timeline-image-9.jpg',
			'alt' => 'Lichfield club interior',
			'tilt' => 'left',
		],
	],
	[
		'side' => 'right',
		'title' => 'TDM acquisition',
		'note_date' => '1st February 2026',
		'description' => 'TDM saw the vision of Gym Unity, and loved the message of being united through fitness. TDM’s mission was to bring the brand into 2026 and take the club’s nationwide.',
		'media' => [
			'type' => 'image',
			'src' => $theme_uri . '/assets/images/timeline-image-10.jpg',
			'alt' => 'TDM acquisition announcement',
			'tilt' => 'right',
		],
	],
	[
		'side' => 'left',
		'title' => 'Unity rebrand',
		'note_date' => '14th February 2026',
		'description' => 'The nature of being united was what separated Gym Unity from the rest, so we are going all in on Unity!',
		'media' => [
			'type' => 'image',
			'src' => $theme_uri . '/assets/images/timeline-image-11.jpg',
			'alt' => 'Unity rebrand announcement',
			'tilt' => 'left',
		],
	],
];

$timeline_additions = [
	'added new sound system',
	'supplied new weighted plates',
	'integrated new equipment to multiple clubs',
];

?>

<section class="timeline-section" aria-labelledby="timeline-heading">
	<div class="timeline-section__texture" aria-hidden="true"></div>
	<div class="timeline-section__grid" aria-hidden="true"></div>

	<div class="timeline-section__inner">
		<div class="timeline-section__title">
			<img src="<?php echo esc_url($theme_uri); ?>/assets/images/Our-Story.png" alt="Our Story" id="timeline-heading">
		</div>

		<div class="timeline-section__line" aria-hidden="true">
			<?php for ($marker = 0; $marker < count($timeline_events); $marker++) : ?>
				<span class="timeline-section__marker"></span>
			<?php endfor; ?>
		</div>

		<div class="timeline-section__events">
			<?php foreach ($timeline_events as $event) : ?>
				<article class="timeline-card timeline-card--<?php echo esc_attr($event['side']); ?>">
					<p class="timeline-card__label"><?php echo esc_html($event['label']); ?></p>

					<div class="timeline-card__cluster">
						<div class="timeline-card__media timeline-card__media--tilt-<?php echo esc_attr($event['media']['tilt']); ?>">
							<img src="<?php echo esc_url($event['media']['src']); ?>" alt="<?php echo esc_attr($event['media']['alt']); ?>" loading="lazy">
						</div>

						<div class="timeline-card__note timeline-card__note--tilt-<?php echo esc_attr($event['media']['tilt']); ?>">
							<p class="timeline-card__note-date"><?php echo esc_html($event['note_date']); ?></p>
							<div class="timecard-content">
							<h3><?php echo esc_html($event['title']); ?></h3>
							<p class="timeline-card__description"><?php echo esc_html($event['description']); ?></p>
							</div>
						</div>
					</div>
				</article>
			<?php endforeach; ?>

			<article class="timeline-card timeline-card--right timeline-card--footer">
				<div class="timeline-section__footer">
					<img class="timeline-section__footer-img" src="<?php echo esc_url($theme_uri); ?>/assets/images/newadditionstext.png" alt="New Additions">
				</div>
			</article>
		</div>
	</div>
</section>
