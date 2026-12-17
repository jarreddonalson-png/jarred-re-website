<?php
/**
 * Jarred Real Estate — functions.php
 * Theme setup, asset loading, menus, custom post types, schema
 */

defined( 'ABSPATH' ) || exit;

/* ============================================================
   THEME SETUP
   ============================================================ */
function jarred_re_setup() {
    load_theme_textdomain( 'jarred-re', get_template_directory() . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'wc-product-gallery-zoom' );

    // Custom logo
    add_theme_support( 'custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ] );

    // Image sizes
    add_image_size( 'jarred-hero',         1920, 1080, true );
    add_image_size( 'jarred-card',          800,  533, true );
    add_image_size( 'jarred-neighborhood',  600,  800, true );
    add_image_size( 'jarred-blog',          800,  500, true );

    // Nav menus
    register_nav_menus( [
        'primary'  => __( 'Primary Navigation', 'jarred-re' ),
        'footer-1' => __( 'Footer: Quick Links', 'jarred-re' ),
        'footer-2' => __( 'Footer: Resources', 'jarred-re' ),
    ] );
}
add_action( 'after_setup_theme', 'jarred_re_setup' );

/* ============================================================
   CONTENT WIDTH
   ============================================================ */
function jarred_re_content_width() {
    $GLOBALS['content_width'] = 1240;
}
add_action( 'after_setup_theme', 'jarred_re_content_width', 0 );

/* ============================================================
   ENQUEUE SCRIPTS & STYLES
   ============================================================ */
function jarred_re_scripts() {
    $ver = wp_get_theme()->get( 'Version' );

    // Google Fonts: Cormorant Garamond + Inter
    wp_enqueue_style(
        'jarred-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=Inter:wght@400;500;600&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style( 'jarred-re-style', get_stylesheet_uri(), [ 'jarred-fonts' ], $ver );

    // Main JS (defer)
    wp_enqueue_script( 'jarred-re-main', get_template_directory_uri() . '/assets/js/main.js', [], $ver, true );

    // Comments
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'jarred_re_scripts' );

/* ============================================================
   CUSTOM POST TYPE: NEIGHBORHOODS
   ============================================================ */
function jarred_re_register_post_types() {
    register_post_type( 'neighborhood', [
        'labels' => [
            'name'               => __( 'Neighborhoods', 'jarred-re' ),
            'singular_name'      => __( 'Neighborhood', 'jarred-re' ),
            'add_new_item'       => __( 'Add New Neighborhood', 'jarred-re' ),
            'edit_item'          => __( 'Edit Neighborhood', 'jarred-re' ),
            'view_item'          => __( 'View Neighborhood', 'jarred-re' ),
            'search_items'       => __( 'Search Neighborhoods', 'jarred-re' ),
        ],
        'public'        => true,
        'has_archive'   => true,
        'rewrite'       => [ 'slug' => 'neighborhoods' ],
        'menu_icon'     => 'dashicons-location',
        'supports'      => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
        'show_in_rest'  => true,
    ] );

    register_post_type( 'resource', [
        'labels' => [
            'name'          => __( 'Resources', 'jarred-re' ),
            'singular_name' => __( 'Resource', 'jarred-re' ),
            'add_new_item'  => __( 'Add New Resource', 'jarred-re' ),
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => [ 'slug' => 'resources' ],
        'menu_icon'    => 'dashicons-media-document',
        'supports'     => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
        'show_in_rest' => true,
    ] );
}
add_action( 'init', 'jarred_re_register_post_types' );

/* ============================================================
   CUSTOM TAXONOMIES
   ============================================================ */
function jarred_re_register_taxonomies() {
    // Resource type (Buyer Guide, Seller Guide, First-Time Buyer, etc.)
    register_taxonomy( 'resource_type', 'resource', [
        'labels'            => [
            'name'          => __( 'Resource Types', 'jarred-re' ),
            'singular_name' => __( 'Resource Type', 'jarred-re' ),
        ],
        'hierarchical'      => true,
        'rewrite'           => [ 'slug' => 'resource-type' ],
        'show_in_rest'      => true,
    ] );
}
add_action( 'init', 'jarred_re_register_taxonomies' );

/* ============================================================
   THEME OPTIONS (via Customizer)
   ============================================================ */
function jarred_re_customizer( $wp_customize ) {

    // ── Agent Info panel ──────────────────────────────────────
    $wp_customize->add_panel( 'jarred_agent', [
        'title'    => __( 'Agent Info', 'jarred-re' ),
        'priority' => 30,
    ] );

    $fields = [
        'agent_name'      => [ 'Agent Name',             'text',     'Jarred Donalson' ],
        'agent_title'     => [ 'Title / License',         'text',     'REALTOR® | Kansas City' ],
        'agent_phone'     => [ 'Phone Number',            'text',     '' ],
        'agent_email'     => [ 'Email Address',           'email',    '' ],
        'agent_license'   => [ 'License Number',          'text',     '' ],
        'agent_brokerage' => [ 'Brokerage Name',          'text',     'Keller Williams Kansas City North' ],
        'agent_bio_short' => [ 'Short Bio (hero tagline)','textarea',  'Helping Kansas City families find their next home with honesty, expertise, and care.' ],
        'facebook_url'    => [ 'Facebook URL',            'url',      '' ],
        'instagram_url'   => [ 'Instagram URL',           'url',      '' ],
        'linkedin_url'    => [ 'LinkedIn URL',            'url',      '' ],
        'footer_brand_name'  => [ 'Footer: Brand Name',      'text',  'Reside in Kansas City' ],
        'footer_brand_phone' => [ 'Footer: Brand Phone',     'text',  '816-719-0829' ],
        'footer_brand_email' => [ 'Footer: Brand Email',     'email', 'jarred.donalson@kw.com' ],
        'brokerage_phone'    => [ 'Footer: Brokerage Phone', 'text',  '816-452-4200' ],
        'brokerage_address'  => [ 'Footer: Brokerage Address','text', '310 NW Englewood Rd, Kansas City, MO 64118' ],
    ];

    $wp_customize->add_section( 'jarred_agent_section', [
        'title' => __( 'Contact & Bio', 'jarred-re' ),
        'panel' => 'jarred_agent',
    ] );

    foreach ( $fields as $id => $config ) {
        $wp_customize->add_setting( $id, [ 'default' => $config[2], 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'refresh' ] );
        $wp_customize->add_control( $id, [ 'label' => __( $config[0], 'jarred-re' ), 'section' => 'jarred_agent_section', 'type' => $config[1] ] );
    }
}
add_action( 'customize_register', 'jarred_re_customizer' );

/* ============================================================
   SCHEMA MARKUP (JSON-LD)
   ============================================================ */
function jarred_re_schema_markup() {
    $name      = get_theme_mod( 'agent_name',      'Jarred' );
    $phone     = get_theme_mod( 'agent_phone',     '' );
    $email     = get_theme_mod( 'agent_email',     '' );
    $license   = get_theme_mod( 'agent_license',   '' );
    $brokerage = get_theme_mod( 'agent_brokerage', '' );
    $url       = home_url( '/' );

    $schema = [
        '@context' => 'https://schema.org',
        '@graph'   => [
            // RealEstateAgent entity
            [
                '@type'          => [ 'RealEstateAgent', 'Person' ],
                '@id'            => $url . '#agent',
                'name'           => $name,
                'url'            => $url,
                'telephone'      => $phone,
                'email'          => $email,
                'hasCredential'  => $license ? [ '@type' => 'EducationalOccupationalCredential', 'name' => 'Real Estate License', 'identifier' => $license ] : null,
                'worksFor'       => $brokerage ? [ '@type' => 'RealEstateAgent', 'name' => $brokerage ] : null,
                'sameAs'         => array_filter( [
                    get_theme_mod( 'facebook_url',  '' ),
                    get_theme_mod( 'instagram_url', '' ),
                    get_theme_mod( 'linkedin_url',  '' ),
                ] ),
            ],
            // WebSite
            [
                '@type'           => 'WebSite',
                '@id'             => $url . '#website',
                'url'             => $url,
                'name'            => get_bloginfo( 'name' ),
                'publisher'       => [ '@id' => $url . '#agent' ],
            ],
        ],
    ];

    // Remove null values
    $schema['@graph'][0] = array_filter( $schema['@graph'][0] );

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";

    // Extra schema for neighborhood pages
    if ( is_singular( 'neighborhood' ) ) {
        $place_schema = [
            '@context' => 'https://schema.org',
            '@type'    => 'Place',
            'name'     => get_the_title(),
            'url'      => get_permalink(),
            'description' => get_the_excerpt(),
        ];
        echo '<script type="application/ld+json">' . wp_json_encode( $place_schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
    }

    // BreadcrumbList for inner pages
    if ( ! is_front_page() ) {
        $breadcrumbs = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                [ '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $url ],
                [ '@type' => 'ListItem', 'position' => 2, 'name' => get_the_title(), 'item' => get_permalink() ],
            ],
        ];
        echo '<script type="application/ld+json">' . wp_json_encode( $breadcrumbs, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
    }
}
add_action( 'wp_head', 'jarred_re_schema_markup' );

/* ============================================================
   TITLE TAG
   ============================================================ */
function jarred_re_document_title_separator() {
    return '|';
}
add_filter( 'document_title_separator', 'jarred_re_document_title_separator' );

/* ============================================================
   EXCERPT LENGTH
   ============================================================ */
function jarred_re_excerpt_length() {
    return 20;
}
add_filter( 'excerpt_length', 'jarred_re_excerpt_length' );

function jarred_re_excerpt_more() {
    return '&hellip;';
}
add_filter( 'excerpt_more', 'jarred_re_excerpt_more' );

/* ============================================================
   REGISTER SIDEBARS / WIDGET AREAS
   ============================================================ */
function jarred_re_widgets_init() {
    register_sidebar( [
        'name'          => __( 'Blog Sidebar', 'jarred-re' ),
        'id'            => 'sidebar-blog',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5 class="widget-title">',
        'after_title'   => '</h5>',
    ] );
}
add_action( 'widgets_init', 'jarred_re_widgets_init' );

/* ============================================================
   SECURITY HARDENING
   ============================================================ */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );

/* ============================================================
   CONTACT FORM AJAX HANDLER
   ============================================================ */
function jarred_re_handle_contact() {
    check_ajax_referer( 'jarred_contact_nonce', 'nonce' );

    $name    = sanitize_text_field( $_POST['name'] ?? '' );
    $email   = sanitize_email( $_POST['email'] ?? '' );
    $phone   = sanitize_text_field( $_POST['phone'] ?? '' );
    $msg     = sanitize_textarea_field( $_POST['message'] ?? '' );
    $type    = sanitize_text_field( $_POST['inquiry_type'] ?? '' );

    if ( ! $name || ! is_email( $email ) || ! $msg ) {
        wp_send_json_error( [ 'message' => 'Please fill in all required fields.' ] );
    }

    $to      = get_theme_mod( 'agent_email', get_option( 'admin_email' ) );
    $subject = "New Contact from {$name} — {$type}";
    $body    = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nInquiry: {$type}\n\nMessage:\n{$msg}";
    $headers = [ "Reply-To: {$name} <{$email}>", 'Content-Type: text/plain; charset=UTF-8' ];

    $sent = wp_mail( $to, $subject, $body, $headers );

    if ( $sent ) {
        wp_send_json_success( [ 'message' => "Thanks {$name} — I'll be in touch shortly!" ] );
    } else {
        wp_send_json_error( [ 'message' => 'There was an issue sending your message. Please try calling or emailing directly.' ] );
    }
}
add_action( 'wp_ajax_jarred_contact',        'jarred_re_handle_contact' );
add_action( 'wp_ajax_nopriv_jarred_contact', 'jarred_re_handle_contact' );

function jarred_re_localize_ajax() {
    wp_localize_script( 'jarred-re-main', 'jarredAjax', [
        'url'   => admin_url( 'admin-ajax.php' ),
        'nonce' => wp_create_nonce( 'jarred_contact_nonce' ),
    ] );
}
add_action( 'wp_enqueue_scripts', 'jarred_re_localize_ajax', 20 );

/* ============================================================
   INHERITED HOME GUIDE — LEAD MAGNET
   ============================================================ */
function jarred_re_inherited_guide_url() {
    $custom = get_theme_mod( 'inherited_guide_pdf_url', '' );
    return $custom ? $custom : get_template_directory_uri() . '/assets/downloads/kansas-city-inherited-home-guide.pdf';
}

function jarred_re_handle_inherited_guide() {
    check_ajax_referer( 'jarred_contact_nonce', 'nonce' );

    $pdf = jarred_re_inherited_guide_url();

    // Honeypot: bots fill the hidden field. Pretend success, send nothing.
    if ( ! empty( $_POST['website'] ) ) {
        wp_send_json_success( [ 'url' => $pdf ] );
    }

    $name  = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
    $email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    $phone = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
    $stage = sanitize_text_field( wp_unslash( $_POST['stage'] ?? '' ) );

    if ( ! $name || ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => 'Please add your first name and a valid email address.' ] );
    }

    $agent_email  = get_theme_mod( 'agent_email', get_option( 'admin_email' ) );
    $agent_phone  = get_theme_mod( 'agent_phone', '816-719-0829' );
    $office_phone = get_theme_mod( 'brokerage_phone', '816-452-4200' );

    // 1) Lead notification to Jarred
    $lead_body = "New Inherited Home Guide request\n\n"
        . "Name: {$name}\nEmail: {$email}\nPhone: " . ( $phone ?: '(not given)' ) . "\n"
        . "Where they are: {$stage}\nPage: " . esc_url_raw( wp_get_referer() ) . "\n"
        . 'Time: ' . wp_date( 'M j, Y g:i a' );
    wp_mail(
        $agent_email,
        "Inherited Home Guide request: {$name}",
        $lead_body,
        [ "Reply-To: {$name} <{$email}>", 'Content-Type: text/plain; charset=UTF-8' ]
    );

    // 2) Guide delivery to the visitor (emails are advertising: brokerage info required)
    $guest_body = "Hi {$name},\n\n"
        . "Thank you for requesting The Kansas City Inherited Home Guide. You can download it here:\n{$pdf}\n\n"
        . "You don't have to figure it all out this week. Start with the first 30 days, and when you're ready to talk through your situation, just reply to this email or call me.\n\n"
        . "Jarred Donalson, REALTOR\xC2\xAE\n"
        . "Reside in Kansas City | Keller Williams Kansas City North\n"
        . "Cell {$agent_phone} | Office {$office_phone}\n"
        . "{$agent_email} | resideinkc.com\n"
        . "310 NW Englewood Rd, Kansas City, MO 64118\n"
        . "Each Office Independently Owned & Operated. Equal Housing Opportunity.\n\n"
        . "This guide is general information only, not legal, tax or financial advice. "
        . "Nothing in this email is binding without a fully signed written agreement.";
    wp_mail(
        $email,
        'Your Kansas City Inherited Home Guide',
        $guest_body,
        [ "Reply-To: Jarred Donalson <{$agent_email}>", 'Content-Type: text/plain; charset=UTF-8' ]
    );

    // Give the download even if a mail send hiccups.
    wp_send_json_success( [ 'url' => $pdf ] );
}
add_action( 'wp_ajax_jarred_inherited_guide',        'jarred_re_handle_inherited_guide' );
add_action( 'wp_ajax_nopriv_jarred_inherited_guide', 'jarred_re_handle_inherited_guide' );

/* ============================================================
   SELL FIRST OR BUY FIRST GUIDE — LEAD MAGNET
   Used by the form on the /sell-first-or-buy-first/ page.
   Delivers the 9-page guide and notifies Jarred.
   ============================================================ */
function jarred_re_sfb_guide_url() {
    $custom = get_theme_mod( 'sfb_guide_pdf_url', '' );
    return $custom ? $custom : get_template_directory_uri() . '/assets/downloads/sell-first-or-buy-first-guide.pdf';
}

function jarred_re_handle_sfb_guide() {
    check_ajax_referer( 'jarred_contact_nonce', 'nonce' );

    $pdf = jarred_re_sfb_guide_url();

    // Honeypot: bots fill the hidden field. Pretend success, send nothing.
    if ( ! empty( $_POST['website'] ) ) {
        wp_send_json_success( [ 'url' => $pdf ] );
    }

    $name     = mb_substr( sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ), 0, 60 );
    $email    = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    $phone    = mb_substr( sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ), 0, 30 );
    $timeline = mb_substr( sanitize_text_field( wp_unslash( $_POST['timeline'] ?? '' ) ), 0, 60 );
    $result   = mb_substr( sanitize_text_field( wp_unslash( $_POST['result'] ?? '' ) ), 0, 60 );

    if ( ! $name || ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => 'Please add your first name and a valid email address.' ] );
    }

    // Simple limit: 5 requests per visitor per hour.
    $key   = 'sfb_' . md5( $_SERVER['REMOTE_ADDR'] ?? '' );
    $count = (int) get_transient( $key );
    if ( $count >= 5 ) {
        wp_send_json_error( [ 'message' => 'Too many requests. Please try again in a little while.' ] );
    }
    set_transient( $key, $count + 1, HOUR_IN_SECONDS );

    $agent_email  = get_theme_mod( 'agent_email', get_option( 'admin_email' ) );
    $agent_phone  = get_theme_mod( 'agent_phone', '816-719-0829' );
    $office_phone = get_theme_mod( 'brokerage_phone', '816-452-4200' );

    // 1) Lead notification to Jarred
    $lead_body = "New Sell First or Buy First Guide request\n\n"
        . "Name: {$name}\nEmail: {$email}\nPhone: " . ( $phone ?: '(not given)' ) . "\n"
        . "Timeline: " . ( $timeline ?: '(not given)' ) . "\n"
        . "Quiz result: " . ( $result ?: '(did not finish the quiz)' ) . "\n"
        . "Agreed to be contacted: yes\n"
        . "Page: " . esc_url_raw( wp_get_referer() ) . "\n"
        . 'Time: ' . wp_date( 'M j, Y g:i a' );
    wp_mail(
        $agent_email,
        "Sell First or Buy First Guide request: {$name}",
        $lead_body,
        [ "Reply-To: {$name} <{$email}>", 'Content-Type: text/plain; charset=UTF-8' ]
    );

    // 2) Guide delivery to the visitor (emails are advertising: brokerage info required)
    $guest_body = "Hi {$name},\n\n"
        . "Thank you for requesting Sell First or Buy First? A Guide to Your Three Options. You can download it here:\n{$pdf}\n\n"
        . "Making a plan early is the single most important thing you can do to make your home sale or purchase less stressful. "
        . "When you're ready to walk through your own situation, reply to this email, call me, or pick a time here:\n"
        . "https://calendar.app.google/5QxHiF23ZH8FCx4Z7\n\n"
        . "Jarred Donalson, REALTOR\xC2\xAE\n"
        . "Reside in Kansas City | Keller Williams Kansas City North\n"
        . "Cell {$agent_phone} | Office {$office_phone}\n"
        . "{$agent_email} | resideinkc.com\n"
        . "310 NW Englewood Rd, Kansas City, MO 64118\n"
        . "Each Office Independently Owned & Operated. Equal Housing Opportunity.\n\n"
        . "You received this because you requested the guide at resideinkc.com and agreed to be contacted. "
        . "Reply \"stop\" and I won't contact you again. "
        . "This guide is general information only, not legal, tax or lending advice. "
        . "Nothing in this email is binding without a fully signed written agreement.";
    wp_mail(
        $email,
        'Your Sell First or Buy First Guide',
        $guest_body,
        [ "Reply-To: Jarred Donalson <{$agent_email}>", 'Content-Type: text/plain; charset=UTF-8' ]
    );

    // Give the download even if a mail send hiccups.
    wp_send_json_success( [ 'url' => $pdf ] );
}
add_action( 'wp_ajax_jarred_sfb_guide',        'jarred_re_handle_sfb_guide' );
add_action( 'wp_ajax_nopriv_jarred_sfb_guide', 'jarred_re_handle_sfb_guide' );

