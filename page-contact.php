<?php
/**
 * Template Name: Contact
 * Template for the Contact page (slug: contact).
 */

// ========================
// CONTACT HERO
// ========================
$contact_hero = array(
	'bg'      => 'contact-bg.jpg',
	'title'   => 'Get Expert Legal &amp;<br>Tax Advisory!',
	'subtitle'=> 'Don&rsquo;t hesitate to contact us.',
);

// ========================
// CONTACT INFO ITEMS
// ========================
$contact_items = array(
	array(
		'label' => 'Location',
		'value' => 'Navana Rahim Ardent, 39, Kakrail VIP Road, Suite# 6-D, Dhaka-1000, Bangladesh',
		'type'  => 'text',
		'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
	),
	array(
		'label' => 'Email',
		'value' => 'gias.uddin73@gmail.com',
		'href'  => 'mailto:gias.uddin73@gmail.com',
		'type'  => 'link',
		'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
	),
	array(
		'label' => 'Phone',
		'value' => '+8801742091427',
		'href'  => 'tel:+8801742091427',
		'type'  => 'link',
		'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.27h3a2 2 0 0 1 2 1.72c.13 1 .38 1.98.74 2.91a2 2 0 0 1-.45 2.11L7.91 9a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.93.36 1.91.61 2.91.74A2 2 0 0 1 22 16.92z"/></svg>',
	),
);

// ========================
// MAP
// ========================
$map_embed_src = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3652.2!2d90.4125!3d23.7250!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjPCsDQzJzMwLjAiTiA5MMKwMjQnNDUuMCJF!5e0!3m2!1sen!2sbd!4v1234567890';

// ========================
// TEMPLATE OUTPUT
// ========================
get_header();
$img_base = get_template_directory_uri() . '/assets/img/';
?>

<main>

	<!-- ========================
	     CONTACT HERO
	========================= -->
	<section class="cp-hero" style="background-image: url('<?php echo esc_url( $img_base . $contact_hero['bg'] ); ?>');">
		<div class="cp-hero-overlay"></div>
		<div class="cp-hero-inner">

			<!-- Left: Contact Form Card -->
			<div class="cp-form-card" data-anim="fade-left">
				<?php
				$cf7_shortcode = get_option( 'mguc_cf7_shortcode', '' );
				if ( $cf7_shortcode ) {
					echo do_shortcode( wp_kses_post( $cf7_shortcode ) );
				} else {
					?>
					<p style="color:#888; font-size:0.9rem; padding: 8px 0;">
						<?php esc_html_e( 'No contact form configured. Go to Settings → MGC Options to add your Contact Form 7 shortcode.', 'mdgiasuddinco' ); ?>
					</p>
					<?php
				}
				?>
			</div>

			<!-- Right: Info -->
			<div class="cp-info" data-anim="fade-right" data-delay="150">
				<h1 class="cp-info-title"><?php echo wp_kses_post( $contact_hero['title'] ); ?></h1>
				<p class="cp-info-sub"><?php echo wp_kses_post( $contact_hero['subtitle'] ); ?></p>

				<div class="cp-contact-items">
					<?php foreach ( $contact_items as $item ) : ?>
						<div class="cp-contact-item">
							<span class="cp-icon-box">
								<?php echo $item['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
							<div>
								<p class="cp-item-label"><?php echo esc_html( $item['label'] ); ?></p>
								<?php if ( 'link' === $item['type'] ) : ?>
									<a href="<?php echo esc_url( $item['href'] ); ?>" class="cp-item-value">
										<?php echo esc_html( $item['value'] ); ?>
									</a>
								<?php else : ?>
									<p class="cp-item-value"><?php echo esc_html( $item['value'] ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

		</div>
	</section>
	<!-- /CONTACT HERO -->


	<!-- ========================
	     MAP
	========================= -->
	<div class="cp-map">
		<iframe
			src="<?php echo esc_url( $map_embed_src ); ?>"
			width="100%"
			height="420"
			style="border:0; display:block;"
			allowfullscreen=""
			loading="lazy"
			referrerpolicy="no-referrer-when-downgrade"
			title="<?php esc_attr_e( 'Office location map', 'mdgiasuddinco' ); ?>">
		</iframe>
	</div>
	<!-- /MAP -->

</main>

<?php
get_footer();
