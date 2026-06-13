<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup.
 */
function mguc_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'mdgiasuddinco' ),
		)
	);
}
add_action( 'after_setup_theme', 'mguc_theme_setup' );

/**
 * Enqueue scripts and styles.
 */
function mguc_enqueue_assets() {
	$ver = '1.0.0';
	$uri = get_template_directory_uri();

	wp_enqueue_style(
		'mguc-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Dancing+Script:wght@600&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'mguc-style',
		$uri . '/assets/css/style.css',
		array( 'mguc-google-fonts' ),
		$ver
	);

	wp_enqueue_script(
		'mguc-main',
		$uri . '/assets/js/main.js',
		array(),
		$ver,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'mguc_enqueue_assets' );

/**
 * Returns the SVG logo markup.
 */
function mguc_logo_svg() {
	return '<svg class="logo-icon" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
		<rect x="4" y="4" width="16" height="5" rx="1" fill="#00bfa5"/>
		<rect x="4" y="4" width="5" height="28" rx="1" fill="#00bfa5"/>
		<rect x="4" y="15" width="13" height="5" rx="1" fill="#00bfa5"/>
	</svg>';
}

/**
 * Returns the phone SVG icon markup.
 */
function mguc_phone_svg() {
	return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
		<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.27h3a2 2 0 0 1 2 1.72c.13 1 .38 1.98.74 2.91a2 2 0 0 1-.45 2.11L7.91 9a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.93.36 1.91.61 2.91.74A2 2 0 0 1 22 16.92z"/>
	</svg>';
}

// ========================
// THEME OPTIONS PAGE
// ========================

/**
 * Register theme options admin menu page.
 */
function mguc_register_options_page() {
	add_options_page(
		__( 'MGC Theme Options', 'mdgiasuddinco' ),
		__( 'MGC Options', 'mdgiasuddinco' ),
		'manage_options',
		'mguc-theme-options',
		'mguc_render_options_page'
	);
}
add_action( 'admin_menu', 'mguc_register_options_page' );

/**
 * Register settings fields.
 */
function mguc_register_settings() {
	register_setting(
		'mguc_options_group',
		'mguc_cf7_shortcode',
		array(
			'sanitize_callback' => 'wp_kses_post',
			'default'           => '',
		)
	);

	add_settings_section(
		'mguc_contact_section',
		__( 'Contact Page Settings', 'mdgiasuddinco' ),
		'__return_null',
		'mguc-theme-options'
	);

	add_settings_field(
		'mguc_cf7_shortcode',
		__( 'Contact Form 7 Shortcode', 'mdgiasuddinco' ),
		'mguc_cf7_shortcode_field',
		'mguc-theme-options',
		'mguc_contact_section'
	);
}
add_action( 'admin_init', 'mguc_register_settings' );

/**
 * Render the CF7 shortcode input field.
 */
function mguc_cf7_shortcode_field() {
	$value = get_option( 'mguc_cf7_shortcode', '' );
	?>
	<input
		type="text"
		name="mguc_cf7_shortcode"
		id="mguc_cf7_shortcode"
		value="<?php echo esc_attr( $value ); ?>"
		class="regular-text"
		placeholder='[contact-form-7 id="123" title="Contact form 1"]'
	/>
	<p class="description"><?php esc_html_e( 'Paste your Contact Form 7 shortcode here. Find it in Contact → Contact Forms in the admin.', 'mdgiasuddinco' ); ?></p>
	<?php
}

/**
 * Render the full options page.
 */
function mguc_render_options_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'MGC Theme Options', 'mdgiasuddinco' ); ?></h1>
		<form method="post" action="options.php">
			<?php
			settings_fields( 'mguc_options_group' );
			do_settings_sections( 'mguc-theme-options' );
			submit_button( __( 'Save Settings', 'mdgiasuddinco' ) );
			?>
		</form>
	</div>
	<?php
}
