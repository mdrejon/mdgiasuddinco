<?php
/**
 * Template Name: About
 * Template for the About page (slug: about).
 */

// ========================
// ABOUT HERO
// ========================
$about_hero = array(
	'bg'        =>  get_template_directory_uri() . '/assets/img/about-hero-bg.jpg',
	'signature' => 'Mohammed Gias Uddin',
	'name'      => 'Mohammed Gias Uddin',
	'role'      => 'Advocate &amp; Tax Consultant, MGC',
	'title'     => 'Your Trusted Legal &amp; Tax Advisory<br>Partner in Bangladesh',
	'desc'      => 'With over 22 years of industry expertise and a commitment to excellence, we simplify complex legal and tax matters, allowing you to focus on growing your business.',
);

// ========================
// ABOUT INTRO
// ========================
$about_intro = array(
	'title'    => 'Providing Expert Law Consultancy &amp;<br>Tax Advisory<br>Services Since 2003',
	'desc'     => 'For over two decades, we have been committed to helping local and foreign businesses navigate the complexities of Bangladeshi law, tax planning and financial management.',
	'image'    => get_template_directory_uri() . '/assets/img/about-team.jpg',
	'features' => array(
		'Decades of Trusted',
		'Accountability Partner',
		'Certified Expertise',
		'Committed to Excellence',
		'Experienced Approach',
		'Rooted in Integrity',
	),
	'card_text'    => 'If you need help, get a consultation!',
	'card_cta_url' => home_url( '/contact' ),
	'card_cta_text'=> 'Get Started &rarr;',
);

// ========================
// VISION & MISSION
// ========================
$vision = array(
	'image' => 'about-vision.jpg',
	'title' => 'Our Vision',
	'icon'  => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="36" height="36"><ellipse cx="24" cy="24" rx="20" ry="12"/><circle cx="24" cy="24" r="5"/><line x1="24" y1="4" x2="24" y2="8"/><line x1="24" y1="40" x2="24" y2="44"/><line x1="4" y1="24" x2="8" y2="24"/><line x1="40" y1="24" x2="44" y2="24"/></svg>',
	'desc'  => 'At Mohammed Giasuddin &amp; Co., our vision is to be the leading provider of <strong>innovative and reliable law consultancy and tax advisory services</strong> in Bangladesh. We strive to empower individuals and businesses with strategic legal solutions that maximize compliance, ensure regulatory adherence, and foster long-term business growth.',
);

$mission = array(
	'image' => 'about-mission.jpg',
	'title' => 'Our Mission',
	'icon'  => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="36" height="36"><circle cx="24" cy="24" r="20"/><circle cx="24" cy="24" r="13"/><circle cx="24" cy="24" r="5"/><line x1="24" y1="4" x2="24" y2="14"/><path d="M30 18l6-10"/></svg>',
	'desc'  => 'Our mission is to provide expert law consultancy and tax advisory services that empower local and foreign businesses to achieve legal and financial compliance in Bangladesh. We are dedicated to <strong>delivering personalized, strategic, and compliant legal and tax solutions</strong> that protect assets, reduce liabilities, and foster long-term growth.',
);

// ========================
// VIDEO CTA
// ========================
$vcta = array(
	'bg'       => 'about-video-bg.jpg',
	'video_url'=> '#',
	'title'    => 'Reliable Legal &amp; Tax Solutions for<br>a Secure Business Future, Start Today!',
	'desc'     => 'We are committed to providing trusted, expert-driven law consultancy and tax advisory solutions designed to secure your business\'s future in Bangladesh.',
	'cta_url'  => home_url( '/contact' ),
	'cta_text' => 'Contact Us &rarr;',
);