/* ============================================================
   FIRST-TIME HOME BUYER GUIDE — LEAD MAGNET
   Used by the form on the /first-time-home-buyer-guide/ page.
   Delivers the 14-page guide and notifies Jarred.
   No security token is required here, on purpose: a cached page
   can carry an expired one, which would drop a real lead. The
   hidden field and hourly limit below handle spam.
   ============================================================ */
function jarred_re_first_time_guide_url() {
    $custom = get_theme_mod( 'first_time_guide_pdf_url', '' );
    return $custom ? $custom : get_template_directory_uri() . '/assets/downloads/first-time-home-buyer-guide.pdf';
}

function jarred_re_handle_first_time_guide() {
    $pdf = jarred_re_first_time_guide_url();

    // Honeypot: bots fill the hidden field. Pretend success, send nothing.
    if ( ! empty( $_POST['website'] ) ) {
        wp_send_json_success( [ 'url' => $pdf ] );
    }

    $name     = mb_substr( sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ), 0, 60 );
    $email    = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    $phone    = mb_substr( sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ), 0, 30 );
    $timeline = mb_substr( sanitize_text_field( wp_unslash( $_POST['timeline'] ?? '' ) ), 0, 60 );

    // The name is repeated in an email, so web addresses aren't accepted in it.
    if ( ! $name || preg_match( '#://|www\.#i', $name ) || ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => 'Please add your first name and a valid email address.' ] );
    }

    // Simple limit: 5 requests per visitor per hour.
    $key   = 'ftb_' . md5( $_SERVER['REMOTE_ADDR'] ?? '' );
    $count = (int) get_transient( $key );
    if ( $count >= 5 ) {
        wp_send_json_error( [ 'message' => 'Too many requests. Please try again in a little while.' ] );
    }
    set_transient( $key, $count + 1, HOUR_IN_SECONDS );

    $agent_email  = get_theme_mod( 'agent_email', get_option( 'admin_email' ) );
    $agent_phone  = get_theme_mod( 'agent_phone', '816-719-0829' );
    $office_phone = get_theme_mod( 'brokerage_phone', '816-452-4200' );

    // 1) Lead notification to Jarred
    $lead_body = "New First-Time Home Buyer Guide request\n\n"
        . "Name: {$name}\nEmail: {$email}\nPhone: " . ( $phone ?: '(not given)' ) . "\n"
        . "Hoping to buy: " . ( $timeline ?: '(not given)' ) . "\n"
        . "Agreed to be contacted: yes\n"
        . "Page: " . esc_url_raw( (string) wp_get_referer() ) . "\n"
        . 'Time: ' . wp_date( 'M j, Y g:i a' );
    wp_mail(
        $agent_email,
        "First-Time Home Buyer Guide request: {$name}",
        $lead_body,
        [ "Reply-To: {$name} <{$email}>", 'Content-Type: text/plain; charset=UTF-8' ]
    );

    // 2) Guide delivery to the visitor (emails are advertising: brokerage info required)
    $guest_body = "Hi {$name},\n\n"
        . "Thank you for requesting the First-Time Home Buyer's Guide. You can download it here:\n{$pdf}\n\n"
        . "A good place to start is page 4, Getting ready to buy. Then run your own numbers with the home affordability calculator:\n"
        . home_url( '/home-affordability-calculator/' ) . "\n\n"
        . "When you're ready to talk through your plan, reply to this email, call me, or pick a time here:\n"
        . "https://calendar.app.google/5QxHiF23ZH8FCx4Z7\n\n"
        . "Jarred Donalson, REALTOR\xC2\xAE\n"
        . "Reside in Kansas City | Keller Williams Kansas City North\n"
        . "Cell {$agent_phone} | Office {$office_phone}\n"
        . "{$agent_email} | resideinkc.com\n"
        . "310 NW Englewood Rd, Kansas City, MO 64118\n"
        . "Each Office Independently Owned & Operated. Equal Housing Opportunity.\n\n"
        . "You received this because you requested the guide at resideinkc.com and agreed to be contacted. "
        . "Reply \"stop\" and I won't contact you again. "
        . "This guide is general information only, not legal, tax or lending advice. "
        . "Nothing in this email is binding without a fully signed written agreement.";
    wp_mail(
        $email,
        "Your First-Time Home Buyer's Guide",
        $guest_body,
        [ "Reply-To: Jarred Donalson <{$agent_email}>", 'Content-Type: text/plain; charset=UTF-8' ]
    );

    // Give the download even if a mail send hiccups.
    wp_send_json_success( [ 'url' => $pdf ] );
}
add_action( 'wp_ajax_jarred_first_time_guide',        'jarred_re_handle_first_time_guide' );
add_action( 'wp_ajax_nopriv_jarred_first_time_guide', 'jarred_re_handle_first_time_guide' );

