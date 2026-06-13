<?php
/**
 * Template Name: Home (Front Page)
 * Template for the static front page.
 */

// ========================
// HERO SLIDER SLIDES
// ========================
$hero_slides = array(
	array(
		'bg'          => get_template_directory_uri() . '/assets/img/hero-bg.jpg',
		'badge'       => 'Trusted Since 2003',
		'title'       => 'Trusted Legal &amp;<br>Tax Advisory',
		'desc'        => 'Mohammed Giasuddin &amp; Co. provides comprehensive law consultancy and tax advisory services to local and foreign businesses in Bangladesh.',
		'cta_url'     => home_url( '/contact' ),
		'cta_text'    => 'Get in Touch &rarr;',
		'stat_number' => '22',
		'stat_label'  => 'Years of Experience',
	),
	array(
		'bg'          => get_template_directory_uri() . '/assets/img/cta-bg.jpg',
		'badge'       => 'Tax &amp; VAT Services',
		'title'       => 'Expert Tax &amp; VAT<br>Advisory Solutions',
		'desc'        => 'Comprehensive tax planning, VAT advisory, NBR compliance, income tax return filing, and hearings handled by certified specialists.',
		'cta_url'     => home_url( '/services' ),
		'cta_text'    => 'Our Services &rarr;',
		'stat_number' => '500',
		'stat_label'  => 'Projects Completed',
	),
	array(
		'bg'          => get_template_directory_uri() . '/assets/img/about-hero-bg.jpg',
		'badge'       => 'Global Client Base',
		'title'       => 'Trusted by Local &amp;<br>International Businesses',
		'desc'        => 'Serving Japanese, Singaporean, German, Irish and UK-based companies with deep expertise in Bangladeshi law, regulatory frameworks and compliance.',
		'cta_url'     => home_url( '/contact' ),
		'cta_text'    => 'Work With Us &rarr;',
		'stat_number' => '150',
		'stat_label'  => 'Happy Clients',
	),
);

// ========================
// LOGO SLIDER ITEMS
// ========================
$logo_items = array(
	array(
		'name' => 'Client logo 1',
		'icon' => get_template_directory_uri() . '/assets/img/client-logo-1.png',
	), 
	array(
		'name' => 'Client logo 2',
		'icon' => get_template_directory_uri() . '/assets/img/client-logo-2.png',
	), 
	array(
		'name' => 'Client logo 3',
		'icon' => get_template_directory_uri() . '/assets/img/client-logo-3.png',
	), 
	array(
		'name' => 'Client logo 4',
		'icon' => get_template_directory_uri() . '/assets/img/client-logo-4.png',
	), 
	array(
		'name' => 'Client logo 5',
		'icon' => get_template_directory_uri() . '/assets/img/client-logo-5.png',
	), 
	array(
		'name' => 'Client logo 6',
		'icon' => get_template_directory_uri() . '/assets/img/client-logo-6.png',
	), 
	array(
		'name' => 'Client logo 7',
		'icon' => get_template_directory_uri() . '/assets/img/client-logo-7.png',
	), 
	array(
		'name' => 'Client logo 8',
		'icon' => get_template_directory_uri() . '/assets/img/client-logo-8.png',
	), 
	array(
		'name' => 'Client logo 9',
		'icon' => get_template_directory_uri() . '/assets/img/client-logo-9.png',
	), 
	array(
		'name' => 'Client logo 10',
		'icon' => get_template_directory_uri() . '/assets/img/client-logo-10.png',
	), 
);

// ========================
// ABOUT SECTION
// ========================
$about = array(
	'title'       => 'Your Trusted Law &amp;<br>Tax Advisory Partner',
	'description' => 'Mohammed Giasuddin &amp; Co. is a Professional Law Consultancy &amp; Tax Advisory Firm based in Dhaka, Bangladesh. We deliver trusted guidance in legal, taxation, financial and regulatory matters to help businesses comply with Bangladeshi law.',
	'cta_url'     => home_url( '/about' ),
	'cta_text'    => 'About Us &rarr;',
	'image'       => get_template_directory_uri() . '/assets/img/about-img.jpeg',
	'award_year'  => '2025',
	'features'    => array(
		'Decades of Trusted',
		'Certified Advocates &amp; ITP',
		'Company Secretarial Services',
		'Taxation &amp; VAT Advisory',
		'Labour &amp; Factory Law',
		'International Clients',
	),
);

