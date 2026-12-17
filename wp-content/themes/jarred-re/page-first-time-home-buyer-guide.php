<?php
/**
 * Template Name: First-Time Home Buyer Guide
 * Description: Landing page and download form for the First-Time Home Buyer's Guide (lead magnet).
 */

$ftb_phone        = get_theme_mod( 'agent_phone', '816-719-0829' );
$ftb_office_phone = get_theme_mod( 'brokerage_phone', '816-452-4200' );
$ftb_brokerage    = 'Keller Williams Kansas City North';

/* FAQ content lives in one place so the page and the FAQ schema always match. */
$ftb_faqs = [
	[
		'q' => 'Do I need 20% down to buy a house in Kansas City?',
		'a' => 'No. Many buyers put down 3% to 3.5%, and VA and USDA loans can require 0% for those who qualify. A lender can help you compare the options side by side.',
	],
	[
		'q' => 'Are there down payment assistance programs in Missouri and Kansas?',
		'a' => 'Yes. Both states have programs that can help with the down payment and closing costs. Each one has its own rules, and they can change, so ask your lender which ones you qualify for on the side of the state line where you plan to buy.',
	],
	[
		'q' => 'What should I do first?',
		'a' => 'Talk with a lender and get pre-approved. You\'ll learn how much you can borrow and what the monthly payment could be, and it shows sellers you\'re ready to buy. Bring recent pay stubs and W-2s, two years of tax returns, bank statements, a photo ID and a list of your debts and assets.',
	],
	[
		'q' => 'Can I buy a house if I have student loans?',
		'a' => 'Yes. Lenders look at your debt-to-income ratio and payment history, not just the balance.',
	],
	[
		'q' => 'Do I have to sign something before I tour homes with an agent?',
		'a' => 'Yes. A written buyer agreement is required before we tour homes together. It spells out everyone\'s rights and responsibilities and how the brokerage is compensated. We\'ll go through it line by line before you sign.',
	],
];

$ftb_desc = 'Download the First-Time Home Buyer\'s Guide for the Kansas City area: loan options, the buying process step by step, what it costs and when, and terms to know.';

/* Meta description: hand it to Yoast when it's active, otherwise print it, so the page never has two. */
if ( defined( 'WPSEO_VERSION' ) ) {
	add_filter( 'wpseo_metadesc', function ( $desc ) use ( $ftb_desc ) {
		return $desc ? $desc : $ftb_desc;
	} );
}

add_action( 'wp_head', function () use ( $ftb_faqs, $ftb_desc ) {
	$schema = [
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array_map( function ( $f ) {
			return [
				'@type'          => 'Question',
				'name'           => $f['q'],
				'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $f['a'] ],
			];
		}, $ftb_faqs ),
	];
	echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>' . "\n";
	if ( ! defined( 'WPSEO_VERSION' ) ) {
		echo '<meta name="description" content="' . esc_attr( $ftb_desc ) . '">' . "\n";
	}
}, 5 );

get_header();
?>

