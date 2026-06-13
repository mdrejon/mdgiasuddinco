<?php
// ========================
// FOOTER DATA
// ========================
$footer_quick_links = array(
	array( 'label' => 'About Us',  'url' => home_url( '/about' ) ),
	array( 'label' => 'Services',  'url' => home_url( '/services' ) ),
	array( 'label' => 'Cases',     'url' => home_url( '/cases' ) ),
	array( 'label' => 'Pricing',   'url' => home_url( '/pricing' ) ),
	array( 'label' => 'Contact',   'url' => home_url( '/contact' ) ),
);

$footer_useful_links = array(
	array( 'label' => 'Privacy Policy',     'url' => home_url( '/privacy-policy' ) ),
	array( 'label' => 'Terms and Conditions', 'url' => home_url( '/terms' ) ),
	array( 'label' => 'Disclaimer',         'url' => home_url( '/disclaimer' ) ),
	array( 'label' => 'Support',            'url' => home_url( '/support' ) ),
	array( 'label' => 'FAQ',                'url' => home_url( '/faq' ) ),
);

$footer_social = array(
	array(
		'label' => 'Facebook',
		'url'   => '#',
		'icon'  => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>',
	),
	array(
		'label' => 'X (Twitter)',
		'url'   => '#',
		'icon'  => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M4 4l16 16M20 4 4 20" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" fill="none"/></svg>',
	),
	array(
		'label' => 'Instagram',
		'url'   => '#',
		'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>',
	),
	array(
		'label' => 'YouTube',
		'url'   => '#',
		'icon'  => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46A2.78 2.78 0 0 0 1.46 6.42 29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58 2.78 2.78 0 0 0 1.95 1.96C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.96-1.96A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="#0c3040"/></svg>',
	),
);
?>

<!-- ========================
     NEWSLETTER SECTION
========================= -->
<?php /* ?>
<section class="newsletter-section">
	<div class="newsletter-inner">
		<div class="newsletter-text">
			<h2><?php esc_html_e( 'Subscribe Our Newsletter', 'mdgiasuddinco' ); ?></h2>
			<p><?php esc_html_e( 'Stay informed with the latest tax tips, and financial strategies.', 'mdgiasuddinco' ); ?></p>
		</div>
		<form class="newsletter-form" action="#" method="post" novalidate>
			<input type="email" name="email" placeholder="<?php esc_attr_e( 'Enter your email', 'mdgiasuddinco' ); ?>" required />
			<button type="submit"><?php esc_html_e( 'Subscribe', 'mdgiasuddinco' ); ?></button>
		</form>
	</div>
</section>
<!-- /NEWSLETTER -->

	<?php */ ?>
<!-- ========================
     FOOTER
========================= -->
<footer class="site-footer">

	<!-- Footer Main Grid -->
	<div class="footer-main">

		<!-- Brand Column -->
		<div class="footer-brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo logo">
				<img
					src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo.jpg' ); ?>"
					alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
					class="logo-img"
				/>
			</a>
			<p><?php esc_html_e( 'Professional Law Consultancy & Tax Advisory Firm based in Dhaka, Bangladesh since 2003.', 'mdgiasuddinco' ); ?></p>
			<?php /* ?>
			<div class="social-links">
				<?php foreach ( $footer_social as $social ) : ?>
					<a href="<?php echo esc_url( $social['url'] ); ?>" aria-label="<?php echo esc_attr( $social['label'] ); ?>">
						<?php echo $social['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endforeach; ?>
			</div>
			<?php */ ?>
		</div>
<?php /* ?>
		<!-- Quick Links -->
		<div class="footer-col">
			<h3><?php esc_html_e( 'Quick Links', 'mdgiasuddinco' ); ?></h3>
			<ul>
				<?php foreach ( $footer_quick_links as $link ) : ?>
					<li><a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<!-- Useful Links -->
		<div class="footer-col">
			<h3><?php esc_html_e( 'Useful Links', 'mdgiasuddinco' ); ?></h3>
			<ul>
				<?php foreach ( $footer_useful_links as $link ) : ?>
					<li><a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php */ ?>
		<!-- Contact Us -->
		<div class="footer-col">
			<h3><?php esc_html_e( 'Contact Us', 'mdgiasuddinco' ); ?></h3>
			<div class="footer-contact-item">
				<strong><?php esc_html_e( 'Phone', 'mdgiasuddinco' ); ?></strong>
				<a href="tel:+8801742091427">+8801742091427</a>
			</div>
			<div class="footer-contact-item">
				<strong><?php esc_html_e( 'Address', 'mdgiasuddinco' ); ?></strong>
				<span><?php esc_html_e( '39, Kakrail VIP Road, Suite# 6-D, Dhaka-1000', 'mdgiasuddinco' ); ?></span>
			</div>
			<div class="footer-contact-item">
				<strong><?php esc_html_e( 'Get in Touch', 'mdgiasuddinco' ); ?></strong>
				<a href="mailto:gias.uddin73@gmail.com">gias.uddin73@gmail.com</a>
			</div>
		</div>

	</div>
	<!-- /footer-main -->

	<!-- Footer Bottom Bar -->
	<div class="footer-bottom">
		<div class="footer-bottom-inner">
			<p><?php esc_html_e( 'Mohammed Giasuddin & Co. | Law Consultancy & Tax Advisory Firm | Dhaka, Bangladesh', 'mdgiasuddinco' ); ?></p>
			<p>
				<?php
				printf(
					/* translators: %s: current year */
					esc_html__( 'Copyright &copy; %s Mohammed Giasuddin & Co. All rights reserved.', 'mdgiasuddinco' ),
					esc_html( gmdate( 'Y' ) )
				);
				?>
			</p>
		</div>
	</div>

</footer>
<!-- /FOOTER -->

<?php wp_footer(); ?>
</body>
</html>