// ========================
// STATS / COUNTER SECTION
// ========================
$counter_section = array(
	'heading'    => 'The Right Experts to Solve<br>Your Legal &amp; Tax Challenges',
	'subtext'    => 'We specialize in providing expert law consultancy and tax advisory solutions tailored to your unique business situation. With <strong>trusted, certified, and experienced professionals</strong>, we navigate complex Bangladeshi laws, maximize compliance, and ensure your business operates smoothly.',
);

$stats = array(
	array( 'number' => '22',  'suffix' => '+', 'label' => 'Years of Experience' ),
	array( 'number' => '500', 'suffix' => '+', 'label' => 'Projects Complete' ),
	array( 'number' => '8',   'suffix' => '+', 'label' => 'Certified Specialists' ),
	array( 'number' => '150', 'suffix' => '+', 'label' => 'Happy Clients' ),
);

// ========================
// SERVICES SECTION (Home – 3 cards)
// ========================
$services_heading = 'Comprehensive Legal &amp; Tax Solutions<br>Tailored for You';

$services = array(
	array(
		'type'  => 'list',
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
		'type'  => 'list',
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
		'type'  => 'list',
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
		'type'  => 'list',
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
// LISTED CLIENTS SECTION
// ========================
$listed_clients = array(
	array(
		'name'    => 'Tokyo Electric Power Services Co. Ltd. (TEPSCO)',
		'tag'     => 'Japanese Co. (JICA-based)',
		'desc'    => 'An affiliated company of Tokyo Electric Power Company, Incorporated (TEPCO) to provide consulting services for electric power industry.',
		'address' => '4F, House No.47, Road No.6, Block-C, Banani, Dhaka-1213, Bangladesh',
	),
	array(
		'name'    => 'Vector InfoTech Systems &amp; Networks (BGD) Ltd.',
		'tag'     => 'Singapore-based Company',
		'desc'    => 'An established High-Tech group of companies; over 30 years in the technology business; expertise in providing Reliable, Smart &amp; Secured Digitalization Know-How across all industries; wide-spread international presence in 15 countries (Asia &amp; Middle East).',
		'address' => '',
	),
	array(
		'name'    => 'Tianshi Bangladesh Co. Ltd.',
		'tag'     => 'China-based Company',
		'desc'    => 'Tianshi Bangladesh offers cleansing, replenishing, skin/beauty, personal care, and strengthening product series, including supplements, teas, and skincare items.',
		'address' => 'House#41, Road#24, Gulshan-1, Dhaka, Bangladesh',
	),
	array(
		'name'    => 'Farida Raquib Securities Ltd.',
		'tag'     => 'Brokerage House',
		'desc'    => 'A well known brokerage firm in Dhaka Stock Exchange Ltd. The brokerage firm has maintained its good reputation among customers for over 23 years.',
		'address' => '',
	),
	array(
		'name'    => 'Proficient Services Int. Ltd.',
		'tag'     => 'Royal Haskoning DHV &ndash; Netherlands',
		'desc'    => '',
		'address' => 'House: 47, 12th Floor Suite A, Road: 27 Block:A, Banani, Dhaka 1213',
	),
	array(
		'name'    => 'Seventy-Eight Rest House Society',
		'tag'     => 'German Club, Dhaka',
		'desc'    => '',
		'address' => '78 Rest House Society Road 104, House 24, Gulshan-2, Dhaka 1212',
	),
	array(
		'name'    => 'Tradewind GmbH',
		'tag'     => 'German Factoring Company',
		'desc'    => '',
		'address' => 'Baliaaree (2nd Floor), House 30 Road, 130 South Avenue, Dhaka 1212',
	),
	array(
		'name'    => 'Ding &ndash; ezetop Unlimited Company t/a Ding',
		'tag'     => 'Registered in Ireland',
		'desc'    => 'Registered in Ireland under company number 422514.',
		'address' => '3 Shelbourne Buildings, Crampton Avenue, Shelbourne Road, Ballsbridge, Dublin 4, Ireland',
	),
	array(
		'name'    => 'Prima Trade Services Ltd.',
		'tag'     => 'UK-based',
		'desc'    => '',
		'address' => '',
	),
	array(
		'name'    => 'Connex Properties Ltd.',
		'tag'     => 'Trade Intelligence',
		'desc'    => 'Connex provide an intelligence report covering trade statistics, shipment values, quantities, exporters &amp; importers and trade destinations.',
		'address' => '',
	),
	array(
		'name'    => 'Marshal Security Ltd.',
		'tag'     => 'Security Company',
		'desc'    => '',
		'address' => '',
	),
	array(
		'name'    => 'Constellation Asset Management Ltd.',
		'tag'     => 'Asset Management',
		'desc'    => 'A premier asset management company based in Bangladesh, specializing in open-end mutual fund management solutions as well as separately managed accounts tailored to meet the varied investment objectives of its diverse investors.',
		'address' => '',
	),
);

// ========================
// JOB-BASIS CLIENTS SECTION
// ========================
$job_clients = array(
	array(
		'name'    => 'City Bank PLC',
		'address' => 'Head Office, Palmal Tower (7th Floor), Plot-55, Gulshan-1, Dhaka-1212',
		'website' => 'http://www.citybankplc.com',
	),
	array(
		'name'    => 'Akij Takaful Insurance PLC',
		'address' => 'Head Office, 15th Floor, 67/1, East Tower, Paltan China Town, VIP Rd, Dhaka 1000',
		'website' => 'http://www.akijtakafullife.com.bd',
	),
	array(
		'name'    => 'Juris Consultant',
		'address' => 'Head Office, Palmal Tower (7th Floor), Plot-55, Gulshan-1, Dhaka-1212',
		'website' => '',
	),
	array(
		'name'    => 'Engr. A R Khan Trust',
		'address' => '',
		'website' => '',
	),
	array(
		'name'    => 'Tapash Roy; MBBS, MPH, PhD &mdash; Country Director, IRD Global, Bangladesh',
		'address' => 'Office, Gulshan 1, Dhaka 1212, Bangladesh',
		'website' => 'http://www.ird.global',
	),
	array(
		'name'    => 'Prof. Salim Rashid',
		'address' => 'Economic Advisor, East West University',
		'website' => '',
	),
	array(
		'name'    => 'Dr. Reazul Karim',
		'address' => 'Ex-Planning Advisor, PDB',
		'website' => '',
	),
);

$team_members = array(
	array(
		'name'  => 'Mohammed Gias Uddin',
		'role'  => 'Advocate &amp; Tax Consultant',
		'quals' => 'M.Com., LL.B., ITP',
	),
	array(
		'name'  => 'Gobinda Chandra Das, FCA',
		'role'  => 'Chartered Accountant',
		'quals' => 'Proprietor, T. HUSSAIN &amp; CO.',
	),
	array(
		'name'  => 'Mubin Shaikh, FCA',
		'role'  => 'Chartered Accountant',
		'quals' => 'Proprietor, AKHTER ABBAS KHAN &amp; CO.',
	),
	array(
		'name'  => 'Md. Kupil Uddin',
		'role'  => 'Chief Executive Officer (CEO)',
		'quals' => '',
	),
	array(
		'name'  => 'Md. Akter Hossain Sarker, ITP',
		'role'  => 'Head of Accounts',
		'quals' => '',
	),
	array(
		'name'  => 'Amjad Hosen Bhuiyan Rafi, ITP',
		'role'  => 'Senior Assistant Accounts',
		'quals' => '',
	),
	array(
		'name'  => 'Nur Kaiser Raien',
		'role'  => 'Senior Executive',
		'quals' => '',
	),
	array(
		'name'  => 'Amdadul Hoque',
		'role'  => 'Executive',
		'quals' => '',
	),
);

// ========================
// PUBLICATION SECTION
// ========================
$publication = array(
	'heading' => 'Publication',
	'title'   => 'Business Solution In Bangladesh By Mohammed Giasuddin',
	'image'   => 'publication-book.jpg',
);

// ========================
// CASE STUDIES SECTION
// ========================
$cases_heading = 'Trusted by Leading Local &amp;<br>International Clients';

$cases = array(
	array(
		'type'   => 'dark',
		'bg'     => 'case-1.jpg',
		'client' => 'Japanese Energy Sector',
		'title'  => 'Tokyo Electric Power<br>Services Co. Ltd.',
		'desc'   => 'Providing comprehensive legal, secretarial and tax advisory services to TEPSCO, an affiliate of Tokyo Electric Power Company (TEPCO), Japan.',
		'url'    => '#',
	),
	array(
		'type'   => 'light',
		'image'  => 'case-2.jpg',
		'client' => 'Singapore-based Technology Firm',
		'title'  => 'Vector InfoTech Systems &amp;<br>Networks (BGD) Ltd.',
		'desc'   => 'Supporting this Singapore-based high-tech group with Bangladesh company compliance, work permits and regulatory advisory across 15 countries.',
		'url'    => '#',
	),
);

// ========================
// TESTIMONIALS SECTION
// ========================
$testimonials = array(
	array(
		'text'   => '&ldquo;Mohammed Giasuddin &amp; Co. provided exceptional guidance for our Bangladesh operations. Their expertise in local law, tax compliance and BIDA regulations saved us significant time and resources.&rdquo;',
		'name'   => 'Hiroshi Tanaka',
		'role'   => 'Director, TEPSCO Bangladesh',
		'avatar' => 'testimonial-1.jpg',
	),
	array(
		'text'   => '&ldquo;Their team handled all our company registration, trade licenses and tax return filings seamlessly. We highly recommend MGC to any foreign company entering Bangladesh.&rdquo;',
		'name'   => 'David Chen',
		'role'   => 'CEO, Vector InfoTech Bangladesh',
		'avatar' => 'testimonial-2.jpg',
	),
	array(
		'text'   => '&ldquo;MGC has been our trusted legal and tax partner for years. Their deep knowledge of Bangladeshi law and regulatory frameworks is unmatched.&rdquo;',
		'name'   => 'Rashida Khan',
		'role'   => 'MD, Constellation Asset Management',
		'avatar' => 'testimonial-3.jpg',
	),
);

// ========================
// CTA BANNER SECTION
// ========================
$cta_banner = array(
	'bg'    =>  get_template_directory_uri() . '/assets/img/cta-bg.jpg',
	'title' => 'Expert Legal &amp; Tax Advisory<br>Solutions You Can Trust,<br>Get Started Now!',
	'desc'  => 'Managing legal compliance and tax filing in Bangladesh can be complex. Our certified advocates and tax consultants are here to guide you.',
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
	     HERO SLIDER
	========================= -->
	<section class="hero-slider">

		<?php foreach ( $hero_slides as $i => $slide ) : ?>
		<div class="hero-slide<?php echo $i === 0 ? ' active' : ''; ?>" style="background-image: url('<?php echo esc_url( $slide['bg'] ); ?>');">
			<div class="hero-overlay"></div>
			<div class="hero-inner">

				<div class="hero-left">
					<span class="hero-badge"><?php echo wp_kses_post( $slide['badge'] ); ?></span>
					<h1 class="hero-title"><?php echo wp_kses_post( $slide['title'] ); ?></h1>
					<p class="hero-desc"><?php echo wp_kses_post( $slide['desc'] ); ?></p>
					<a href="<?php echo esc_url( $slide['cta_url'] ); ?>" class="btn-hero"><?php echo wp_kses_post( $slide['cta_text'] ); ?></a>
				</div>

				<div class="hero-right">
					<div class="hero-stat-card">
						<p class="hero-stat-number"><?php echo esc_html( $slide['stat_number'] ); ?><span class="counter-plus">+</span></p>
						<p class="hero-stat-label"><?php echo esc_html( $slide['stat_label'] ); ?></p>
					</div>
				</div>

			</div>
		</div>
		<?php endforeach; ?>

		<!-- Navigation controls -->
		<div class="hero-controls">
			<button class="hero-btn hero-prev" aria-label="Previous slide">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="18" height="18"><polyline points="15 18 9 12 15 6"/></svg>
			</button>
			<div class="hero-dots">
				<?php foreach ( $hero_slides as $i => $slide ) : ?>
				<button class="hero-dot<?php echo $i === 0 ? ' active' : ''; ?>" data-index="<?php echo $i; ?>" aria-label="<?php echo esc_attr( 'Slide ' . ( $i + 1 ) ); ?>"></button>
				<?php endforeach; ?>
			</div>
			<button class="hero-btn hero-next" aria-label="Next slide">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="18" height="18"><polyline points="9 18 15 12 9 6"/></svg>
			</button>
		</div>

		<div class="hero-progress"><div class="hero-progress-bar"></div></div>

	</section>
	<!-- /HERO SLIDER -->


	<!-- ========================
	     LOGO SLIDER
	========================= -->
	<section class="logo-slider-section">
		<div class="logo-track-wrap">
			<div class="logo-track">
				<?php
				// Output items twice for seamless infinite loop.
				$logo_double = array_merge( $logo_items, $logo_items );
				foreach ( $logo_double as $item ) :
				?>
					<div class="logo-item">
					 	<img src="<?php echo esc_url( $item['icon'] ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?>" />
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<!-- /LOGO SLIDER -->


	<!-- ========================
	     ABOUT SECTION
	========================= -->
	<section class="about-section">
		<div class="about-inner">

			<!-- Left: Text -->
			<div class="about-text">
				<h2 class="about-title" data-anim="fade-left"><?php echo wp_kses_post( $about['title'] ); ?></h2>
				<p class="about-desc" data-anim="fade-up" data-delay="120"><?php echo wp_kses_post( $about['description'] ); ?></p>

				<ul class="about-features" data-anim="fade-up" data-delay="220">
					<?php foreach ( $about['features'] as $feature ) : ?>
						<li>
							<span class="check-icon">&#10003;</span>
							<?php echo wp_kses_post( $feature ); ?>
						</li>
					<?php endforeach; ?>
				</ul>

				<a href="<?php echo esc_url( $about['cta_url'] ); ?>" class="btn-about" data-anim="fade-up" data-delay="320"><?php echo wp_kses_post( $about['cta_text'] ); ?></a>
			</div>

			<!-- Right: Image + Badge -->
			<div class="about-image-wrap" data-anim="fade-right">
				<img
					src="<?php echo $about['image']; ?>"
					alt="<?php esc_attr_e( 'Tax consulting team', 'mdgiasuddinco' ); ?>"
					class="about-img"
				/>
				<div class="award-badge">
					<div class="award-wreath">
						<svg viewBox="0 0 100 60" width="100" height="60" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10 50 Q5 30 15 15 Q20 8 28 10" stroke="#c8962a" stroke-width="2.5" stroke-linecap="round" fill="none"/>
							<path d="M90 50 Q95 30 85 15 Q80 8 72 10" stroke="#c8962a" stroke-width="2.5" stroke-linecap="round" fill="none"/>
							<path d="M15 40 Q12 25 20 15" stroke="#c8962a" stroke-width="2" stroke-linecap="round" fill="none"/>
							<path d="M85 40 Q88 25 80 15" stroke="#c8962a" stroke-width="2" stroke-linecap="round" fill="none"/>
							<path d="M20 48 Q18 35 25 22" stroke="#c8962a" stroke-width="1.8" stroke-linecap="round" fill="none"/>
							<path d="M80 48 Q82 35 75 22" stroke="#c8962a" stroke-width="1.8" stroke-linecap="round" fill="none"/>
						</svg>
					</div>
					<p class="award-year"><?php echo esc_html( $about['award_year'] ); ?></p>
					<p class="award-title-text">BEST<br>AWARD</p>
					<p class="award-sub"><?php esc_html_e( 'Tax consulting', 'mdgiasuddinco' ); ?><br><?php esc_html_e( 'of the years', 'mdgiasuddinco' ); ?></p>
				</div>
			</div>

		</div>
	</section>
	<!-- /ABOUT -->


	<!-- ========================
	     COUNTER / STATS SECTION
	========================= -->
	<section class="counter-section">
		<div class="counter-inner">

			<div class="counter-header">
				<h2 class="counter-heading" data-anim="fade-left"><?php echo wp_kses_post( $counter_section['heading'] ); ?></h2>
				<p class="counter-subtext" data-anim="fade-right" data-delay="100"><?php echo wp_kses_post( $counter_section['subtext'] ); ?></p>
			</div>

			<div class="counter-cards">
				<?php foreach ( $stats as $i => $stat ) : ?>
					<div class="counter-card" data-anim="fade-up" data-delay="<?php echo $i * 80; ?>">
						<span class="card-line"></span>
						<p class="card-number">
								<span class="count-value" data-target="<?php echo esc_attr( $stat['number'] ); ?>">0</span><span class="card-suffix"><?php echo esc_html( $stat['suffix'] ); ?></span>
						</p>
						<p class="card-label"><?php echo esc_html( $stat['label'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>

		</div>
	</section>
	<!-- /COUNTER -->


	<!-- ========================
	     SERVICES SECTION
	========================= -->
	<section class="services-section">
		<div class="services-inner">

			<div class="services-heading" data-anim="fade-up">
				<h2><?php echo wp_kses_post( $services_heading ); ?></h2>
			</div>

			<div class="services-cards">
				<?php foreach ( $services as $i => $service ) : ?>

					<?php if ( 'list' === $service['type'] ) : ?>
						<div class="svc-card svc-card--list" data-anim="fade-up" data-delay="<?php echo min( $i * 100, 300 ); ?>">
							<div class="svc-card-header">
								<span class="svc-icon">
									<?php echo $service['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<h3 class="svc-title"><?php echo wp_kses_post( $service['title'] ); ?></h3>
							</div>
							<ul class="svc-list">
								<?php foreach ( $service['items'] as $item ) : ?>
									<li><?php echo wp_kses_post( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

				<?php endforeach; ?>
			</div>

		</div>
	</section>
	<!-- /SERVICES -->


	<!-- ========================
	     LISTED CLIENTS SECTION
	========================= -->
	<section class="clients-section">
		<div class="clients-inner">

			<div class="clients-heading" data-anim="fade-up">
				<span class="clients-eyebrow">Monthly Retainer</span>
				<h2>Listed Company Based<br>on Monthly Basis</h2>
				<p>We are proud to serve a diverse group of local and international clients.</p>
			</div>

			<div class="clients-grid">
				<?php foreach ( $listed_clients as $index => $client ) : ?>
					<div class="client-card" data-anim="fade-up" data-delay="<?php echo min( $index * 60, 300 ); ?>">
						<div class="client-card-top">
							<span class="client-number"><?php echo str_pad( $index + 1, 2, '0', STR_PAD_LEFT ); ?></span>
							<span class="client-tag"><?php echo wp_kses_post( $client['tag'] ); ?></span>
						</div>
						<h3 class="client-name"><?php echo wp_kses_post( $client['name'] ); ?></h3>
						<?php if ( $client['desc'] ) : ?>
							<p class="client-desc"><?php echo wp_kses_post( $client['desc'] ); ?></p>
						<?php endif; ?>
						<?php if ( $client['address'] ) : ?>
							<p class="client-address">
								<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" width="13" height="13"><path d="M8 1.5A4.5 4.5 0 0 1 12.5 6c0 3-4.5 8.5-4.5 8.5S3.5 9 3.5 6A4.5 4.5 0 0 1 8 1.5z"/><circle cx="8" cy="6" r="1.5"/></svg>
								<?php echo wp_kses_post( $client['address'] ); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>

		</div>
	</section>
	<!-- /LISTED CLIENTS -->


	<!-- ========================
	     JOB-BASIS CLIENTS + TEAM
	========================= -->
	<section class="job-clients-section">
		<div class="job-clients-inner">

			<!-- Job-basis clients -->
			<div class="job-clients-block">
				<div class="jc-heading" data-anim="fade-left">
					<span class="jc-eyebrow">Project &amp; Engagement</span>
					<h2>Listed Clients Based<br>on Job Basis</h2>
				</div>
				<div class="jc-list">
					<?php foreach ( $job_clients as $index => $jc ) : ?>
						<div class="jc-item" data-anim="fade-up" data-delay="<?php echo min( $index * 70, 280 ); ?>">
							<span class="jc-num"><?php echo str_pad( $index + 1, 2, '0', STR_PAD_LEFT ); ?></span>
							<div class="jc-details">
								<p class="jc-name"><?php echo wp_kses_post( $jc['name'] ); ?></p>
								<?php if ( $jc['address'] ) : ?>
									<p class="jc-address">
										<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" width="12" height="12"><path d="M8 1.5A4.5 4.5 0 0 1 12.5 6c0 3-4.5 8.5-4.5 8.5S3.5 9 3.5 6A4.5 4.5 0 0 1 8 1.5z"/><circle cx="8" cy="6" r="1.5"/></svg>
										<?php echo wp_kses_post( $jc['address'] ); ?>
									</p>
								<?php endif; ?>
								<?php if ( $jc['website'] ) : ?>
									<a href="<?php echo esc_url( $jc['website'] ); ?>" class="jc-website" target="_blank" rel="noopener">
										<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" width="12" height="12"><circle cx="8" cy="8" r="6.5"/><path d="M8 1.5C6 4 5 6 5 8s1 4 3 6.5M8 1.5C10 4 11 6 11 8s-1 4-3 6.5M1.5 8h13"/></svg>
										<?php echo esc_html( preg_replace( '#^https?://#', '', $jc['website'] ) ); ?>
									</a>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

 

		</div>
	</section>
	<!-- /JOB-BASIS CLIENTS + TEAM -->


	<!-- ========================
	     PUBLICATION SECTION
	========================= -->
	<section class="pub-section">
		<div class="pub-inner">
			<span class="pub-heading" data-anim="fade-up"><?php echo esc_html( $publication['heading'] ); ?></span>
			<h2 class="pub-title" data-anim="fade-up" data-delay="100"><?php echo esc_html( $publication['title'] ); ?></h2>
			<div class="pub-book-wrap" data-anim="zoom-in" data-delay="220" onclick="document.getElementById('pub-lightbox').classList.add('active')">
				<img
					src="<?php echo esc_url( $img_base . $publication['image'] ); ?>"
					alt="<?php echo esc_attr( $publication['title'] ); ?>"
					class="pub-book-img"
				/>
				<div class="pub-zoom-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="28" height="28">
						<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
						<line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/>
					</svg>
				</div>
			</div>
		</div>
	</section>

	<!-- Publication Lightbox -->
	<div id="pub-lightbox" class="pub-lightbox" onclick="this.classList.remove('active')">
		<button class="pub-lightbox-close" onclick="document.getElementById('pub-lightbox').classList.remove('active')" aria-label="Close">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="24" height="24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
		</button>
		<img
			src="<?php echo esc_url( $img_base . $publication['image'] ); ?>"
			alt="<?php echo esc_attr( $publication['title'] ); ?>"
			class="pub-lightbox-img"
			onclick="event.stopPropagation()"
		/>
	</div>
	<!-- /PUBLICATION -->


 




	<!-- ========================
	     CTA BANNER SECTION
	========================= -->
	<section class="cta-banner" style="background-image: url('<?php echo $cta_banner['bg']; ?>');">
		<div class="cta-overlay"></div>
		<div class="cta-inner">
			<div class="cta-content">
				<h2 class="cta-title" data-anim="fade-up"><?php echo wp_kses_post( $cta_banner['title'] ); ?></h2>
				<p class="cta-desc" data-anim="fade-up" data-delay="120"><?php echo wp_kses_post( $cta_banner['desc'] ); ?></p>
				<a href="<?php echo esc_url( $cta_banner['url'] ); ?>" class="btn-cta" data-anim="fade-up" data-delay="240"><?php echo wp_kses_post( $cta_banner['text'] ); ?></a>
			</div>
		</div>
	</section>
	<!-- /CTA -->

</main>

<?php
get_footer();
