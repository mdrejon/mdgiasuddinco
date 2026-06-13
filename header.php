<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ========================
     HEADER
========================= -->
<header class="site-header">
	<div class="header-inner">

		<!-- Logo -->
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
			<img
				src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo.jpg' ); ?>"
				alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
				class="logo-img"
			/>
		</a>

		<!-- Main Navigation -->
		<nav class="main-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'mdgiasuddinco' ); ?>">
			<ul class="nav-list">
				<li>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"
					   <?php echo is_front_page() ? 'class="active"' : ''; ?>>
						<?php esc_html_e( 'Home', 'mdgiasuddinco' ); ?>
					</a>
				</li>
				<li>
					<a href="<?php echo esc_url( home_url( '/about' ) ); ?>"
					   <?php echo is_page( 'about' ) ? 'class="active"' : ''; ?>>
						<?php esc_html_e( 'About', 'mdgiasuddinco' ); ?>
					</a>
				</li>
				<li>
					<a href="<?php echo esc_url( home_url( '/services' ) ); ?>"
					   <?php echo is_page( 'services' ) ? 'class="active"' : ''; ?>>
						<?php esc_html_e( 'Services', 'mdgiasuddinco' ); ?>
					</a>
				</li>
			 
				<li>
					<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"
					   <?php echo is_page( 'contact' ) ? 'class="active"' : ''; ?>>
						<?php esc_html_e( 'Contact', 'mdgiasuddinco' ); ?>
					</a>
				</li>
			</ul>
		</nav>

		<!-- Consultation CTA -->
		<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn-phone">
			<?php echo mguc_phone_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php esc_html_e( 'Get Consultancy', 'mdgiasuddinco' ); ?>
		</a>

		<!-- Mobile Hamburger -->
		<button class="hamburger" aria-label="<?php esc_attr_e( 'Toggle menu', 'mdgiasuddinco' ); ?>">
			<span></span>
			<span></span>
			<span></span>
		</button>

	</div>
</header>
<!-- /HEADER -->