/* ============================================================
   SELLER NET CALCULATOR — EMAIL RESULTS
   Used by the calculator on the /seller-net-calculator/ page.
   Only numbers are accepted from the browser; every label and
   all wording in the email are written here, so the form can't
   be used to send someone else's text.
   ============================================================ */
function jarred_re_handle_seller_net() {
    check_ajax_referer( 'jarred_contact_nonce', 'nonce' );

    // Honeypot: bots fill the hidden field. Pretend success, send nothing.
    if ( ! empty( $_POST['website'] ) ) {
        wp_send_json_success( [ 'message' => 'Sent. Check your inbox.' ] );
    }

    $name  = mb_substr( sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ), 0, 60 );
    $email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    $phone = mb_substr( sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ), 0, 30 );

    if ( ! $name || ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => 'Please add your first name and a valid email address.' ] );
    }

    // Simple limit: 5 sends per visitor per hour.
    $key   = 'snc_' . md5( $_SERVER['REMOTE_ADDR'] ?? '' );
    $count = (int) get_transient( $key );
    if ( $count >= 5 ) {
        wp_send_json_error( [ 'message' => 'Too many requests. Please try again in a little while.' ] );
    }
    set_transient( $key, $count + 1, HOUR_IN_SECONDS );

    $n = function ( $k ) {
        $v = isset( $_POST[ $k ] ) ? (float) $_POST[ $k ] : 0;
        return ( $v > 0 && $v < 100000000 ) ? $v : 0;
    };
    $price = $n( 'price' );
    if ( ! $price ) {
        wp_send_json_error( [ 'message' => 'Enter an expected sale price first.' ] );
    }

    $lines = [
        'Loan payoff'                   => $n( 'loans' ),
        'Listing agent fee'             => $n( 'listFee' ),
        "Buyer's agent compensation"    => $n( 'buyFee' ),
        'Title, escrow and closing fees'=> $n( 'title' ),
        'Property tax credit to buyer'  => $n( 'tax' ),
        'Credits to the buyer'          => $n( 'concess' ),
        'Repairs and prep'              => $n( 'repairs' ),
        'Home warranty'                 => $n( 'warranty' ),
        'HOA fees'                      => $n( 'hoa' ),
        'Other costs'                   => $n( 'other' ),
    ];
    $net = $price - array_sum( $lines );

    $close = sanitize_text_field( wp_unslash( $_POST['close'] ?? '' ) );
    $close = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $close ) ? wp_date( 'F j, Y', strtotime( $close . ' 12:00:00' ) ) : '';

    $money = function ( $v ) {
        return ( $v < 0 ? '-$' : '$' ) . number_format( abs( round( $v ) ) );
    };

    $sheet = "Expected sale price: " . $money( $price ) . "\n";
    if ( $close ) {
        $sheet .= "Expected closing date: {$close}\n";
    }
    $sheet .= "\n";
    foreach ( $lines as $label => $v ) {
        if ( $v ) {
            $sheet .= "{$label}: -" . $money( $v ) . "\n";
        }
    }
    $sheet .= "\nESTIMATED NET PROCEEDS: " . $money( $net ) . "\n";

    $agent_email  = get_theme_mod( 'agent_email', get_option( 'admin_email' ) );
    $agent_phone  = get_theme_mod( 'agent_phone', '816-719-0829' );
    $office_phone = get_theme_mod( 'brokerage_phone', '816-452-4200' );

    // 1) Results to the visitor (emails are advertising: full brokerage block required)
    $guest_body = "Hi {$name},\n\n"
        . "Here is the estimate you ran on the Reside in Kansas City seller net calculator.\n\n"
        . $sheet . "\n"
        . "This is a planning estimate, not a guarantee of sale price, costs, or proceeds, and it is not legal or tax advice. "
        . "Your final figures come from the settlement statement at closing.\n\n"
        . "If you'd like a net sheet built on real comparable sales for your home, reply to this email or call me.\n\n"
        . "Jarred Donalson, REALTOR\xC2\xAE | Reside in Kansas City\n"
        . "{$agent_phone} | {$agent_email} | resideinkc.com\n"
        . "Keller Williams Kansas City North | {$office_phone}\n"
        . "310 NW Englewood Rd, Kansas City, MO 64118\n"
        . "Each Office Independently Owned & Operated | Equal Housing Opportunity\n\n"
        . "You received this because you asked for your results at resideinkc.com and agreed to be contacted. "
        . "Reply \"stop\" and I won't contact you again. "
        . "Nothing in this email is binding without a fully signed written agreement.";
    $sent = wp_mail(
        $email,
        'Your seller net estimate: ' . $money( $net ),
        $guest_body,
        [ "Reply-To: Jarred Donalson <{$agent_email}>", 'Content-Type: text/plain; charset=UTF-8' ]
    );

    // 2) Lead notification to Jarred
    $lead_body = "New Seller Net Calculator lead\n\n"
        . "Name: {$name}\nEmail: {$email}\nPhone: " . ( $phone ?: '(not given)' ) . "\n"
        . "Agreed to be contacted: yes\n"
        . 'Time: ' . wp_date( 'M j, Y g:i a' ) . "\n\n"
        . $sheet;
    wp_mail(
        $agent_email,
        "Seller net lead: {$name} (" . $money( $price ) . ')',
        $lead_body,
        [ "Reply-To: {$name} <{$email}>", 'Content-Type: text/plain; charset=UTF-8' ]
    );

    if ( $sent ) {
        wp_send_json_success( [ 'message' => "Sent to {$email}. Check your inbox (and spam folder, just in case)." ] );
    }
    wp_send_json_error( [ 'message' => 'The email did not go through. Please try again, or use Print or save as PDF.' ] );
}
add_action( 'wp_ajax_jarred_seller_net',        'jarred_re_handle_seller_net' );
add_action( 'wp_ajax_nopriv_jarred_seller_net', 'jarred_re_handle_seller_net' );
add_action('wp_head', function () { ?>
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '2105634249988430');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=2105634249988430&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
<?php }, 20);