<style>
/* ---------- First-Time Home Buyer Guide landing page (scoped: .ftb) ---------- */
.ftb { --gold-ink: #866115; }
.ftb section[id], .ftb div[id="get-the-guide"] { scroll-margin-top: 110px; }
.ftb-hero { background: var(--black); padding: 150px 0 var(--space-xl); color: var(--white); }
.ftb-hero__grid { display: grid; grid-template-columns: 1.15fr 1fr; gap: var(--space-lg); align-items: start; }
.ftb-hero h1 { color: var(--white); margin: var(--space-sm) 0; }
.ftb-hero h1 em { font-style: normal; color: var(--gold); }
.ftb-hero .lead { color: rgba(255,255,255,0.75); max-width: 560px; }
.ftb-hero__points { margin-top: var(--space-md); display: grid; gap: 12px; }
.ftb-hero__points li { display: flex; gap: 12px; align-items: flex-start; color: rgba(255,255,255,0.85); font-size: 0.98rem; }
.ftb-hero__points li::before { content: ""; flex-shrink: 0; width: 8px; height: 8px; margin-top: 0.55em; background: var(--gold); transform: rotate(45deg); }

.ftb-card { background: var(--white); color: var(--gray-900); border-radius: var(--radius); padding: var(--space-md); border-top: 4px solid var(--gold); box-shadow: 0 20px 60px rgba(0,0,0,0.35); }
.ftb-card h2 { font-size: clamp(1.6rem, 3vw, 2.1rem); margin-bottom: 6px; }
.ftb-card__sub { color: var(--gray-700); font-size: 0.92rem; margin-bottom: var(--space-sm); }
.ftb-card .form-grid { grid-template-columns: 1fr; gap: 14px; }
.ftb-card .form-label { color: var(--gray-700); }
.ftb-fine { font-size: 0.78rem; color: #696969; margin-top: 12px; line-height: 1.5; }
.ftb-hp { position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden; }
.ftb-status { display: none; margin-top: 14px; padding: 14px 16px; border-radius: var(--radius); font-size: 0.92rem; }
.ftb-status--err { display: block; background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
.ftb-success { display: none; text-align: center; padding: var(--space-sm) 0; }
.ftb-success.is-visible { display: block; }
.ftb-success p { color: var(--gray-700); margin: 10px 0 var(--space-sm); }
.ftb-success a:not(.btn) { color: var(--gold-ink); text-decoration: underline; }

.ftb-eyebrow-ink { color: var(--gold-ink); }
.ftb-section-head { max-width: 720px; margin-bottom: var(--space-md); }
.ftb-section-head h2 { margin-bottom: var(--space-sm); }
.ftb-section-head p { color: var(--gray-700); }

.ftb-steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1px; background: var(--gray-300); border: 1px solid var(--gray-300); }
.ftb-step { background: var(--white); padding: 28px 24px; }
.ftb-step__num { font-family: var(--font-display); font-size: 2.2rem; color: var(--gold-ink); line-height: 1; }
.ftb-step h3 { font-size: 1.35rem; margin: 10px 0 8px; }
.ftb-step p { font-size: 0.93rem; color: var(--gray-700); margin: 0; }
.ftb-step--cta { background: var(--black); display: flex; flex-direction: column; justify-content: space-between; align-items: flex-start; gap: var(--space-sm); }
.ftb-step--cta h3 { color: var(--white); margin-top: 0; }
.ftb-step--cta p { color: rgba(255,255,255,0.7); }

.ftb-faq { max-width: 820px; }
.ftb-faq details { border-bottom: 1px solid var(--gray-300); }
.ftb-faq summary { cursor: pointer; list-style: none; padding: 22px 40px 22px 0; position: relative; font-family: var(--font-display); font-size: 1.35rem; font-weight: 600; color: var(--black); }
.ftb-faq summary::-webkit-details-marker { display: none; }
.ftb-faq summary::after { content: "+"; position: absolute; right: 4px; top: 18px; font-family: var(--font-body); font-size: 1.5rem; color: var(--gold-ink); }
.ftb-faq details[open] summary::after { content: "\2212"; }
.ftb-faq details p { color: var(--gray-700); padding-bottom: 22px; max-width: 720px; }

.ftb-final { text-align: center; }
.ftb-final h2 { color: var(--white); }
.ftb-final p { color: rgba(255,255,255,0.75); max-width: 600px; margin: var(--space-sm) auto var(--space-md); }
.ftb-final .btn + .btn { margin-left: 12px; }
.ftb-disclaimer { font-size: 0.8rem; color: #696969; max-width: 820px; margin: 0 auto; text-align: center; }

@media (max-width: 1000px) { .ftb-steps { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 900px) {
	.ftb-hero { padding-top: 120px; }
	.ftb-hero__grid { grid-template-columns: 1fr; }
	.ftb-final .btn { display: flex; justify-content: center; margin: 0 0 12px !important; }
}
@media (max-width: 560px) { .ftb-steps { grid-template-columns: 1fr; } }
</style>

<div class="ftb">

<!-- ============ HERO + FORM ============ -->
<section class="ftb-hero">
	<div class="container ftb-hero__grid">
		<div>
			<span class="eyebrow">First-Time Home Buyer's Guide</span>
			<h1>Buying Your First Home in Kansas City? <em>Start With a Plan.</em></h1>
			<p class="lead">A plain-English, step-by-step guide to buying your first home in the Kansas City area, on either side of the state line.</p>
			<ul class="ftb-hero__points">
				<li>What to do before you start looking at homes</li>
				<li>Common loan options and the minimum down payment for each</li>
				<li>The buying process in seven steps, from pre-approval to keys</li>
				<li>What it costs, and when each cost is typically due</li>
				<li>Terms to know, explained in plain English</li>
			</ul>
		</div>

		<div class="ftb-card" id="get-the-guide">
			<div id="ftb-form-wrap">
				<h2>Get the free guide</h2>
				<p class="ftb-card__sub">14 pages. Instant download, plus a copy sent to your inbox.</p>

				<form id="ftb-form" novalidate>
					<div class="form-grid">
						<div class="form-group">
							<label class="form-label" for="ftb-name">First name *</label>
							<input class="form-input" type="text" id="ftb-name" name="name" required maxlength="60" autocomplete="given-name">
						</div>
						<div class="form-group">
							<label class="form-label" for="ftb-email">Email *</label>
							<input class="form-input" type="email" id="ftb-email" name="email" required autocomplete="email">
						</div>
						<div class="form-group">
							<label class="form-label" for="ftb-phone">Phone (optional)</label>
							<input class="form-input" type="tel" id="ftb-phone" name="phone" maxlength="30" autocomplete="tel">
						</div>
						<div class="form-group">
							<label class="form-label" for="ftb-timeline">When are you hoping to buy? (optional)</label>
							<select class="form-select form-input" id="ftb-timeline" name="timeline">
								<option value="">Choose one</option>
								<option>Just exploring</option>
								<option>Within the next year</option>
								<option>Within 6 months</option>
								<option>Within 3 months</option>
								<option>Not sure yet</option>
							</select>
						</div>
						<div class="ftb-hp" aria-hidden="true">
							<label for="ftb-website">Leave this field empty</label>
							<input type="text" id="ftb-website" name="website" tabindex="-1" autocomplete="off">
						</div>
						<button type="submit" class="btn btn--primary" id="ftb-submit" style="width:100%; justify-content:center">
							<span id="ftb-btn-text">Send Me the Guide</span>
						</button>
					</div>
					<div id="ftb-status" class="ftb-status" role="status" aria-live="polite"></div>
					<p class="ftb-fine">By requesting the guide, you agree to be contacted by Jarred Donalson with <?php echo esc_html( $ftb_brokerage ); ?> by email or phone about the guide and real estate services. You can opt out at any time.</p>
				</form>
				<noscript><p class="ftb-fine">Prefer not to use the form? <a href="<?php echo esc_url( jarred_re_first_time_guide_url() ); ?>">Download the guide directly</a>.</p></noscript>
			</div>

			<div class="ftb-success" id="ftb-success" tabindex="-1">
				<h2>Your guide is ready</h2>
				<p>I'm also sending a copy to your inbox. When you're ready to talk through your plan, <a href="https://calendar.app.google/5QxHiF23ZH8FCx4Z7" target="_blank" rel="noopener">pick a time that works for you</a>.</p>
				<a class="btn btn--primary" id="ftb-download" href="<?php echo esc_url( jarred_re_first_time_guide_url() ); ?>" target="_blank" rel="noopener">Download the Guide (PDF)</a>
			</div>
		</div>
	</div>
</section>

<!-- ============ WHAT'S INSIDE ============ -->
<section class="section">
	<div class="container">
		<div class="ftb-section-head">
			<span class="eyebrow ftb-eyebrow-ink">What's Inside</span>
			<span class="gold-rule"></span>
			<h2>The whole process, in order</h2>
			<p>Buying your first home can feel like a lot. The guide takes it one step at a time, so you understand each step before you take it.</p>
		</div>
		<div class="ftb-steps">
			<div class="ftb-step"><div class="ftb-step__num">01</div><h3>Getting ready to buy</h3><p>Your credit, your budget and how FHA, conventional, VA and USDA loans compare.</p></div>
			<div class="ftb-step"><div class="ftb-step__num">02</div><h3>The process, step by step</h3><p>Seven steps from pre-approval to closing day, with a typical timeline.</p></div>
			<div class="ftb-step"><div class="ftb-step__num">03</div><h3>The buyer agreement</h3><p>What it covers and why you sign one before touring homes.</p></div>
			<div class="ftb-step"><div class="ftb-step__num">04</div><h3>Understanding the costs</h3><p>Earnest money, inspections, appraisal, closing costs and down payment.</p></div>
			<div class="ftb-step"><div class="ftb-step__num">05</div><h3>Common questions</h3><p>Credit scores, student loans, new construction and inspection problems.</p></div>
			<div class="ftb-step"><div class="ftb-step__num">06</div><h3>Terms to know</h3><p>Escrow, contingencies, title and more.</p></div>
			<div class="ftb-step"><div class="ftb-step__num">07</div><h3>Local contacts</h3><p>Lenders and home inspectors to start with. You can always choose your own.</p></div>
			<div class="ftb-step ftb-step--cta"><div><h3>All of it in one guide</h3><p>14 pages, with a page for your own notes.</p></div><a class="btn btn--primary" href="#get-the-guide">Get the Guide</a></div>
		</div>
	</div>
</section>

<!-- ============ FAQ ============ -->
<section class="section section--offwhite">
	<div class="container">
		<div class="ftb-section-head">
			<span class="eyebrow ftb-eyebrow-ink">Common Questions</span>
			<span class="gold-rule"></span>
			<h2>What first-time home buyers in Kansas City ask</h2>
		</div>
		<div class="ftb-faq">
			<?php foreach ( $ftb_faqs as $i => $f ) : ?>
				<details<?php echo 0 === $i ? ' open' : ''; ?>>
					<summary><?php echo esc_html( $f['q'] ); ?></summary>
					<p><?php echo esc_html( $f['a'] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ============ FINAL CTA ============ -->
<section class="section section--dark">
	<div class="container ftb-final">
		<span class="eyebrow">Run Your Numbers</span>
		<h2>How much house can you afford?</h2>
		<p>Read the guide, then try the home affordability calculator. If you'd rather talk it through, call me at <?php echo esc_html( $ftb_phone ); ?> or my office at <?php echo esc_html( $ftb_office_phone ); ?>.</p>
		<a class="btn btn--primary" href="#get-the-guide">Get the Guide</a>
		<a class="btn btn--outline" href="<?php echo esc_url( home_url( '/home-affordability-calculator/' ) ); ?>">Try the Calculator</a>
	</div>
</section>

<section class="section--sm" style="padding:var(--space-md) 0">
	<div class="container">
		<p class="ftb-disclaimer">This page and the guide are for general information only and are not legal, tax or lending advice. Loan programs and requirements change, so confirm the details with your lender. Jarred Donalson, REALTOR&reg;, Reside in Kansas City, <?php echo esc_html( $ftb_brokerage ); ?>, 310 NW Englewood Rd, Kansas City, MO 64118, office <?php echo esc_html( $ftb_office_phone ); ?>. Licensed in Missouri and Kansas. Each Office Independently Owned &amp; Operated. Equal Housing Opportunity.</p>
	</div>
</section>

</div><!-- /.ftb -->

<script>
(function () {
	var form = document.getElementById('ftb-form');
	if (!form) return;
	form.addEventListener('submit', async function (e) {
		e.preventDefault();
		var btn = document.getElementById('ftb-submit');
		var btnTxt = document.getElementById('ftb-btn-text');
		var status = document.getElementById('ftb-status');
		var fail = function (msg) {
			status.className = 'ftb-status ftb-status--err';
			status.textContent = msg;
		};
		status.className = 'ftb-status';
		status.textContent = '';

		if (!form.elements.name.value.trim() || !/^\S+@\S+\.\S+$/.test(form.elements.email.value.trim())) {
			fail('Please add your first name and a valid email address.');
			return;
		}

		btn.disabled = true;
		btnTxt.textContent = 'Sending…';

		var data = new FormData(form);
		data.append('action', 'jarred_first_time_guide');

		try {
			var res = await fetch(window.jarredAjax ? jarredAjax.url : '/wp-admin/admin-ajax.php', { method: 'POST', body: data });
			var json = await res.json();
			if (json.success) {
				if (json.data && json.data.url) document.getElementById('ftb-download').href = json.data.url;
				document.getElementById('ftb-form-wrap').style.display = 'none';
				var ok = document.getElementById('ftb-success');
				ok.classList.add('is-visible');
				ok.focus();
				if (typeof window.gtag === 'function') window.gtag('event', 'generate_lead', { lead_source: 'first_time_home_buyer_guide' });
			} else {
				fail((json.data && json.data.message) || 'Something went wrong. Please try again.');
			}
		} catch (err) {
			fail('Something went wrong. Please call or text <?php echo esc_js( $ftb_phone ); ?> (office <?php echo esc_js( $ftb_office_phone ); ?>) and I will send the guide directly.');
		} finally {
			btn.disabled = false;
			btnTxt.textContent = 'Send Me the Guide';
		}
	});
})();
</script>

<?php get_footer(); ?>