// ========================
// TEAM MEMBERS
// ========================
$team = array(
	array(
		'name'  => 'Mohammed Gias Uddin',
		'role'  => 'Advocate &amp; Tax Consultant',
		'quals' => 'M.Com., LL.B., ITP',
		'image' => 'team-1.jpg',
	),
	array(
		'name'  => 'Gobinda Chandra Das, FCA',
		'role'  => 'Chartered Accountant',
		'quals' => 'Proprietor, T. HUSSAIN &amp; CO.',
		'image' => 'team-5.jpg',
	),
	array(
		'name'  => 'Mubin Shaikh, FCA',
		'role'  => 'Chartered Accountant',
		'quals' => 'Proprietor, AKHTER ABBAS KHAN &amp; CO.',
		'image' => 'team-6.jpg',
	),
	array(
		'name'  => 'Md. Kupil Uddin',
		'role'  => 'Chief Executive Officer (CEO)',
		'quals' => '',
		'image' => 'team-2.jpg',
	),
	array(
		'name'  => 'Md. Akter Hossain Sarker, ITP',
		'role'  => 'Head of Accounts',
		'quals' => '',
		'image' => 'team-3.jpg',
	),
	array(
		'name'  => 'Amjad Hosen Bhuiyan Rafi, ITP',
		'role'  => 'Senior Assistant Accounts',
		'quals' => '',
		'image' => 'team-4.jpg',
	),
	array(
		'name'  => 'Nur Kaiser Raien',
		'role'  => 'Senior Executive',
		'quals' => '',
		'image' => 'team-7.jpg',
	),
	array(
		'name'  => 'Amdadul Hoque',
		'role'  => 'Executive',
		'quals' => '',
		'image' => 'team-8.jpg',
	),
);

// ========================
// TEMPLATE OUTPUT
// ========================
get_header();
$img_base = get_template_directory_uri() . '/assets/img/';
?>

