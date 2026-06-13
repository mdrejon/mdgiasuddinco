<?php
/**
 * Template Name: Services
 * Template for the Services page (slug: services).
 */

// ========================
// SERVICES HERO
// ========================
$services_hero = array(
	'bg'         => 'services-hero-bg.jpg',
	'stat_number'=> '99',
	'stat_suffix'=> '%',
	'stat_label' => 'Projects Complete',
	'title'      => 'Comprehensive Law Consultancy &amp;<br>Tax Advisory Services',
	'desc'       => 'We offer expert law consultancy, company secretarial, taxation and VAT advisory services tailored to local and foreign businesses in Bangladesh.',
);

// ========================
// SERVICE CARDS (list style – matches home page)
// ========================
$service_cards = array(
	array(
		'icon'  => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" width="36" height="36"><rect x="8" y="6" width="28" height="36" rx="3"/><line x1="14" y1="16" x2="30" y2="16"/><line x1="14" y1="22" x2="30" y2="22"/><line x1="14" y1="28" x2="22" y2="28"/><path d="M28 30l4 4 6-6" stroke-width="2.5"/></svg>',
		'title' => 'Law &amp; Secretarial Services',
		'items' => array(
			'Company registration and compliance with RJSC',
			'Trade license acquisition and renewals',
			'NBR registration, e-TIN certification, and tax return filing',
			'BIN registration and compliance guideline',
			'Bangladesh Bank permissions and reporting',
			'Export &ndash; Import License, Bond License, Factory and Environment license',
			'Visa processing, work permits and government clearances (SB, NSI, Ministry)',
			'Preparation of reports, filings, and corporate documentation',
			'Patent and trade mark registration compliance',
			'Pay roll system',
			'Labour Law &amp; Factory Law',
			'Relevant licenses and permissions with concern business authority',
			'Membership license with concern business',
			'Company project profile and policy',
		),
	),
	array(
		'icon'  => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" width="36" height="36"><rect x="10" y="14" width="28" height="30" rx="3"/><path d="M18 14V10a6 6 0 0 1 12 0v4"/><line x1="10" y1="26" x2="38" y2="26"/><rect x="20" y="20" width="8" height="10" rx="2"/></svg>',
		'title' => 'Tax, Custom &amp; VAT Services',
		'items' => array(
			'Tax file opening, TIN and clearance certificates and tax management',
			'Tax exemption in concern field (if applicable)',
			'Preparation and submission of return and assessment',
			'Preparation of financial reports and audited accounts',
			'Handling income tax hearings, assessments, appeals, tribunals, and High Court matters',
		),
	),
	array(
		'icon'  => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" width="36" height="36"><path d="M24 4L6 16v6h36v-6L24 4z"/><rect x="10" y="22" width="8" height="22"/><rect x="20" y="22" width="8" height="22"/><rect x="30" y="22" width="8" height="22"/><line x1="6" y1="44" x2="42" y2="44"/><circle cx="24" cy="13" r="3"/></svg>',
		'title' => 'Bookkeeping, Accounting &amp; Auditing',
		'items' => array(
			'Auditing under the Companies Act, 1994',
			'Compliance with International Standards on Auditing (IAS)',
			'Financial verification and irregularity reporting',
			'Partnership with T. HUSSAIN &amp; CO. and AKHTER ABBAS KHAN &amp; CO.',
		),
	),
	array(
		'icon'  => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" width="36" height="36"><circle cx="24" cy="16" r="8"/><path d="M8 40c0-8.837 7.163-16 16-16s16 7.163 16 16"/><line x1="24" y1="30" x2="24" y2="38"/><line x1="20" y1="34" x2="28" y2="34"/></svg>',
		'title' => 'Consulting &amp; Counseling',
		'items' => array(
			'Pre-counselling before starting a business',
			'Pre-assessment before filing the return and report',
			'Foreign investor investment and repatriation',
			'Introduction to local Government law, rules and regulations for foreigners',
			'Risk factor recovery related to the business',
			'Time to time advisory to management as per applicable law, rules and regulations',
			'Business consulting for compliance, investment, and financial management',
			'Assistance with licensing, permits, and regulatory approvals',
			'Ongoing performance review and business process improvement recommendations',
		),
	),
);

// ========================
// CTA BANNER
// ========================
$services_cta = array(
	'bg'    => 'cta-bg.jpg',
	'title' => 'Expert Legal &amp; Tax Advisory<br>Solutions You Can Trust,<br>Get Started Now!',
	'desc'  => 'Managing legal compliance and tax obligations in Bangladesh can be complex. Our certified advocates and consultants are here to guide you every step of the way.',
	'url'   => home_url( '/contact' ),
	'text'  => 'Contact Us &rarr;',
);

// ========================
// TEMPLATE OUTPUT
// ========================
get_header();
$img_base = get_template_directory_uri() . '/assets/img/';
?>

<main>

	<!-- ========================
	     SERVICES HERO
	========================= -->
	<section class="sp-hero" style="background-image: url('<?php echo esc_url( $img_base . $services_hero['bg'] ); ?>');">
		<div class="sp-hero-overlay"></div>
		<div class="sp-hero-inner">

			<!-- Left Stat -->
			<div class="sp-hero-left">
				<p class="sp-stat-number">
					<?php echo esc_html( $services_hero['stat_number'] ); ?><span class="sp-stat-suffix"><?php echo esc_html( $services_hero['stat_suffix'] ); ?></span>
				</p>
				<p class="sp-stat-label"><?php echo esc_html( $services_hero['stat_label'] ); ?></p>
			</div>

			<!-- Right Content -->
			<div class="sp-hero-right">
				<h1 class="sp-hero-title"><?php echo wp_kses_post( $services_hero['title'] ); ?></h1>
				<p class="sp-hero-desc"><?php echo esc_html( $services_hero['desc'] ); ?></p>
			</div>

		</div>
	</section>
	<!-- /SERVICES HERO -->


	<!-- ========================
	     SERVICES GRID
	========================= -->
	<section class="services-section">
		<div class="services-inner">
			<div class="services-cards">
				<?php foreach ( $service_cards as $i => $card ) : ?>
					<div class="svc-card svc-card--list" data-anim="fade-up" data-delay="<?php echo min( $i * 100, 300 ); ?>">
						<div class="svc-card-header">
							<span class="svc-icon">
								<?php echo $card['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
							<h3 class="svc-title"><?php echo wp_kses_post( $card['title'] ); ?></h3>
						</div>
						<ul class="svc-list">
							<?php foreach ( $card['items'] as $item ) : ?>
								<li><?php echo wp_kses_post( $item ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<!-- /SERVICES GRID -->


	<!-- ========================
	     CTA BANNER
	========================= -->
	<section class="sp-cta" style="background-image: url('<?php echo esc_url( $img_base . $services_cta['bg'] ); ?>');">
		<div class="sp-cta-overlay"></div>
		<div class="sp-cta-inner">
			<div class="sp-cta-content">
				<h2 class="sp-cta-title" data-anim="fade-up"><?php echo wp_kses_post( $services_cta['title'] ); ?></h2>
				<p class="sp-cta-desc" data-anim="fade-up" data-delay="120"><?php echo esc_html( $services_cta['desc'] ); ?></p>
				<a href="<?php echo esc_url( $services_cta['url'] ); ?>" class="btn-sp-cta" data-anim="fade-up" data-delay="240"><?php echo wp_kses_post( $services_cta['text'] ); ?></a>
			</div>
		</div>
	</section>
	<!-- /CTA -->

</main>

<?php
get_footer();