/* ============================================================
   META PIXEL — LEAD EVENTS (sitewide)
   Sends a "Lead" to Meta only after the server confirms a
   successful submit of one of the site's lead forms. Sends the
   form name and page path only, never the visitor's details.
   ============================================================ */
add_action( 'wp_head', function () { ?>
<script>
(function () {
  var LEAD_FORMS = {
    jarred_contact: 'Contact form',
    jarred_inherited_guide: 'Inherited Home Guide',
    jarred_seller_net: 'Seller Net Calculator',
    jarred_sfb_guide: 'Sell First or Buy First Guide',
    jarred_first_time_guide: 'First-Time Home Buyer Guide'
  };
  function getAction(body) {
    try {
      if (!body) return null;
      if (typeof FormData !== 'undefined' && body instanceof FormData) return body.get('action');
      if (typeof URLSearchParams !== 'undefined' && body instanceof URLSearchParams) return body.get('action');
      if (typeof body === 'string') return new URLSearchParams(body).get('action');
    } catch (e) {}
    return null;
  }
  function checkResponse(action, text) {
    try {
      var res = JSON.parse(text);
      if (res && res.success && window.fbq) {
        fbq('track', 'Lead', { content_name: LEAD_FORMS[action], content_category: window.location.pathname });
      }
    } catch (e) {}
  }
  if (window.fetch) {
    var origFetch = window.fetch;
    window.fetch = function (input, init) {
      var action = getAction(init && init.body);
      var p = origFetch.apply(window, arguments);
      if (LEAD_FORMS[action]) {
        p.then(function (r) { return r.clone().text(); })
         .then(function (t) { checkResponse(action, t); })
         .catch(function () {});
      }
      return p;
    };
  }
  var origSend = XMLHttpRequest.prototype.send;
  XMLHttpRequest.prototype.send = function (body) {
    var action = getAction(body), xhr = this;
    if (LEAD_FORMS[action]) {
      xhr.addEventListener('load', function () { checkResponse(action, xhr.responseText); });
    }
    return origSend.apply(this, arguments);
  };
})();
</script>
<?php }, 21 );
/* ============================================================
   KANSAS CITY MATCH QUIZ — LEAD EMAIL
   Used by the quiz in the Custom HTML block on the quiz page.
   Emails Jarred the visitor's contact info, answers and matches.
   No security token is required here, on purpose: a cached page
   can carry an expired one, which would drop a real lead. The
   hidden field and hourly limit below handle spam.
   ============================================================ */