<main>

	<!-- ========================
	     ABOUT HERO
	========================= -->
	<section class="about-hero" style="background-image: url('<?php echo $about_hero['bg']; ?>');">
		<div class="about-hero-overlay"></div>
		<div class="about-hero-inner">

			<!-- Left: Signature + Name -->
			<div class="ah-left" data-anim="fade-left">
				<p class="ah-signature"><?php echo esc_html( $about_hero['signature'] ); ?></p>
				<p class="ah-name"><?php echo esc_html( $about_hero['name'] ); ?></p>
				<p class="ah-role"><?php echo wp_kses_post( $about_hero['role'] ); ?></p>
			</div>

			<!-- Right: Heading + Desc -->
			<div class="ah-right" data-anim="fade-right" data-delay="150">
				<h1 class="ah-title"><?php echo wp_kses_post( $about_hero['title'] ); ?></h1>
				<p class="ah-desc"><?php echo esc_html( $about_hero['desc'] ); ?></p>
			</div>

		</div>
	</section>
	<!-- /ABOUT HERO -->


	<!-- ========================
	     ABOUT INTRO
	========================= -->
	<section class="ai-section">
		<div class="ai-inner">

			<!-- Left: Text -->
			<div class="ai-text">
				<h2 class="ai-title" data-anim="fade-left"><?php echo wp_kses_post( $about_intro['title'] ); ?></h2>
				<p class="ai-desc" data-anim="fade-up" data-delay="120"><?php echo esc_html( $about_intro['desc'] ); ?></p>

				<ul class="about-features" data-anim="fade-up" data-delay="220">
					<?php foreach ( $about_intro['features'] as $feature ) : ?>
						<li>
							<span class="check-icon">&#10003;</span>
							<?php echo esc_html( $feature ); ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<!-- Right: Image + Consultation Card -->
			<div class="ai-image-wrap" data-anim="fade-right">
				<img
					src="<?php echo $about_intro['image']; ?>"
					alt="<?php esc_attr_e( 'MGC team', 'mdgiasuddinco' ); ?>"
					class="ai-img"
				/>
				<div class="ai-consult-card">
					<p class="ai-consult-text"><?php echo esc_html( $about_intro['card_text'] ); ?></p>
					<a href="<?php echo esc_url( $about_intro['card_cta_url'] ); ?>" class="ai-consult-link">
						<?php echo wp_kses_post( $about_intro['card_cta_text'] ); ?>
					</a>
				</div>
			</div>

		</div>
	</section>
	<!-- /ABOUT INTRO -->


	<!-- ========================
	     VISION & MISSION
	========================= -->
	<section class="vm-section">
		<div class="vm-inner">

			<!-- Vision Row: image left, text right -->
			<div class="vm-row">
				<div class="vm-img-wrap" data-anim="fade-left">
					<img
						src="<?php echo esc_url( $img_base . $vision['image'] ); ?>"
						alt="<?php echo esc_attr( $vision['title'] ); ?>"
						class="vm-img"
					/>
				</div>
				<div class="vm-content" data-anim="fade-right" data-delay="120">
					<div class="vm-icon-title">
						<span class="vm-icon">
							<?php echo $vision['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<h2 class="vm-title"><?php echo esc_html( $vision['title'] ); ?></h2>
					</div>
					<p class="vm-desc"><?php echo wp_kses_post( $vision['desc'] ); ?></p>
				</div>
			</div>

			<!-- Mission Row: text left, image right -->
			<div class="vm-row vm-row--reverse">
				<div class="vm-content vm-content--center" data-anim="fade-left">
					<div class="vm-icon-title vm-icon-title--center">
						<h2 class="vm-title"><?php echo esc_html( $mission['title'] ); ?></h2>
						<span class="vm-icon">
							<?php echo $mission['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					</div>
					<p class="vm-desc vm-desc--center"><?php echo wp_kses_post( $mission['desc'] ); ?></p>
				</div>
				<div class="vm-img-wrap" data-anim="fade-right" data-delay="120">
					<img
						src="<?php echo esc_url( $img_base . $mission['image'] ); ?>"
						alt="<?php echo esc_attr( $mission['title'] ); ?>"
						class="vm-img"
					/>
				</div>
			</div>

		</div>
	</section>
	<!-- /VISION MISSION -->


	<!-- ========================
	     VIDEO CTA BANNER
	========================= -->
	<section class="vcta-section" style="background-image: url('<?php echo esc_url( $img_base . $vcta['bg'] ); ?>');">
		<div class="vcta-overlay"></div>
		<div class="vcta-inner">
			 
			<h2 class="vcta-title" data-anim="fade-up"><?php echo wp_kses_post( $vcta['title'] ); ?></h2>
			<p class="vcta-desc" data-anim="fade-up" data-delay="120"><?php echo esc_html( $vcta['desc'] ); ?></p>
			<a href="<?php echo esc_url( $vcta['cta_url'] ); ?>" class="btn-vcta" data-anim="fade-up" data-delay="240"><?php echo wp_kses_post( $vcta['cta_text'] ); ?></a>
		</div>
	</section>
	<!-- /VIDEO CTA -->


	<!-- ========================
	     TEAM SECTION
	========================= -->
	<section class="team-section">
		<div class="team-inner">

			<div class="team-header" data-anim="fade-up">
				<div>
					<span class="team-eyebrow"><?php esc_html_e( 'Our Professionals', 'mdgiasuddinco' ); ?></span>
					<h2 class="team-title"><?php esc_html_e( 'Meet the Expert Team', 'mdgiasuddinco' ); ?></h2>
					<p class="team-sub"><?php esc_html_e( 'Our services are delivered by a dedicated team of professionals with diverse expertise.', 'mdgiasuddinco' ); ?></p>
				</div>
			</div>

			<div class="about-team-grid">
				<?php foreach ( $team as $i => $member ) : ?>
					<div class="about-team-card" data-anim="fade-up" data-delay="<?php echo min( $i * 70, 280 ); ?>">
						<div class="about-team-img-wrap">
							<img
								src="<?php echo esc_url( $img_base . $member['image'] ); ?>"
								alt="<?php echo esc_attr( $member['name'] ); ?>"
								onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
							/>
							<div class="about-team-avatar" style="display:none;">
								<span><?php echo esc_html( mb_substr( $member['name'], 0, 1 ) ); ?></span>
							</div>
						</div>
						<div class="about-team-info">
							<p class="about-team-name"><?php echo esc_html( $member['name'] ); ?></p>
							<p class="about-team-role"><?php echo wp_kses_post( $member['role'] ); ?></p>
							<?php if ( $member['quals'] ) : ?>
								<p class="about-team-quals"><?php echo wp_kses_post( $member['quals'] ); ?></p>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

		</div>
	</section>
	<!-- /TEAM -->

</main>

<?php
get_footer();
