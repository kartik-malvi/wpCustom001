<?php
/**
 * Shared demo data used by templates, Elementor widgets, and the importer.
 *
 * @package GrowMySecurity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function gms_asset( $path ) {
	if ( function_exists( 'get_template_directory_uri' ) ) {
		return trailingslashit( get_template_directory_uri() ) . ltrim( $path, '/' );
	}

	return '{{theme_url}}/' . ltrim( $path, '/' );
}

if ( ! function_exists( 'gms_demo_id' ) ) {
	function gms_demo_id( string $seed ): string {
		return substr( md5( $seed ), 0, 8 );
	}
}

if ( ! function_exists( 'gms_widget_node' ) ) {
	function gms_widget_node( string $type, array $settings, string $seed ): array {
		return [
			'id'         => gms_demo_id( $seed ),
			'elType'     => 'widget',
			'widgetType' => $type,
			'settings'   => $settings,
			'elements'   => [],
		];
	}
}

if ( ! function_exists( 'gms_column_node' ) ) {
	function gms_column_node( array $widgets, string $seed, int $size = 100 ): array {
		return [
			'id'       => gms_demo_id( $seed ),
			'elType'   => 'column',
			'settings' => [
				'_column_size' => $size,
			],
			'elements' => $widgets,
		];
	}
}

if ( ! function_exists( 'gms_section_node' ) ) {
	function gms_section_node( array $columns, string $seed, array $settings = [] ): array {
		return [
			'id'       => gms_demo_id( $seed ),
			'elType'   => 'section',
			'settings' => array_merge(
				[
					'content_width' => 'boxed',
					'gap'           => 'extended',
					'padding'       => [
						'unit'     => 'px',
						'top'      => '48',
						'right'    => '0',
						'bottom'   => '48',
						'left'     => '0',
						'isLinked' => false,
					],
				],
				$settings
			),
			'elements' => $columns,
		];
	}
}

if ( ! function_exists( 'gms_page_template' ) ) {
	function gms_page_template( string $title, array $content, array $page_settings = [] ): array {
		return [
			'version'       => '0.4',
			'title'         => $title,
			'type'          => 'page',
			'page_settings' => $page_settings,
			'content'       => $content,
		];
	}
}

if ( ! function_exists( 'gms_button_url' ) ) {
	function gms_button_url( string $path ): array {
		return [
			'url' => '{{site_url}}' . $path,
		];
	}
}

if ( ! function_exists( 'gms_service_link' ) ) {
	function gms_service_link( string $slug, string $site_url = '{{site_url}}' ): string {
		return rtrim( $site_url, '/' ) . '/services/' . $slug . '/';
	}
}

if ( ! function_exists( 'gms_story_values' ) ) {
	function gms_story_values( array $values ): array {
		$output = [];

		foreach ( $values as $value ) {
			$output[] = [
				'title' => $value[0],
				'text'  => $value[1],
			];
		}

		return $output;
	}
}

if ( ! function_exists( 'gms_post_items' ) ) {
	function gms_post_items( array $items ): array {
		$output = [];

	foreach ( $items as $item ) {
		$output[] = [
			'meta'    => $item['meta'] ?? '',
			'title'   => $item['title'],
			'excerpt' => $item['excerpt'],
			'image'   => [ 'url' => $item['image'] ],
			'url'     => gms_button_url( '/' . $item['slug'] . '/' ),
		];
		}

		return $output;
	}
}

function gms_get_service_feature_map(): array {
	return [
		'advertising-solutions'      => [
			[ 'AD', 'Custom Advertising' ],
			[ 'CS', 'Creative Solutions' ],
		],
		'ai-solutions'               => [
			[ 'AI', 'Custom AI Systems' ],
			[ 'GEO', 'AI Search Readiness' ],
		],
		'fractional-cmo-services'    => [
			[ 'CMO', 'Strategic Leadership' ],
			[ 'OPS', 'Executive Planning' ],
		],
		'digital-marketing-solutions' => [
			[ 'DM', 'Demand Campaigns' ],
			[ 'ROAS', 'Channel Performance' ],
		],
		'leads-generation-services'  => [
			[ 'LEAD', 'Funnel Optimization' ],
			[ 'SQL', 'Qualified Outreach' ],
		],
		'seo-solutions'              => [
			[ 'SEO', 'Technical SEO' ],
			[ 'AUTH', 'Content Authority' ],
		],
		'aeo'                        => [
			[ 'AEO', 'Answer Engine Strategy' ],
			[ 'SERP', 'Knowledge Structuring' ],
		],
		'geo'                        => [
			[ 'GEO', 'Generative Search Optimization' ],
			[ 'AI', 'AI Citation Signals' ],
		],
		'web-development'            => [
			[ 'DEV', 'Secure Build Systems' ],
			[ 'UX', 'Conversion Architecture' ],
		],
	];
}

function gms_get_service_nav_items( array $services, string $active_slug, string $site_url = '{{site_url}}' ): array {
	$items = [];

	foreach ( $services as $service ) {
		$items[] = [
			'title'     => $service['nav_title'] ?? $service['title'],
			'url'       => [ 'url' => gms_service_link( $service['slug'], $site_url ) ],
			'is_active' => $service['slug'] === $active_slug ? 'yes' : '',
		];
	}

	return $items;
}

function gms_get_service_grid_cards( array $services, string $site_url = '{{site_url}}' ): array {
	$cards = [];

	foreach ( $services as $service ) {
		$cards[] = [
			'icon'        => $service['icon'] ?? 'SRV',
			'title'       => $service['title'],
			'text'        => $service['description'],
			'bullets'     => implode( "\n", $service['bullets'] ),
			'button_text' => 'Learn More',
			'button_url'  => [ 'url' => gms_service_link( $service['slug'], $site_url ) ],
		];
	}

	return $cards;
}

function gms_get_service_detail_widget_settings( array $service, array $config, string $theme_url = '{{theme_url}}', string $site_url = '{{site_url}}' ): array {
	$feature_map   = gms_get_service_feature_map();
	$feature_pairs = $feature_map[ $service['slug'] ] ?? [
		[ $service['icon'] ?? 'SRV', 'Custom Strategy' ],
		[ 'OPS', 'Execution Support' ],
	];
	$features      = [];

	foreach ( $feature_pairs as $index => $pair ) {
		$features[] = [
			'icon'    => $pair[0],
			'title'   => $pair[1],
			'text'    => 0 === $index
				? 'We build category-aware service systems that align to your positioning, audience, and business goals.'
				: 'Execution stays grounded in measurable trust signals, clearer demand capture, and stronger buyer confidence.',
			'bullets' => implode( "\n", $service['bullets'] ),
		];
	}

	$overview = implode(
		"\n\n",
		[
			"If you're leading growth for a technical brand, you've probably had the conversation: how do we create demand without sounding generic or overhyped?",
			$service['description'] . ' Our approach is built for complex buying decisions where trust, credibility, and mental availability matter before a lead ever fills out a form.',
			'Grow My Security Company uses data-backed positioning, conversion architecture, and buyer-aligned channel execution to turn that expertise into visible demand.',
		]
	);

	return [
		'nav_items'       => gms_get_service_nav_items( $config['services'], $service['slug'], $site_url ),
		'contact_title'   => 'Contact with us for any advice',
		'contact_text'    => 'Need help? Talk to an expert',
		'contact_phone'   => $config['branding']['phone'],
		'overview_title'  => 'Service Overview',
		'overview_text'   => $overview,
		'overview_image'  => [ 'url' => $theme_url . '/assets/images/image-3.png' ],
		'features_title'  => 'Key Features',
		'features_text'   => 'Our services are designed to empower your brand with creativity, strategy, and cutting-edge technology. We combine innovative thinking with data-driven insights to deliver solutions that are visually strong, strategically sound, and performance-focused.',
		'features'        => $features,
		'benefits_title'  => 'Our Benefits',
		'benefits_text'   => 'Choosing means partnering with a team dedicated to delivering exceptional creative solutions that drive real business success. Here are the key benefits you will enjoy when working with us.',
		'benefits_items'  => "Tailored Strategies|Custom solutions designed specifically around your brand goals, audience, and industry challenges.\nData-Driven Insights|Leveraging analytics to inform decisions and optimize performance across all marketing channels.\nInnovative Tools|Utilizing the latest tools and software to keep your brand agile, visible, and effective.",
		'benefits_image'  => [ 'url' => $theme_url . '/assets/images/home-solution-media.png' ],
		'faq_items'       => $config['faqs'],
	];
}

function gms_get_service_page_hero_settings( array $service, string $theme_url = '{{theme_url}}', string $site_url = '{{site_url}}' ): array {
	return [
		'variant'          => 'detail',
		'eyebrow'          => 'Service',
		'title'            => $service['title'],
		'description'      => $service['description'],
		'art_image'        => [ 'url' => $theme_url . '/assets/images/services-icon.png' ],
		'background_image' => [ 'url' => '' ],
		'primary_text'     => '',
		'primary_url'      => [ 'url' => rtrim( $site_url, '/' ) . '/contact-us/' ],
		'secondary_text'   => '',
		'secondary_url'    => [ 'url' => gms_service_link( $service['slug'], $site_url ) ],
	];
}

function gms_get_service_template( array $service, array $config, string $theme_url = '{{theme_url}}', string $site_url = '{{site_url}}' ): array {
	return gms_page_template(
		$service['title'],
		[
			gms_section_node(
				[
					gms_column_node(
						[
							gms_widget_node( 'gms-page-hero', gms_get_service_page_hero_settings( $service, $theme_url, $site_url ), 'service-hero-' . $service['slug'] ),
						],
						'service-hero-col-' . $service['slug']
					),
				],
				'service-hero-sec-' . $service['slug'],
				[ 'padding' => [ 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '20', 'left' => '0', 'isLinked' => false ] ]
			),
			gms_section_node(
				[
					gms_column_node(
						[
							gms_widget_node( 'gms-service-detail', gms_get_service_detail_widget_settings( $service, $config, $theme_url, $site_url ), 'service-detail-' . $service['slug'] ),
						],
						'service-detail-col-' . $service['slug']
					),
				],
				'service-detail-sec-' . $service['slug'],
				[ 'padding' => [ 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '48', 'left' => '0', 'isLinked' => false ] ]
			),
		]
	);
}

function gms_get_demo_config() {
	static $config = null;

	if ( null !== $config ) {
		return $config;
	}

	$config = [
		'branding'      => [
			'company' => 'Grow My Security Company',
			'tagline' => 'Security marketing agency as a strategic asset.',
			'email'   => 'hello@growmysecuritycompany.com',
			'phone'   => '+1 (623) 282-1778',
			'address' => 'Chicago, IL, United States',
		],
		'tokens'        => [
			'accent'        => '#ef2014',
			'accent_soft'   => '#aa3d3a',
			'background'    => '#130b0a',
			'background_2'  => '#241816',
			'surface'       => '#2a1110',
			'surface_soft'  => '#332c2b',
			'border'        => 'rgba(255,255,255,0.12)',
			'text'          => '#f5f1ee',
			'text_muted'    => '#c2b8b2',
			'text_subtle'   => '#a5a5a3',
			'heading_font'  => 'Manrope',
			'body_font'     => 'Inter',
			'radius_large'  => '28px',
			'radius_medium' => '18px',
		],
		'hero_slides'   => [
			[
				'label'        => 'Web Development Services',
				'title'        => 'Security-Focused Development for Mission-Critical Systems',
				'copy'         => 'We design, develop, and deploy secure applications for brands where failure is not an option.',
				'primary_cta'  => 'Explore More',
				'secondary_cta'=> 'See How Growth Works',
				'image'        => gms_asset( 'assets/images/hero-slide-1.png' ),
			],
			[
				'label'        => 'Trust-Led Positioning',
				'title'        => 'Security-Focused Development for Mission-Critical Systems',
				'copy'         => 'We help technical teams earn credibility and belief, turning what they know into visible trust.',
				'primary_cta'  => 'Explore More',
				'secondary_cta'=> 'See How Growth Works',
				'image'        => gms_asset( 'assets/images/hero-slide-2.png' ),
			],
			[
				'label'        => 'Growth Systems',
				'title'        => 'Security-Focused Development for Mission-Critical Systems',
				'copy'         => 'Built for cybersecurity and regulated-industry companies that need measurable pipeline without compromising trust.',
				'primary_cta'  => 'Explore More',
				'secondary_cta'=> 'See How Growth Works',
				'image'        => gms_asset( 'assets/images/hero-slide-3.png' ),
			],
		],
		'stats'         => [
			[ 'value' => '48', 'label' => 'Personalized onboarding' ],
			[ 'value' => '3.2x', 'label' => 'Increase in leads generation' ],
			[ 'value' => '50%', 'label' => 'Less wasted ad spend' ],
			[ 'value' => '100%', 'label' => 'User retention' ],
		],
		'services'      => [
			[
				'title'       => 'Advertising Solutions',
				'slug'        => 'advertising-solutions',
				'nav_title'   => 'Advertising Solutions',
				'icon'        => 'AD',
				'description' => 'We create tailored marketing strategies that enhance online visibility and drive customer engagement.',
				'bullets'     => [ 'SEO Optimization', 'Content Marketing', 'Social Media Management' ],
			],
			[
				'title'       => 'AI Solutions',
				'slug'        => 'ai-solutions',
				'nav_title'   => 'AI Solutions',
				'icon'        => 'AI',
				'description' => 'Transform your ideas into engaging mobile experiences, providing users with seamless interactions and high functionality.',
				'bullets'     => [ 'SEO Optimization', 'Content Marketing', 'Social Media Management' ],
			],
			[
				'title'       => 'Fractional CMO Services',
				'slug'        => 'fractional-cmo-services',
				'nav_title'   => 'Fractional CMO Services',
				'icon'        => 'CMO',
				'description' => 'We create tailored marketing strategies that enhance online visibility and drive customer engagement.',
				'bullets'     => [ 'SEO Optimization', 'Content Marketing', 'Social Media Management' ],
			],
			[
				'title'       => 'Digital Marketing Solutions',
				'slug'        => 'digital-marketing-solutions',
				'nav_title'   => 'Digital Marketing Solutions',
				'icon'        => 'DM',
				'description' => 'We create tailored marketing strategies that enhance online visibility and drive customer engagement.',
				'bullets'     => [ 'SEO Optimization', 'Content Marketing', 'Social Media Management' ],
			],
			[
				'title'       => 'Leads Generation Services',
				'slug'        => 'leads-generation-services',
				'nav_title'   => 'Leads Generation Services',
				'icon'        => 'LEAD',
				'description' => 'Transform your ideas into engaging mobile experiences, providing users with seamless interactions and high functionality.',
				'bullets'     => [ 'SEO Optimization', 'Content Marketing', 'Social Media Management' ],
			],
			[
				'title'       => 'SEO Solutions',
				'slug'        => 'seo-solutions',
				'nav_title'   => 'SEO Services',
				'icon'        => 'SEO',
				'description' => 'We help technical teams earn credibility and belief, turning what they know into visible, measurable trust that drives real opportunity.',
				'bullets'     => [ 'SEO Optimization', 'Content Marketing', 'Social Media Management' ],
			],
			[
				'title'       => 'AEO',
				'slug'        => 'aeo',
				'nav_title'   => 'AEO Services',
				'icon'        => 'AEO',
				'description' => 'We help technical teams earn credibility and belief, turning what they know into visible, measurable trust that drives real opportunity.',
				'bullets'     => [ 'Custom Web Design', 'Theme Creation', 'Fast Loading' ],
			],
			[
				'title'       => 'GEO',
				'slug'        => 'geo',
				'nav_title'   => 'GEO Services',
				'icon'        => 'GEO',
				'description' => 'We help technical teams earn credibility and belief, turning what they know into visible, measurable trust that drives real opportunity.',
				'bullets'     => [ 'Custom Web Design', 'Theme Creation', 'Fast Loading' ],
			],
			[
				'title'       => 'Web Development',
				'slug'        => 'web-development',
				'nav_title'   => 'Website Development',
				'icon'        => 'DEV',
				'description' => 'We help technical teams earn credibility and belief, turning what they know into visible, measurable trust that drives real opportunity.',
				'bullets'     => [ 'Custom Web Design', 'Theme Creation', 'Fast Loading' ],
			],
		],
		'industries'    => [
			'Contract Security Guards',
			'Electronic Security Companies & Integrators',
			'Alarm & Monitoring Companies',
			'Executive Protection & Personal Security',
			'Event Security & Crowd Management',
			'Loss Prevention & Retail Security',
			'Private Investigation & Security',
			'Government & Municipal Security Contractors',
			'Camera Monitoring & Access Control',
		],
		'faqs'          => [
			[
				'question' => 'How does this actually drive results?',
				'answer'   => 'In the security industry, trust is everything. Buyers are cautious, risk-aware, and slow to commit. They do not respond to loud marketing, generic promises, or copy-paste campaigns.',
			],
			[
				'question' => 'What metrics do we use to measure success?',
				'answer'   => 'We focus on qualified pipeline, buyer intent signals, branded search growth, conversion rate, and reduced wasted ad spend.',
			],
			[
				'question' => 'Can we identify studies that highlight our impact?',
				'answer'   => 'Yes. We map content, authority, traffic quality, and lead quality against business outcomes so case studies stay measurable and credible.',
			],
		],
		'testimonials'  => [
			[
				'quote'  => 'This isn’t marketing that chases clicks. It builds confidence, reduces doubt, and shortens decision cycles for security buyers.',
				'name'   => 'Co-founder',
				'role'   => 'Vista Tech',
			],
			[
				'quote'  => 'Grow My Security gave our team a trust-first brand presence that finally matched our technical credibility.',
				'name'   => 'Marketing Director',
				'role'   => 'Secure Systems Group',
			],
		],
		'blog_posts'    => [
			[
				'title'   => 'Why UX/UI Design Can Make or Break Your Website.',
				'slug'    => 'why-ux-ui-design-can-make-or-break-your-website',
				'meta'    => 'Website Design',
				'excerpt' => 'Why the top of the funnel isn’t broken anymore and how better trust design improves conversion before the first call.',
				'content' => "Trust does not start at the form. It starts in the visual and structural cues a buyer sees before they know your team.\n\nFor security brands, that means tighter message hierarchy, stronger proof architecture, and page design that reduces doubt instead of adding it.",
				'image'   => gms_asset( 'assets/images/image-2.png' ),
			],
			[
				'title'   => '5 Must-Have Features for a Modern Business Website.',
				'slug'    => 'five-must-have-features-for-a-modern-business-website',
				'meta'    => 'AI Trend',
				'excerpt' => 'The technical and credibility layers every modern security brand website needs to convert high-intent buyers.',
				'content' => "Modern sites do more than look current. They organize proof, create momentum, and make the next step obvious for serious buyers.\n\nThat means stronger service framing, better conversion pathways, clearer calls to action, and content blocks that support decision-making.",
				'image'   => gms_asset( 'assets/images/image-3.png' ),
			],
			[
				'title'   => 'AI in Content Creation: Friend or Foe? in 2026',
				'slug'    => 'ai-in-content-creation-friend-or-foe-in-2026',
				'meta'    => 'AI Trend',
				'excerpt' => 'A practical view of AI-assisted content systems for regulated industries that cannot afford generic messaging.',
				'content' => "AI is useful when it accelerates research, structure, and iteration. It becomes a liability when it replaces expertise or smooths over critical nuance.\n\nThe winning approach is supervised AI: systems that increase output while keeping the brand voice, claims, and domain accuracy under human control.",
				'image'   => gms_asset( 'assets/images/image-4.png' ),
			],
		],
		'press_items'   => [
			[
				'title'   => 'Grow My Security Company Coaching For The Security Industry',
				'slug'    => 'coaching-for-the-security-industry',
				'excerpt' => 'Authority-focused growth systems built specifically for security companies.',
				'image'   => gms_asset( 'assets/images/image-2.png' ),
			],
			[
				'title'   => 'Grow My Security Company How To Scale Security Marketing',
				'slug'    => 'how-to-scale-security-marketing',
				'excerpt' => 'A field-tested approach to visibility, credibility, and measurable inbound demand.',
				'image'   => gms_asset( 'assets/images/image-3.png' ),
			],
		],
		'podcasts'      => [
			[
				'title'   => 'Building Trust In Security Marketing',
				'slug'    => 'building-trust-in-security-marketing',
				'excerpt' => 'A conversation about authority, trust, and buyer confidence in complex security markets.',
				'image'   => gms_asset( 'assets/images/resources.png' ),
			],
		],
		'pages'         => [
			'home'       => [ 'title' => 'Home', 'slug' => 'home' ],
			'about-us'   => [ 'title' => 'About Us', 'slug' => 'about-us' ],
			'services'   => [ 'title' => 'Services', 'slug' => 'services' ],
			'industries' => [ 'title' => 'Industries', 'slug' => 'industries' ],
			'resources'  => [ 'title' => 'Resources & Insights', 'slug' => 'resources-insights' ],
			'faq'        => [ 'title' => 'FAQ', 'slug' => 'faq' ],
			'contact'    => [ 'title' => 'Contact Us', 'slug' => 'contact-us' ],
			'press'      => [ 'title' => 'Press & Media', 'slug' => 'press-media' ],
			'podcast'    => [ 'title' => 'Podcast', 'slug' => 'podcast' ],
			'single-service' => [ 'title' => 'Single Service Page', 'slug' => 'single-service-page' ],
			'single-blog'    => [ 'title' => 'Single Blog Page', 'slug' => 'single-blog-page' ],
			'single-press'   => [ 'title' => 'Single Press Page', 'slug' => 'single-press-page' ],
		],
	];

	return $config;
}

function gms_get_demo_page( $slug ) {
	$config = gms_get_demo_config();

	return $config['pages'][ $slug ] ?? [];
}