function jarred_re_handle_match_quiz() {
    // Honeypot: bots fill the hidden field. Pretend success, send nothing.
    if ( ! empty( $_POST['website'] ) ) {
        wp_send_json_success( [ 'message' => 'Sent.' ] );
    }

    $name    = mb_substr( sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) ), 0, 60 );
    $email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    $phone   = mb_substr( sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ), 0, 30 );
    $matches = mb_substr( sanitize_textarea_field( wp_unslash( $_POST['matches'] ?? '' ) ), 0, 400 );
    $answers = mb_substr( sanitize_textarea_field( wp_unslash( $_POST['answers'] ?? '' ) ), 0, 2000 );

    if ( ! $name || ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => 'Please add your first name and a valid email address.' ] );
    }

    // Simple limit: 5 sends per visitor per hour.
    $key   = 'kcq_' . md5( $_SERVER['REMOTE_ADDR'] ?? '' );
    $count = (int) get_transient( $key );
    if ( $count >= 5 ) {
        wp_send_json_error( [ 'message' => 'Too many requests. Please try again in a little while.' ] );
    }
    set_transient( $key, $count + 1, HOUR_IN_SECONDS );

    $body = "New Kansas City match quiz lead\n\n"
        . "Name: {$name}\nEmail: {$email}\nPhone: " . ( $phone ?: '(not given)' ) . "\n\n"
        . "THEIR MATCHES\n" . ( $matches ?: '(none)' ) . "\n\n"
        . "THEIR ANSWERS\n" . ( $answers ?: '(none)' ) . "\n\n"
        . ( $phone ? "Agreed to be contacted by email, call and text: yes\n" : "Agreed to be contacted by email: yes\n" )
        . 'Page: ' . esc_url_raw( (string) wp_get_referer() ) . "\n"
        . 'Time: ' . wp_date( 'M j, Y g:i a' );

    $sent = wp_mail(
        get_theme_mod( 'agent_email', get_option( 'admin_email' ) ),
        "Match quiz lead: {$name}",
        $body,
        [ "Reply-To: {$name} <{$email}>", 'Content-Type: text/plain; charset=UTF-8' ]
    );

    if ( $sent ) {
        wp_send_json_success( [ 'message' => 'Sent.' ] );
    }
    wp_send_json_error( [ 'message' => "That didn't send. Try again, or text me at 816-719-0829 (office 816-452-4200)." ] );
}
add_action( 'wp_ajax_jarred_match_quiz',        'jarred_re_handle_match_quiz' );
add_action( 'wp_ajax_nopriv_jarred_match_quiz', 'jarred_re_handle_match_quiz' );